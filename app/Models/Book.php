<?php

namespace App\Models;

use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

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
}
