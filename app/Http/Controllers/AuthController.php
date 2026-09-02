<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return View::make('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = strtolower(trim($credentials['email']));

        if (! auth()->attempt($credentials, $request->boolean('remember'))) {
            return Redirect::back()->withErrors(['email' => 'Invalid credentials provided.'])->withInput();
        }

        $request->session()->regenerate();

        return Redirect::intended(route('dashboard'));
    }

    public function showRegister()
    {
        return View::make('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'name' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn () => $request->input('role') !== 'student'
                    && blank($request->input('first_name'))
                    && blank($request->input('last_name'))),
            ],
            'first_name' => [
                'nullable',
                'string',
                'max:100',
                Rule::requiredIf(fn () => $request->input('role') === 'student'
                    && blank($request->input('name'))),
            ],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => [
                'nullable',
                'string',
                'max:100',
                Rule::requiredIf(fn () => $request->input('role') === 'student'
                    && blank($request->input('name'))),
            ],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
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
            'role' => ['required', 'in:student,instructor,admin'],
        ], [
            'password.regex' => 'Password must include an uppercase letter, a lowercase letter, a number, and a symbol.',
        ]);

        $name = $data['name'] ?? trim(implode(' ', array_filter([
            $data['first_name'] ?? null,
            $data['middle_name'] ?? null,
            $data['last_name'] ?? null,
        ])));

        $user = User::create([
            'name' => $name,
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return Redirect::route('login')
            ->with('success', 'Registration successful. Please log in.')
            ->with('registered_email', $data['email']);
    }

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::route('home');
    }
}
