<?php

namespace App\Models;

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
}