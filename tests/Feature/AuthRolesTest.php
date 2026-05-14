<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_registering_with_a_role_persists_that_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Research User',
            'email' => 'research@example.com',
            'role' => 'researcher',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => 'research@example.com',
            'role' => 'researcher',
        ]);
    }

    public function test_role_middleware_allows_admin_and_blocks_farmer(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $farmer = User::factory()->create([
            'role' => 'farmer',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk();

        $this->actingAs($farmer)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_sanctum_token_endpoint_issues_token_and_me_endpoint_returns_user(): void
    {
        $user = User::factory()->create([
            'role' => 'researcher',
            'password' => Hash::make('secret-password'),
            'email_verified_at' => now(),
        ]);

        $tokenResponse = $this->postJson('/api/auth/token', [
            'email' => $user->email,
            'password' => 'secret-password',
            'device_name' => 'testing-device',
        ]);

        $tokenResponse
            ->assertOk()
            ->assertJsonPath('user.email', $user->email)
            ->assertJsonPath('user.role', 'researcher');

        $token = $tokenResponse->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('email', $user->email)
            ->assertJsonPath('role', 'researcher');
    }
}
