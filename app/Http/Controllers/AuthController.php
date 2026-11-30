<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AdminPasswordResetRequest;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;
use App\Support\InputSanitizer;

class AuthController extends Controller
{
    public function showLogin()
    {
        session(['login_captcha' => $this->generateCaptcha()]);

        return response()->view('auth.login')->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function refreshLoginCaptcha(Request $request)
    {
        $request->session()->put('login_captcha', $this->generateCaptcha());

        return response()->json([
            'captcha' => session('login_captcha'),
            'token' => csrf_token(),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha_answer' => ['required', 'string', 'size:6', 'alpha_num', function ($attribute, $value, $fail) {
                $expected = session('login_captcha');

                if (! is_string($expected) || ! hash_equals($expected, Str::upper((string) $value))) {
                    $fail('The CAPTCHA code is incorrect.');
                }
            }],
        ]);

        unset($credentials['captcha_answer']);
        $credentials['email'] = strtolower(trim($credentials['email']));

        $user = User::where('email', $credentials['email'])->first();
        if ($user && $user->role !== 'admin' && SystemSetting::maintenanceMode()) {
            return Redirect::back()
                ->withErrors(['email' => 'The LMS is temporarily unavailable for maintenance. Please try again later.'])
                ->withInput();
        }

        if ($user && $user->role === 'student' && $user->is_rejected) {
            return Redirect::back()
                ->withErrors(['email' => 'Your account registration was declined. Please contact an administrator.'])
                ->withInput();
        }

        if ($user && $user->role === 'student' && ! $user->is_approved) {
            return Redirect::back()
                ->withErrors(['email' => 'Your account is pending administrator approval.'])
                ->withInput();
        }

        if ($user && ! $user->is_active) {
            return Redirect::back()
                ->withErrors(['email' => 'Your account has been deactivated. Please contact an administrator.'])
                ->withInput();
        }

        $credentials['is_active'] = true;
        $credentials['is_approved'] = true;

        if (! auth()->attempt($credentials)) {
            return Redirect::back()->withErrors(['email' => 'Invalid credentials provided.'])->withInput();
        }

        $request->session()->regenerate();
        $request->session()->forget('login_captcha');

        $defaultDashboard = $user->role === 'instructor'
            ? route('dashboard.instructor')
            : route('dashboard');

        return Redirect::intended($defaultDashboard);
    }

    public function showRegister()
    {
        session(['registration_captcha' => $this->generateCaptcha()]);

        return response()->view('auth.register')->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function showForgotPassword()
    {
        return View::make('auth.forgot-password');
    }

    public function requestPasswordReset(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);
        $email = strtolower(trim($data['email']));
        $user = User::where('email', $email)
            ->whereIn('role', ['student', 'instructor'])
            ->first();

        if ($user) {
            try {
                Password::sendResetLink(['email' => $user->email]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return Redirect::route('login')->with(
            'success',
            'If a student or instructor account uses that email, a password reset link has been sent.',
        );
    }

    public function showResetPassword(Request $request, string $token)
    {
        return View::make('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
        ], [
            'password.regex' => 'Password must include an uppercase letter, a lowercase letter, a number, and a symbol.',
        ]);

        $status = Password::reset(
            [
                'email' => strtolower(trim($data['email'])),
                'password' => $data['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $data['token'],
            ],
            function (User $user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return Redirect::route('login')->with('success', 'Your password has been reset. You can now log in.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'This password reset link is invalid or has expired.']);
    }

    public function register(Request $request)
    {
        $request->merge(InputSanitizer::clean($request->all()));
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'first_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^(?=.*[A-Za-z])[A-Za-z ]+$/',
            ],
            'middle_name' => ['nullable', 'string', 'max:100', 'regex:/^(?=.*[A-Za-z])[A-Za-z ]+$/'],
            'last_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^(?=.*[A-Za-z])[A-Za-z ]+$/',
            ],
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'regex:/^[^@\s]*[A-Za-z][^@\s]*@/'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
            'role' => ['required', Rule::in(['student'])],
            'captcha_answer' => ['required', 'string', 'size:6', 'alpha_num', function ($attribute, $value, $fail) {
                $expected = session('registration_captcha');

                if (! is_string($expected) || ! hash_equals($expected, Str::upper((string) $value))) {
                    $fail('The CAPTCHA code is incorrect.');
                }
            }],
        ], [
            'first_name.regex' => 'First name can contain letters and spaces only. Numbers are not allowed.',
            'middle_name.regex' => 'Middle name can contain letters and spaces only. Numbers are not allowed.',
            'last_name.regex' => 'Last name can contain letters and spaces only. Numbers are not allowed.',
            'email.regex' => 'Email local-part must include at least one letter.',
            'password.regex' => 'Password must include an uppercase letter, a lowercase letter, a number, and a symbol.',
        ]);

        $name = trim(implode(' ', array_filter([
            $data['first_name'],
            $data['middle_name'] ?? null,
            $data['last_name'],
        ])));

        $user = User::create([
            'name' => $name,
            'email' => $data['email'],
            'role' => 'student',
            'password' => Hash::make($data['password']),
            'is_approved' => false,
        ]);

        session()->forget('registration_captcha');

        return Redirect::route('login')
            ->with('success', 'Registration successful. Your account is pending administrator approval.')
            ->with('registered_email', $data['email']);
    }

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::route($request->boolean('to_login') ? 'login' : 'home');
    }

    private function generateCaptcha(): string
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $captcha = '';

        for ($index = 0; $index < 6; $index++) {
            $captcha .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $captcha;
    }
}
