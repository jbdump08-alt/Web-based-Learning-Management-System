<?php

namespace Tests\Feature;

use App\Models\InstructorBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_update_name_and_email_and_view_read_only_batch_membership(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $batch = InstructorBatch::create([
            'instructor_id' => $instructor->id,
            'name' => 'Culinary Batch A',
        ]);
        $batch->students()->attach($student);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Assigned batch')
            ->assertSee('Culinary Batch A')
            ->assertSee($instructor->name)
            ->assertSee('Your instructor manages batch assignments.')
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertDontSee('name="instructor_batch_id"', false);

        $this->put(route('student.profile.update'), [
            'name' => 'Updated Student Name',
            'email' => 'updated-student@example.com',
            'instructor_batch_id' => '999',
        ])
            ->assertRedirect(route('dashboard.student') . '#profile')
            ->assertSessionHas('success', 'Profile updated successfully.');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Updated Student Name',
            'email' => 'updated-student@example.com',
        ]);
        $this->assertDatabaseHas('instructor_batch_students', [
            'instructor_batch_id' => $batch->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_student_profile_update_rejects_an_email_already_in_use(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $anotherUser = User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($student)
            ->from(route('dashboard.student'))
            ->put(route('student.profile.update'), [
                'name' => $student->name,
                'email' => $anotherUser->email,
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'email' => $student->email,
        ]);
    }

    public function test_non_students_cannot_update_the_student_profile(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $this->actingAs($instructor)
            ->put(route('student.profile.update'), [
                'name' => 'Changed Name',
                'email' => 'changed@example.com',
            ])
            ->assertForbidden();
    }

    public function test_student_can_change_password_from_profile(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'password' => Hash::make('OldPassword1!'),
        ]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Change password')
            ->assertSee(route('student.profile.password.update'));

        $this->put(route('student.profile.password.update'), [
            'current_password' => 'OldPassword1!',
            'new_password' => 'NewPassword2!',
            'new_password_confirmation' => 'NewPassword2!',
        ])
            ->assertRedirect(route('dashboard.student') . '#profile')
            ->assertSessionHas('success', 'Password updated successfully.');

        $this->assertTrue(Hash::check('NewPassword2!', $student->fresh()->password));
    }

    public function test_student_password_change_requires_the_current_password_and_a_valid_confirmation(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'password' => Hash::make('OldPassword1!'),
        ]);

        $this->actingAs($student)
            ->from(route('dashboard.student') . '#profile')
            ->put(route('student.profile.password.update'), [
                'current_password' => 'WrongPassword1!',
                'new_password' => 'NewPassword2!',
                'new_password_confirmation' => 'DoesNotMatch2!',
            ])
            ->assertSessionHasErrors(['current_password', 'new_password']);

        $this->assertTrue(Hash::check('OldPassword1!', $student->fresh()->password));
    }
}
