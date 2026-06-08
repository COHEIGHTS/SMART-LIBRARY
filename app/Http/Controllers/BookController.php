<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Book;
use App\Models\Borrow;
use Carbon\Carbon;

class BookController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | STUDENT BOOKS
    |--------------------------------------------------------------------------
    */

    public function studentBooks(Request $request)
    {
        $search = $request->search;

        $books = Book::when($search, function ($query) use ($search) {

                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");

            })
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

        /*
        |--------------------------------------------------------------------------
        | CHECK AVAILABILITY
        |--------------------------------------------------------------------------
        */

        if ($book->available <= 0) {

            return redirect()->back()
                ->with('error', 'Book unavailable.');
        }

        /*
        |--------------------------------------------------------------------------
        | PREVENT DUPLICATE REQUEST
        |--------------------------------------------------------------------------
        */

        $existingRequest = Borrow::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', [
                'pending',
                'approved',
                'return_pending'
            ])
            ->first();

        if ($existingRequest) {

            return redirect()->back()
                ->with(
                    'error',
                    'You already borrowed or requested this book.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE BORROW REQUEST
        |--------------------------------------------------------------------------
        */

        try {
            Borrow::create([
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'borrow_date' => now(),
                'status' => 'pending',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create borrow request', [
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to submit borrow request. Please try again.');
        }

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

        /*
        |--------------------------------------------------------------------------
        | ENSURE OWNER
        |--------------------------------------------------------------------------
        */

        if ($borrow->user_id != auth()->id()) {

            return redirect()->back()
                ->with('error', 'Unauthorized action.');
        }

        /*
        |--------------------------------------------------------------------------
        | ONLY APPROVED BOOKS CAN BE RETURNED
        |--------------------------------------------------------------------------
        */

        if ($borrow->status !== 'approved') {

            return redirect()->back()
                ->with(
                    'error',
                    'Only borrowed books can be returned.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | SEND RETURN REQUEST
        |--------------------------------------------------------------------------
        */

        try {
            $borrow->update([
                'status' => 'return_pending',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to submit return request', [
                'borrow_id' => $borrow->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to submit return request. Please try again.');
        }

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
        $search = $request->search;

        $books = Book::when($search, function ($query) use ($search) {

                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('book_id', 'like', "%{$search}%");

            })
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

        try {
            Book::create([
                'book_id' => $request->book_id,
                'title' => $request->title,
                'author' => $request->author,
                'category' => $request->category,
                'quantity' => $request->quantity,
                'available' => $request->quantity,
                'description' => $request->description,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create book', [
                'book_id' => $request->book_id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add book. Please try again.');
        }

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

        /*
        |--------------------------------------------------------------------------
        | CALCULATE ACTIVE BORROWED COPIES
        |--------------------------------------------------------------------------
        */

        $activeBorrowedCopies = Borrow::where('book_id', $book->id)
            ->whereIn('status', ['approved', 'return_pending'])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | NEW QUANTITY
        |--------------------------------------------------------------------------
        */

        $newQuantity = (int) $request->quantity;

        /*
        |--------------------------------------------------------------------------
        | PREVENT INVALID QUANTITY
        |--------------------------------------------------------------------------
        */

        if ($newQuantity < $activeBorrowedCopies) {

            return redirect()->back()
                ->with(
                    'error',
                    'Quantity cannot be less than borrowed copies.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CALCULATE AVAILABLE COPIES
        |--------------------------------------------------------------------------
        */

        $newAvailable = $newQuantity - $activeBorrowedCopies;

        /*
        |--------------------------------------------------------------------------
        | UPDATE BOOK
        |--------------------------------------------------------------------------
        */

        try {
            $book->update([
                'book_id' => $request->book_id,
                'title' => $request->title,
                'author' => $request->author,
                'category' => $request->category,
                'quantity' => $newQuantity,
                'available' => $newAvailable,
                'description' => $request->description,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update book', [
                'id' => $book->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update book. Please try again.');
        }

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

        /*
        |--------------------------------------------------------------------------
        | PREVENT DELETE IF ACTIVE BORROWS EXIST
        |--------------------------------------------------------------------------
        */

        $activeBorrows = Borrow::where('book_id', $book->id)
            ->whereIn('status', ['approved', 'return_pending'])
            ->count();

        if ($activeBorrows > 0) {

            return redirect()->back()
                ->with(
                    'error',
                    'Cannot delete book with active borrowings.'
                );
        }

        try {
            DB::transaction(function () use ($book) {
                $book->borrows()
                    ->whereIn('status', ['pending', 'rejected'])
                    ->delete();

                $book->delete();
            });
        } catch (\Exception $e) {
            Log::error('Failed to delete book', [
                'id' => $book->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to delete book. Please try again.');
        }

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

        /*
        |--------------------------------------------------------------------------
        | CALCULATE PENALTIES
        |--------------------------------------------------------------------------
        */

        foreach ($borrowings as $borrow) {

            if (
                in_array($borrow->status, ['approved', 'return_pending'])
            ) {

                $borrowDate = Carbon::parse($borrow->borrow_date);

                $dueDate = $borrowDate->copy()->addDays(7);

                $today = Carbon::now();

                if ($today->gt($dueDate)) {

                    $lateDays = $dueDate->diffInDays($today);

                    $borrow->penalty = $lateDays * 150;

                    $borrow->late_days = $lateDays;

                    $borrow->due_date = $dueDate;

                } else {

                    $borrow->penalty = 0;

                    $borrow->late_days = 0;

                    $borrow->due_date = $dueDate;
                }

            } else {

                $borrow->penalty = 0;

                $borrow->late_days = 0;

                $borrow->due_date = Carbon::parse(
                    $borrow->borrow_date
                )->addDays(7);
            }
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

        /*
        |--------------------------------------------------------------------------
        | CHECK STATUS
        |--------------------------------------------------------------------------
        */

        if ($borrow->status !== 'pending') {

            return redirect()->back()
                ->with('error', 'Request already processed.');
        }

        $book = $borrow->book;

        /*
        |--------------------------------------------------------------------------
        | CHECK AVAILABILITY
        |--------------------------------------------------------------------------
        */

        if ($book->available <= 0) {

            return redirect()->back()
                ->with('error', 'No available copies.');
        }

        /*
        |--------------------------------------------------------------------------
        | APPROVE REQUEST
        |--------------------------------------------------------------------------
        */

        try {
            DB::transaction(function () use ($borrow, $book) {
                $borrow->update([
                    'status' => 'approved',
                ]);

                $book->decrement('available');
            });
        } catch (\Exception $e) {
            Log::error('Failed to approve borrow request', [
                'borrow_id' => $borrow->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to approve borrow request. Please try again.');
        }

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

        /*
        |--------------------------------------------------------------------------
        | CHECK STATUS
        |--------------------------------------------------------------------------
        */

        if ($borrow->status !== 'pending') {

            return redirect()->back()
                ->with('error', 'Request already processed.');
        }

        /*
        |--------------------------------------------------------------------------
        | REJECT REQUEST
        |--------------------------------------------------------------------------
        */

        try {
            $borrow->update([
                'status' => 'rejected',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to reject borrow request', [
                'borrow_id' => $borrow->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to reject borrow request. Please try again.');
        }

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

        /*
        |--------------------------------------------------------------------------
        | VALIDATE RETURN REQUEST
        |--------------------------------------------------------------------------
        */

        if ($borrow->status !== 'return_pending') {

            return redirect()->back()
                ->with('error', 'Invalid return request.');
        }

        /*
        |--------------------------------------------------------------------------
        | CALCULATE PENALTY
        |--------------------------------------------------------------------------
        */

        $borrowDate = Carbon::parse($borrow->borrow_date);

        $dueDate = $borrowDate->copy()->addDays(7);

        $today = Carbon::now();

        $penalty = 0;

        if ($today->gt($dueDate)) {

            $lateDays = $dueDate->diffInDays($today);

            $penalty = $lateDays * 150;
        }

        /*
        |--------------------------------------------------------------------------
        | MARK AS RETURNED
        |--------------------------------------------------------------------------
        */

        try {
            DB::transaction(function () use ($borrow, $penalty) {
                $borrow->update([
                    'status' => 'returned',
                    'return_date' => now(),
                    'penalty' => $penalty,
                ]);

                $borrow->book->increment('available');
            });
        } catch (\Exception $e) {
            Log::error('Failed to approve return', [
                'borrow_id' => $borrow->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to approve return. Please try again.');
        }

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

        /*
        |--------------------------------------------------------------------------
        | VALIDATE RETURN REQUEST
        |--------------------------------------------------------------------------
        */

        if ($borrow->status !== 'return_pending') {

            return redirect()->back()
                ->with('error', 'Invalid return request.');
        }

        /*
        |--------------------------------------------------------------------------
        | REVERT TO APPROVED
        |--------------------------------------------------------------------------
        */

        try {
            $borrow->update([
                'status' => 'approved',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to reject return request', [
                'borrow_id' => $borrow->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to reject return request. Please try again.');
        }

        return redirect()->back()
            ->with(
                'success',
                'Return request rejected.'
            );
    }
}