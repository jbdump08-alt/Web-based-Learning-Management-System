<?php

namespace Tests\Feature;

use App\Models\TutorialVideo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorialVideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_save_a_youtube_tutorial(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.tutorial-videos.store'), [
            'title' => 'Introduction to HTML',
            'duration_minutes' => 45,
            'description' => 'Learn the basics of HTML.',
            'youtube_url' => 'https://www.youtube.com/watch?v=abc123',
        ]);

        $response->assertRedirect(route('dashboard.instructor'));
        $this->assertDatabaseHas('tutorial_videos', [
            'user_id' => $instructor->id,
            'title' => 'Introduction to HTML',
            'youtube_url' => 'https://www.youtube.com/watch?v=abc123',
        ]);
    }

    public function test_instructor_tutorial_requires_a_youtube_link(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.tutorial-videos.store'), [
            'title' => 'Invalid video',
            'duration_minutes' => 10,
            'description' => 'This should not be saved.',
            'youtube_url' => 'https://vimeo.com/123456',
        ]);

        $response->assertSessionHasErrors('youtube_url');
        $this->assertDatabaseCount('tutorial_videos', 0);
    }

    public function test_saved_tutorials_are_visible_to_students(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);

        TutorialVideo::create([
            'user_id' => $instructor->id,
            'title' => 'Classic Cocktail Mixing',
            'duration_minutes' => 18,
            'description' => 'Learn classic mixing techniques.',
            'youtube_url' => 'https://youtu.be/abc123',
        ]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Classic Cocktail Mixing')
            ->assertSee('https://www.youtube.com/embed/abc123', false);
    }
}
