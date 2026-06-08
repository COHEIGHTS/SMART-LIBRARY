<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    protected $fillable = [

        'user_id',
        'book_id',
        'borrow_date',
        'return_date',
        'status',
        'penalty',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Scope: borrows that are currently active (approved or return_pending).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', ['approved', 'return_pending']);
    }

    /**
     * Scope: borrows for a specific book.
     */
    public function scopeForBook(Builder $query, int $bookId): Builder
    {
        return $query->where('book_id', $bookId);
    }

    /**
     * Scope: borrows for a specific user.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: borrows with a pending status (not yet processed).
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Count active borrows for a given book.
     */
    public static function activeBorrowCountForBook(int $bookId): int
    {
        return static::active()->forBook($bookId)->count();
    }
}