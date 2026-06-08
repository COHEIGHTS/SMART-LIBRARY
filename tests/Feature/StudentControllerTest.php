<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_students_page_displays_students(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        User::factory()->count(3)->create(['role' => 'student']);

        $response = $this->actingAs($admin)->get('/admin/students');

        $response->assertOk();
        $response->assertViewIs('admin.students');
        $response->assertViewHas('students');
    }

    public function test_admin_students_page_only_shows_students(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        User::factory()->count(2)->create(['role' => 'student']);
        User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/students');

        $response->assertOk();
        $students = $response->viewData('students');

        foreach ($students as $student) {
            $this->assertSame('student', $student->role);
        }
    }

    public function test_unauthenticated_user_cannot_access_students_page(): void
    {
        $response = $this->get('/admin/students');

        $response->assertRedirect('/login');
    }
}
