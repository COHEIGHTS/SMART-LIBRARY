<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [

        'book_id',
        'title',
        'author',
        'category',
        'quantity',
        'available',
        'description',

    ];

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    /**
     * Scope: search books by title, author, category, and optionally book_id.
     */
    public function scopeSearch(Builder $query, ?string $term, bool $includeBookId = false): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term, $includeBookId) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('author', 'like', "%{$term}%")
                ->orWhere('category', 'like', "%{$term}%");

            if ($includeBookId) {
                $q->orWhere('book_id', 'like', "%{$term}%");
            }
        });
    }
}