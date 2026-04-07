<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_first_user_is_assigned_super_admin_role(): void
    {
        $this->post('/register', [
            'name' => 'First Admin',
            'email' => 'admin@socialtracker.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'admin@socialtracker.com')->first();
        $this->assertTrue($user->hasRole('super-admin'));
    }

    public function test_subsequent_users_are_assigned_agency_admin_role(): void
    {
        // First user
        User::factory()->create();

        // Second user
        $this->post('/register', [
            'name' => 'Second User',
            'email' => 'agency@socialtracker.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'agency@socialtracker.com')->first();
        $this->assertTrue($user->hasRole('agency-admin'));
        $this->assertFalse($user->hasRole('super-admin'));
    }
}
