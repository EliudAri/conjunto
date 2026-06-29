<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForcePasswordChangeMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_password_reset_required_can_access_dashboard(): void
    {
        $user = User::factory()->create(['password_reset_required' => false]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }

    public function test_user_with_password_reset_required_is_redirected_to_change_form(): void
    {
        $user = User::factory()->create(['password_reset_required' => true]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('password.change'));
    }

    public function test_user_with_password_reset_required_can_access_password_change_route(): void
    {
        $user = User::factory()->create(['password_reset_required' => true]);

        $response = $this->actingAs($user)->get('/password/change');

        $response->assertStatus(200);
    }

    public function test_user_with_password_reset_required_can_post_to_password_change(): void
    {
        $user = User::factory()->create(['password_reset_required' => true]);

        $response = $this->actingAs($user)->post('/password/change', [
            'current_password' => 'password',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ]);

        $response->assertRedirect(route('dashboard'));
    }

    public function test_user_with_password_reset_required_can_access_logout(): void
    {
        $user = User::factory()->create(['password_reset_required' => true]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
    }

    public function test_unauthenticated_user_is_not_affected_by_middleware(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }
}
