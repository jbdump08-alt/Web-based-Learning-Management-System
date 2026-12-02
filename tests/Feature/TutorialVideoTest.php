<?php

namespace Tests\Feature;

use App\Models\TutorialVideo;
use App\Models\LearningModule;
use App\Models\Quiz;
use App\Models\StudentTopicProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorialVideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_dashboard_metrics_only_count_relevant_owned_content(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        User::factory()->create(['role' => 'student', 'is_approved' => true, 'is_active' => true]);
        User::factory()->create(['role' => 'student', 'is_approved' => true, 'is_active' => false]);
        User::factory()->create(['role' => 'student', 'is_approved' => false, 'is_active' => true]);

        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Owned Module',
            'type' => 'beginner',
            'description' => 'Owned course.',
            'content_type' => 'text',
        ]);
        $module->topics()->create([
            'title' => 'Owned Video Lesson',
            'type' => 'video',
            'content' => 'https://youtu.be/abc123def45',
        ]);
        LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Uploaded Video Module',
            'type' => 'beginner',
            'description' => 'Uploaded video.',
            'content_type' => 'video',
            'file_path' => 'modules/uploaded-video.mp4',
        ]);
        $otherModule = LearningModule::create([
            'user_id' => $otherInstructor->id,
            'name' => 'Other Module',
            'type' => 'beginner',
            'description' => 'Other course.',
            'content_type' => 'text',
        ]);
        $otherModule->topics()->create([
            'title' => 'Other Video Lesson',
            'type' => 'video',
            'content' => 'https://youtu.be/abc123def45',
        ]);

        TutorialVideo::create([
            'user_id' => $instructor->id,
            'title' => 'Owned Tutorial',
            'duration_minutes' => 10,
            'description' => 'Owned tutorial.',
            'youtube_url' => 'https://youtu.be/abc123def45',
        ]);
        TutorialVideo::create([
            'user_id' => $otherInstructor->id,
            'title' => 'Other Tutorial',
            'duration_minutes' => 10,
            'description' => 'Other tutorial.',
            'youtube_url' => 'https://youtu.be/abc123def45',
        ]);

        foreach ([$instructor, $otherInstructor] as $owner) {
            Quiz::create([
                'user_id' => $owner->id,
                'title' => 'Owned Quiz',
                'module' => 'module',
                'duration_minutes' => 15,
                'passing_score' => 70,
                'question_type' => 'mcq',
                'question_text' => 'Question',
            ]);
        }

        $this->actingAs($instructor);

        foreach ([route('dashboard'), route('dashboard.instructor')] as $dashboardUrl) {
            $response = $this->get($dashboardUrl)->assertOk();

            $this->assertSame(1, $response->viewData('studentCount'));
            $this->assertCount(2, $response->viewData('learningModules'));
            $this->assertSame(3, $response->viewData('videoCount'));
            $this->assertCount(1, $response->viewData('quizzes'));
        }
    }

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

    public function test_instructor_can_manage_only_their_own_module_video_lessons(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Video Module',
            'type' => 'beginner',
            'description' => 'Video lesson test.',
            'content_type' => 'text',
        ]);
        $otherModule = LearningModule::create([
            'user_id' => $otherInstructor->id,
            'name' => 'Other Module',
            'type' => 'beginner',
            'description' => 'Other video lesson test.',
            'content_type' => 'text',
        ]);
        $video = $module->topics()->create(['title' => 'Original Video', 'type' => 'video', 'content' => 'https://youtu.be/abc123def45']);
        $otherVideo = $otherModule->topics()->create(['title' => 'Other Instructor Video', 'type' => 'video', 'content' => 'https://youtu.be/abc123def45']);
        $lesson = $module->topics()->create(['title' => 'Regular Lesson', 'type' => 'lesson']);
        StudentTopicProgress::create([
            'student_id' => $student->id,
            'learning_module_id' => $module->id,
            'learning_module_topic_id' => $video->id,
            'opened_at' => now(),
        ]);

        foreach (['dashboard.instructor', 'dashboard'] as $dashboard) {
            $this->actingAs($instructor)->get(route($dashboard))
                ->assertOk()
                ->assertSee('Manage video lessons')
                ->assertSee('data-manage-video-lesson="'.$video->id.'"', false)
                ->assertSee(route('dashboard.instructor.module-topics.update', $video))
                ->assertDontSee('Other Instructor Video');
        }

        $this->actingAs($otherInstructor)
            ->patch(route('dashboard.instructor.module-topics.update', $video), ['title' => 'Unauthorized', 'return_to' => 'videos'])
            ->assertForbidden();
        $this->delete(route('dashboard.instructor.module-topics.destroy', $video), ['return_to' => 'videos'])
            ->assertForbidden();
        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.module-topics.update', $lesson), ['title' => 'Not a video', 'return_to' => 'videos'])
            ->assertNotFound();
        $this->delete(route('dashboard.instructor.module-topics.destroy', $lesson), ['return_to' => 'videos'])
            ->assertNotFound();
        $this->patch(route('dashboard.instructor.module-topics.update', $video), ['title' => '', 'return_to' => 'videos'])
            ->assertRedirect(route('dashboard.instructor').'#videos')
            ->assertSessionHasErrors('title');
        $this->patch(route('dashboard.instructor.module-topics.update', $video), ['title' => 'Renamed Video', 'return_to' => 'videos'])
            ->assertRedirect(route('dashboard.instructor').'#videos');
        $this->assertDatabaseHas('learning_module_topics', ['id' => $video->id, 'title' => 'Renamed Video', 'content' => 'https://youtu.be/abc123def45']);
        $this->actingAs($student)->get(route('dashboard.student'))->assertSee('Renamed Video');

        $this->actingAs($instructor)
            ->delete(route('dashboard.instructor.module-topics.destroy', $video), ['return_to' => 'videos'])
            ->assertRedirect(route('dashboard.instructor').'#videos');
        $this->assertDatabaseMissing('learning_module_topics', ['id' => $video->id]);
        $this->assertDatabaseMissing('student_topic_progress', ['learning_module_topic_id' => $video->id]);
        $this->assertDatabaseHas('learning_module_topics', ['id' => $otherVideo->id]);
        $this->assertDatabaseHas('learning_module_topics', ['id' => $lesson->id]);
    }

    public function test_instructor_can_rename_only_their_own_standalone_tutorials(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $video = TutorialVideo::create([
            'user_id' => $instructor->id,
            'title' => 'Old Tutorial',
            'duration_minutes' => 10,
            'description' => 'Tutorial description.',
            'youtube_url' => 'https://youtu.be/abc123def45',
        ]);
        $otherVideo = TutorialVideo::create([
            'user_id' => $otherInstructor->id,
            'title' => 'Private Tutorial',
            'duration_minutes' => 10,
            'description' => 'Another tutorial.',
            'youtube_url' => 'https://youtu.be/abc123def45',
        ]);

        foreach (['dashboard.instructor', 'dashboard'] as $dashboard) {
            $this->actingAs($instructor)->get(route($dashboard))
                ->assertOk()
                ->assertSee(route('dashboard.instructor.tutorial-videos.update', $video))
                ->assertDontSee('Private Tutorial');
        }
        $this->actingAs($otherInstructor)
            ->patch(route('dashboard.instructor.tutorial-videos.update', $video), ['title' => 'Unauthorized'])
            ->assertForbidden();
        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.tutorial-videos.update', $video), ['title' => str_repeat('a', 256)])
            ->assertRedirect(route('dashboard.instructor').'#videos')
            ->assertSessionHasErrors('title');
        $this->patch(route('dashboard.instructor.tutorial-videos.update', $video), ['title' => 'Renamed Tutorial'])
            ->assertRedirect(route('dashboard.instructor').'#videos');
        $this->assertDatabaseHas('tutorial_videos', ['id' => $video->id, 'title' => 'Renamed Tutorial', 'youtube_url' => 'https://youtu.be/abc123def45']);
        $this->assertDatabaseHas('tutorial_videos', ['id' => $otherVideo->id, 'title' => 'Private Tutorial']);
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
