<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrow_has_fillable_attributes(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $borrow = Borrow::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => '2026-06-01',
            'status' => 'pending',
        ]);

        $this->assertEquals($user->id, $borrow->user_id);
        $this->assertEquals($book->id, $borrow->book_id);
        $this->assertSame('2026-06-01', $borrow->borrow_date);
        $this->assertSame('pending', $borrow->status);
    }

    public function test_borrow_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $borrow = Borrow::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $borrow->user);
        $this->assertEquals($user->id, $borrow->user->id);
    }

    public function test_borrow_belongs_to_book(): void
    {
        $book = Book::factory()->create();
        $borrow = Borrow::factory()->create(['book_id' => $book->id]);

        $this->assertInstanceOf(Book::class, $borrow->book);
        $this->assertEquals($book->id, $borrow->book->id);
    }

    public function test_borrow_factory_states(): void
    {
        $approved = Borrow::factory()->approved()->create();
        $this->assertSame('approved', $approved->status);

        $returnPending = Borrow::factory()->returnPending()->create();
        $this->assertSame('return_pending', $returnPending->status);

        $returned = Borrow::factory()->returned()->create();
        $this->assertSame('returned', $returned->status);
        $this->assertNotNull($returned->return_date);

        $rejected = Borrow::factory()->rejected()->create();
        $this->assertSame('rejected', $rejected->status);
    }
}
