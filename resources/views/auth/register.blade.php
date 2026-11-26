@extends('layouts.app')

@section('title', 'Register')

@push('styles')
<style>
    .page-container {
        background: var(--light-gray);
        padding-bottom: 0;
    }

    .captcha-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .captcha-answer {
        min-width: 0;
        flex: 1 1 auto;
    }

    .captcha-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 88px;
        height: 50px;
        border: 1px solid #dee2e6;
        background: var(--light-gray);
        color: #111;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .captcha-refresh {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 48px;
        height: 38px;
        border: 0;
        border-radius: 4px;
        background: #6c757d;
        color: var(--primary-blue);
        cursor: pointer;
    }

    .captcha-refresh:hover,
    .captcha-refresh:focus-visible {
        background: var(--dark-gray);
    }

    @media (max-width: 480px) {
        .captcha-row {
            gap: 6px;
        }

        .captcha-code {
            flex-basis: 78px;
        }

        .captcha-refresh {
            flex-basis: 42px;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="form-container">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logomain.png') }}" class="register-logo" alt="Bartending NCII LMS">
                </div>

                <h2 class="form-title">Sign Up</h2>
                <p class="form-subtitle">Create your LMS account</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="full-name-field form-group mb-3 d-none">
                        <label class="form-label" for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter your full name" value="{{ old('name') }}" pattern="(?=.*[A-Za-z])[A-Za-z ]+" title="Use letters and spaces only." aria-describedby="name-error">
                        @error('name')
                            <div id="name-error" class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="name-fields mb-3">
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror" placeholder="First name" value="{{ old('first_name') }}" pattern="(?=.*[A-Za-z])[A-Za-z ]+" title="Use letters and spaces only." aria-describedby="first-name-error" required>
                            @error('first_name')
                                <div id="first-name-error" class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="middle_name">Middle Name</label>
                            <input type="text" id="middle_name" name="middle_name" class="form-control @error('middle_name') is-invalid @enderror" placeholder="Middle name" value="{{ old('middle_name') }}" pattern="(?=.*[A-Za-z])[A-Za-z ]+" title="Use letters and spaces only." aria-describedby="middle-name-error">
                            @error('middle_name')
                                <div id="middle-name-error" class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror" placeholder="Last name" value="{{ old('last_name') }}" pattern="(?=.*[A-Za-z])[A-Za-z ]+" title="Use letters and spaces only." aria-describedby="last-name-error" required>
                            @error('last_name')
                                <div id="last-name-error" class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" pattern="^(?=[^@]*[A-Za-z])[^@\s]+@[^@\s]+\.[^@\s]+$" title="Email local-part must include at least one letter." required>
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

                    <div class="form-group mb-4">
                        <label class="form-label" for="captcha_answer">Captcha: Enter the numbers shown</label>
                        <div class="captcha-row">
                            <input type="text" id="captcha_answer" name="captcha_answer" class="form-control captcha-answer" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="Enter captcha" autocomplete="off" required>
                            <span id="captchaText" class="captcha-code" aria-label="CAPTCHA code"></span>
                            <button type="button" class="captcha-refresh" onclick="window.location.reload()" aria-label="Refresh captcha" title="Refresh captcha">
                                <i class="fas fa-sync-alt" aria-hidden="true"></i>
                            </button>
                        </div>
                        <input type="hidden" name="captcha" id="captcha">
                        @error('captcha_answer')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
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

    function generateCaptcha() {
        const captcha = '{{ session('registration_captcha') }}';
        document.getElementById('captchaText').textContent = captcha;
        document.getElementById('captcha').value = captcha;
    }

    const captchaAnswer = document.getElementById('captcha_answer');
    ['copy', 'cut', 'paste', 'drop'].forEach(function (eventName) {
        captchaAnswer.addEventListener(eventName, function (event) {
            event.preventDefault();
        });
    });

    document.getElementById('role').addEventListener('change', updateNameFields);
    updateNameFields();
    generateCaptcha();
</script>
@endpush
