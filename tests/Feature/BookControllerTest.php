<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | STUDENT BOOKS
    |--------------------------------------------------------------------------
    */

    public function test_student_can_view_books_page(): void
    {
        $user = User::factory()->create();
        Book::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/books');

        $response->assertOk();
        $response->assertViewIs('books');
        $response->assertViewHas('books');
    }

    public function test_student_can_search_books(): void
    {
        $user = User::factory()->create();
        Book::factory()->create(['title' => 'Laravel Mastery']);
        Book::factory()->create(['title' => 'Python Basics']);

        $response = $this->actingAs($user)->get('/books?search=Laravel');

        $response->assertOk();
        $books = $response->viewData('books');
        $this->assertTrue($books->contains('title', 'Laravel Mastery'));
    }

    public function test_unauthenticated_user_cannot_view_books(): void
    {
        $response = $this->get('/books');

        $response->assertRedirect('/login');
    }

    /*
    |--------------------------------------------------------------------------
    | BORROW BOOK
    |--------------------------------------------------------------------------
    */

    public function test_student_can_borrow_available_book(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['quantity' => 5, 'available' => 5]);

        $response = $this->actingAs($user)->post("/borrow-book/{$book->id}");

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('borrows', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'pending',
        ]);
    }

    public function test_student_cannot_borrow_unavailable_book(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->unavailable()->create();

        $response = $this->actingAs($user)->post("/borrow-book/{$book->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Book unavailable.');
    }

    public function test_student_cannot_borrow_same_book_twice(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['quantity' => 5, 'available' => 5]);

        Borrow::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->post("/borrow-book/{$book->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'You already borrowed or requested this book.');
    }

    public function test_student_cannot_borrow_book_with_approved_borrow(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['quantity' => 5, 'available' => 4]);

        Borrow::factory()->approved()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);

        $response = $this->actingAs($user)->post("/borrow-book/{$book->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /*
    |--------------------------------------------------------------------------
    | RETURN BOOK
    |--------------------------------------------------------------------------
    */

    public function test_student_can_request_return_for_approved_borrow(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $borrow = Borrow::factory()->approved()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);

        $response = $this->actingAs($user)->put("/return-book/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSame('return_pending', $borrow->fresh()->status);
    }

    public function test_student_cannot_return_book_they_do_not_own(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $borrow = Borrow::factory()->approved()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($other)->put("/return-book/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Unauthorized action.');
    }

    public function test_student_cannot_return_pending_borrow(): void
    {
        $user = User::factory()->create();
        $borrow = Borrow::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->put("/return-book/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Only borrowed books can be returned.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN BOOK CRUD
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_view_books_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Book::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get('/admin/books');

        $response->assertOk();
        $response->assertViewIs('admin.books');
        $response->assertViewHas('books');
    }

    public function test_admin_can_search_books(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Book::factory()->create(['title' => 'Unique Title Here']);
        Book::factory()->create(['title' => 'Another Book']);

        $response = $this->actingAs($admin)->get('/admin/books?search=Unique');

        $response->assertOk();
        $books = $response->viewData('books');
        $this->assertTrue($books->contains('title', 'Unique Title Here'));
    }

    public function test_admin_can_view_create_book_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/books/create');

        $response->assertOk();
        $response->assertViewIs('admin.create-book');
    }

    public function test_admin_can_store_a_new_book(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/admin/books/store', [
            'book_id' => 'BK-9999',
            'title' => 'New Book',
            'author' => 'Author',
            'category' => 'Science',
            'quantity' => 10,
            'description' => 'Description here',
        ]);

        $response->assertRedirect(route('admin.books'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('books', [
            'book_id' => 'BK-9999',
            'title' => 'New Book',
            'available' => 10,
        ]);
    }

    public function test_store_book_validates_required_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/admin/books/store', []);

        $response->assertSessionHasErrors([
            'book_id', 'title', 'author', 'category', 'quantity', 'description',
        ]);
    }

    public function test_store_book_requires_unique_book_id(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Book::factory()->create(['book_id' => 'BK-DUPE']);

        $response = $this->actingAs($admin)->post('/admin/books/store', [
            'book_id' => 'BK-DUPE',
            'title' => 'Duplicate',
            'author' => 'Author',
            'category' => 'Fiction',
            'quantity' => 1,
            'description' => 'Desc',
        ]);

        $response->assertSessionHasErrors(['book_id']);
    }

    public function test_admin_can_view_edit_book_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create();

        $response = $this->actingAs($admin)->get("/admin/books/edit/{$book->id}");

        $response->assertOk();
        $response->assertViewIs('admin.edit-book');
        $response->assertViewHas('book');
    }

    public function test_admin_can_update_book(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create([
            'quantity' => 10,
            'available' => 10,
        ]);

        $response = $this->actingAs($admin)->put("/admin/books/update/{$book->id}", [
            'book_id' => $book->book_id,
            'title' => 'Updated Title',
            'author' => 'Updated Author',
            'category' => 'Updated Category',
            'quantity' => 15,
            'description' => 'Updated description',
        ]);

        $response->assertRedirect(route('admin.books'));
        $response->assertSessionHas('success');

        $book->refresh();
        $this->assertSame('Updated Title', $book->title);
        $this->assertSame(15, $book->quantity);
        $this->assertSame(15, $book->available);
    }

    public function test_admin_cannot_update_quantity_below_active_borrows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create(['quantity' => 5, 'available' => 2]);

        Borrow::factory()->count(3)->approved()->create([
            'book_id' => $book->id,
        ]);

        $response = $this->actingAs($admin)->put("/admin/books/update/{$book->id}", [
            'book_id' => $book->book_id,
            'title' => $book->title,
            'author' => $book->author,
            'category' => $book->category,
            'quantity' => 2,
            'description' => $book->description,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Quantity cannot be less than borrowed copies.');
    }

    public function test_admin_can_delete_book_with_no_active_borrows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create();

        $response = $this->actingAs($admin)->delete("/admin/books/delete/{$book->id}");

        $response->assertRedirect(route('admin.books'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_admin_cannot_delete_book_with_active_borrows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create();

        Borrow::factory()->approved()->create(['book_id' => $book->id]);

        $response = $this->actingAs($admin)->delete("/admin/books/delete/{$book->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Cannot delete book with active borrowings.');
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }
}
