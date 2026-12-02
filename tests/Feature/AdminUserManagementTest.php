<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\AdminPasswordResetRequest;
use App\Models\LearningModule;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\StudentTopicProgress;
use App\Models\SystemSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_enable_maintenance_without_blocking_admin_access(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($admin)
            ->patch(route('dashboard.admin.maintenance-mode.update'), ['maintenance_mode' => '1'])
            ->assertRedirect(route('dashboard.admin') . '#settings')
            ->assertSessionHas('success');

        $this->assertTrue(SystemSetting::maintenanceMode());

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('checked', false);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertStatus(503)
            ->assertSee('System maintenance')
            ->assertDontSee('dashboard-sidebar-toggle', false)
            ->assertDontSee('student-sidebar', false)
            ->assertDontSee('New modules');
    }

    public function test_non_admin_users_cannot_change_maintenance_mode(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $this->actingAs($instructor)
            ->patch(route('dashboard.admin.maintenance-mode.update'), ['maintenance_mode' => '1'])
            ->assertRedirect(route('dashboard'));

        $this->assertFalse(SystemSetting::maintenanceMode());
    }

    public function test_admin_dashboard_displays_user_management_link(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.admin'));

        $response->assertOk();
        $response->assertSee(route('admin.users.index'));
        $response->assertSee('Manage Users');
        $response->assertSee('class="sidebar-toggle navbar-sidebar-toggle"', false);
        $response->assertSee('aria-controls="admin-sidebar"', false);
        $response->assertSee('class="admin-mobile-nav"', false);
        $response->assertSee('aria-label="Admin navigation"', false);
        $response->assertDontSee('data-admin-more', false);
        $response->assertSee('<style>', false);
        $response->assertSee('.admin-sidebar', false);
    }

    public function test_admin_user_management_keeps_sidebar_toggle_in_the_navbar(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('class="sidebar-toggle navbar-sidebar-toggle"', false)
            ->assertSee('aria-controls="admin-sidebar"', false);
    }

    public function test_user_management_page_displays_registered_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'name' => 'Registered Student',
            'email' => 'student@example.com',
            'role' => 'student',
        ]);
        User::factory()->create([
            'name' => 'Registered Instructor',
            'email' => 'instructor@example.com',
            'role' => 'instructor',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('Registered Student');
        $response->assertSee('student@example.com');
        $response->assertSee('Registered Instructor');
        $response->assertSee('instructor@example.com');
        $response->assertDontSee('Sophia Rodriguez');
    }

    public function test_admin_dashboard_reports_real_quiz_scores_and_module_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $instructor = User::factory()->create([
            'name' => 'Video Instructor',
            'role' => 'instructor',
        ]);
        $student = User::factory()->create([
            'name' => 'Report Student',
            'email' => 'report-student@example.com',
            'role' => 'student',
        ]);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Report Module',
            'type' => 'beginner',
            'description' => 'Module used in the admin report test.',
            'file_path' => 'modules/report.pdf',
            'original_filename' => 'report.pdf',
        ]);
        $topic = $module->topics()->create(['title' => 'Report Lesson', 'type' => 'lesson']);
        $module->topics()->create([
            'title' => 'Instructor Video Lesson',
            'type' => 'video',
            'content' => 'https://youtu.be/abc123def45',
        ]);
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'title' => 'Report Quiz',
            'module' => 'Report Module',
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'mcq',
            'question_text' => 'Report question',
        ]);
        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'total_questions' => 5,
            'correct_answers' => 4,
            'percentage' => 80,
            'passed' => true,
            'submitted_at' => now(),
        ]);
        StudentTopicProgress::create([
            'student_id' => $student->id,
            'learning_module_id' => $module->id,
            'learning_module_topic_id' => $topic->id,
            'opened_at' => now(),
            'completed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Report Center')
            ->assertSee('Student Quiz Scores')
            ->assertSee('Instructor Video Lesson')
            ->assertSee('href="https://youtu.be/abc123def45"', false)
            ->assertSee('Uploaded by Video Instructor')
            ->assertSee('Report Student')
            ->assertSee('Report Quiz')
            ->assertSee('80%')
            ->assertSee('Report Lesson')
            ->assertSee('Module activity')
            ->assertSee('data-admin-panel="students"', false)
            ->assertSee('id="admin-report-form"', false)
            ->assertSee('Report Center')
            ->assertSee('Students needing attention')
            ->assertSee('id="admin-report-preview"', false)
            ->assertSee('id="admin-report-summary"', false)
            ->assertSee('function summarizeReport(report, rows)', false)
            ->assertSee('Average score')
            ->assertSee('Tracked lessons')
            ->assertSee('Students to review')
            ->assertSee('lessons that students have opened')
            ->assertSee('Print / Save PDF')
            ->assertSee('window.print()', false)
            ->assertSee('Choose "Save as PDF"', false);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Report Center')
            ->assertSee('Instructor Video Lesson')
            ->assertSee('Report Student');
    }

    public function test_admin_student_filter_identifies_students_across_all_three_tables(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create([
            'role' => 'student',
            'name' => 'Shared Name',
            'email' => 'first@example.com',
        ]);
        $otherStudent = User::factory()->create([
            'role' => 'student',
            'name' => 'Shared Name',
            'email' => 'second@example.com',
            'is_approved' => false,
        ]);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Filter Module',
            'type' => 'basic',
            'description' => 'Filter test',
            'file_path' => 'modules/filter.pdf',
            'original_filename' => 'filter.pdf',
        ]);
        $topic = $module->topics()->create(['title' => 'Filter Lesson', 'type' => 'lesson']);
        $quiz = Quiz::create([
            'user_id' => $instructor->id,
            'learning_module_id' => $module->id,
            'title' => 'Filter Quiz',
            'module' => 'Filter Module',
            'duration_minutes' => 15,
            'passing_score' => 70,
            'question_type' => 'mcq',
            'question_text' => 'Filter question',
        ]);
        foreach ([$student, $otherStudent] as $quizStudent) {
            QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'student_id' => $quizStudent->id,
                'total_questions' => 5,
                'correct_answers' => 1,
                'percentage' => 20,
                'passed' => false,
                'submitted_at' => now(),
            ]);
        }
        StudentTopicProgress::create([
            'student_id' => $student->id,
            'learning_module_id' => $module->id,
            'learning_module_topic_id' => $topic->id,
            'opened_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.admin'))->assertOk();
        $html = new \DOMDocument;
        $previousErrorSetting = libxml_use_internal_errors(true);
        $loaded = $html->loadHTML($response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);
        $this->assertTrue($loaded);
        $xpath = new \DOMXPath($html);

        $this->assertSame(1, $xpath->query('//select[@id="admin-student-filter"]/option[@value="'.$student->id.'"]')->length);
        $this->assertSame(1, $xpath->query('//select[@id="admin-student-filter"]/option[@value="'.$otherStudent->id.'"]')->length);
        $this->assertSame(1, $xpath->query('//table[@id="student-scores-table"]//tr[@data-student-id="'.$student->id.'"]')->length);
        $this->assertSame(1, $xpath->query('//table[@id="module-activity-table"]//tr[@data-student-id="'.$student->id.'"]')->length);
        $this->assertSame(1, $xpath->query('//table[@id="at-risk-students-table"]//tr[@data-student-id="'.$student->id.'"]')->length);
        $this->assertSame(1, $xpath->query('//table[@id="student-scores-table"]//tr[@data-student-id="'.$otherStudent->id.'"]')->length);
        $this->assertSame(0, $xpath->query('//table[@id="module-activity-table"]//tr[@data-student-id="'.$otherStudent->id.'"]')->length);
        $this->assertSame(3, $xpath->query('//*[@data-student-filter-empty and @hidden]')->length);
    }

    public function test_admin_analytics_only_count_approved_students_and_their_recorded_progress(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $instructor = User::factory()->create(['role' => 'instructor']);
        $activeStudent = User::factory()->create([
            'role' => 'student',
            'is_active' => true,
            'is_approved' => true,
        ]);
        $inactiveStudent = User::factory()->create([
            'role' => 'student',
            'is_active' => false,
            'is_approved' => true,
        ]);
        $pendingStudent = User::factory()->create([
            'role' => 'student',
            'is_approved' => false,
        ]);
        $module = LearningModule::create([
            'user_id' => $instructor->id,
            'name' => 'Analytics Module',
            'type' => 'basic',
            'description' => 'Analytics test',
            'file_path' => 'modules/analytics.pdf',
            'original_filename' => 'analytics.pdf',
        ]);
        $completedTopic = $module->topics()->create(['title' => 'Completed Lesson', 'type' => 'lesson']);
        $openedTopic = $module->topics()->create(['title' => 'Opened Lesson', 'type' => 'lesson']);
        $pendingTopic = $module->topics()->create(['title' => 'Pending Lesson', 'type' => 'lesson']);

        StudentTopicProgress::create([
            'student_id' => $activeStudent->id,
            'learning_module_id' => $module->id,
            'learning_module_topic_id' => $completedTopic->id,
            'opened_at' => now(),
            'completed_at' => now(),
        ]);
        StudentTopicProgress::create([
            'student_id' => $inactiveStudent->id,
            'learning_module_id' => $module->id,
            'learning_module_topic_id' => $openedTopic->id,
            'opened_at' => now(),
        ]);
        StudentTopicProgress::create([
            'student_id' => $pendingStudent->id,
            'learning_module_id' => $module->id,
            'learning_module_topic_id' => $pendingTopic->id,
            'opened_at' => now(),
            'completed_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.admin'));

        $response->assertOk();
        $this->assertSame(1, $response->viewData('studentCount'));
        $this->assertSame(1, $response->viewData('instructorCount'));
        $response->assertSee('Active Students')->assertSee('Active Instructors');
        $this->assertSame([
            'active_students' => 1,
            'inactive_students' => 1,
            'active_percentage' => 50,
            'inactive_percentage' => 50,
            'student_total' => 2,
            'completed_topics' => 1,
            'in_progress_topics' => 1,
            'not_started_topics' => 4,
            'completed_percentage' => 17,
            'in_progress_percentage' => 17,
            'not_started_percentage' => 66,
            'progress_total' => 6,
        ], $response->viewData('analytics'));
    }

    public function test_admin_dashboard_shows_pending_students_in_approval_panel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'name' => 'Student Waiting Approval',
            'role' => 'student',
            'is_active' => true,
            'is_approved' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.admin'));

        $response->assertOk();
        $response->assertSee('Pending Approvals');
        $response->assertSee('Student Waiting Approval');
        $response->assertSee('1 student waiting for approval');
        $response->assertSee('Approve');
        $response->assertDontSee('<td><strong>Student Waiting Approval</strong></td>', false);
    }

    public function test_non_admin_users_are_redirected_from_admin_pages(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->get(route('admin.users.index'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('authorization');

        $this->actingAs($student)
            ->get(route('dashboard.admin'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_approve_pending_student_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'email' => 'student@example.com',
            'role' => 'student',
            'is_active' => true,
            'is_approved' => false,
            'password' => Hash::make('Password1!'),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $student), ['return_to' => 'pending-approvals'])
            ->assertRedirect(route('dashboard.admin') . '#pending-approvals')
            ->assertSessionHas('success', 'User account approved successfully.');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'is_approved' => true,
            'is_active' => true,
        ]);

        auth()->logout();

        $this->get(route('login'));
        $this->post(route('login'), [
            'email' => $student->email,
            'password' => 'Password1!',
            'captcha_answer' => session('login_captcha'),
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($student);
    }

    public function test_admin_can_set_a_new_password_for_a_student_or_instructor_reset_request(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'email' => 'reset-student@example.com',
            'role' => 'student',
            'password' => Hash::make('OldPassword1!'),
        ]);
        $resetRequest = AdminPasswordResetRequest::create([
            'user_id' => $student->id,
            'requested_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertDontSee('Password Reset Requests')
            ->assertDontSee('Approve and set password');

        $this->patch(route('admin.password-reset-requests.update', $resetRequest), [
            'password' => 'NewPassword2!',
            'password_confirmation' => 'NewPassword2!',
        ])
            ->assertRedirect(route('dashboard.admin') . '#password-reset-requests')
            ->assertSessionHas('success', 'Password updated for ' . $student->email . '.');

        $this->assertDatabaseMissing('admin_password_reset_requests', ['id' => $resetRequest->id]);

        auth()->logout();
        $this->get(route('login'));
        $this->from(route('login'))
            ->post(route('login'), [
                'email' => $student->email,
                'password' => 'OldPassword1!',
                'captcha_answer' => session('login_captcha'),
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->get(route('login'));
        $this->post(route('login'), [
            'email' => $student->email,
            'password' => 'NewPassword2!',
            'captcha_answer' => session('login_captcha'),
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($student);
        $this->post(route('logout'));
    }

    public function test_admin_can_decline_pending_student_and_reopen_review(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'name' => 'Student To Decline',
            'email' => 'student-decline@example.com',
            'role' => 'student',
            'is_active' => true,
            'is_approved' => false,
            'is_rejected' => false,
            'password' => Hash::make('Password1!'),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.decline', $student))
            ->assertRedirect(route('dashboard.admin') . '#pending-approvals')
            ->assertSessionHas('success', 'Student account declined.');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'is_approved' => false,
            'is_rejected' => true,
            'is_active' => false,
        ]);

        $this->get(route('dashboard.admin'))
            ->assertSee('No student accounts are waiting for approval.');

        auth()->logout();
        $this->get(route('login'));
        $this->from(route('login'))
            ->post(route('login'), [
                'email' => $student->email,
                'password' => 'Password1!',
                'captcha_answer' => session('login_captcha'),
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Your account registration was declined. Please contact an administrator.']);
        $this->assertGuest();

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $student))
            ->assertSessionHas('success', 'Student account returned to pending approval.');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'is_approved' => false,
            'is_rejected' => false,
            'is_active' => true,
        ]);
    }

    public function test_admin_created_users_are_approved_active_and_can_log_in(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (['student', 'instructor'] as $role) {
            $this->actingAs($admin)
                ->post(route('admin.users.store'), [
                    'name' => ucfirst($role) . ' Created By Admin',
                    'email' => $role . '-created@example.com',
                    'role' => $role,
                    'password' => 'Password1!',
                    'password_confirmation' => 'Password1!',
                ])
                ->assertRedirect(route('admin.users.index'))
                ->assertSessionHas('success', 'User created successfully.');

            $this->assertDatabaseHas('users', [
                'email' => $role . '-created@example.com',
                'role' => $role,
                'is_active' => true,
                'is_approved' => true,
                'is_rejected' => false,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('No student accounts are waiting for approval.');

        auth()->logout();

        $this->get(route('login'));
        $this->post(route('login'), [
            'email' => 'student-created@example.com',
            'password' => 'Password1!',
            'captcha_answer' => session('login_captcha'),
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs(User::where('email', 'student-created@example.com')->firstOrFail());
        $this->post(route('logout'));

        $this->get(route('login'));
        $this->post(route('login'), [
            'email' => 'instructor-created@example.com',
            'password' => 'Password1!',
            'captcha_answer' => session('login_captcha'),
        ])->assertRedirect(route('dashboard.instructor'));

        $this->assertAuthenticated();
    }
}
