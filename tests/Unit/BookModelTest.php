<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_has_fillable_attributes(): void
    {
        $book = Book::factory()->create([
            'book_id' => 'BK-0001',
            'title' => 'Test Book',
            'author' => 'Author Name',
            'category' => 'Fiction',
            'quantity' => 5,
            'available' => 5,
            'description' => 'A test book description.',
        ]);

        $this->assertSame('BK-0001', $book->book_id);
        $this->assertSame('Test Book', $book->title);
        $this->assertSame('Author Name', $book->author);
        $this->assertSame('Fiction', $book->category);
        $this->assertSame(5, $book->quantity);
        $this->assertSame(5, $book->available);
        $this->assertSame('A test book description.', $book->description);
    }

    public function test_book_has_many_borrows(): void
    {
        $book = Book::factory()->create();
        $user = User::factory()->create();

        Borrow::factory()->count(3)->create([
            'book_id' => $book->id,
            'user_id' => $user->id,
        ]);

        $this->assertCount(3, $book->borrows);
        $this->assertInstanceOf(Borrow::class, $book->borrows->first());
    }

    public function test_book_with_no_borrows_returns_empty_collection(): void
    {
        $book = Book::factory()->create();

        $this->assertCount(0, $book->borrows);
    }

    public function test_book_can_be_created_via_factory(): void
    {
        $book = Book::factory()->create();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'book_id' => $book->book_id,
        ]);
    }

    public function test_unavailable_factory_state_sets_available_to_zero(): void
    {
        $book = Book::factory()->unavailable()->create();

        $this->assertSame(0, $book->available);
    }
}
