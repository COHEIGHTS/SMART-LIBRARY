
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Models\Borrow;
use App\Models\Book;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Student Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        // Redirect admin to admin dashboard
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $studentId = auth()->id();

        /*
        |--------------------------------------------------------------------------
        | Student Statistics
        |--------------------------------------------------------------------------
        */

        $borrowedBooks = Borrow::where('user_id', $studentId)
                            ->where('status', 'approved')
                            ->count();

        $returnedBooks = Borrow::where('user_id', $studentId)
                            ->where('status', 'returned')
                            ->count();

        $pendingRequests = Borrow::where('user_id', $studentId)
                            ->where('status', 'pending')
                            ->count();

        $availableBooks = Book::sum('available');

        /*
        |--------------------------------------------------------------------------
        | Recent Borrowings
        |--------------------------------------------------------------------------
        */

        $recentBorrowings = Borrow::with('book')
                            ->where('user_id', $studentId)
                            ->latest()
                            ->take(5)
                            ->get();

        return view('dashboard', compact(
            'borrowedBooks',
            'returnedBooks',
            'pendingRequests',
            'availableBooks',
            'recentBorrowings'
        ));

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Student Books
    |--------------------------------------------------------------------------
    */

    Route::get('/books', [BookController::class, 'studentBooks'])
        ->name('books');

    /*
    |--------------------------------------------------------------------------
    | Borrow Request
    |--------------------------------------------------------------------------
    */

    Route::post('/borrow-book/{id}', [BookController::class, 'borrowBook'])
        ->name('borrow.book');

    /*
    |--------------------------------------------------------------------------
    | Return Book
    |--------------------------------------------------------------------------
    */

    Route::put('/return-book/{id}', [BookController::class, 'returnBook'])
        ->name('return.book');

    /*
    |--------------------------------------------------------------------------
    | Student Borrowed Books
    |--------------------------------------------------------------------------
    */

    Route::get('/borrowed-books', function () {

        $borrowings = Borrow::with('book')
                        ->where('user_id', auth()->id())
                        ->latest()
                        ->get();

        return view('borrowed-books', compact('borrowings'));

    })->name('borrowed-books');

    /*
    |--------------------------------------------------------------------------
    | Student History
    |--------------------------------------------------------------------------
    */

    Route::get('/history', function () {

        $history = Borrow::with('book')
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->get();

        return view('history', compact('history'));

    })->name('history');

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */

    Route::get('/notifications', function () {

        $notifications = Borrow::with('book')
                            ->where('user_id', auth()->id())
                            ->latest()
                            ->take(10)
                            ->get();

        return view('notifications', compact('notifications'));

    })->name('notifications');

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Admin Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $totalBooks = Book::count();

        $totalStudents = User::where('role', 'student')->count();

        $borrowRequests = Borrow::where('status', 'pending')->count();

        $returnedBooks = Borrow::where('status', 'returned')->count();

        $recentBorrowings = Borrow::with(['user', 'book'])
                            ->latest()
                            ->take(5)
                            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalStudents',
            'borrowRequests',
            'returnedBooks',
            'recentBorrowings'
        ));

    })->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Admin Books CRUD
    |--------------------------------------------------------------------------
    */

    Route::get('/books', [BookController::class, 'index'])
        ->name('admin.books');

    Route::get('/books/create', [BookController::class, 'create'])
        ->name('admin.books.create');

    Route::post('/books/store', [BookController::class, 'store'])
        ->name('admin.books.store');

    Route::get('/books/edit/{id}', [BookController::class, 'edit'])
        ->name('admin.books.edit');

    Route::put('/books/update/{id}', [BookController::class, 'update'])
        ->name('admin.books.update');

    Route::delete('/books/delete/{id}', [BookController::class, 'destroy'])
        ->name('admin.books.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin Students
    |--------------------------------------------------------------------------
    */

    Route::get('/students', function () {

        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $students = User::where('role', 'student')
                        ->latest()
                        ->get();

        return view('admin.students', compact('students'));

    })->name('admin.students');

    /*
    |--------------------------------------------------------------------------
    | Admin Borrowings
    |--------------------------------------------------------------------------
    */

    Route::get('/borrowings', [BookController::class, 'borrowings'])
        ->name('admin.borrowings');

    /*
    |--------------------------------------------------------------------------
    | Approve Borrow Request
    |--------------------------------------------------------------------------
    */

    Route::put('/borrowings/approve/{id}', [BookController::class, 'approveBorrow'])
        ->name('admin.borrow.approve');

    /*
    |--------------------------------------------------------------------------
    | Reject Borrow Request
    |--------------------------------------------------------------------------
    */

    Route::put('/borrowings/reject/{id}', [BookController::class, 'rejectBorrow'])
        ->name('admin.borrow.reject');

    /*
    |--------------------------------------------------------------------------
    | Admin Reports
    |--------------------------------------------------------------------------
    */

    Route::get('/reports', function () {

        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $totalBooks = Book::count();

        $totalStudents = User::where('role', 'student')->count();

        $approvedBorrowings = Borrow::where('status', 'approved')->count();

        $pendingBorrowings = Borrow::where('status', 'pending')->count();

        $rejectedBorrowings = Borrow::where('status', 'rejected')->count();

        $availableBooks = Book::sum('available');

        $borrowedBooks = Borrow::where('status', 'approved')->count();

        $recentBorrowings = Borrow::with(['user', 'book'])
                            ->latest()
                            ->take(10)
                            ->get();

        return view('admin.reports', compact(
            'totalBooks',
            'totalStudents',
            'approvedBorrowings',
            'pendingBorrowings',
            'rejectedBorrowings',
            'availableBooks',
            'borrowedBooks',
            'recentBorrowings'
        ));

    })->name('admin.reports');

    /*
    |--------------------------------------------------------------------------
    | Download PDF Report
    |--------------------------------------------------------------------------
    */

    Route::get('/reports/download', function () {

        $totalBooks = Book::count();

        $totalStudents = User::where('role', 'student')->count();

        $approvedBorrowings = Borrow::where('status', 'approved')->count();

        $pendingBorrowings = Borrow::where('status', 'pending')->count();

        $rejectedBorrowings = Borrow::where('status', 'rejected')->count();

        $availableBooks = Book::sum('available');

        $borrowedBooks = Borrow::where('status', 'approved')->count();

        $borrowings = Borrow::with(['user', 'book'])
                        ->latest()
                        ->get();

        $pdf = Pdf::loadView('admin.report-pdf', compact(
            'totalBooks',
            'totalStudents',
            'approvedBorrowings',
            'pendingBorrowings',
            'rejectedBorrowings',
            'availableBooks',
            'borrowedBooks',
            'borrowings'
        ));

        return $pdf->download('library-report.pdf');

    })->name('admin.reports.download');

});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
