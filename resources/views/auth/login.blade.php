@extends('layouts.app')

@section('title', 'Login')

@push('styles')
<style>
    .captcha-step {
        padding: 14px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        background: #f8f9fa;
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
        overflow: hidden;
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 150px;
        height: 56px;
        border: 1px solid #d8d8d8;
        background: #f4f4f4;
        color: #252525;
        box-shadow: inset 0 0 18px rgba(0, 0, 0, .05);
        user-select: none;
    }

    .captcha-modal {
        position: fixed;
        inset: 0;
        z-index: 1055;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(20, 29, 38, .62);
    }

    .captcha-modal[hidden] {
        display: none;
    }

    .captcha-modal-dialog {
        width: min(520px, 100%);
        padding: 24px;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(0, 0, 0, .3);
    }

    .captcha-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .captcha-modal-close {
        border: 0;
        background: transparent;
        color: #495057;
        font-size: 1.6rem;
        line-height: 1;
    }

    .captcha-code::after {
        content: '';
        position: absolute;
        inset: 0;
        background:
            linear-gradient(168deg, transparent 46%, rgba(255, 255, 255, .9) 47%, rgba(255, 255, 255, .9) 50%, transparent 51%),
            linear-gradient(8deg, transparent 47%, rgba(40, 40, 40, .18) 48%, rgba(40, 40, 40, .18) 50%, transparent 51%);
        pointer-events: none;
    }

    .captcha-character {
        z-index: 1;
        display: inline-block;
        margin: 0 -2px;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 2rem;
        font-style: italic;
        font-weight: 900;
        line-height: 1;
        -webkit-text-stroke: 1px #111;
        transform: rotate(var(--rotation)) skewX(var(--skew)) translateY(var(--offset));
        text-shadow: 2px 2px 0 #fff, -1px -1px 0 #fff, 1px 2px 0 rgba(0, 0, 0, .35);
    }

    .captcha-refresh {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 42px;
        height: 38px;
        border: 0;
        border-radius: 4px;
        background: #6c757d;
        color: white;
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="form-container">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logomain.png') }}" class="login-logo" alt="Bartending NCII LMS">
                </div>

                <h2 class="form-title">LMS Login</h2>

                @if (request()->boolean('idle_timeout'))
                    <div class="alert alert-info" role="status">You were logged out after 30 minutes of inactivity. Please log in again.</div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form id="login-form" method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group mb-3">
                        <label class="form-label" for="email"><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email', session('registered_email')) }}" autocomplete="email" required autofocus>
                        @error('email')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="captcha-modal" class="captcha-modal" @unless($errors->has('captcha_answer')) hidden @endunless>
                        <div class="captcha-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="captcha-modal-title">
                            <div class="captcha-modal-header">
                                <h2 id="captcha-modal-title" class="h5 mb-0">Security Verification</h2>
                                <button id="captcha-close" type="button" class="captcha-modal-close" aria-label="Close security verification">&times;</button>
                            </div>
                            <div class="captcha-step form-group mb-3">
                                <label class="form-label" for="captcha_answer">Enter the distorted text to continue</label>
                                <div class="captcha-row">
                                    <input type="text" id="captcha_answer" name="captcha_answer" class="form-control captcha-answer" maxlength="6" pattern="[A-Za-z0-9]{6}" placeholder="Enter 6 characters" autocomplete="off" autocapitalize="characters" spellcheck="false" @if($errors->has('captcha_answer')) required @endif>
                                    <span id="captcha-code" class="captcha-code" role="img" aria-label="Distorted CAPTCHA code">
                                        @foreach (str_split(session('login_captcha', '')) as $character)
                                            <span class="captcha-character" style="--rotation: {{ (($loop->index * 13) % 29) - 14 }}deg; --skew: {{ (($loop->index * 9) % 21) - 10 }}deg; --offset: {{ (($loop->index * 5) % 7) - 3 }}px;" aria-hidden="true">{{ $character }}</span>
                                        @endforeach
                                    </span>
                                    <button type="button" class="captcha-refresh" onclick="window.location.reload()" aria-label="Refresh captcha" title="Refresh captcha">
                                        <i class="fas fa-sync-alt" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @error('captcha_answer')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="button" id="captcha-continue" class="btn btn-yellow w-100">Verify & Login</button>
                        </div>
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

                    <button id="login-submit" type="submit" class="btn btn-yellow w-100">
                        <i class="fas fa-right-to-bracket"></i> <span id="login-submit-label">Login</span>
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

@push('scripts')
<script>
    const loginForm = document.getElementById('login-form');
    const captchaModal = document.getElementById('captcha-modal');
    const captchaAnswer = document.getElementById('captcha_answer');
    const captchaContinue = document.getElementById('captcha-continue');
    const captchaClose = document.getElementById('captcha-close');
    const loginSubmitLabel = document.getElementById('login-submit-label');

    captchaAnswer.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 6);
    });

    loginForm.addEventListener('submit', async function (event) {
        if (! captchaModal.hidden) {
            return;
        }

        event.preventDefault();
        const submitButton = document.getElementById('login-submit');
        submitButton.disabled = true;

        try {
            const response = await fetch(@json(route('login.captcha')), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });

            if (! response.ok) {
                throw new Error('Unable to refresh the security verification.');
            }

            const challenge = await response.json();
            loginForm.querySelector('input[name="_token"]').value = challenge.token;
            renderCaptcha(challenge.captcha);
            captchaAnswer.value = '';
            captchaModal.hidden = false;
            captchaAnswer.required = true;
            captchaAnswer.focus();
        } catch (error) {
            alert('Unable to open the security check. Please refresh the page and try again.');
            console.error(error);
        } finally {
            submitButton.disabled = false;
        }
    });

    function renderCaptcha(captcha) {
        const container = document.getElementById('captcha-code');
        container.replaceChildren();

        Array.from(captcha).forEach(function (character, index) {
            const span = document.createElement('span');
            span.className = 'captcha-character';
            span.setAttribute('aria-hidden', 'true');
            span.style.setProperty('--rotation', (((index * 13) % 29) - 14) + 'deg');
            span.style.setProperty('--skew', (((index * 9) % 21) - 10) + 'deg');
            span.style.setProperty('--offset', (((index * 5) % 7) - 3) + 'px');
            span.textContent = character;
            container.appendChild(span);
        });
    }

    captchaContinue.addEventListener('click', function () {
        loginForm.requestSubmit();
    });

    captchaClose.addEventListener('click', function () {
        captchaModal.hidden = true;
        captchaAnswer.required = false;
    });

    captchaModal.addEventListener('click', function (event) {
        if (event.target === captchaModal) {
            captchaModal.hidden = true;
            captchaAnswer.required = false;
        }
    });
</script>
@endpush
