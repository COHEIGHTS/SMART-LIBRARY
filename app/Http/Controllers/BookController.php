<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrow;
use App\Services\PenaltyService;

class BookController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | STUDENT BOOKS
    |--------------------------------------------------------------------------
    */

    public function studentBooks(Request $request)
    {
        $books = Book::search($request->search)
            ->latest()
            ->paginate(8);

        return view('books', compact('books'));
    }

    /*
    |--------------------------------------------------------------------------
    | BORROW BOOK
    |--------------------------------------------------------------------------
    */

    public function borrowBook($id)
    {
        $book = Book::findOrFail($id);

        if ($book->available <= 0) {
            return redirect()->back()
                ->with('error', 'Book unavailable.');
        }

        $existingRequest = Borrow::forUser(auth()->id())
            ->forBook($book->id)
            ->active()
            ->orWhere(function ($query) use ($book) {
                $query->where('user_id', auth()->id())
                    ->where('book_id', $book->id)
                    ->where('status', 'pending');
            })
            ->first();

        if ($existingRequest) {
            return redirect()->back()
                ->with(
                    'error',
                    'You already borrowed or requested this book.'
                );
        }

        Borrow::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'status' => 'pending',
        ]);

        return redirect()->back()
            ->with(
                'success',
                'Borrow request submitted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | RETURN BOOK REQUEST
    |--------------------------------------------------------------------------
    */

    public function returnBook($id)
    {
        $borrow = Borrow::findOrFail($id);

        if ($borrow->user_id != auth()->id()) {
            return redirect()->back()
                ->with('error', 'Unauthorized action.');
        }

        if ($borrow->status !== 'approved') {
            return redirect()->back()
                ->with(
                    'error',
                    'Only borrowed books can be returned.'
                );
        }

        $borrow->update([
            'status' => 'return_pending',
        ]);

        return redirect()->back()
            ->with(
                'success',
                'Return request submitted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN BOOKS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $books = Book::search($request->search, includeBookId: true)
            ->latest()
            ->paginate(8);

        return view('admin.books', compact('books'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE BOOK PAGE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.create-book');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE BOOK
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|unique:books',
            'title' => 'required',
            'author' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer|min:1',
            'description' => 'required',
        ]);

        Book::create([
            'book_id' => $request->book_id,
            'title' => $request->title,
            'author' => $request->author,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'available' => $request->quantity,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.books')
            ->with('success', 'Book added successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT BOOK
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $book = Book::findOrFail($id);

        return view('admin.edit-book', compact('book'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE BOOK
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'book_id' => 'required',
            'title' => 'required',
            'author' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer|min:1',
            'description' => 'required',
        ]);

        $activeBorrowedCopies = Borrow::activeBorrowCountForBook($book->id);

        $newQuantity = (int) $request->quantity;

        if ($newQuantity < $activeBorrowedCopies) {
            return redirect()->back()
                ->with(
                    'error',
                    'Quantity cannot be less than borrowed copies.'
                );
        }

        $newAvailable = $newQuantity - $activeBorrowedCopies;

        $book->update([
            'book_id' => $request->book_id,
            'title' => $request->title,
            'author' => $request->author,
            'category' => $request->category,
            'quantity' => $newQuantity,
            'available' => $newAvailable,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.books')
            ->with('success', 'Book updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE BOOK
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        $activeBorrows = Borrow::activeBorrowCountForBook($book->id);

        if ($activeBorrows > 0) {
            return redirect()->back()
                ->with(
                    'error',
                    'Cannot delete book with active borrowings.'
                );
        }

        $book->delete();

        return redirect()
            ->route('admin.books')
            ->with('success', 'Book deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN BORROWINGS
    |--------------------------------------------------------------------------
    */

    public function borrowings()
    {
        $borrowings = Borrow::with(['user', 'book'])
            ->latest()
            ->paginate(10);

        foreach ($borrowings as $borrow) {
            $penaltyData = PenaltyService::calculate($borrow);
            $borrow->penalty = $penaltyData['penalty'];
            $borrow->late_days = $penaltyData['late_days'];
            $borrow->due_date = $penaltyData['due_date'];
        }

        return view('admin.borrowings', compact('borrowings'));
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE BORROW
    |--------------------------------------------------------------------------
    */

    public function approveBorrow($id)
    {
        $borrow = Borrow::findOrFail($id);

        if ($borrow->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Request already processed.');
        }

        $book = $borrow->book;

        if ($book->available <= 0) {
            return redirect()->back()
                ->with('error', 'No available copies.');
        }

        $borrow->update([
            'status' => 'approved',
        ]);

        $book->decrement('available');

        return redirect()->back()
            ->with('success', 'Borrow request approved.');
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT BORROW
    |--------------------------------------------------------------------------
    */

    public function rejectBorrow($id)
    {
        $borrow = Borrow::findOrFail($id);

        if ($borrow->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Request already processed.');
        }

        $borrow->update([
            'status' => 'rejected',
        ]);

        return redirect()->back()
            ->with('success', 'Borrow request rejected.');
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE RETURN
    |--------------------------------------------------------------------------
    */

    public function approveReturn($id)
    {
        $borrow = Borrow::findOrFail($id);

        if ($borrow->status !== 'return_pending') {
            return redirect()->back()
                ->with('error', 'Invalid return request.');
        }

        $penaltyData = PenaltyService::calculate($borrow);

        $borrow->update([
            'status' => 'returned',
            'return_date' => now(),
            'penalty' => $penaltyData['penalty'],
        ]);

        $borrow->book->increment('available');

        return redirect()->back()
            ->with(
                'success',
                'Book return approved successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT RETURN
    |--------------------------------------------------------------------------
    */

    public function rejectReturn($id)
    {
        $borrow = Borrow::findOrFail($id);

        if ($borrow->status !== 'return_pending') {
            return redirect()->back()
                ->with('error', 'Invalid return request.');
        }

        $borrow->update([
            'status' => 'approved',
        ]);

        return redirect()->back()
            ->with(
                'success',
                'Return request rejected.'
            );
    }
}
