@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="form-container">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logomain.png') }}" class="login-logo" alt="Bartending NCII LMS">
                </div>

                <h2 class="form-title">LMS Login</h2>
                <p class="form-subtitle">Login as Student, Instructor, or Administrator</p>

                @if (request()->boolean('idle_timeout'))
                    <div class="alert alert-info" role="status">You were logged out after 30 minutes of inactivity. Please log in again.</div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group mb-3">
                        <label class="form-label" for="email"><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email', session('registered_email')) }}" autocomplete="email" required autofocus>
                        @error('email')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-4 password-wrapper">
                        <label class="form-label" for="password"><i class="fas fa-lock"></i> Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <p class="text-end mt-n3 mb-3">
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </p>

                    <button type="submit" class="btn btn-yellow w-100">
                        <i class="fas fa-right-to-bracket"></i> Login
                    </button>

                    <p class="text-center mt-4">
                        Don't have an account? <a href="{{ route('register') }}" class="text-primary fw-bold">Register here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
