<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminMiddleware;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class AdminMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_can_pass_middleware(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin);

        $request = Request::create('/admin/dashboard', 'GET');
        $request->setUserResolver(fn () => $admin);

        $middleware = new AdminMiddleware;

        $response = $middleware->handle($request, function ($req) {
            return new Response('OK');
        });

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_non_admin_user_is_rejected(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student);

        $request = Request::create('/admin/dashboard', 'GET');
        $request->setUserResolver(fn () => $student);

        $middleware = new AdminMiddleware;

        $this->expectException(HttpException::class);

        $middleware->handle($request, function ($req) {
            return new Response('OK');
        });
    }
}
