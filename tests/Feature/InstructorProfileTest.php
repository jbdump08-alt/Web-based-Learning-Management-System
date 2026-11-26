<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InstructorProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_update_name_and_email_from_profile(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Instructor Profile')
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('Save profile');

        $this->put(route('instructor.profile.update'), [
            'name' => 'Updated Instructor',
            'email' => 'updated-instructor@example.com',
        ])
            ->assertRedirect(route('dashboard.instructor') . '#profile')
            ->assertSessionHas('success', 'Profile updated successfully.');

        $this->assertDatabaseHas('users', [
            'id' => $instructor->id,
            'name' => 'Updated Instructor',
            'email' => 'updated-instructor@example.com',
        ]);
    }

    public function test_instructor_profile_update_rejects_an_email_already_in_use(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $anotherUser = User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($instructor)
            ->from(route('dashboard.instructor') . '#profile')
            ->put(route('instructor.profile.update'), [
                'name' => $instructor->name,
                'email' => $anotherUser->email,
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $instructor->id,
            'email' => $instructor->email,
        ]);
    }

    public function test_students_cannot_update_the_instructor_profile(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->put(route('instructor.profile.update'), [
                'name' => 'Changed Name',
                'email' => 'changed@example.com',
            ])
            ->assertForbidden();
    }

    public function test_instructor_can_change_password_from_profile(): void
    {
        $instructor = User::factory()->create([
            'role' => 'instructor',
            'password' => Hash::make('OldPassword1!'),
        ]);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Change password')
            ->assertSee(route('instructor.profile.password.update'));

        $this->put(route('instructor.profile.password.update'), [
            'current_password' => 'OldPassword1!',
            'new_password' => 'NewPassword2!',
            'new_password_confirmation' => 'NewPassword2!',
        ])
            ->assertRedirect(route('dashboard.instructor') . '#profile')
            ->assertSessionHas('success', 'Password updated successfully.');

        $this->assertTrue(Hash::check('NewPassword2!', $instructor->fresh()->password));
    }

    public function test_instructor_password_cannot_be_changed_without_the_current_password(): void
    {
        $instructor = User::factory()->create([
            'role' => 'instructor',
            'password' => Hash::make('OldPassword1!'),
        ]);

        $this->actingAs($instructor)
            ->from(route('dashboard.instructor') . '#profile')
            ->put(route('instructor.profile.password.update'), [
                'current_password' => 'WrongPassword1!',
                'new_password' => 'NewPassword2!',
                'new_password_confirmation' => 'NewPassword2!',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('OldPassword1!', $instructor->fresh()->password));
    }
}
