<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_login_and_register_for_guests_and_authenticated_users(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<a class="nav-link" href="' . route('login') . '">Login</a>', false)
            ->assertSee('<a class="nav-link" href="' . route('register') . '">Register</a>', false)
            ->assertDontSee('>Logout</button>', false);

        foreach (['student', 'instructor', 'admin'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get(route('home'))
                ->assertOk()
                ->assertSee('<form method="POST" action="' . route('logout') . '">', false)
                ->assertSee('name="to_login" value="1">Login</button>', false)
                ->assertSee('<a class="nav-link" href="' . route('register') . '">Register</a>', false)
                ->assertDontSee('>Logout</button>', false);

            $this->assertAuthenticatedAs($user);
        }
    }

    public function test_homepage_login_ends_an_existing_session_before_showing_login(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)
            ->post(route('logout'), ['to_login' => '1'])
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('login'))->assertOk();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_authentication_pages_are_revalidated_on_browser_history_navigation(): void
    {
        $loginResponse = $this->get(route('login'));
        $loginResponse->assertOk()
            ->assertSee('event.persisted', false)
            ->assertSee('window.location.reload();', false);
        $this->assertStringContainsString('no-store', $loginResponse->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', $loginResponse->headers->get('Cache-Control'));

        $registerResponse = $this->get(route('register'))->assertOk();
        $this->assertStringContainsString('no-store', $registerResponse->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', $registerResponse->headers->get('Cache-Control'));
    }

    public function test_student_can_register_and_is_redirected_to_login(): void
    {
        $this->get(route('register'));

        $response = $this->post(route('register'), [
            'first_name' => 'Student',
            'last_name' => 'User',
            'email' => 'student@example.com',
            'role' => 'student',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'captcha' => session('registration_captcha'),
            'captcha_answer' => session('registration_captcha'),
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success', 'Registration successful. Your account is pending administrator approval.');
        $response->assertSessionHas('registered_email', 'student@example.com');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'student@example.com',
            'role' => 'student',
            'is_approved' => false,
        ]);

        $this->get(route('login'));
        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'student@example.com',
                'password' => 'Password1!',
                'captcha_answer' => session('login_captcha'),
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Your account is pending administrator approval.']);

        $this->assertGuest();
    }

    public function test_students_and_instructors_can_reset_password_by_email(): void
    {
        Notification::fake();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'))
            ->assertSee('Forgot password?');

        foreach (['student', 'instructor'] as $role) {
            $user = User::factory()->create([
                'role' => $role,
                'email' => $role . '-reset@example.com',
            ]);

            $this->get(route('password.request'))->assertOk();

            $this->post(route('password.request.store'), ['email' => $user->email])
                ->assertRedirect(route('login'))
                ->assertSessionHas('success', 'If a student or instructor account uses that email, a password reset link has been sent.');

            $token = null;
            Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token) {
                $token = $n->token;
                return true;
            });

            $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();

            $this->post(route('password.update'), [
                'token' => $token,
                'email' => $user->email,
                'password' => 'NewPassword1!',
                'password_confirmation' => 'NewPassword1!',
            ])->assertRedirect(route('login'));

            $this->assertTrue(Hash::check('NewPassword1!', $user->fresh()->password));
        }

        $this->post(route('password.request.store'), ['email' => 'unknown@example.com'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('success', 'If a student or instructor account uses that email, a password reset link has been sent.');
    }

    public function test_public_registration_cannot_create_an_instructor(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertDontSee('<option value="instructor"', false);

        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'Instructor User',
            'email' => 'instructor@example.com',
            'role' => 'instructor',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'captcha' => session('registration_captcha'),
            'captcha_answer' => session('registration_captcha'),
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', [
            'email' => 'instructor@example.com',
            'role' => 'instructor',
        ]);

        $this->assertGuest();
    }

    public function test_non_instructor_cannot_access_instructor_dashboard_routes(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->get(route('dashboard.instructor'))
            ->assertForbidden();
    }

    public function test_authenticated_user_can_refresh_their_session_while_active(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)
            ->post(route('session.activity'))
            ->assertNoContent();
    }

    public function test_guest_cannot_refresh_an_authenticated_session(): void
    {
        $this->post(route('session.activity'))
            ->assertRedirect(route('login'));
    }

    public function test_session_timeout_is_configured_for_thirty_minutes(): void
    {
        $this->assertSame(30, config('session.lifetime'));
    }

    public function test_login_session_expires_when_the_browser_closes(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $rememberToken = $user->remember_token;

        $this->get(route('login'));
        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
            'remember' => true,
            'captcha_answer' => session('login_captcha'),
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame($rememberToken, $user->fresh()->remember_token);

        $sessionCookie = collect($response->headers->getCookies())
            ->first(fn ($cookie) => $cookie->getName() === config('session.cookie'));

        $this->assertNotNull($sessionCookie);
        $this->assertSame(0, $sessionCookie->getExpiresTime());
    }

    public function test_login_captcha_opens_in_a_modal_after_the_login_step_is_submitted(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('id="captcha-modal"', false)
            ->assertSee('role="dialog"', false)
            ->assertSee("captchaModal.hidden = false", false)
            ->assertSee("captchaAnswer.required = true", false);

        $response = $this->getJson(route('login.captcha'))
            ->assertOk()
            ->assertJsonStructure(['captcha', 'token']);
        $this->assertSame($response->json('captcha'), session('login_captcha'));
        $this->assertSame($response->json('token'), csrf_token());
    }

    public function test_login_rejects_an_invalid_captcha_before_dashboard_access(): void
    {
        $user = User::factory()->create([
            'email' => 'captcha-login@example.com',
            'role' => 'student',
            'password' => Hash::make('Password1!'),
        ]);

        $this->get(route('login'));

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => $user->email,
                'password' => 'Password1!',
                'captcha_answer' => 'ZZZZZZ',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('captcha_answer');

        $this->assertGuest();
    }

    public function test_old_remember_cookie_cannot_restore_an_account(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $cookieName = auth()->guard('web')->getRecallerName();
        $cookieValue = implode('|', [$user->id, $user->remember_token, $user->password]);

        $response = $this->withCookie($cookieName, $cookieValue)
            ->get(route('dashboard'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $response->assertCookieExpired($cookieName);
    }

    public function test_removing_an_old_remember_cookie_preserves_an_active_session(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $cookieName = auth()->guard('web')->getRecallerName();
        $cookieValue = implode('|', [$user->id, $user->remember_token, $user->password]);

        $response = $this->actingAs($user)
            ->withCookie($cookieName, $cookieValue)
            ->get(route('home'));

        $response->assertOk()->assertCookieExpired($cookieName);
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_pages_include_the_idle_timeout_and_session_heartbeat(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertSee('const idleTimeout = 30 * 60 * 1000;', false)
            ->assertSee('const activityUrl =', false)
            ->assertSee("'pointerdown', 'keydown', 'scroll'", false);
    }

    public function test_public_registration_cannot_create_an_administrator(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertDontSee('<option value="admin"', false);

        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'School Administrator',
            'email' => 'school-admin@example.com',
            'role' => 'admin',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'captcha' => session('registration_captcha'),
            'captcha_answer' => session('registration_captcha'),
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', [
            'email' => 'school-admin@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_admin_command_creates_an_admin_with_a_hashed_password(): void
    {
        $this->artisan('lms:create-admin')
            ->expectsQuestion('Administrator name', 'School Administrator')
            ->expectsQuestion('Administrator email', 'ADMIN@example.com')
            ->expectsQuestion('Administrator password', 'SecurePassword1!')
            ->expectsQuestion('Confirm administrator password', 'SecurePassword1!')
            ->assertSuccessful();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertTrue($admin->is_approved);
        $this->assertTrue(Hash::check('SecurePassword1!', $admin->password));
    }

    public function test_admin_command_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->artisan('lms:create-admin')
            ->expectsQuestion('Administrator name', 'School Administrator')
            ->expectsQuestion('Administrator email', 'existing@example.com')
            ->expectsQuestion('Administrator password', 'SecurePassword1!')
            ->expectsQuestion('Confirm administrator password', 'SecurePassword1!')
            ->assertFailed();

        $this->assertSame(1, User::where('email', 'existing@example.com')->count());
    }

    public function test_admin_command_rejects_weak_password(): void
    {
        $this->artisan('lms:create-admin')
            ->expectsQuestion('Administrator name', 'School Administrator')
            ->expectsQuestion('Administrator email', 'new-admin@example.com')
            ->expectsQuestion('Administrator password', 'password')
            ->expectsQuestion('Confirm administrator password', 'password')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'new-admin@example.com']);
    }

    public function test_admin_command_rejects_mismatched_confirmation(): void
    {
        $this->artisan('lms:create-admin')
            ->expectsQuestion('Administrator name', 'School Administrator')
            ->expectsQuestion('Administrator email', 'new-admin@example.com')
            ->expectsQuestion('Administrator password', 'SecurePassword1!')
            ->expectsQuestion('Confirm administrator password', 'OtherPassword1!')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'new-admin@example.com']);
    }

    public function test_sample_seeder_still_runs_outside_production(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@example.com', 'role' => 'admin']);
    }

    public function test_sample_seeder_refuses_to_run_in_production(): void
    {
        $previousEnvironment = $this->app->environment();
        $this->app->instance('env', 'production');

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessage('The sample database seeder must not be run in production.');
            $this->app->make(DatabaseSeeder::class)->run();
        } finally {
            $this->app->instance('env', $previousEnvironment);
        }
    }

    public function test_registration_rejects_names_and_email_without_letters(): void
    {
        $this->get(route('register'));

        $response = $this->from(route('register'))->post(route('register'), [
            'first_name' => '123',
            'last_name' => '456',
            'email' => '123123123@gmail.com',
            'role' => 'student',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'captcha' => session('registration_captcha'),
            'captcha_answer' => session('registration_captcha'),
        ]);

        $response->assertSessionHasErrors(['first_name', 'last_name', 'email']);
        $this->assertDatabaseMissing('users', [
            'email' => '123123123@gmail.com',
        ]);
    }

    public function test_registration_requires_first_and_last_name_but_not_middle_name(): void
    {
        $this->get(route('register'));

        $this->from(route('register'))->post(route('register'), [
            'name' => 'Student User',
            'email' => 'missing-names@example.com',
            'role' => 'student',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'captcha_answer' => session('registration_captcha'),
        ])->assertSessionHasErrors(['first_name', 'last_name']);

        $this->assertDatabaseMissing('users', ['email' => 'missing-names@example.com']);
    }

    public function test_registration_rejects_digits_in_names_for_every_role(): void
    {
        $nameInputs = [
            'student' => ['first_name' => 'Jane2', 'last_name' => 'Smith'],
            'instructor' => ['first_name' => 'Jane2', 'last_name' => 'Smith'],
            'admin' => ['first_name' => 'Jane', 'last_name' => 'Smith2'],
        ];

        foreach ($nameInputs as $role => $names) {
            $this->get(route('register'));
            $captcha = session('registration_captcha');
            $email = $role . '-with-number@example.com';

            $response = $this->from(route('register'))->post(route('register'), array_merge($names, [
                'email' => $email,
                'role' => $role,
                'password' => 'Password1!',
                'password_confirmation' => 'Password1!',
                'captcha' => $captcha,
                'captcha_answer' => $captcha,
            ]));

            $field = collect($names)->search(fn ($value) => str_contains((string) $value, '2'));
            $response->assertSessionHasErrors($field);
            $this->assertDatabaseMissing('users', ['email' => $email]);

            $fieldLabel = $field === 'name' ? 'Name' : ucfirst(str_replace('_', ' ', $field));
            $fieldId = $field === 'name' ? 'name' : str_replace('_', '-', $field);

            $this->get(route('register'))
                ->assertSee($fieldLabel . ' can contain letters and spaces only. Numbers are not allowed.')
                ->assertSeeInOrder(['id="' . $field . '"', 'id="' . $fieldId . '-error"']);
        }
    }

    public function test_users_with_each_role_can_log_in(): void
    {
        foreach (['student', 'instructor', 'admin'] as $role) {
            User::factory()->create([
                'email' => $role . '@example.com',
                'role' => $role,
                'password' => Hash::make('Password1!'),
            ]);

            $this->get(route('login'));
            $this->post(route('login'), [
                'email' => $role . '@example.com',
                'password' => 'Password1!',
                'captcha_answer' => session('login_captcha'),
            ])->assertRedirect(route($role === 'instructor' ? 'dashboard.instructor' : 'dashboard'));

            $this->assertAuthenticated();
            $this->post(route('logout'));
        }
    }

    public function test_student_sidebar_toggle_is_rendered_in_the_navbar(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $this->actingAs($student);

        foreach ([route('dashboard'), route('dashboard.student')] as $dashboardUrl) {
            $this->get($dashboardUrl)
                ->assertOk()
                ->assertSee('class="sidebar-toggle navbar-sidebar-toggle"', false)
                ->assertSee('aria-controls="student-sidebar"', false)
                ->assertSee('fas fa-bars', false);
        }
    }

    public function test_student_dashboard_does_not_show_messages_or_announcements(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->get(route('dashboard.student'))
            ->assertOk()
            ->assertDontSee('Messages')
            ->assertDontSee('Announcements')
            ->assertDontSee('data-course-tab="announcements"', false);
    }

    public function test_deactivated_users_receive_a_login_alert(): void
    {
        User::factory()->create([
            'email' => 'inactive@example.com',
            'role' => 'student',
            'is_active' => false,
            'password' => Hash::make('Password1!'),
        ]);

        $this->get(route('login'));
        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'inactive@example.com',
                'password' => 'Password1!',
                'captcha_answer' => session('login_captcha'),
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Your account has been deactivated. Please contact an administrator.',
            ]);

        $this->assertGuest();
    }

    public function test_registration_rejects_an_invalid_captcha(): void
    {
        $this->get(route('register'));

        $response = $this->post(route('register'), [
            'first_name' => 'Student',
            'last_name' => 'User',
            'email' => 'student@example.com',
            'role' => 'student',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'captcha' => session('registration_captcha'),
            'captcha_answer' => '000000',
        ]);

        $response->assertSessionHasErrors('captcha_answer');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_sanitizes_user_text_before_storage(): void
    {
        $this->get(route('register'));
        $captcha = session('registration_captcha');

        $this->post(route('register'), [
            'first_name' => '  <b>Student</b>  ',
            'last_name' => 'User',
            'email' => 'student@example.com',
            'role' => 'student',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'captcha' => $captcha,
            'captcha_answer' => $captcha,
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'name' => 'Student User',
            'email' => 'student@example.com',
        ]);
    }

    public function test_dashboard_requires_login_in_a_new_browser_session(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->get(route('dashboard.student'))
            ->assertRedirect(route('login'));
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user);
        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_session_cannot_be_reused_by_a_different_browser(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)
            ->withHeader('User-Agent', 'Browser One')
            ->get(route('dashboard'))
            ->assertOk();

        $this->withHeader('User-Agent', 'Browser Two')
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

}