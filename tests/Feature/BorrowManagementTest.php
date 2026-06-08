<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowManagementTest extends TestCase
{
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | ADMIN BORROWINGS INDEX
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_view_borrowings_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/borrowings');

        $response->assertOk();
        $response->assertViewIs('admin.borrowings');
        $response->assertViewHas('borrowings');
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE BORROW
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_approve_pending_borrow(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create(['quantity' => 5, 'available' => 5]);
        $borrow = Borrow::factory()->create([
            'book_id' => $book->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->put("/admin/borrowings/approve/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Borrow request approved.');
        $this->assertSame('approved', $borrow->fresh()->status);
        $this->assertSame(4, $book->fresh()->available);
    }

    public function test_admin_cannot_approve_already_processed_borrow(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $borrow = Borrow::factory()->approved()->create();

        $response = $this->actingAs($admin)->put("/admin/borrowings/approve/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Request already processed.');
    }

    public function test_admin_cannot_approve_borrow_when_no_copies_available(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->unavailable()->create();
        $borrow = Borrow::factory()->create([
            'book_id' => $book->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->put("/admin/borrowings/approve/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'No available copies.');
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT BORROW
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_reject_pending_borrow(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $borrow = Borrow::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($admin)->put("/admin/borrowings/reject/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Borrow request rejected.');
        $this->assertSame('rejected', $borrow->fresh()->status);
    }

    public function test_admin_cannot_reject_already_processed_borrow(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $borrow = Borrow::factory()->approved()->create();

        $response = $this->actingAs($admin)->put("/admin/borrowings/reject/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Request already processed.');
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE RETURN
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_approve_return(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $book = Book::factory()->create(['quantity' => 5, 'available' => 4]);
        $borrow = Borrow::factory()->returnPending()->create([
            'book_id' => $book->id,
            'borrow_date' => now()->subDays(3),
        ]);

        $response = $this->actingAs($admin)->put("/admin/borrowings/return/approve/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Book return approved successfully.');
        $this->assertSame('returned', $borrow->fresh()->status);
        $this->assertNotNull($borrow->fresh()->return_date);
        $this->assertSame(5, $book->fresh()->available);
    }

    public function test_admin_cannot_approve_return_for_non_return_pending(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $borrow = Borrow::factory()->approved()->create();

        $response = $this->actingAs($admin)->put("/admin/borrowings/return/approve/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Invalid return request.');
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT RETURN
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_reject_return(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $borrow = Borrow::factory()->returnPending()->create();

        $response = $this->actingAs($admin)->put("/admin/borrowings/return/reject/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Return request rejected.');
        $this->assertSame('approved', $borrow->fresh()->status);
    }

    public function test_admin_cannot_reject_return_for_non_return_pending(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $borrow = Borrow::factory()->approved()->create();

        $response = $this->actingAs($admin)->put("/admin/borrowings/return/reject/{$borrow->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Invalid return request.');
    }
}
