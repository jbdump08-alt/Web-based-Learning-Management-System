@extends('layouts.app')

@section('title', 'Register')

@push('styles')
<style>
    .page-container {
        background: var(--light-gray);
        padding-bottom: 0;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="form-container">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/mainlogo.png') }}" class="register-logo" alt="IETI logo">
                </div>

                <h2 class="form-title">Sign Up</h2>
                <p class="form-subtitle">Create your LMS account</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="full-name-field form-group mb-3 d-none">
                        <label class="form-label" for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" value="{{ old('name') }}">
                    </div>

                    <div class="name-fields mb-3">
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" class="form-control" placeholder="First name" value="{{ old('first_name') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="middle_name">Middle Name</label>
                            <input type="text" id="middle_name" name="middle_name" class="form-control" placeholder="Middle name" value="{{ old('middle_name') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Last name" value="{{ old('last_name') }}" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label" for="role">Role</label>
                        <select id="role" name="role" class="form-select" required>
                            <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                            <option value="instructor" {{ old('role') === 'instructor' ? 'selected' : '' }}>Instructor</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>School Administrator</option>
                        </select>
                    </div>

                    <div class="form-group mb-3 password-wrapper">
                        <label class="form-label" for="password">Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Create password" required oninput="checkPasswordRules()">
                            <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div id="passwordStrengthNote" class="form-text mt-2"></div>
                        <div class="password-strength mt-2" id="passwordRules">
                            <div id="rule-length" class="text-muted">• At least 8 characters</div>
                            <div id="rule-upper" class="text-muted">• Uppercase letter</div>
                            <div id="rule-lower" class="text-muted">• Lowercase letter</div>
                            <div id="rule-number" class="text-muted">• Number</div>
                            <div id="rule-symbol" class="text-muted">• Symbol (!@#$%^&*)</div>
                        </div>
                    </div>

                    <div class="form-group mb-4 password-wrapper">
                        <label class="form-label" for="password_confirmation">Confirm Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" aria-label="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-yellow w-100">
                        <i class="fas fa-user-plus"></i> Register Account
                    </button>

                    <p class="text-center mt-4">
                        Already have an account? <a href="{{ route('login') }}" class="text-primary fw-bold">Login here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
            button.setAttribute('aria-label', 'Hide password');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
            button.setAttribute('aria-label', 'Show password');
        }
    }

    function checkPasswordRules() {
        const password = document.getElementById('password').value;
        const strengthNote = document.getElementById('passwordStrengthNote');
        const rules = [
            { id: 'rule-length', test: password.length >= 8 },
            { id: 'rule-upper', test: /[A-Z]/.test(password) },
            { id: 'rule-lower', test: /[a-z]/.test(password) },
            { id: 'rule-number', test: /[0-9]/.test(password) },
            { id: 'rule-symbol', test: /[@$!%*#?&]/.test(password) },
        ];

        let passedCount = 0;

        rules.forEach(rule => {
            const element = document.getElementById(rule.id);
            if (rule.test) {
                passedCount += 1;
            }
            element.classList.toggle('text-success', rule.test);
            element.classList.toggle('text-muted', !rule.test);
            element.classList.toggle('fw-bold', rule.test);
        });

        if (!password) {
            strengthNote.textContent = '';
            strengthNote.className = 'form-text mt-2';
            return;
        }

        if (passedCount <= 2) {
            strengthNote.textContent = 'Weak Password';
            strengthNote.className = 'form-text text-danger mt-2';
        } else if (passedCount === 3 || passedCount === 4) {
            strengthNote.textContent = 'Medium Password';
            strengthNote.className = 'form-text text-warning mt-2';
        } else {
            strengthNote.textContent = 'Strong Password';
            strengthNote.className = 'form-text text-success mt-2';
        }
    }

    function updateNameFields() {
        const role = document.getElementById('role').value;
        const fullNameField = document.querySelector('.full-name-field');
        const nameFields = document.querySelector('.name-fields');
        const fullNameInput = document.getElementById('name');
        const firstNameInput = document.getElementById('first_name');
        const lastNameInput = document.getElementById('last_name');
        const student = role === 'student';

        fullNameField.classList.toggle('d-none', student);
        nameFields.classList.toggle('d-none', !student);
        fullNameInput.required = !student;
        firstNameInput.required = student;
        lastNameInput.required = student;
    }

    document.getElementById('role').addEventListener('change', updateNameFields);
    updateNameFields();
</script>
@endpush
