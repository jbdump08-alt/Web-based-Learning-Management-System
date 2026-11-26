<?php

namespace Tests\Feature;

use App\Models\TutorialVideo;
use App\Models\LearningModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorialVideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_can_add_a_youtube_video_lesson_to_an_owned_module(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Barista Basics',
            'type' => 'beginner',
            'description' => 'Introduction to coffee.',
            'file_path' => 'modules/barista-basics.pdf',
            'original_filename' => 'barista-basics.pdf',
        ]);

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.tutorial-videos.store'), [
            'learning_module_id' => $module->id,
            'title' => 'Introduction to HTML',
            'youtube_url' => 'https://www.youtube.com/watch?v=abc123def45',
        ]);

        $response->assertRedirect(route('dashboard.instructor') . '#videos');
        $this->assertDatabaseHas('learning_module_topics', [
            'learning_module_id' => $module->id,
            'title' => 'Introduction to HTML',
            'type' => 'video',
            'content' => 'https://www.youtube.com/watch?v=abc123def45',
        ]);
        $this->assertDatabaseCount('tutorial_videos', 0);
    }

    public function test_instructor_tutorial_requires_a_youtube_link(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Barista Basics',
            'type' => 'beginner',
            'description' => 'Introduction to coffee.',
            'file_path' => 'modules/barista-basics.pdf',
            'original_filename' => 'barista-basics.pdf',
        ]);

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.tutorial-videos.store'), [
            'learning_module_id' => $module->id,
            'title' => 'Invalid video',
            'youtube_url' => 'https://vimeo.com/123456',
        ]);

        $response->assertSessionHasErrors('youtube_url');
        $this->assertDatabaseCount('learning_module_topics', 0);
        $this->assertDatabaseCount('tutorial_videos', 0);
    }

    public function test_video_lesson_cannot_be_added_to_another_instructors_module(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $module = LearningModule::create([
            'user_id' => $otherInstructor->id,
            'name' => 'Other instructor module',
            'type' => 'beginner',
            'description' => 'Private course.',
            'file_path' => 'modules/private.pdf',
            'original_filename' => 'private.pdf',
        ]);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.tutorial-videos.store'), [
                'learning_module_id' => $module->id,
                'title' => 'Unauthorized video',
                'youtube_url' => 'https://youtu.be/abc123def45',
            ])
            ->assertSessionHasErrors('learning_module_id');

        $this->assertDatabaseCount('learning_module_topics', 0);
    }

    public function test_saved_tutorials_are_visible_to_students(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Bartending Basics',
            'type' => 'beginner',
            'description' => 'Introduction to bartending.',
            'file_path' => 'modules/bartending-basics.pdf',
            'original_filename' => 'bartending-basics.pdf',
            'is_locked' => false,
        ]);

        TutorialVideo::create([
            'user_id' => $instructor->id,
            'title' => 'Classic Cocktail Mixing',
            'duration_minutes' => 18,
            'description' => 'Learn classic mixing techniques.',
            'youtube_url' => 'https://youtu.be/abc123',
        ]);

        $response = $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Classic Cocktail Mixing')
            ->assertSee('https://www.youtube.com/embed/abc123', false)
            ->assertSee('data-course-tab="videos"', false)
            ->assertSee('data-course-tab-panel="videos"', false);

        $html = $response->getContent();
        self::assertSame(1, preg_match('/<aside class="sidebar"[^>]*>.*?<\/aside>/s', $html, $sidebar));
        self::assertStringNotContainsString('Video Tutorials', $sidebar[0]);
        self::assertStringNotContainsString('data-student-panel="tutorials"', $sidebar[0]);
    }

    public function test_module_video_lessons_are_embedded_in_their_course_reader(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Barista Basics',
            'type' => 'beginner',
            'description' => 'Introduction to coffee.',
            'file_path' => 'modules/barista-basics.pdf',
            'original_filename' => 'barista-basics.pdf',
            'is_locked' => false,
        ]);
        $module->topics()->create([
            'title' => 'Milk Steaming',
            'type' => 'video',
            'content' => 'https://youtu.be/abc123def45',
        ]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Milk Steaming')
            ->assertSee('https://www.youtube.com/embed/abc123def45', false)
            ->assertSee('data-course-lesson-reader', false);
    }
}
