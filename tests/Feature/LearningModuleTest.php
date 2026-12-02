<?php

namespace Tests\Feature;

use App\Models\LearningModule;
use App\Models\InstructorCourseEditorSection;
use App\Models\Quiz;
use App\Models\TutorialVideo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_dashboard_renders_the_navbar_sidebar_toggle_icon(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $this->actingAs($instructor);

        foreach ([route('dashboard'), route('dashboard.instructor')] as $dashboardUrl) {
            $this->get($dashboardUrl)
                ->assertOk()
                ->assertSee('class="sidebar-toggle navbar-sidebar-toggle"', false)
                ->assertSee('aria-controls="instructor-sidebar"', false)
                ->assertSee('fas fa-bars', false)
                ->assertDontSee('value="INTRODUCTION"', false)
                ->assertSee('>1. Prepare espresso</option>', false)
                ->assertSee('>2. Texture milk</option>', false)
                ->assertSee('>1. Clean bar area</option>', false)
                ->assertDontSee('value="beginner"', false)
                ->assertDontSee('>Intermediate</option>', false);
        }
    }

    public function test_instructor_my_courses_only_shows_owned_courses_without_edit_controls(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $anotherInstructor = User::factory()->create(['role' => 'instructor']);
        $qualification = $this->createQualification($instructor);
        $otherQualification = $this->createQualification($anotherInstructor);
        $ownModule = LearningModule::create([
            'user_id' => $instructor->id,
            'instructor_course_editor_section_id' => $qualification->id,
            'name' => 'My Bar Course',
            'type' => 'BASIC COMPETENCIES',
            'description' => 'Instructor-owned course.',
            'file_path' => 'modules/my-bar-course.pdf',
            'original_filename' => 'my-bar-course.pdf',
        ]);
        $ownTopic = $ownModule->topics()->create([
            'title' => 'Measure ingredients',
            'type' => 'lesson',
            'content_type' => 'text',
            'content' => 'Use a jigger to measure accurately.',
        ]);
        $otherModule = LearningModule::create([
            'user_id' => $anotherInstructor->id,
            'instructor_course_editor_section_id' => $otherQualification->id,
            'name' => 'Other Instructor Course',
            'type' => 'CORE COMPETENCIES',
            'description' => 'Private course.',
            'file_path' => 'modules/private-course.pdf',
            'original_filename' => 'private-course.pdf',
        ]);
        $this->assertSame('1. Prepare espresso', $ownModule->type_label);
        $this->assertSame('4. Perform basic maintenance of machine and equipment', $otherModule->type_label);

        $response = $this->actingAs($instructor)->get(route('dashboard.instructor'));
        $response
            ->assertOk()
            ->assertSee('data-instructor-open-qualification="' . $qualification->id . '"', false)
            ->assertSee('data-instructor-open-module-page="custom-' . $qualification->id . '-competency-prepare-espresso"', false)
            ->assertSee('data-instructor-module-page="custom-' . $qualification->id . '-competency-prepare-espresso"', false)
            ->assertSee('data-instructor-back-module-list', false)
            ->assertSee('fas fa-arrow-left', false)
            ->assertDontSee('module-page-cover', false)
            ->assertDontSee('data-instructor-module-cover', false)
            ->assertDontSee('module-page-head', false)
            ->assertDontSee('module-continue', false)
            ->assertSee('My Bar Course')
            ->assertSee('data-instructor-open-course="' . $ownModule->id . '"', false)
            ->assertSee('data-instructor-course-detail="' . $ownModule->id . '"', false)
            ->assertSee('data-instructor-back-catalog', false)
            ->assertSee('data-instructor-open-topic="' . $ownTopic->id . '"', false)
            ->assertSee('data-upload-lesson-pdf="' . route('dashboard.instructor.module-topics.pdf.store', $ownTopic) . '"', false)
            ->assertSee('data-course-topic-form', false)
            ->assertSee('value="video"', false)
            ->assertSee('value="quiz"', false)
            ->assertDontSee('data-instructor-open-course="' . $otherModule->id . '"', false)
            ->assertDontSee('href="#my-courses" data-instructor-panel="my-courses"', false)
            ->assertSee('href="#course-editor" data-instructor-panel="course-editor"', false)
            ->assertSee('id="course-editor"', false)
            ->assertDontSee('id="course-reader"', false)
            ->assertDontSee('id="readerEditToggle"', false)
            ->assertDontSee('id="readerSaveAll"', false)
            ->assertDontSee('data-instructor-panel="uploaded-modules"', false)
            ->assertDontSee('id="uploaded-modules"', false)
            ->assertDontSee('Your Uploaded Learning Modules')
            ->assertDontSee('<h3 class="section-heading instructor-panel-heading" data-instructor-section="course-reader"', false);
    }

    public function test_instructor_can_save_lesson_text_for_students_below_the_lesson_stage(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Workplace Communication',
            'type' => 'beginner',
            'description' => 'Course description.',
            'content_type' => 'text',
            'is_locked' => false,
        ]);
        $topic = $module->topics()->create([
            'title' => 'Prepare a briefing',
            'type' => 'lesson',
            'content_type' => 'pdf',
        ]);
        $lessonText = 'Explain the key communication steps before beginning the activity.';

        $this->actingAs($instructor)
            ->patchJson(route('dashboard.instructor.module-topics.update', $topic), [
                'lesson_text' => $lessonText,
            ])
            ->assertOk()
            ->assertJsonPath('topic.lesson_text', $lessonText);

        $this->assertDatabaseHas('learning_module_topics', [
            'id' => $topic->id,
            'lesson_text' => $lessonText,
        ]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('class="course-lesson-description"', false)
            ->assertSee($lessonText);
    }

    public function test_instructor_can_upload_a_separate_pdf_for_a_lesson_and_students_can_view_it(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Workplace Communication',
            'type' => 'beginner',
            'description' => 'Course description.',
            'content_type' => 'text',
            'is_locked' => false,
        ]);
        $topic = $module->topics()->create([
            'title' => 'Prepare a briefing',
            'type' => 'lesson',
        ]);
        $pdf = UploadedFile::fake()->create('briefing-guide.pdf', 120, 'application/pdf');

        $response = $this->actingAs($instructor)
            ->withServerVariables([
                'HTTP_HOST' => '127.0.0.1:8000',
                'SERVER_NAME' => '127.0.0.1',
                'SERVER_PORT' => 8000,
                'HTTPS' => 'off',
            ])
            ->post(route('dashboard.instructor.module-topics.pdf.store', $topic), [
                'lesson_pdf' => $pdf,
            ])
            ->assertOk()
            ->assertJsonPath('filename', 'briefing-guide.pdf')
            ->assertJsonPath('success', true);

        $topic->refresh();
        $this->assertSame('/storage/' . $topic->lesson_pdf_path, $response->json('pdf_url'));
        Storage::disk('public')->assertExists($topic->lesson_pdf_path);
        $this->assertSame('briefing-guide.pdf', $topic->lesson_pdf_filename);
        $this->assertDatabaseHas('learning_module_topics', [
            'id' => $topic->id,
            'lesson_pdf_path' => $topic->lesson_pdf_path,
            'lesson_pdf_filename' => 'briefing-guide.pdf',
        ]);

        $studentDashboard = $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk();
        $studentDashboard
            ->assertSee('data-pdf-url="/storage/' . $topic->lesson_pdf_path . '"', false)
            ->assertSee('data-lesson-completed="false"', false)
            ->assertSee('data-pdf-next', false)
            ->assertSee('data-pdf-previous', false)
            ->assertSee('data-pdf-completion-notice', false)
            ->assertSee('data-finish-topic', false)
            ->assertSee('data-completion-url="' . route('dashboard.student.topics.complete', $topic, false) . '"', false)
            ->assertSee('data-pdf-download', false)
            ->assertSee('Download PDF', false);
        $this->assertMatchesRegularExpression('/<button[^>]*data-finish-topic[^>]*hidden[^>]*>/', $studentDashboard->getContent());
    }

    public function test_instructor_lesson_pdf_upload_replaces_the_previous_file_and_checks_ownership(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Course',
            'type' => 'beginner',
            'description' => 'Course description.',
            'content_type' => 'text',
        ]);
        $topic = $module->topics()->create([
            'title' => 'Lesson',
            'type' => 'lesson',
            'lesson_pdf_path' => 'lesson-pdfs/old.pdf',
            'lesson_pdf_filename' => 'old.pdf',
        ]);
        Storage::disk('public')->put('lesson-pdfs/old.pdf', 'old pdf');

        $this->actingAs($otherInstructor)
            ->post(route('dashboard.instructor.module-topics.pdf.store', $topic), [
                'lesson_pdf' => UploadedFile::fake()->create('other.pdf', 120, 'application/pdf'),
            ])
            ->assertForbidden();

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.module-topics.pdf.store', $topic), [
                'lesson_pdf' => UploadedFile::fake()->create('new.pdf', 120, 'application/pdf'),
            ])
            ->assertOk();

        $topic->refresh();
        $this->assertSame('new.pdf', $topic->lesson_pdf_filename);
        Storage::disk('public')->assertMissing('lesson-pdfs/old.pdf');
        Storage::disk('public')->assertExists($topic->lesson_pdf_path);
    }

    public function test_courses_are_listed_in_the_order_they_were_uploaded(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $courseNames = ['First uploaded course', 'Second uploaded course', 'Third uploaded course'];

        foreach ($courseNames as $name) {
            LearningModule::create([
                'user_id' => $instructor->id,
                'name' => $name,
                'type' => 'beginner',
                'description' => 'Course description.',
                'file_path' => 'modules/' . str($name)->slug() . '.pdf',
                'original_filename' => str($name)->slug() . '.pdf',
                'is_locked' => false,
            ]);
        }

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSeeInOrder($courseNames);

        $studentDashboard = $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk();
        $studentDashboard
            ->assertSeeInOrder($courseNames);
    }

    public function test_instructor_can_add_video_and_quiz_topics_to_a_course(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Bartending Basics',
            'type' => 'beginner',
            'description' => 'Introductory course.',
            'file_path' => 'modules/bartending-basics.pdf',
            'original_filename' => 'bartending-basics.pdf',
        ]);

        foreach (['video', 'quiz'] as $type) {
            $this->actingAs($instructor)
                ->postJson(route('dashboard.instructor.module-topics.store', $module), [
                    'title' => ucfirst($type) . ' topic',
                    'type' => $type,
                    'content' => $type === 'video' ? 'https://youtu.be/dQw4w9WgXcQ' : null,
                ])
                ->assertOk()
                ->assertJsonPath('topic.type', $type);
        }

        $this->assertDatabaseHas('learning_module_topics', [
            'learning_module_id' => $module->id,
            'title' => 'Video topic',
            'type' => 'video',
            'content' => 'https://youtu.be/dQw4w9WgXcQ',
        ]);
        $this->assertDatabaseHas('learning_module_topics', [
            'learning_module_id' => $module->id,
            'title' => 'Quiz topic',
            'type' => 'quiz',
        ]);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('fas fa-video', false)
            ->assertSee('fas fa-clipboard-question', false)
            ->assertSee('Quiz (opens quiz builder)', false)
            ->assertSee('id="quizCourseHandoffNotice"', false)
            ->assertSee('Creating a quiz for ', false);
    }

    public function test_video_topic_requires_a_valid_youtube_url(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Bartending Basics',
            'type' => 'beginner',
            'description' => 'Introductory course.',
            'file_path' => 'modules/bartending-basics.pdf',
            'original_filename' => 'bartending-basics.pdf',
        ]);

        $this->actingAs($instructor)
            ->postJson(route('dashboard.instructor.module-topics.store', $module), [
                'title' => 'Video topic',
                'type' => 'video',
                'content' => 'https://example.com/video',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');
    }

    public function test_student_can_open_lessons_and_quizzes_from_the_course_list(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Beverage Service',
            'type' => 'beginner',
            'content_type' => 'pdf',
            'description' => 'Course description.',
            'file_path' => 'modules/beverage-service.pdf',
            'original_filename' => 'beverage-service.pdf',
            'is_locked' => false,
        ]);
        LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Team Communication',
            'type' => 'intermediate',
            'content_type' => 'pdf',
            'description' => 'Communication course.',
            'file_path' => 'modules/team-communication.pdf',
            'original_filename' => 'team-communication.pdf',
            'is_locked' => false,
        ]);
        $topic = $module->topics()->create([
            'title' => 'Prepare the workstation',
            'type' => 'lesson',
            'content_type' => 'text',
            'content' => 'Set up the bar before service.',
        ]);
        $pdfTopic = $module->topics()->create([
            'title' => 'Module PDF lesson',
            'type' => 'lesson',
            'content_type' => 'pdf',
        ]);
        $videoTopic = $module->topics()->create([
            'title' => 'Shake technique',
            'type' => 'video',
            'content_type' => 'text',
            'content' => 'https://youtu.be/aBcDeFgHi12',
        ]);
        $video = TutorialVideo::create([
            'user_id' => $instructor->id,
            'title' => 'Shake technique',
            'duration_minutes' => 8,
            'description' => 'Demonstration of a basic shake.',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ]);
        Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'requires_lessons' => false,
            'is_published' => true,
            'title' => 'Service review quiz',
            'module' => (string) $module->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'group',
            'question_text' => 'Service review quiz',
        ]);

        $studentDashboard = $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk();
        $studentDashboard
            ->assertSee('Competency 1')
            ->assertSee('Competency 2')
            ->assertSee('Competency 3')
            ->assertSee('data-open-module="basic"', false)
            ->assertSee('data-open-module="common"', false)
            ->assertSee('data-open-module="core"', false)
            ->assertSee('data-module-page="core"', false)
            ->assertSee('class="student-competency-empty"', false)
            ->assertDontSee('Back to levels')
            ->assertDontSee('data-back-qualification', false)
            ->assertDontSee('data-back-standard-qualification', false)
            ->assertDontSee('data-module-back', false)
            ->assertDontSee('module-page-cover', false)
            ->assertDontSee('data-module-cover', false)
            ->assertDontSee('module-page-head', false)
            ->assertDontSee('module-continue', false)
            ->assertSee('Team Communication')
            ->assertDontSee('Edit Mode:')
            ->assertSee('data-open-course="' . $module->id . '"', false)
            ->assertSee('data-module-page="course-' . $module->id . '"', false)
            ->assertSee('data-open-topic-target="' . $topic->id . '"', false)
            ->assertSee('class="course-progress-track"', false)
            ->assertSee('data-course-detail="' . $module->id . '"', false)
            ->assertDontSee('class="course-detail-view"', false)
            ->assertSee('data-course-tab="lessons"', false)
            ->assertSee('data-course-tab="quizzes"', false)
            ->assertSee('.student-course-reader-view > .course-detail-tabs', false)
            ->assertSee('.student-course-reader-view > .course-detail-content', false)
            ->assertSee('<style>', false)
            ->assertSee('.student-course-reader', false)
            ->assertDontSee('data-course-tab="assignments"', false)
            ->assertSee('data-course-tab-panel="quizzes"', false)
            ->assertSee('Service review quiz')
            ->assertDontSee('Submit assignment')
            ->assertSee('data-open-topic="' . $topic->id . '"', false)
            ->assertSee('data-progress-url="/dashboard/student/topics/' . $topic->id . '/open"', false)
            ->assertSee('Prepare the workstation')
            ->assertSee('Set up the bar before service.')
            ->assertSee('Module PDF lesson')
            ->assertSee('data-course-lesson="' . $pdfTopic->id . '"', false)
            ->assertSee('data-course-lesson="' . $videoTopic->id . '"', false)
            ->assertSee('data-completion-url="/dashboard/student/topics/' . $pdfTopic->id . '/complete"', false)
            ->assertSee("credentials: 'same-origin'", false)
            ->assertSee('data-toggle-reader-fullscreen', false)
            ->assertSee('aria-controls="course-lesson-reader-' . $module->id . '"', false)
            ->assertSee('aria-label="Enter full screen"', false)
            ->assertSee('student-course-reader.is-fullscreen', false)
            ->assertSee("window.matchMedia('(max-width: 640px), (pointer: coarse) and (max-height: 500px)').matches", false)
            ->assertDontSee('setCourseReaderFullscreen(lessonReader, true)', false)
            ->assertSee('viewer.requestFullscreen()', false)
            ->assertSee("document.addEventListener('fullscreenchange', syncPdfFullscreenState)", false)
            ->assertSee('Press Esc to exit')
            ->assertSee("event.key === 'ArrowLeft'", false)
            ->assertSee("event.key === 'ArrowRight' || event.key === ' '", false)
            ->assertSee('viewedPages.size === pdf.numPages', false)
            ->assertSee('nextPage > highestViewedPage + 1', false)
            ->assertSee('viewedPages.add(requestedPage)', false)
            ->assertDontSee('data-pdf-thumbnails', false)
            ->assertDontSee('data-pdf-thumbnail', false)
            ->assertDontSee('data-pdf-goto', false)
            ->assertDontSee("event.key === 'Home'", false)
            ->assertDontSee("event.key === 'End'", false)
            ->assertDontSee("downloadButton.addEventListener('click'", false)
            ->assertSee('data-pdf-progress-fill', false)
            ->assertSee('course-lesson-stage', false)
            ->assertSee('data-pdf-url="/storage/modules/beverage-service.pdf"', false)
            ->assertSee('data-pdf-previous', false)
            ->assertSee('data-pdf-next', false)
            ->assertSee('data-pdf-fullscreen-close', false)
            ->assertSee('Rotate for a bigger view')
            ->assertSee('.student-course-reader.is-pdf-fullscreen .course-lesson-pdf-viewer', false)
            ->assertSee('@media (max-width: 640px) and (orientation: portrait)', false)
            ->assertSee('@media (max-width: 640px) and (orientation: landscape)', false)
            ->assertSee('student-course-reader-actions', false)
            ->assertSee('student-course-reader-heading', false)
            ->assertSee('Back to Standard Competencies › Competency 1')
            ->assertSee('Previous')
            ->assertSee('Mark done')
            ->assertSee('View every PDF page with the page controls before moving to the next topic.')
            ->assertSee('data-next-topic="' . $videoTopic->id . '"', false)
            ->assertSee('data-next-module-quizzes', false)
            ->assertSee('[data-next-module-quizzes][data-completion-url]', false)
            ->assertSee("completeLesson(button, null, openModuleQuizzes)", false)
            ->assertSee("function openModuleQuizzes()", false)
            ->assertDontSee("url.searchParams.set('openCourseTab'", false)
            ->assertSee('data-prev-topic="' . $topic->id . '"', false)
            ->assertSee('showLesson(button.dataset.nextTopic, false)', false)
            ->assertSee('showLesson(nextTopicId, false)', false)
            ->assertDontSee('window.location.reload()', false)
            ->assertSee('data-finish-topic', false)
            ->assertSee('data-mark-topic-complete', false)
            ->assertDontSee('course-lesson-info', false)
            ->assertDontSee('target="_blank"', false)
            ->assertSee('data-back-to-lessons', false)
            ->assertSee('data-play-video="topic-' . $videoTopic->id . '"', false)
            ->assertSee('https://img.youtube.com/vi/aBcDeFgHi12/hqdefault.jpg', false)
            ->assertSee('https://www.youtube.com/embed/aBcDeFgHi12?rel=0', false)
            ->assertSee("iframe.src = iframe.dataset.src + '&autoplay=1&playsinline=1';", false)
            ->assertSee('aria-label="Download PDF"', false)
            ->assertSee('<style>', false)
            ->assertSee('.student-course-reader.is-fullscreen .course-lesson-stage', false)
            ->assertSee('aspect-ratio: 16 / 9', false);
        $this->assertMatchesRegularExpression('/<button[^>]*data-next-topic="' . $videoTopic->id . '"[^>]*hidden[^>]*>/', $studentDashboard->getContent());
    }

    public function test_student_notifications_do_not_include_course_announcements(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Recently Added Course',
            'type' => 'beginner',
            'description' => 'Course description.',
            'file_path' => 'modules/recent.pdf',
            'original_filename' => 'recent.pdf',
            'is_locked' => false,
        ]);
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'requires_lessons' => false,
            'is_published' => true,
            'title' => 'New service quiz',
            'module' => (string) $module->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'group',
            'question_text' => 'New service quiz',
        ]);
        $quiz->questions()->create([
            'type' => 'identification',
            'prompt' => 'Name a bar tool.',
            'correct_answer' => 'Jigger',
            'sort_order' => 1,
        ]);

        foreach ([route('dashboard.student'), route('dashboard')] as $dashboardUrl) {
            $this->actingAs($student)
                ->get($dashboardUrl)
                ->assertOk()
                ->assertSee('data-notifications-user="' . $student->id . '"', false)
                ->assertSee('New modules')
                ->assertSee('data-notification-id="new-quiz-' . $quiz->id . '"', false)
                ->assertSee('href="#course-' . $module->id . '"', false)
                ->assertSee('data-notification-module="' . $module->id . '"', false)
                ->assertSee('href="#quiz-' . $quiz->id . '"', false)
                ->assertSee('data-notification-quiz="' . $quiz->id . '"', false)
                ->assertSee('id="quiz-' . $quiz->id . '"', false)
                ->assertSee('New quizzes')
                ->assertSee('Upcoming quiz deadlines')
                ->assertSee('aria-label="2 new notifications">2</span>', false)
                ->assertDontSee('Course announcements')
                ->assertDontSee('data-notification-id="announcement-', false)
                ->assertDontSee('Schedule update');
        }
    }

    public function test_student_is_notified_when_an_older_quiz_is_published_without_a_deadline(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Bar Basics',
            'type' => 'beginner',
            'description' => 'Course description.',
            'file_path' => 'modules/bar-basics.pdf',
            'original_filename' => 'bar-basics.pdf',
            'is_locked' => false,
        ]);
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'requires_lessons' => false,
            'is_published' => true,
            'title' => 'Newly Published Quiz',
            'module' => (string) $module->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'group',
            'question_text' => 'Newly Published Quiz',
            'created_at' => now()->subDays(5),
            'updated_at' => now(),
        ]);
        $quiz->questions()->create([
            'type' => 'identification',
            'prompt' => 'Name a bar tool.',
            'correct_answer' => 'Jigger',
            'sort_order' => 1,
        ]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('data-notification-id="new-quiz-' . $quiz->id . '"', false)
            ->assertSee('Newly Published Quiz')
            ->assertSee('No upcoming quiz deadlines.');
    }

    public function test_student_topic_opens_are_saved_once_and_scoped_to_each_student(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $anotherStudent = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Bar Basics',
            'type' => 'beginner',
            'description' => 'Bar basics course.',
            'file_path' => 'modules/bar-basics.pdf',
            'original_filename' => 'bar-basics.pdf',
            'is_locked' => false,
        ]);
        $firstTopic = $module->topics()->create(['title' => 'Tools', 'type' => 'lesson']);
        $module->topics()->create(['title' => 'Safety', 'type' => 'lesson']);

        $this->actingAs($student)
            ->postJson(route('dashboard.student.topics.open', $firstTopic))
            ->assertOk()
            ->assertJson(['opened_count' => 1, 'topic_count' => 2, 'percentage' => 50]);

        $this->postJson(route('dashboard.student.topics.open', $firstTopic))
            ->assertOk()
            ->assertJson(['opened_count' => 1, 'percentage' => 50]);

        $this->assertDatabaseCount('student_topic_progress', 1);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('data-progress-label="' . $module->id . '">50% viewed', false);

        $this->actingAs($anotherStudent)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('0% viewed');
    }

    public function test_barista_competency_progress_updates_as_the_student_views_modules(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $qualification = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARISTA NC II',
            'sort_order' => 0,
        ]);

        $modules = collect([
            ['name' => 'Prepare espresso', 'key' => 'prepare-espresso'],
            ['name' => 'Texture milk', 'key' => 'texture-milk'],
        ])->map(function (array $definition) use ($instructor, $qualification) {
            $module = LearningModule::create([
                'user_id' => $instructor->id,
                'instructor_course_editor_section_id' => $qualification->id,
                'competency_key' => $definition['key'],
                'name' => $definition['name'],
                'type' => 'COMPETENCY',
                'description' => 'Barista competency.',
                'content_type' => 'text',
                'is_locked' => false,
            ]);
            $module->topics()->create(['title' => $definition['name'] . ' lesson', 'type' => 'lesson']);

            return $module;
        });

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('data-module-progress="' . $modules[0]->id . '"', false)
            ->assertSee('data-qualification-progress-label="' . $qualification->id . '"', false)
            ->assertSee('data-competency-progress-label="custom-' . $qualification->id . '-competency-prepare-espresso"', false);

        foreach ($modules as $module) {
            $topic = $module->topics()->firstOrFail();
            $this->postJson(route('dashboard.student.topics.open', $topic))
                ->assertOk()
                ->assertJsonPath('percentage', 100);
        }

        $this->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('5 competencies · 2 items · 100% complete', false)
            ->assertSee('1 item · 100% complete', false);
    }

    public function test_student_courses_merge_matching_qualifications_from_multiple_instructors(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $firstInstructor = User::factory()->create(['role' => 'instructor']);
        $secondInstructor = User::factory()->create(['role' => 'instructor']);
        $firstQualification = InstructorCourseEditorSection::create([
            'instructor_id' => $firstInstructor->id,
            'title' => 'BARISTA NC II',
            'sort_order' => 0,
        ]);
        $secondQualification = InstructorCourseEditorSection::create([
            'instructor_id' => $secondInstructor->id,
            'title' => 'BARISTA NCII',
            'sort_order' => 0,
        ]);

        foreach ([[$firstQualification, $firstInstructor], [$secondQualification, $secondInstructor]] as $index => [$qualification, $instructor]) {
            LearningModule::create([
                'user_id' => $instructor->id,
                'instructor_course_editor_section_id' => $qualification->id,
                'competency_key' => $index === 0 ? 'prepare-espresso' : 'texture-milk',
                'name' => $index === 0 ? 'Prepare espresso' : 'Texture milk',
                'type' => 'COMPETENCY',
                'description' => 'Barista competency.',
                'content_type' => 'text',
                'is_locked' => false,
            ]);
        }

        $response = $this->actingAs($student)->get(route('dashboard.student'))->assertOk();
        $response->assertSee('5 competencies · 2 items · 0% complete', false);

        self::assertSame(1, substr_count($response->getContent(), 'data-open-qualification="'));
    }

    public function test_instructor_can_upload_a_pdf_module(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $qualification = $this->createQualification($instructor);
        $pdf = UploadedFile::fake()->create('lesson-one.pdf', 120, 'application/pdf');

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.modules.store'), [
            'name' => 'Lesson One',
            'type' => 'BASIC COMPETENCIES',
            'instructor_course_editor_section_id' => $qualification->id,
            'content_type' => 'pdf',
            'description' => 'Basic lesson.',
            'module_file' => $pdf,
        ]);

        $response->assertRedirect(route('dashboard.instructor') . '#upload');
        $module = LearningModule::firstOrFail();
        Storage::disk('public')->assertExists($module->file_path);
        $this->assertSame('lesson-one.pdf', $module->original_filename);
        $this->assertSame('pdf', $module->content_type);
        $this->assertSame('1. Prepare espresso', $module->type_label);
        $this->assertSame($qualification->id, $module->instructor_course_editor_section_id);
    }

    public function test_instructor_can_upload_a_photo_module(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $qualification = $this->createQualification($instructor);
        $photo = UploadedFile::fake()->createWithContent(
            'lesson-photo.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'),
        );

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Photo Lesson',
                'type' => 'COMMON COMPETENCIES',
                'instructor_course_editor_section_id' => $qualification->id,
                'content_type' => 'photo',
                'description' => 'A photo-based lesson.',
                'module_file' => $photo,
            ])
            ->assertRedirect(route('dashboard.instructor') . '#upload');

        $module = LearningModule::firstOrFail();
        $this->assertSame('photo', $module->content_type);
        Storage::disk('public')->assertExists($module->file_path);
        $this->assertSame('lesson-photo.png', $module->original_filename);
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('alt="Photo Lesson learning material"', false)
            ->assertSee('storage/' . $module->file_path, false);
    }

    public function test_instructor_can_create_a_text_only_module_without_a_file(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $qualification = $this->createQualification($instructor);
        $textContent = 'Students can read this complete lesson without a PDF or photo.';

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Text Lesson',
                'type' => 'CORE COMPETENCIES',
                'instructor_course_editor_section_id' => $qualification->id,
                'content_type' => 'text',
                'description' => $textContent,
            ])
            ->assertRedirect(route('dashboard.instructor') . '#upload');

        $module = LearningModule::firstOrFail();
        $this->assertSame('text', $module->content_type);
        $this->assertSame($textContent, $module->description);
        $this->assertNull($module->file_path);
        $this->assertNull($module->original_filename);
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee($textContent)
            ->assertDontSee('text-lesson.pdf');
    }

    public function test_module_upload_requires_a_qualification(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Unassigned Module',
                'type' => 'BASIC COMPETENCIES',
                'content_type' => 'text',
                'description' => 'A qualification must be selected.',
            ])
            ->assertSessionHasErrors('instructor_course_editor_section_id');

        $this->assertDatabaseMissing('learning_modules', ['name' => 'Unassigned Module']);
    }

    public function test_module_upload_accepts_only_pdf_files(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $qualification = $this->createQualification($instructor);
        $file = UploadedFile::fake()->create('lesson-one.docx', 120, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $response = $this->actingAs($instructor)->post(route('dashboard.instructor.modules.store'), [
            'name' => 'Lesson One',
            'type' => 'BASIC COMPETENCIES',
            'instructor_course_editor_section_id' => $qualification->id,
            'content_type' => 'pdf',
            'description' => 'Introduction lesson.',
            'module_file' => $file,
        ]);

        $response->assertSessionHasErrors('module_file');
        $this->assertDatabaseCount('learning_modules', 0);
    }

    public function test_instructor_can_delete_owned_module_and_its_linked_quizzes(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $filePath = 'modules/delete-me.pdf';
        Storage::disk('public')->put($filePath, 'test pdf');
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Delete Me',
            'type' => 'beginner',
            'description' => 'Temporary module.',
            'file_path' => $filePath,
            'original_filename' => 'delete-me.pdf',
        ]);
        $topic = $module->topics()->create([
            'title' => 'Lesson',
            'type' => 'lesson',
            'sort_order' => 1,
        ]);
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'requires_lessons' => true,
            'is_published' => true,
            'title' => 'Linked Quiz',
            'module' => (string) $module->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'group',
            'question_text' => 'Linked Quiz',
        ]);
        $quiz->prerequisites()->sync([$topic->id]);
        \App\Models\StudentTopicProgress::create([
            'student_id' => $student->id,
            'learning_module_id' => $module->id,
            'learning_module_topic_id' => $topic->id,
            'opened_at' => now(),
        ]);

        $this->actingAs($otherInstructor)
            ->delete(route('dashboard.instructor.modules.destroy', $module))
            ->assertForbidden();

        $this->actingAs($instructor)
            ->delete(route('dashboard.instructor.modules.destroy', $module))
            ->assertRedirect(route('dashboard.instructor') . '#module-access')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('learning_modules', ['id' => $module->id]);
        $this->assertDatabaseMissing('learning_module_topics', ['id' => $topic->id]);
        $this->assertDatabaseMissing('student_topic_progress', ['learning_module_topic_id' => $topic->id]);
        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
        Storage::disk('public')->assertMissing($filePath);
    }

    public function test_student_cannot_delete_an_available_course_or_its_linked_content(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $filePath = 'modules/shared-course.pdf';
        Storage::disk('public')->put($filePath, 'test pdf');
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Shared Course',
            'type' => 'beginner',
            'description' => 'Available course.',
            'file_path' => $filePath,
            'original_filename' => 'shared-course.pdf',
            'is_locked' => false,
        ]);
        $topic = $module->topics()->create([
            'title' => 'Lesson',
            'type' => 'lesson',
            'sort_order' => 1,
            'lesson_pdf_path' => 'modules/lesson.pdf',
        ]);
        Storage::disk('public')->put('modules/lesson.pdf', 'lesson pdf');
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'requires_lessons' => true,
            'is_published' => true,
            'title' => 'Linked Quiz',
            'module' => (string) $module->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'group',
            'question_text' => 'Linked Quiz',
        ]);
        \App\Models\StudentTopicProgress::create([
            'student_id' => $student->id,
            'learning_module_id' => $module->id,
            'learning_module_topic_id' => $topic->id,
            'opened_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertDontSee('Delete course for all students')
            ->assertDontSee('dashboard.student.modules.destroy');

        $this->actingAs($student)
            ->delete('/dashboard/student/modules/' . $module->id)
            ->assertNotFound();

        $this->assertDatabaseHas('learning_modules', ['id' => $module->id]);
        $this->assertDatabaseHas('learning_module_topics', ['id' => $topic->id]);
        $this->assertDatabaseHas('student_topic_progress', ['learning_module_topic_id' => $topic->id]);
        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id]);
        Storage::disk('public')->assertExists($filePath);
        Storage::disk('public')->assertExists('modules/lesson.pdf');
    }

    public function test_course_delete_endpoint_is_unavailable_for_students_and_instructors(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Locked Course',
            'type' => 'beginner',
            'description' => 'Hidden course.',
            'file_path' => 'modules/locked.pdf',
            'original_filename' => 'locked.pdf',
            'is_locked' => true,
        ]);

        $this->actingAs($student)->delete('/dashboard/student/modules/' . $module->id)->assertNotFound();
        $this->actingAs($instructor)->delete('/dashboard/student/modules/' . $module->id)->assertNotFound();
        $this->assertDatabaseHas('learning_modules', ['id' => $module->id]);
    }

    public function test_instructor_can_delete_only_owned_tutorial_videos(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $tutorialVideo = TutorialVideo::create([
            'user_id' => $instructor->id,
            'title' => 'Delete Me',
            'duration_minutes' => 10,
            'description' => 'Temporary tutorial.',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ]);

        $this->actingAs($otherInstructor)
            ->delete(route('dashboard.instructor.tutorial-videos.destroy', $tutorialVideo))
            ->assertForbidden();
        $this->assertDatabaseHas('tutorial_videos', ['id' => $tutorialVideo->id]);

        $this->actingAs($instructor)
            ->delete(route('dashboard.instructor.tutorial-videos.destroy', $tutorialVideo))
            ->assertRedirect(route('dashboard.instructor') . '#videos');
        $this->assertDatabaseMissing('tutorial_videos', ['id' => $tutorialVideo->id]);
    }

    public function test_instructor_can_lock_and_unlock_owned_module(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Lesson One',
            'type' => 'beginner',
            'description' => 'Introduction lesson.',
            'file_path' => 'modules/lesson-one.pdf',
            'original_filename' => 'lesson-one.pdf',
        ]);

        $response = $this->actingAs($instructor)->patch(route('dashboard.instructor.modules.lock', $module));

        $response->assertRedirect(route('dashboard.instructor') . '#module-access');
        $this->assertDatabaseHas('learning_modules', ['id' => $module->id, 'is_locked' => true]);

        $this->actingAs($instructor)->patch(route('dashboard.instructor.modules.lock', $module));
        $this->assertDatabaseHas('learning_modules', ['id' => $module->id, 'is_locked' => false]);
    }

    public function test_instructor_can_reassign_module_qualification_and_level_without_moving_topics(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $barista = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARISTA NC II',
            'sort_order' => 0,
        ]);
        $bartending = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NC II',
            'sort_order' => 1,
        ]);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'instructor_course_editor_section_id' => $barista->id,
            'name' => 'Misplaced Bartending Module',
            'type' => 'BASIC COMPETENCIES',
            'description' => 'This module must be moved to Bartending.',
            'content_type' => 'text',
        ]);
        $topic = $module->topics()->create([
            'title' => 'Existing Bartending topic',
            'type' => 'lesson',
        ]);

        $this->actingAs($instructor)
            ->patch(route('dashboard.instructor.modules.update', $module), [
                'instructor_course_editor_section_id' => $bartending->id,
                'type' => 'COMMON COMPETENCIES',
            ])
            ->assertRedirect(route('dashboard.instructor') . '#module-access');

        $this->assertDatabaseHas('learning_modules', [
            'id' => $module->id,
            'instructor_course_editor_section_id' => $bartending->id,
            'type' => 'COMPETENCY',
            'competency_key' => 'prepare-mix-cocktails',
        ]);
        $this->assertDatabaseHas('learning_module_topics', [
            'id' => $topic->id,
            'learning_module_id' => $module->id,
        ]);
        $this->patch(route('dashboard.instructor.modules.update', $module), ['name' => 'Moved Module Title'])
            ->assertRedirect(route('dashboard.instructor') . '#module-access');
        $this->assertDatabaseHas('learning_modules', ['id' => $module->id, 'name' => 'Moved Module Title']);

        $dashboardMarkup = $this->get(route('dashboard.instructor'))->assertOk()->getContent();
        self::assertStringContainsString('1 unit · 0 students', $this->qualificationSummaryMarkup($dashboardMarkup, $bartending->id));
        self::assertStringContainsString('0 units · 0 students', $this->qualificationSummaryMarkup($dashboardMarkup, $barista->id));

        $this->patch(route('dashboard.instructor.modules.update', $module), [
            'instructor_course_editor_section_id' => $barista->id,
            'type' => 'BASIC COMPETENCIES',
            'return_to' => 'upload',
        ])->assertRedirect(route('dashboard.instructor') . '#upload');
        $this->assertDatabaseHas('learning_modules', [
            'id' => $module->id,
            'instructor_course_editor_section_id' => $barista->id,
            'type' => 'COMPETENCY',
            'competency_key' => 'prepare-espresso',
        ]);

        $this->delete(route('dashboard.instructor.modules.destroy', $module))
            ->assertRedirect(route('dashboard.instructor') . '#module-access');
        $dashboardMarkup = $this->get(route('dashboard.instructor'))->assertOk()->getContent();
        self::assertStringContainsString('0 units · 0 students', $this->qualificationSummaryMarkup($dashboardMarkup, $bartending->id));
    }

    public function test_bartending_manage_module_levels_match_the_upload_competencies(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $bartending = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NC II',
            'sort_order' => 0,
        ]);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'instructor_course_editor_section_id' => $bartending->id,
            'name' => 'Wine Service',
            'type' => 'CORE COMPETENCIES',
            'description' => 'Bartending core competency.',
            'content_type' => 'text',
        ]);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('data-level="4. Provide basic wine service"', false)
            ->assertSee('data-bartending="true" data-barista="false" data-food-beverage="false">BARTENDING NC II</option>', false)
            ->assertSee('value="1. Clean bar area" data-bartending-level', false)
            ->assertSee('value="2. Operate bar" data-bartending-level', false)
            ->assertSee('value="3. Prepare and mix cocktails and non-alcoholic drinks" data-bartending-level', false)
            ->assertSee('value="4. Provide basic wine service" data-bartending-level', false)
            ->assertSee('data-module-manage-level-label>4. Provide basic wine service</td>', false)
            ->assertSee('data-upload-level-key="clean-bar-area"', false)
            ->assertSee('data-upload-level-key="operate-bar"', false)
            ->assertSee('data-upload-level-key="prepare-mix-cocktails"', false)
            ->assertSee('data-upload-level-key="provide-wine-service"', false)
            ->assertDontSee('data-bartending-label=', false)
            ->assertSee('value="' . $module->id . '"', false);
    }

    public function test_barista_manage_module_levels_match_the_competency_cards(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $barista = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARISTA NC II',
            'sort_order' => 0,
        ]);

        foreach (['BASIC COMPETENCIES', 'COMMON COMPETENCIES', 'CORE COMPETENCIES'] as $type) {
            LearningModule::create([
                'user_id' => $instructor->id,
                'instructor_course_editor_section_id' => $barista->id,
                'name' => $type,
                'type' => $type,
                'description' => 'Barista competency.',
                'content_type' => 'text',
            ]);
        }

        $response = $this->actingAs($instructor)->get(route('dashboard.instructor'));
        $response
            ->assertOk()
            ->assertSee('data-level="1. Prepare espresso"', false)
            ->assertSee('data-level="3. Prepare and serve coffee beverages"', false)
            ->assertSee('data-level="4. Perform basic maintenance of machine and equipment"', false)
            ->assertSee('data-bartending="false" data-barista="true" data-food-beverage="false">BARISTA NC II</option>', false)
            ->assertSee('value="1. Prepare espresso" data-barista-level', false)
            ->assertSee('value="2. Texture milk" data-barista-level', false)
            ->assertSee('value="3. Prepare and serve coffee beverages" data-barista-level', false)
            ->assertSee('value="4. Perform basic maintenance of machine and equipment" data-barista-level', false)
            ->assertSee('value="5. Perform basic cashiering and general control procedures" data-barista-level', false)
            ->assertSee('data-upload-qualification-barista="true"', false)
            ->assertSee('data-upload-level-key="prepare-espresso"', false)
            ->assertSee('data-upload-level-key="texture-milk"', false)
            ->assertSee('data-upload-level-key="prepare-coffee-beverages"', false)
            ->assertSee('data-upload-level-key="maintain-machine-equipment"', false)
            ->assertSee('data-upload-level-key="cashiering-general-control"', false)
            ->assertSee('data-upload-level-label="1. Prepare espresso"', false)
            ->assertSee('data-upload-level-label="2. Texture milk"', false)
            ->assertSee('data-upload-level-label="3. Prepare and serve coffee beverages"', false)
            ->assertSee('data-upload-level-label="4. Perform basic maintenance of machine and equipment"', false)
            ->assertSee('data-upload-level-label="5. Perform basic cashiering and general control procedures"', false)
            ->assertSee('data-barista="true"', false)
            ->assertSee('data-upload-level-barista-only', false)
            ->assertDontSee('data-barista-label=', false);

        self::assertSame(
            1,
            preg_match('/<form id="moduleUploadForm".*?<\/form>/s', $response->getContent(), $uploadFormMatch),
            'The module upload form should render.',
        );
        self::assertSame(
            5,
            substr_count($uploadFormMatch[0], 'data-upload-level-barista-only'),
            'The Barista upload selector should show five separate competency choices.',
        );
    }

    public function test_upload_requires_title_qualification_and_level_and_saves_nothing_when_missing(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'content_type' => 'text',
                'description' => 'A lesson body.',
            ])
            ->assertRedirect(route('dashboard.instructor') . '#upload')
            ->assertSessionHasErrors(['name', 'type', 'instructor_course_editor_section_id']);

        $this->assertDatabaseCount('learning_modules', 0);
    }

    public function test_module_upload_accepts_only_the_three_qualification_levels(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $qualification = $this->createQualification($instructor);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Introduction unit',
                'type' => 'INTRODUCTION',
                'instructor_course_editor_section_id' => $qualification->id,
                'content_type' => 'text',
                'description' => 'A legacy level must not be newly uploaded.',
            ])
            ->assertRedirect(route('dashboard.instructor') . '#upload')
            ->assertSessionHasErrors('type');

        $this->assertDatabaseMissing('learning_modules', ['name' => 'Introduction unit']);
    }

    public function test_bartending_module_upload_accepts_the_clean_bar_area_competency(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $bartending = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NC II',
            'sort_order' => 0,
        ]);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Clean bar equipment and tools',
                'type' => 'INTRODUCTION',
                'instructor_course_editor_section_id' => $bartending->id,
                'content_type' => 'text',
                'description' => 'Clean bar equipment and tools.',
            ])
            ->assertRedirect(route('dashboard.instructor') . '#upload')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('learning_modules', [
            'user_id' => $instructor->id,
            'instructor_course_editor_section_id' => $bartending->id,
            'name' => 'Clean bar equipment and tools',
            'type' => 'COMPETENCY',
            'competency_key' => 'clean-bar-area',
        ]);
    }

    public function test_food_and_beverage_pdf_upload_persists_the_selected_competency(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $qualification = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'FOOD AND BEVERAGE SERVICES NC II',
            'sort_order' => 0,
        ]);
        $pdf = UploadedFile::fake()->create('dining-room-service.pdf', 120, 'application/pdf');

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Dining Room Service',
                'type' => 'COMPETENCY',
                'competency_key' => 'prepare-dining-area',
                'instructor_course_editor_section_id' => $qualification->id,
                'content_type' => 'pdf',
                'description' => '',
                'module_file' => $pdf,
            ])
            ->assertRedirect(route('dashboard.instructor') . '#upload')
            ->assertSessionHas('success');

        $module = LearningModule::where('name', 'Dining Room Service')->firstOrFail();
        $this->assertSame('COMPETENCY', $module->type);
        $this->assertSame('prepare-dining-area', $module->competency_key);
        Storage::disk('public')->assertExists($module->file_path);
    }

    public function test_uploaded_units_stay_in_their_qualification_and_level_and_render_progress_filters(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student', 'is_active' => true]);
        $barista = $this->createQualification($instructor);
        $bartending = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NC II',
            'sort_order' => 1,
        ]);
        $foodAndBeverage = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'FOOD AND BEVERAGE SERVICES NC II',
            'sort_order' => 2,
        ]);

        $this->actingAs($instructor)->post(route('dashboard.instructor.modules.store'), [
            'name' => 'Bartending Basic Unit',
            'type' => 'BASIC COMPETENCIES',
            'instructor_course_editor_section_id' => $bartending->id,
            'content_type' => 'text',
            'description' => 'Bartending lesson.',
        ])->assertRedirect(route('dashboard.instructor') . '#upload')
            ->assertSessionHas('success', 'Saved to BARTENDING NC II, 2. Operate bar.');

        $this->post(route('dashboard.instructor.modules.store'), [
            'name' => 'Food and Beverage Common Unit',
            'type' => 'COMPETENCY',
            'competency_key' => 'provide-food-beverage-service',
            'instructor_course_editor_section_id' => $foodAndBeverage->id,
            'content_type' => 'text',
            'description' => 'Food and beverage lesson.',
        ])->assertRedirect(route('dashboard.instructor') . '#upload');

        $bartendingUnit = LearningModule::where('name', 'Bartending Basic Unit')->firstOrFail();
        $foodUnit = LearningModule::where('name', 'Food and Beverage Common Unit')->firstOrFail();
        $this->assertSame($bartending->id, $bartendingUnit->instructor_course_editor_section_id);
        $this->assertSame('COMPETENCY', $bartendingUnit->type);
        $this->assertSame('operate-bar', $bartendingUnit->competency_key);
        $this->assertSame($foodAndBeverage->id, $foodUnit->instructor_course_editor_section_id);
        $this->assertSame('COMPETENCY', $foodUnit->type);
        $this->assertSame('provide-food-beverage-service', $foodUnit->competency_key);

        $bartendingTopic = $bartendingUnit->topics()->firstOrFail();
        \App\Models\StudentTopicProgress::create([
            'student_id' => $student->id,
            'learning_module_id' => $bartendingUnit->id,
            'learning_module_topic_id' => $bartendingTopic->id,
            'opened_at' => now(),
        ]);

        $html = $this->get(route('dashboard.instructor'))->assertOk()
            ->assertSee('Hi, Instructor')
            ->assertSee('data-qualification-summary="' . $bartending->id . '"', false)
            ->assertSee('data-qualification-summary="' . $foodAndBeverage->id . '"', false)
            ->assertSee('data-progress-qualification-group', false)
            ->assertSee('data-progress-level-group', false)
            ->assertSee('progressQualificationFilter', false)
            ->assertSee('progressLevelFilter', false)
            ->assertSee('Bartending Basic Unit')
            ->assertSee('Food and Beverage Common Unit')
            ->getContent();
        self::assertStringContainsString('100% average progress', $this->qualificationSummaryMarkup($html, $bartending->id));
        $progressLevelFilterStart = strpos($html, '<select class="form-control" id="progressLevelFilter">');
        self::assertNotFalse($progressLevelFilterStart);
        $progressLevelFilterEnd = strpos($html, '</select>', $progressLevelFilterStart);
        self::assertNotFalse($progressLevelFilterEnd);
        $progressLevelFilterMarkup = substr($html, $progressLevelFilterStart, $progressLevelFilterEnd - $progressLevelFilterStart);
        self::assertStringContainsString('value="2. Operate bar"', $progressLevelFilterMarkup);
        foreach (['Competency 1', 'Competency 2', 'Competency 3'] as $genericCompetencyLabel) {
            self::assertStringNotContainsString('value="' . $genericCompetencyLabel . '"', $progressLevelFilterMarkup);
        }

        $bartendingPageStart = strpos($html, 'data-instructor-module-page="custom-' . $bartending->id . '-competency-operate-bar"');
        $baristaPageStart = strpos($html, 'data-instructor-module-page="custom-' . $barista->id . '-competency-prepare-espresso"');
        self::assertNotFalse($bartendingPageStart);
        self::assertNotFalse($baristaPageStart);
        $bartendingPage = substr($html, $bartendingPageStart, strpos($html, '</section>', $bartendingPageStart) - $bartendingPageStart);
        $baristaPage = substr($html, $baristaPageStart, strpos($html, '</section>', $baristaPageStart) - $baristaPageStart);
        self::assertStringContainsString('Bartending Basic Unit', $bartendingPage);
        self::assertStringNotContainsString('Bartending Basic Unit', $baristaPage);
    }

    public function test_upload_form_accepts_powerpoint_and_video_modules(): void
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['role' => 'instructor']);
        $qualification = $this->createQualification($instructor);

        foreach ([
            ['Slides', 'ppt', 'lesson.pptx', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'],
            ['Video', 'video', 'lesson.mp4', 'video/mp4'],
        ] as [$name, $contentType, $filename, $mime]) {
            $this->actingAs($instructor)
                ->post(route('dashboard.instructor.modules.store'), [
                    'name' => $name . ' unit',
                    'type' => 'CORE COMPETENCIES',
                    'instructor_course_editor_section_id' => $qualification->id,
                    'content_type' => $contentType,
                    'module_file' => UploadedFile::fake()->create($filename, 8, $mime),
                ])
                ->assertRedirect(route('dashboard.instructor') . '#upload');

            $module = LearningModule::where('name', $name . ' unit')->firstOrFail();
            $this->assertSame($contentType, $module->content_type);
            Storage::disk('public')->assertExists($module->file_path);
        }

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('Open lesson.pptx')
            ->assertSee('<video controls', false)
            ->assertSee('storage/modules/', false);
    }

    public function test_instructor_cannot_lock_another_instructors_module(): void
    {
        $owner = User::factory()->create(['role' => 'instructor']);
        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $module = LearningModule::create([
            'user_id' => $owner->id,
            'name' => 'Lesson One',
            'type' => 'beginner',
            'description' => 'Introduction lesson.',
            'file_path' => 'modules/lesson-one.pdf',
            'original_filename' => 'lesson-one.pdf',
        ]);

        $this->actingAs($otherInstructor)
            ->patch(route('dashboard.instructor.modules.lock', $module))
            ->assertForbidden();
    }

    private function createQualification(User $instructor): InstructorCourseEditorSection
    {
        return InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARISTA NC II',
            'sort_order' => 0,
        ]);
    }

    private function qualificationSummaryMarkup(string $html, int $qualificationId): string
    {
        $start = strpos($html, 'data-qualification-summary="' . $qualificationId . '"');
        self::assertNotFalse($start);
        $end = strpos($html, '</button>', $start);
        self::assertNotFalse($end);

        return substr($html, $start, $end - $start);
    }
}
