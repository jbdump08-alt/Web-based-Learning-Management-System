@extends('layouts.app')

@section('title', 'Request Password Reset')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="form-container">
                <h2 class="form-title">                Forgot your password?</h2>
                                <p class="form-subtitle">Enter your student or instructor email and we'll send you a link to reset your password.</p>

                <form method="POST" action="{{ route('password.request.store') }}">
                    @csrf
                    <div class="form-group mb-4">
                        <label class="form-label" for="email"><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="email" required autofocus>
                        @error('email')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-yellow w-100">Send reset link</button>
                </form>
                <p class="text-center mt-4 mb-0"><a href="{{ route('login') }}">Back to login</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
