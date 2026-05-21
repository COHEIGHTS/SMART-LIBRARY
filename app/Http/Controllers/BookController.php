<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrow;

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
        | Check Availability
        |--------------------------------------------------------------------------
        */

        if ($book->available <= 0) {

            return redirect()->back()
                ->with('error', 'Book unavailable.');
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Borrow Request
        |--------------------------------------------------------------------------
        */

        $existingRequest = Borrow::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRequest) {

            return redirect()->back()
                ->with('error', 'You already borrowed or requested this book.');
        }

        /*
        |--------------------------------------------------------------------------
        | Create Borrow Request
        |--------------------------------------------------------------------------
        */

        Borrow::create([

            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'status' => 'pending',

        ]);

        return redirect()->back()
            ->with('success', 'Borrow request submitted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | RETURN BOOK
    |--------------------------------------------------------------------------
    */

    public function returnBook($id)
    {
        $borrow = Borrow::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Ensure Owner
        |--------------------------------------------------------------------------
        */

        if ($borrow->user_id != auth()->id()) {

            return redirect()->back()
                ->with('error', 'Unauthorized action.');
        }

        /*
        |--------------------------------------------------------------------------
        | Ensure Approved Borrow
        |--------------------------------------------------------------------------
        */

        if ($borrow->status !== 'approved') {

            return redirect()->back()
                ->with('error', 'Only borrowed books can be returned.');
        }

        /*
        |--------------------------------------------------------------------------
        | Update Borrow Record
        |--------------------------------------------------------------------------
        */

        $borrow->update([

            'status' => 'returned',
            'return_date' => now(),

        ]);

        /*
        |--------------------------------------------------------------------------
        | Increase Available Books
        |--------------------------------------------------------------------------
        */

        $borrow->book->increment('available');

        return redirect()->back()
            ->with('success', 'Book returned successfully.');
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

        /*
        |--------------------------------------------------------------------------
        | Calculate Borrowed Copies
        |--------------------------------------------------------------------------
        */

        $borrowedCopies = $book->quantity - $book->available;

        /*
        |--------------------------------------------------------------------------
        | New Quantity
        |--------------------------------------------------------------------------
        */

        $newQuantity = (int) $request->quantity;

        /*
        |--------------------------------------------------------------------------
        | Auto Calculate Available Copies
        |--------------------------------------------------------------------------
        */

        $newAvailable = $newQuantity - $borrowedCopies;

        /*
        |--------------------------------------------------------------------------
        | Prevent Negative Available
        |--------------------------------------------------------------------------
        */

        if ($newAvailable < 0) {

            $newAvailable = 0;
        }

        /*
        |--------------------------------------------------------------------------
        | Update Book
        |--------------------------------------------------------------------------
        */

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
        | Check Status
        |--------------------------------------------------------------------------
        */

        if ($borrow->status !== 'pending') {

            return redirect()->back()
                ->with('error', 'Request already processed.');
        }

        $book = $borrow->book;

        /*
        |--------------------------------------------------------------------------
        | Check Availability
        |--------------------------------------------------------------------------
        */

        if ($book->available <= 0) {

            return redirect()->back()
                ->with('error', 'No available copies.');
        }

        /*
        |--------------------------------------------------------------------------
        | Approve Borrow
        |--------------------------------------------------------------------------
        */

        $borrow->update([

            'status' => 'approved',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Reduce Available Copies
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | Check Status
        |--------------------------------------------------------------------------
        */

        if ($borrow->status !== 'pending') {

            return redirect()->back()
                ->with('error', 'Request already processed.');
        }

        /*
        |--------------------------------------------------------------------------
        | Reject Request
        |--------------------------------------------------------------------------
        */

        $borrow->update([

            'status' => 'rejected',

        ]);

        return redirect()->back()
            ->with('success', 'Borrow request rejected.');
    }
}