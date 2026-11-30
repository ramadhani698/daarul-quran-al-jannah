<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function regularUser(): User
    {
        return User::factory()->create(['is_admin' => false]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_regular_user_gets_403(): void
    {
        $this->actingAs($this->regularUser())
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_admin_user_can_access_dashboard(): void
    {
        $this->actingAs($this->adminUser())
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_regular_user_cannot_access_admin_routes(): void
    {
        $this->actingAs($this->regularUser())
            ->get('/admin/berita')
            ->assertForbidden();
    }
}
