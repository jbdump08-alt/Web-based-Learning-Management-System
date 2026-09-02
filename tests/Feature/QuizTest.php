<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_create_a_quiz(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.quizzes.store'), [
            'title' => 'Safety and Equipment Quiz',
            'module' => 'm1',
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'mcq',
            'question_text' => 'Which item is essential for safe bar service?',
        ]);

        $response->assertRedirect(route('dashboard.instructor'));
        $this->assertDatabaseHas('quizzes', [
            'user_id' => $instructor->id,
            'title' => 'Safety and Equipment Quiz',
            'module' => 'm1',
        ]);
    }

    public function test_quiz_creation_requires_valid_fields(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.quizzes.store'), [
            'title' => 'Incomplete Quiz',
            'module' => 'invalid-module',
            'duration_minutes' => 0,
            'passing_score' => 101,
            'question_type' => 'invalid',
        ]);

        $response->assertSessionHasErrors([
            'module',
            'duration_minutes',
            'passing_score',
            'question_type',
            'question_text',
        ]);
        $this->assertDatabaseCount('quizzes', 0);
    }
}
