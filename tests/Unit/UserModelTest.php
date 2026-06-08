<?php

namespace Tests\Unit;

use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_many_borrows(): void
    {
        $user = User::factory()->create();

        Borrow::factory()->count(2)->create([
            'user_id' => $user->id,
        ]);

        $this->assertCount(2, $user->borrows);
        $this->assertInstanceOf(Borrow::class, $user->borrows->first());
    }

    public function test_user_has_fillable_role_attribute(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->assertSame('admin', $user->role);
    }

    public function test_user_default_role_is_student(): void
    {
        $user = User::factory()->create();

        $this->assertSame('student', $user->fresh()->role);
    }

    public function test_user_password_is_hidden(): void
    {
        $user = User::factory()->create();

        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }

    public function test_user_password_is_hashed(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $this->assertNotSame('secret123', $user->password);
    }
}
