<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Models\Borrow;
use App\Models\Book;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $studentId = auth()->id();

        return view('dashboard', [
            'borrowedBooks' => Borrow::where('user_id', $studentId)
                ->where('status', 'approved')
                ->count(),

            'returnedBooks' => Borrow::where('user_id', $studentId)
                ->where('status', 'returned')
                ->count(),

            'pendingRequests' => Borrow::where('user_id', $studentId)
                ->whereIn('status', ['pending', 'return_pending'])
                ->count(),

            'availableBooks' => Book::sum('available'),

            'recentBorrowings' => Borrow::with('book')
                ->where('user_id', $studentId)
                ->latest()
                ->paginate(5),
        ]);

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | BOOKS
    |--------------------------------------------------------------------------
    */

    Route::get('/books', [BookController::class, 'studentBooks'])->name('books');
    Route::post('/borrow-book/{id}', [BookController::class, 'borrowBook'])->name('borrow.book');
    Route::put('/return-book/{id}', [BookController::class, 'returnBook'])->name('return.book');

    /*
    |--------------------------------------------------------------------------
    | BORROWED BOOKS
    |--------------------------------------------------------------------------
    */

    Route::get('/borrowed-books', function () {

        return view('borrowed-books', [
            'borrowings' => Borrow::with('book')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(5),
        ]);

    })->name('borrowed-books');

    /*
    |--------------------------------------------------------------------------
    | HISTORY
    |--------------------------------------------------------------------------
    */

    Route::get('/history', function () {

        return view('history', [
            'history' => Borrow::with('book')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(5),
        ]);

    })->name('history');

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    Route::get('/notifications', function () {

        return view('notifications', [
            'notifications' => Borrow::with('book')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10),
        ]);

    })->name('notifications');

    /*
    |--------------------------------------------------------------------------
    | SETTINGS ✅ FIXED
    |--------------------------------------------------------------------------
    */

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        return view('admin.dashboard', [
            'totalBooks' => Book::count(),
            'totalStudents' => User::where('role', 'student')->count(),
            'borrowRequests' => Borrow::where('status', 'pending')->count(),
            'returnRequests' => Borrow::where('status', 'return_pending')->count(),
            'returnedBooks' => Borrow::where('status', 'returned')->count(),

            'recentBorrowings' => Borrow::with(['user','book'])
                ->latest()
                ->paginate(5),
        ]);

    })->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | BOOKS CRUD (FIXED FULL)
    |--------------------------------------------------------------------------
    */

    Route::get('/books', [BookController::class, 'index'])->name('admin.books');
    Route::get('/books/create', [BookController::class, 'create'])->name('admin.books.create');
    Route::post('/books/store', [BookController::class, 'store'])->name('admin.books.store');
    Route::get('/books/edit/{id}', [BookController::class, 'edit'])->name('admin.books.edit');
    Route::put('/books/update/{id}', [BookController::class, 'update'])->name('admin.books.update');
    Route::delete('/books/delete/{id}', [BookController::class, 'destroy'])->name('admin.books.destroy');

    /*
    |--------------------------------------------------------------------------
    | STUDENTS
    |--------------------------------------------------------------------------
    */

    Route::get('/students', function () {

        return view('admin.students', [
            'students' => User::where('role', 'student')
                ->latest()
                ->paginate(10),
        ]);

    })->name('admin.students');

    /*
    |--------------------------------------------------------------------------
    | BORROWINGS (FIXED)
    |--------------------------------------------------------------------------
    */

    Route::get('/borrowings', [BookController::class, 'borrowings'])
        ->name('admin.borrowings');

    Route::put('/borrowings/approve/{id}', [BookController::class, 'approveBorrow'])
        ->name('admin.borrow.approve');

    Route::put('/borrowings/reject/{id}', [BookController::class, 'rejectBorrow'])
        ->name('admin.borrow.reject');

    Route::put('/borrowings/return/approve/{id}', [BookController::class, 'approveReturn'])
        ->name('admin.return.approve');

    Route::put('/borrowings/return/reject/{id}', [BookController::class, 'rejectReturn'])
        ->name('admin.return.reject');

    /*
    |--------------------------------------------------------------------------
    | REPORTS
    |--------------------------------------------------------------------------
    */

    Route::get('/reports', function () {

        return view('admin.reports', [
            'totalBooks' => Book::count(),
            'totalStudents' => User::where('role','student')->count(),
            'approvedBorrowings' => Borrow::where('status','approved')->count(),
            'pendingBorrowings' => Borrow::where('status','pending')->count(),
            'rejectedBorrowings' => Borrow::where('status','rejected')->count(),
            'availableBooks' => Book::sum('available'),
            'borrowedBooks' => Borrow::where('status','approved')->count(),

            'recentBorrowings' => Borrow::with(['user','book'])
                ->latest()
                ->paginate(5),
        ]);

    })->name('admin.reports');

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD REPORT
    |--------------------------------------------------------------------------
    */

    Route::get('/reports/download', function () {

        try {
            $pdf = Pdf::loadView('admin.report-pdf', [
                'borrowings' => Borrow::with(['user','book'])->latest()->get(),
                'totalBooks' => Book::count(),
                'totalStudents' => User::where('role','student')->count(),
                'approvedBorrowings' => Borrow::where('status','approved')->count(),
                'pendingBorrowings' => Borrow::where('status','pending')->count(),
                'rejectedBorrowings' => Borrow::where('status','rejected')->count(),
                'availableBooks' => Book::sum('available'),
                'borrowedBooks' => Borrow::where('status','approved')->count(),
            ]);

            return $pdf->download('library-report.pdf');
        } catch (\Exception $e) {
            Log::error('Failed to generate PDF report', [
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('admin.reports')
                ->with('error', 'Failed to generate report. Please try again.');
        }

    })->name('admin.reports.download');

});

require __DIR__.'/auth.php';