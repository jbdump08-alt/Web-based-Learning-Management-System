<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_and_is_redirected_to_login(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Student User',
            'email' => 'student@example.com',
            'role' => 'student',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success', 'Registration successful. Please log in.');
        $response->assertSessionHas('registered_email', 'student@example.com');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'student@example.com',
            'role' => 'student',
        ]);
    }

    public function test_instructor_can_register(): void
    {
        $this->post(route('register'), [
            'name' => 'Instructor User',
            'email' => 'instructor@example.com',
            'role' => 'instructor',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'instructor@example.com',
            'role' => 'instructor',
        ]);
    }

    public function test_school_admin_can_register(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'School Administrator',
            'email' => 'school-admin@example.com',
            'role' => 'admin',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success', 'Registration successful. Please log in.');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'school-admin@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_users_with_each_role_can_log_in(): void
    {
        foreach (['student', 'instructor', 'admin'] as $role) {
            User::factory()->create([
                'email' => $role . '@example.com',
                'role' => $role,
                'password' => Hash::make('Password1!'),
            ]);

            $this->post(route('login'), [
                'email' => $role . '@example.com',
                'password' => 'Password1!',
            ])->assertRedirect(route('dashboard'));

            $this->assertAuthenticated();
            $this->post(route('logout'));
        }
    }
}