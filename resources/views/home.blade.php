@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="homepage-hero py-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge bg-warning text-dark mb-3">Bartending NCII Learning Program</span>
            <h1 class="display-5 fw-bold">Build professional bartending skills with guided online learning.</h1>
            <p class="lead text-muted">Learn bar tools, cocktail preparation, beverage knowledge, customer service, and workplace safety through one organized Learning Management System.</p>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('register') }}" class="btn btn-yellow btn-lg">Join the Program</a>
                <a href="{{ route('login') }}" class="btn btn-outline-yellow btn-lg">Student Login</a>
            </div>
        </div>
        <div class="col-lg-5 text-center">
            <div class="homepage-hero-card p-4 shadow-sm bg-white rounded">
                <img src="{{ asset('images/mainlogo.png') }}" class="img-fluid mb-3" style="max-height: 220px;" alt="Bartending NCII program logo">
                <h4 class="mb-2">Learn, practice, and progress</h4>
                <p class="text-muted">Access modules, video tutorials, quizzes, and progress updates from your LMS dashboard.</p>
            </div>
        </div>
    </div>
</div>

<div class="homepage-features py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Your Bartending NCII learning hub</h2>
        <p class="text-muted">The LMS keeps your training materials, assessments, and progress in one place.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card p-4 h-100 rounded shadow-sm bg-white">
                <div class="feature-icon mb-3"><i class="fas fa-user-graduate fa-xl text-primary"></i></div>
                <h5>Practical Modules</h5>
                <p class="text-muted">Study bar setup, cocktail preparation, beverage knowledge, safety, and customer service through structured modules.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card p-4 h-100 rounded shadow-sm bg-white">
                <div class="feature-icon mb-3"><i class="fas fa-chalkboard-teacher fa-xl text-success"></i></div>
                <h5>Video Tutorials</h5>
                <p class="text-muted">Follow instructor-uploaded demonstrations and revisit lessons whenever you need more practice.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card p-4 h-100 rounded shadow-sm bg-white">
                <div class="feature-icon mb-3"><i class="fas fa-user-shield fa-xl text-warning"></i></div>
                <h5>Quizzes and Progress</h5>
                <p class="text-muted">Check your understanding with quizzes while instructors and administrators monitor your progress.</p>
            </div>
        </div>
    </div>
</div>

<div class="homepage-summary py-5 bg-white rounded shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-12 text-center">
            <h3 class="fw-bold">A complete learning experience for bartending trainees</h3>
            <p class="text-muted">Use the LMS to move from foundational knowledge to confident service skills with secure role-based access.</p>
            <ul class="list-unstyled text-muted d-inline-block text-start">
                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Bartending NCII training modules</li>
                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Instructor videos and quizzes</li>
                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Student progress tracking</li>
            </ul>
        </div>
    </div>
</div>
@endsection
