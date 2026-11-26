<?php

namespace Tests\Feature;

use App\Models\InstructorCourseEditorSetting;
use App\Models\InstructorCourseEditorSection;
use App\Models\LearningModule;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\StudentTopicProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class InstructorWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_workspace_is_limited_to_owned_courses(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $anotherInstructor = User::factory()->create(['role' => 'instructor']);
        $course = $this->createCourse($instructor);
        $otherCourse = $this->createCourse($anotherInstructor);
        $otherCourse->update(['name' => 'Private course belonging to another instructor']);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Course Editor')
            ->assertDontSee($otherCourse->name);
        $this->actingAs($instructor)->get(route('instructor.courses.show', $otherCourse))->assertForbidden();

        $this->assertDatabaseHas('learning_modules', ['id' => $course->id, 'user_id' => $instructor->id]);
    }

    public function test_assignment_and_grading_routes_are_not_registered(): void
    {
        foreach ([
            'instructor.assignments.store',
            'instructor.assignments.update',
            'instructor.grading',
            'instructor.grading.show',
            'instructor.grading.file',
            'instructor.grading.save',
            'student.assignments.submit',
        ] as $routeName) {
            self::assertFalse(Route::has($routeName), "The removed route [{$routeName}] should not be registered.");
        }
    }

    public function test_student_sees_custom_course_modules_separate_from_standard_competency_groups(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $bartendingSection = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NC II',
            'sort_order' => 0,
        ]);
        $bartendingModule = LearningModule::create([
            'user_id' => $instructor->id,
            'instructor_course_editor_section_id' => $bartendingSection->id,
            'name' => 'Bartending Service Skills',
            'type' => 'INTRODUCTION',
            'description' => 'Bartending-only module',
            'file_path' => 'modules/bartending.pdf',
            'original_filename' => 'bartending.pdf',
            'is_locked' => false,
        ]);
        $bartendingTopic = $bartendingModule->topics()->create([
            'title' => 'Bartending-only lesson',
            'type' => 'lesson',
            'content_type' => 'text',
            'content' => 'Practice responsible service.',
        ]);
        $standardModule = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Standard Introduction',
            'type' => 'INTRODUCTION',
            'description' => 'Standard introduction module',
            'file_path' => 'modules/introduction.pdf',
            'original_filename' => 'introduction.pdf',
            'is_locked' => false,
        ]);

        $response = $this->actingAs($student)->get(route('dashboard.student'))->assertOk()
            ->assertSee('BARTENDING NC II')
            ->assertSee('Bartending Service Skills')
            ->assertSee('Bartending-only lesson')
            ->assertSee('student-course-editor-item-row', false)
            ->assertSee('data-open-topic-target="' . $bartendingTopic->id . '"', false)
            ->assertSee('Standard Introduction')
            ->assertSee('data-student-course-editor-section="' . $bartendingSection->id . '"', false)
            ->assertSee('data-course-editor-type-card="introduction"', false)
            ->assertSee('data-course-editor-type-card="basic"', false)
            ->assertSee('data-course-editor-type-card="common"', false)
            ->assertSee('data-course-editor-type-card="core"', false)
            ->assertSee('data-module-page="custom-' . $bartendingSection->id . '-competency-clean-bar-area"', false)
            ->assertSee('data-open-course="' . $standardModule->id . '"', false)
            ->assertDontSee('data-instructor-panel', false)
            ->assertDontSee('readerEditToggle', false)
            ->assertDontSee('readerSaveAll', false);

        self::assertSame(
            1,
            substr_count($response->getContent(), 'data-open-course="' . $bartendingModule->id . '"'),
            'The custom module should appear only in its own course-editor section.',
        );
    }

    public function test_student_my_courses_uses_bartending_and_barista_competency_card_designs(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $bartending = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NC II',
            'sort_order' => 0,
        ]);
        $barista = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARISTA NC II',
            'sort_order' => 1,
        ]);
        $foodBeverage = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'FOOD AND BEVERAGE SERVICES NC II',
            'sort_order' => 2,
        ]);

        foreach ([$bartending, $barista, $foodBeverage] as $section) {
            foreach (['INTRODUCTION', 'BASIC COMPETENCIES', 'COMMON COMPETENCIES', 'CORE COMPETENCIES'] as $type) {
                LearningModule::create([
                    'user_id' => $instructor->id,
                    'instructor_course_editor_section_id' => $section->id,
                    'name' => $section->title . ' ' . $type,
                    'type' => $type,
                    'description' => 'Course editor module.',
                    'content_type' => 'text',
                    'is_locked' => false,
                ]);
            }
        }

        $response = $this->actingAs($student)->get(route('dashboard.student'))->assertOk();
        $response
            ->assertSee('4 competencies · 4 items', false)
            ->assertSee('5 competencies · 4 items', false)
            ->assertSee('class="module-card-grid module-overview-add-grid"', false)
            ->assertSee('1. Clean bar area', false)
            ->assertSee('2. Operate bar', false)
            ->assertSee('3. Prepare and mix cocktails and non-alcoholic drinks', false)
            ->assertSee('4. Provide basic wine service', false)
            ->assertSee('1. Prepare espresso', false)
            ->assertSee('2. Texture milk', false)
            ->assertSee('3. Prepare and serve coffee beverages', false)
            ->assertSee('4. Perform basic maintenance of machine and equipment', false)
            ->assertSee('5. Perform basic cashiering and general control procedures', false)
            ->assertSee('1. Prepare dining room/restaurant area for service', false)
            ->assertSee('2. Provide food and beverage services to guests', false)
            ->assertSee('3. Close dining room/restaurant area after service', false)
            ->assertSee('4. Provide room service', false)
            ->assertSee('FOOD AND BEVERAGE SERVICES NC II', false)
            ->assertSee('data-course-editor-competency-card="barista-1"', false)
            ->assertSee('data-course-editor-competency-card="barista-5"', false)
            ->assertSee('data-course-editor-competency-card="bartending-1"', false)
            ->assertSee('data-course-editor-competency-card="bartending-4"', false)
            ->assertSee('data-course-editor-competency-card="food-beverage-1"', false)
            ->assertSee('data-course-editor-competency-card="food-beverage-4"', false)
            ->assertSee('data-module-page="custom-' . $barista->id . '-competency-prepare-espresso"', false)
            ->assertSee('data-module-page="custom-' . $barista->id . '-competency-maintain-machine-equipment"', false);
        self::assertSame(
            2,
            substr_count($response->getContent(), '4 competencies · 4 items'),
            'Bartending and Food and Beverage should each show four competencies.',
        );
    }

    public function test_instructor_can_post_course_announcements(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $course = $this->createCourse($instructor);

        $this->actingAs($instructor)
            ->get(route('instructor.courses.show', $course))
            ->assertOk()
            ->assertSee('Announcements')
            ->assertSee(asset('css/instructor-dashboard.css'))
            ->assertDontSee('Assignments')
            ->assertDontSee('Create assignment');
        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertDontSee('id="readerEditToggle"', false)
            ->assertDontSee('id="readerSaveAll"', false)
            ->assertDontSee('Edit Mode: Off')
            ->assertDontSee('Save Changes');

        $this->actingAs($instructor)
            ->post(route('instructor.announcements.store', $course), [
                'title' => 'Materials update',
                'body' => 'New materials are available.',
            ])
            ->assertRedirect(route('instructor.courses.show', $course));

        $this->assertDatabaseHas('announcements', [
            'learning_module_id' => $course->id,
            'user_id' => $instructor->id,
            'title' => 'Materials update',
        ]);
    }

    public function test_instructor_student_list_is_course_scoped_and_shows_quiz_grades(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $pendingStudent = User::factory()->create([
            'role' => 'student',
            'is_approved' => false,
            'is_active' => true,
        ]);
        $course = $this->createCourse($instructor);
        $topic = $course->topics()->create([
            'title' => 'Introduction',
            'type' => 'lesson',
            'content_type' => 'text',
            'content' => 'Start here.',
        ]);
        StudentTopicProgress::create([
            'student_id' => $student->id,
            'learning_module_id' => $course->id,
            'learning_module_topic_id' => $topic->id,
            'opened_at' => now(),
        ]);
        StudentTopicProgress::create([
            'student_id' => $pendingStudent->id,
            'learning_module_id' => $course->id,
            'learning_module_topic_id' => $topic->id,
            'opened_at' => now(),
        ]);
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $course->id,
            'requires_lessons' => false,
            'is_published' => true,
            'title' => 'Service quiz',
            'module' => (string) $course->id,
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'group',
            'question_text' => 'Service quiz',
        ]);
        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'total_questions' => 10,
            'correct_answers' => 9,
            'percentage' => 90,
            'passed' => true,
            'submitted_at' => now(),
        ]);

        $this->actingAs($instructor)
            ->get(route('instructor.students'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee($course->name)
            ->assertSee('100%')
            ->assertSee('90.0%')
            ->assertDontSee($pendingStudent->name)
            ->assertDontSee('<th>Message</th>', false);
    }

    public function test_instructor_dashboard_stats_use_a_fixed_number_of_queries(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $this->createCourse($instructor);
        $this->actingAs($instructor)->get(route('dashboard.instructor'))->assertOk();
        $queryCount = 0;
        DB::listen(function () use (&$queryCount): void {
            $queryCount++;
        });

        $this->actingAs($instructor)->get(route('dashboard.instructor'))->assertOk();
        $oneCourseQueryCount = $queryCount;

        for ($index = 0; $index < 4; $index++) {
            $this->createCourse($instructor);
        }

        $queryCount = 0;
        $this->actingAs($instructor)->get(route('dashboard.instructor'))->assertOk();

        $this->assertSame($oneCourseQueryCount, $queryCount);
    }

    public function test_instructor_course_editor_uses_student_course_layout_without_edit_controls(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $pendingStudent = User::factory()->create([
            'name' => 'Pending Progress Student',
            'role' => 'student',
            'is_approved' => false,
            'is_active' => true,
        ]);
        $course = $this->createCourse($instructor);
        $commonCourse = $this->createCourse($instructor);
        $commonCourse->update(['name' => 'Common Competencies Course', 'type' => 'intermediate']);
        $firstTopic = $course->topics()->create(['title' => 'Lesson One', 'type' => 'lesson']);
        $course->topics()->create(['title' => 'Lesson Two', 'type' => 'lesson']);
        $course->topics()->create(['title' => 'Course Quiz', 'type' => 'quiz']);
        $course->topics()->create(['title' => 'Course Video', 'type' => 'video']);
        StudentTopicProgress::create([
            'student_id' => $student->id,
            'learning_module_id' => $course->id,
            'learning_module_topic_id' => $firstTopic->id,
            'opened_at' => now(),
        ]);
        StudentTopicProgress::create([
            'student_id' => $pendingStudent->id,
            'learning_module_id' => $course->id,
            'learning_module_topic_id' => $firstTopic->id,
            'opened_at' => now(),
        ]);

        foreach ([route('dashboard'), route('dashboard.instructor')] as $dashboardUrl) {
            $this->actingAs($instructor)
                ->get($dashboardUrl)
                ->assertOk()
                ->assertSee('My courses')
                ->assertSee('25% average viewed')
                ->assertDontSee('Pending Progress Student')
                ->assertSee('Hi, Instructor')
                ->assertSee('Qualifications')
                ->assertSee('Manage Modules')
                ->assertSee('class="instructor-mobile-nav"', false)
                ->assertSee('<span>Courses</span>', false)
                ->assertSee('<span>Upload</span>', false)
                ->assertSee('<span>Quizzes</span>', false)
                ->assertDontSee('Edit Mode: Off')
                ->assertSee('Competency 2')
                ->assertSee('data-qualification-summary', false)
                ->assertSee('id="manageQualificationFilter"', false)
                ->assertSee('id="manageLevelFilter"', false)
                ->assertSee('Common Competencies Course')
                ->assertSee('4 topics')
                ->assertSee('data-instructor-course-tab="quiz"', false)
                ->assertSee('data-instructor-course-tab="videos"', false)
                ->assertSee('data-instructor-course-panel="quiz"', false)
                ->assertSee('data-instructor-course-panel="videos"', false)
                ->assertSee('Course Quiz')
                ->assertSee('Course Video');
        }
    }

    public function test_standalone_instructor_work_queue_overview_route_is_removed(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $this->actingAs($instructor)
            ->get('/instructor/dashboard')
            ->assertNotFound();
    }

    public function test_instructor_dashboard_entry_points_render_upload_form_without_course_context(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        foreach ([route('dashboard'), route('dashboard.instructor')] as $dashboardUrl) {
            $this->actingAs($instructor)
                ->get($dashboardUrl)
                ->assertOk()
                ->assertSee('id="moduleUploadForm"', false);
        }
    }

    public function test_instructor_qualification_dashboard_uploads_to_the_selected_qualification_and_level(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $dashboard = $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('Hi, Instructor')
            ->assertSee('Qualifications')
            ->assertSee('Upload Module')
            ->assertSee('Manage Modules')
            ->assertSee('data-qualification-summary', false)
            ->assertSee('manageQualificationFilter', false)
            ->assertSee('manageLevelFilter', false)
            ->getContent();

        $bartending = InstructorCourseEditorSection::where('instructor_id', $instructor->id)
            ->where('title', 'BARTENDING NC II')
            ->firstOrFail();
        $barista = InstructorCourseEditorSection::where('instructor_id', $instructor->id)
            ->where('title', 'BARISTA NC II')
            ->firstOrFail();

        $this->post(route('dashboard.instructor.modules.store'), [
            'name' => 'Dashboard Bartending Unit',
            'type' => 'BASIC COMPETENCIES',
            'instructor_course_editor_section_id' => $bartending->id,
            'content_type' => 'text',
            'description' => 'Bartending lesson content.',
        ])->assertRedirect(route('dashboard.instructor') . '#upload');

        $unit = LearningModule::where('name', 'Dashboard Bartending Unit')->firstOrFail();
        $this->assertSame($bartending->id, $unit->instructor_course_editor_section_id);
        $this->assertSame('COMPETENCY', $unit->type);
        $this->assertSame('operate-bar', $unit->competency_key);
        $this->assertDatabaseMissing('learning_modules', [
            'name' => 'Dashboard Bartending Unit',
            'instructor_course_editor_section_id' => $barista->id,
        ]);
        $this->assertStringContainsString('data-instructor-module-page="custom-' . $bartending->id . '-competency-operate-bar"', $dashboard);
        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('data-upload-create-quiz="' . $unit->id . '"', false)
            ->assertSee('data-upload-module-name="Dashboard Bartending Unit"', false)
            ->assertSee('id="quizBuilderForm"', false);
    }

    public function test_bartending_course_editor_shows_four_competency_cards_and_keeps_module_pages(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $section = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NC II',
            'sort_order' => 0,
        ]);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('1. Clean bar area', false)
            ->assertSee('2. Operate bar', false)
            ->assertSee('3. Prepare and mix cocktails and non-alcoholic drinks', false)
            ->assertSee('4. Provide basic wine service', false)
            ->assertSee('0 items · 0% complete', false)
            ->assertSee('class="module-page instructor-module-page bartending-module-page"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-clean-bar-area"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-operate-bar"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-prepare-mix-cocktails"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-provide-wine-service"', false);

        $this->get(route('dashboard.instructor', [
            'instructor_course_editor_section_id' => $section->id,
            'module_type' => 'CORE COMPETENCIES',
        ]))
            ->assertOk()
            ->assertSee('data-upload-qualification="' . $section->id . '"', false)
            ->assertSee('data-upload-qualification-bartending="true"', false)
            ->assertSee('data-upload-level-key="provide-wine-service"', false)
            ->assertDontSee('data-upload-level-bartending-label', false);
    }

    public function test_barista_course_editor_shows_five_competency_cards_on_existing_level_pages(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $section = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARISTA NC II',
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($instructor)->get(route('dashboard.instructor'))->assertOk();
        $response
            ->assertSee('class="course-editor-custom-section  barista-course-section"', false)
            ->assertSee('1. Prepare espresso', false)
            ->assertSee('2. Texture milk', false)
            ->assertSee('3. Prepare and serve coffee beverages', false)
            ->assertSee('4. Perform basic maintenance of machine and equipment', false)
            ->assertSee('5. Perform basic cashiering and general control procedures', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-prepare-espresso"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-texture-milk"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-prepare-coffee-beverages"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-maintain-machine-equipment"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-cashiering-general-control"', false);

        self::assertSame(
            5,
            substr_count($response->getContent(), 'data-instructor-competency-card="barista-'),
            'The Barista overview should contain one interactive card per competency.',
        );
    }

    public function test_food_and_beverage_course_editor_shows_four_core_competency_cards(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $section = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'FOOD AND BEVERAGE SERVICES NC II',
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($instructor)->get(route('dashboard.instructor'))->assertOk();
        self::assertSame(
            1,
            preg_match('/<select class="form-control" id="manageLevelFilter">(.*?)<\/select>/s', $response->getContent(), $manageLevelFilterMatch),
            'The module level filter should render.',
        );
        $manageLevelFilterHtml = $manageLevelFilterMatch[1];
        $response
            ->assertSee('1. Prepare dining room/restaurant area for service', false)
            ->assertSee('2. Provide food and beverage services to guests', false)
            ->assertSee('3. Close dining room/restaurant area after service', false)
            ->assertSee('4. Provide room service', false)
            ->assertSee('class="module-card student-course-editor-level-card"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-prepare-dining-area"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-provide-food-beverage-service"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-close-dining-area"', false)
            ->assertSee('data-instructor-module-page="custom-' . $section->id . '-competency-provide-room-service"', false);

        foreach ([
            '1. Prepare dining room/restaurant area for service',
            '2. Provide food and beverage services to guests',
            '3. Close dining room/restaurant area after service',
            '4. Provide room service',
            '1. Clean bar area',
            '1. Prepare espresso',
        ] as $levelChoice) {
            self::assertStringContainsString($levelChoice, $manageLevelFilterHtml);
        }
        foreach (['Introduction (legacy)', '1 Basic', '2 Common', '3 Core'] as $removedLevelChoice) {
            self::assertStringNotContainsString($removedLevelChoice, $manageLevelFilterHtml);
        }
        foreach ([
            '1. Prepare dining room/restaurant area for service',
            '2. Provide food and beverage services to guests',
            '3. Close dining room/restaurant area after service',
            '4. Provide room service',
        ] as $uploadLevelChoice) {
            self::assertStringContainsString('data-upload-level-label="' . $uploadLevelChoice . '"', $response->getContent());
        }

        self::assertSame(
            4,
            substr_count($response->getContent(), 'data-instructor-competency-card="food-beverage-'),
            'The Food and Beverage overview should contain one interactive card per core competency.',
        );
    }

    public function test_food_and_beverage_module_is_scoped_to_the_selected_competency_card(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);
        $section = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'FOOD AND BEVERAGE SERVICES NC II',
            'sort_order' => 0,
        ]);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Guest Service Unit',
                'type' => 'CORE COMPETENCIES',
                'competency_key' => 'provide-food-beverage-service',
                'instructor_course_editor_section_id' => $section->id,
                'content_type' => 'text',
                'description' => 'Guest service lessons.',
            ])
            ->assertRedirect(route('dashboard.instructor') . '#upload');

        $module = LearningModule::where('name', 'Guest Service Unit')->firstOrFail();
        $this->assertSame('provide-food-beverage-service', $module->competency_key);
        $this->assertSame('COMPETENCY', $module->type);
        $module->topics()->create([
            'title' => 'Guest service lesson',
            'type' => 'lesson',
            'content_type' => 'text',
            'content' => 'Serve guests.',
        ]);

        $instructorDashboard = $this->actingAs($instructor)->get(route('dashboard.instructor'))->assertOk()->getContent();
        $studentDashboard = $this->actingAs($student)->get(route('dashboard.student'))->assertOk()->getContent();
        self::assertSame(
            1,
            preg_match('/<tr class="module-manage-row"[^>]*>.*?<\/tr>/s', $instructorDashboard, $manageModuleRow),
        );
        self::assertSame(
            1,
            preg_match('/<select\b(?=[^>]*data-module-manage-level)(?=[^>]*hidden)[^>]*>/', $manageModuleRow[0]),
            'The generic competency-type selector should be hidden for Food and Beverage modules.',
        );
        self::assertSame(
            1,
            preg_match('/<select\b(?=[^>]*data-module-manage-competency)(?=[^>]*required)(?![^>]*hidden)[^>]*>/', $manageModuleRow[0]),
            'The Food and Beverage competency selector should be visible and required.',
        );
        foreach ([
            '1. Prepare dining room/restaurant area for service',
            '2. Provide food and beverage services to guests',
            '3. Close dining room/restaurant area after service',
            '4. Provide room service',
        ] as $competencyLabel) {
            self::assertStringContainsString($competencyLabel, $manageModuleRow[0]);
        }

        foreach ([
            ['key' => 'food-beverage-1', 'count' => '0 items'],
            ['key' => 'food-beverage-2', 'count' => '1 item'],
            ['key' => 'food-beverage-3', 'count' => '0 items'],
            ['key' => 'food-beverage-4', 'count' => '0 items'],
        ] as $card) {
            foreach ([
                [$instructorDashboard, 'data-instructor-competency-card'],
                [$studentDashboard, 'data-course-editor-competency-card'],
            ] as [$dashboard, $attribute]) {
                self::assertSame(
                    1,
                    preg_match('/<button\b(?=[^>]*' . preg_quote($attribute . '="' . $card['key'] . '"', '/') . ')[^>]*>(.*?)<\/button>/s', $dashboard, $cardMatch),
                    'Each dashboard should render the competency card.',
                );
                self::assertStringContainsString($card['count'], $cardMatch[1]);
            }
        }

        self::assertStringContainsString('Guest Service Unit', $instructorDashboard);
        self::assertStringContainsString('Guest service lesson', $studentDashboard);
        $guestServicePage = 'custom-' . $section->id . '-competency-provide-food-beverage-service';
        $diningPreparationPage = 'custom-' . $section->id . '-competency-prepare-dining-area';
        self::assertStringContainsString('data-instructor-module-page="' . $guestServicePage . '"', $instructorDashboard);
        self::assertStringContainsString('data-module-page="' . $guestServicePage . '"', $studentDashboard);
        self::assertSame(
            1,
            preg_match('/<section class="module-page instructor-module-page bartending-module-page" data-instructor-module-page="' . preg_quote($guestServicePage, '/') . '".*?<\/section>/s', $instructorDashboard, $instructorCompetencyPage),
        );
        self::assertStringContainsString('Guest Service Unit', $instructorCompetencyPage[0]);
        self::assertSame(
            1,
            preg_match('/<section class="module-page student-course-editor-level-page" data-module-page="' . preg_quote($guestServicePage, '/') . '".*?<\/section>/s', $studentDashboard, $studentCompetencyPage),
        );
        self::assertStringContainsString('Guest service lesson', $studentCompetencyPage[0]);
        self::assertSame(
            1,
            preg_match('/<section class="module-page instructor-module-page bartending-module-page" data-instructor-module-page="' . preg_quote($diningPreparationPage, '/') . '".*?<\/section>/s', $instructorDashboard, $emptyInstructorCompetencyPage),
        );
        self::assertStringNotContainsString('Guest Service Unit', $emptyInstructorCompetencyPage[0]);
    }

    private function legacyCourseEditorOverviewLabelsAndCustomIntroBarsTest(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $customSection = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NCII',
            'sort_order' => 0,
        ]);
        $bartendingSection = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARTENDING NC II',
            'sort_order' => 1,
        ]);
        $baristaSection = InstructorCourseEditorSection::create([
            'instructor_id' => $instructor->id,
            'title' => 'BARISTA NC II',
            'sort_order' => 2,
        ]);
        LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Welcome module',
            'type' => 'introduction',
            'description' => 'Course introduction',
            'file_path' => 'modules/welcome.pdf',
            'original_filename' => 'welcome.pdf',
        ]);

        $this->actingAs($instructor)
            ->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('data-course-edit-overview-label="introduction"', false)
            ->assertSee('data-course-edit-overview-label="basic"', false)
            ->assertSee('module-list-add-module', false)
            ->assertSee('data-instructor-course-section-id="' . $customSection->id . '"', false)
            ->assertSee('class="course-editor-custom-section bartending-course-section"', false)
            ->assertSee('data-instructor-course-editor-type-card="basic"', false)
            ->assertSee('data-instructor-course-editor-type-card="common"', false)
            ->assertSee('data-instructor-course-editor-type-card="core"', false)
            ->assertSee('data-instructor-module-page="custom-' . $customSection->id . '-competency-operate-bar"', false)
            ->assertSee('data-instructor-course-section-title="BARTENDING NCII"', false)
            ->assertSee('data-instructor-course-section-id="' . $customSection->id . '"', false)
            ->assertSee('data-bartending-section-progress', false)
            ->assertSee('· 0% viewed</span>', false)
            ->assertSee('id="moduleUploadForm"', false)
            ->assertSee("setUploadLevel(link.dataset.instructorModuleType);", false)
            ->assertSee("moduleUploadPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });", false)
            ->assertSee('data-upload-qualification="' . $customSection->id . '"', false)
            ->assertSee('data-upload-level-key="operate-bar"', false)
            ->assertSee('id="moduleUploadPreview"', false)
            ->assertSee('data-add-video-for-module', false)
            ->assertSee('data-create-quiz-for-module', false)
            ->assertSee('id="videoModule"', false)
            ->assertSee('name="learning_module_id"', false)
            ->assertSee('data-course-add-intro-bar', false)
            ->assertSeeInOrder([
                'data-course-edit-overview-label="introduction"',
                'data-course-edit-overview-label="basic"',
                'data-course-edit-overview-label="common"',
                'data-course-edit-overview-label="core"',
                'data-course-add-intro-bar',
                'data-course-editor-section-id="' . $customSection->id . '"',
                'module-overview-add-grid',
            ], false);

        $this->withSession(['_old_input' => [
            'instructor_course_editor_section_id' => '',
            'type' => 'INTRODUCTION',
        ]])->get(route('dashboard.instructor', [
            'instructor_course_editor_section_id' => $customSection->id,
            'module_type' => 'BASIC COMPETENCIES',
        ]))
            ->assertOk()
            ->assertSee('<input type="hidden" id="moduleEditorSectionId" name="instructor_course_editor_section_id" value="' . $customSection->id . '">', false)
            ->assertSee('data-upload-level-key="operate-bar"', false)
            ->assertSee('id="moduleUploadPreview"', false);

        $this->patchJson(route('dashboard.instructor.course-editor-settings.update'), [
            'labels' => [
                'introduction' => 'Start Here',
                'basic' => 'Foundations',
                'common' => 'Shared Skills',
                'core' => 'Specialized Skills',
            ],
            'intro_bars' => ['Additional Introduction'],
        ])->assertOk()
            ->assertJsonPath('labels.basic', 'Foundations')
            ->assertJsonPath('intro_bars.0.title', 'Additional Introduction');

        $this->assertSame('Foundations', InstructorCourseEditorSetting::firstOrFail()->section_labels['basic']);
        $this->assertSame('Additional Introduction', $customSection->fresh()->title);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Bartending Service Skills',
                'type' => 'INTRODUCTION',
                'instructor_course_editor_section_id' => $bartendingSection->id,
                'content_type' => 'text',
                'description' => 'Bartending course module content',
            ])
            ->assertRedirect(route('dashboard.instructor') . '#course-editor');

        $this->assertDatabaseHas('learning_modules', [
            'name' => 'Bartending Service Skills',
            'type' => 'INTRODUCTION',
            'instructor_course_editor_section_id' => $bartendingSection->id,
        ]);

        $this->actingAs($instructor)
            ->post(route('dashboard.instructor.modules.store'), [
                'name' => 'Bartending Basic Skills',
                'type' => 'BASIC COMPETENCIES',
                'instructor_course_editor_section_id' => $bartendingSection->id,
                'content_type' => 'text',
                'description' => 'Bartending basic-only module',
            ])
            ->assertRedirect(route('dashboard.instructor') . '#course-editor');

        $bartendingBasicModule = LearningModule::where('name', 'Bartending Basic Skills')->firstOrFail();
        $this->assertSame('COMPETENCY', $bartendingBasicModule->type);
        $this->assertSame('operate-bar', $bartendingBasicModule->competency_key);
        $this->assertSame($bartendingSection->id, $bartendingBasicModule->instructor_course_editor_section_id);
        $this->assertDatabaseMissing('learning_modules', [
            'name' => 'Bartending Basic Skills',
            'instructor_course_editor_section_id' => $baristaSection->id,
        ]);
        $bartendingTopic = $bartendingBasicModule->topics()->create([
            'title' => 'Bartending-specific lesson',
            'type' => 'lesson',
            'content_type' => 'text',
            'content' => 'This lesson belongs only to Bartending.',
        ]);
        $this->assertSame($bartendingBasicModule->id, $bartendingTopic->learning_module_id);
        $basicPage = $this->get(route('dashboard.instructor'))->assertOk()->getContent();
        self::assertStringContainsString('class="course-catalog-card bartending-module-card"', $basicPage);
        $basicPageStart = strpos($basicPage, 'data-instructor-module-page="custom-' . $bartendingSection->id . '-competency-operate-bar"');
        self::assertNotFalse($basicPageStart);
        $basicPageEnd = strpos($basicPage, '</section>', $basicPageStart);
        self::assertNotFalse($basicPageEnd);
        $bartendingBasicPageMarkup = substr($basicPage, $basicPageStart, $basicPageEnd - $basicPageStart);
        self::assertStringContainsString('data-bartending-module-card="' . $bartendingBasicModule->id . '"', $bartendingBasicPageMarkup);
        self::assertStringContainsString('Bartending-specific lesson', $basicPage);
        self::assertStringContainsString('data-instructor-course-section-id="' . $bartendingSection->id . '"', $bartendingBasicPageMarkup);
        self::assertStringNotContainsString('Bartending Basic Skills', substr(
            $basicPage,
            0,
            strpos($basicPage, 'data-course-editor-section-id="' . $bartendingSection->id . '"'),
        ));
        $baristaBasicModule = LearningModule::create([
            'user_id' => $instructor->id,
            'instructor_course_editor_section_id' => $baristaSection->id,
            'name' => 'Barista Basic Skills',
            'type' => 'BASIC COMPETENCIES',
            'description' => 'Barista basic-only module',
            'content_type' => 'text',
        ]);
        $basicPage = $this->get(route('dashboard.instructor'))->assertOk()->getContent();
        $baristaBasicPageStart = strpos($basicPage, 'data-instructor-module-page="custom-' . $baristaSection->id . '-competency-prepare-espresso"');
        self::assertNotFalse($baristaBasicPageStart);
        $baristaBasicPageEnd = strpos($basicPage, '</section>', $baristaBasicPageStart);
        self::assertNotFalse($baristaBasicPageEnd);
        $baristaBasicPageMarkup = substr($basicPage, $baristaBasicPageStart, $baristaBasicPageEnd - $baristaBasicPageStart);
        self::assertStringContainsString('data-course-module-card="' . $baristaBasicModule->id . '"', $baristaBasicPageMarkup);
        self::assertStringContainsString('Barista Basic Skills', $baristaBasicPageMarkup);
        self::assertStringNotContainsString('Bartending Basic Skills', $baristaBasicPageMarkup);
        self::assertSame(2, substr_count($basicPage, '1 unit · 0% viewed</span>'));

        $otherInstructor = User::factory()->create(['role' => 'instructor']);
        $otherSection = InstructorCourseEditorSection::create([
            'instructor_id' => $otherInstructor->id,
            'title' => 'Private Section',
            'sort_order' => 0,
        ]);
        $this->post(route('dashboard.instructor.modules.store'), [
            'name' => 'Unauthorized section module',
            'type' => 'BASIC COMPETENCIES',
            'instructor_course_editor_section_id' => $otherSection->id,
            'content_type' => 'text',
            'description' => 'This should not be accepted.',
        ])->assertSessionHasErrors('instructor_course_editor_section_id');

        $this->assertDatabaseMissing('learning_modules', [
            'name' => 'Unauthorized section module',
        ]);

        $this->get(route('dashboard.instructor'))
            ->assertOk()
            ->assertSee('>Start Here</strong>', false)
            ->assertSee('>Foundations</span>', false)
            ->assertSee('>Additional Introduction</strong>', false)
            ->assertSee('data-bartending-module-card="' . $bartendingBasicModule->id . '"', false)
            ->assertSeeInOrder([
                'data-course-editor-section-id="' . $customSection->id . '"',
                'data-course-editor-section-id="' . $bartendingSection->id . '"',
                'Upload Introduction module to BARTENDING NC II',
                '>Bartending Service Skills</strong>',
            ], false);
    }

    private function createCourse(User $instructor): LearningModule
    {
        return LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Course ' . fake()->unique()->word(),
            'type' => 'beginner',
            'description' => 'Course description',
            'file_path' => 'modules/course.pdf',
            'original_filename' => 'course.pdf',
            'is_locked' => false,
        ]);
    }
}
