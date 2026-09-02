@extends('layouts.app')

@section('title', 'Student Dashboard')

@push('styles')
<style>
    :root {
        --primary-blue: #003f88;
        --accent-yellow: #ffd60a;
        --light-bg: #f4f7fb;
        --soft-blue: #eaf1ff;
        --text-muted: #666;
    }

    body {
        background: var(--light-bg);
        background-image: none !important;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .student-dashboard-shell {
        display: flex;
        min-height: auto;
        background-image: none !important;
    }

    .sidebar {
        width: 260px;
        min-height: auto;
        background: var(--primary-blue);
        color: #fff;
        position: sticky;
        top: 0;
        padding-top: 20px;
        flex-shrink: 0;
    }

    .sidebar-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-nav li {
        margin: 10px 0;
    }

    .sidebar-nav a {
        display: block;
        color: #fff;
        text-decoration: none;
        padding: 15px 25px;
        transition: 0.3s;
        font-weight: 500;
    }

    .sidebar-nav a:hover,
    .sidebar-nav .active {
        background: rgba(255,255,255,0.15);
        border-left: 5px solid var(--accent-yellow);
    }

    .sidebar-icon {
        margin-right: 10px;
    }

    .dashboard-container {
        flex: 1;
        padding: 30px;
        min-height: auto;
    }

    .page-container {
        padding: 0;
    }

    .page-container > .container {
        max-width: none;
        padding: 0;
    }

    .dashboard-header {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        text-align: center;
    }

    .dashboard-title {
        color: var(--primary-blue);
        font-weight: 700;
        margin: 0;
    }

    .user-greeting {
        color: var(--text-muted);
        margin: 10px 0 0;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        font-size: 2rem;
        color: var(--primary-blue);
        margin-bottom: 10px;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-blue);
    }

    .stat-label {
        color: var(--text-muted);
    }

    .deadline-calendar {
        max-width: 1000px;
        margin: 0 auto 40px;
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .deadline-calendar-title {
        color: var(--primary-blue);
        margin: 0 0 18px;
        font-weight: 700;
    }

    .deadline-list {
        display: grid;
        gap: 12px;
    }

    .deadline-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px;
        border: 1px solid #e9ecef;
        border-radius: 12px;
    }

    .deadline-date {
        min-width: 62px;
        padding: 8px 5px;
        background: var(--primary-blue);
        color: #fff;
        border-radius: 8px;
        text-align: center;
        font-weight: 700;
        line-height: 1.15;
    }

    .deadline-date small {
        display: block;
        color: var(--accent-yellow);
        font-size: 0.7rem;
    }

    .deadline-details strong {
        display: block;
        color: var(--primary-blue);
    }

    .deadline-details span,
    .deadline-empty {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .modules-section,
    .tutorials-section,
    .quiz-section {
        max-width: 1000px;
        margin: 0 auto 40px;
    }

    .modules-section {
        max-width: none;
    }

    .module-course-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 20px;
        align-items: start;
    }

    .module-course-main {
        min-width: 0;
    }

    .course-content-panel {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        position: sticky;
        top: 20px;
    }

    .course-content-panel h3 {
        color: var(--primary-blue);
        margin: 0 0 8px;
    }

    .course-content-summary {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 22px;
    }

    .course-module {
        border-top: 1px solid #edf0f4;
        padding: 16px 0;
    }

    .course-module:first-of-type {
        border-top: 0;
    }

    .course-module-heading {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: var(--primary-blue);
        font-weight: 700;
    }

    .course-module-heading span {
        color: var(--text-muted);
        font-size: 0.8rem;
        font-weight: 400;
        white-space: nowrap;
    }

    .course-module p {
        color: var(--text-muted);
        font-size: 0.85rem;
        margin: 5px 0 0;
    }

    .course-topics {
        border-left: 3px solid var(--accent-yellow);
        list-style: none;
        margin: 14px 0 0 4px;
        padding: 0 0 0 16px;
    }

    .course-topics li {
        margin: 14px 0;
    }

    .course-topics a {
        color: #222;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .course-topics a:hover {
        color: var(--primary-blue);
        text-decoration: underline;
    }

    .course-topic-meta {
        display: block;
        color: var(--text-muted);
        font-size: 0.75rem;
        margin-top: 3px;
    }

    .modules-title,
    .section-title {
        color: var(--primary-blue);
        text-align: center;
        margin-bottom: 30px;
        font-weight: 700;
    }

    .module-card {
        background: #fff;
        border-radius: 20px;
        margin-bottom: 30px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .module-card:hover {
        transform: translateY(-5px);
    }

    .module-header {
        background: var(--primary-blue);
        color: #fff;
        padding: 20px;
        text-align: center;
    }

    .module-title {
        margin: 0;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .module-body {
        padding: 25px;
        text-align: center;
    }

    .progress {
        height: 12px;
        border-radius: 10px;
        overflow: hidden;
        background: #ddd;
        margin-top: 15px;
    }

    .progress-bar {
        background: var(--accent-yellow);
    }

    .module-actions,
    .tutorial-actions,
    .quiz-actions {
        margin-top: 25px;
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn-primary {
        background: var(--primary-blue);
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        color: #fff;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary:hover {
        background: #002b5e;
        color: #fff;
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-blue);
        color: var(--primary-blue);
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-outline-primary:hover {
        background: var(--primary-blue);
        color: #fff;
    }

    .tutorial-grid,
    .quiz-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
    }

    .tutorial-card,
    .quiz-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        padding: 20px;
        text-align: center;
    }

    .tutorial-icon,
    .quiz-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: var(--soft-blue);
        color: var(--primary-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.7rem;
    }

    .tutorial-card h4,
    .quiz-card h4 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 10px;
    }

    .tutorial-meta,
    .quiz-meta {
        color: var(--text-muted);
        margin-bottom: 15px;
    }

    footer {
        background: var(--primary-blue);
        color: #fff;
        text-align: center;
        padding: 20px;
        margin-top: 0;
    }

    @media (max-width: 768px) {
        .student-dashboard-shell {
            display: block;
        }

        .sidebar {
            position: relative;
            width: 100%;
            min-height: auto;
        }

        .dashboard-container {
            padding: 20px;
        }

        .module-course-layout {
            grid-template-columns: 1fr;
        }

        .course-content-panel {
            position: static;
        }

        .module-actions,
        .tutorial-actions,
        .quiz-actions {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="student-dashboard-shell" data-dashboard-shell>
    <button type="button" class="sidebar-toggle" aria-controls="student-sidebar" aria-expanded="false">
        <i class="fas fa-bars"></i> Menu
    </button>
    <aside class="sidebar" id="student-sidebar">
        <ul class="sidebar-nav">
            <li><a href="#" class="active"><i class="fas fa-home sidebar-icon"></i>Dashboard</a></li>
            <li><a href="#modules"><i class="fas fa-book sidebar-icon"></i>My Modules</a></li>
            <li><a href="#tutorials"><i class="fas fa-video sidebar-icon"></i>Video Tutorials</a></li>
            <li><a href="#quizzes"><i class="fas fa-clipboard-question sidebar-icon"></i>Quizzes</a></li>
            <li><a href="#calendar"><i class="fas fa-calendar-days sidebar-icon"></i>Calendar</a></li>
            <li><a href="#"><i class="fas fa-chart-line sidebar-icon"></i>Progress</a></li>
            <li><a href="#profile"><i class="fas fa-user sidebar-icon"></i>Profile</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link text-white text-decoration-none px-4 py-3 w-100 text-start">
                        <i class="fas fa-sign-out-alt sidebar-icon"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">
                <i class="fas fa-tachometer-alt"></i>
                Student Dashboard
            </h1>
            <p class="user-greeting">
                Welcome back, <strong>{{ $user->name ?? 'Student' }}</strong> 👋
            </p>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div class="stat-number">5</div>
                <div class="stat-label">Bartending Modules</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number">3</div>
                <div class="stat-label">Completed</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                <div class="stat-number">2</div>
                <div class="stat-label">In Progress</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-award"></i></div>
                <div class="stat-number">90%</div>
                <div class="stat-label">Performance</div>
            </div>
        </div>

        <section id="calendar" class="deadline-calendar">
            <h2 class="deadline-calendar-title"><i class="fas fa-calendar-days"></i> Upcoming Deadlines</h2>
            <div class="deadline-list">
                @forelse ($deadlines ?? [] as $deadline)
                    <div class="deadline-item">
                        <div class="deadline-date">
                            <small>{{ $deadline->deadline_at->format('M') }}</small>
                            {{ $deadline->deadline_at->format('d') }}
                        </div>
                        <div class="deadline-details">
                            <strong>{{ $deadline->title }}</strong>
                            <span>{{ $deadline->type }} deadline · {{ $deadline->deadline_at->format('M d, Y g:i A') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="deadline-empty mb-0">No module or quiz deadlines have been set yet.</p>
                @endforelse
            </div>
        </section>

        <section id="modules" class="modules-section">
            <h2 class="modules-title">
                <i class="fas fa-cocktail"></i>
                Bartending NCII Modules
            </h2>

            <div class="module-course-layout">
                <div class="module-course-main">
                    @foreach ($learningModules ?? [] as $learningModule)
                        <div class="module-card">
                            <div class="module-header">
                                <h4 class="module-title">{{ $learningModule->name }}</h4>
                            </div>
                            <div class="module-body">
                                <p>{{ $learningModule->description }}</p>
                                <div class="module-actions">
                                    <a href="{{ asset('storage/' . $learningModule->file_path) }}" target="_blank" rel="noopener" class="btn btn-primary">
                                        <i class="fas fa-file-pdf"></i> Open PDF Module
                                    </a>
                                    <a href="{{ asset('storage/' . $learningModule->file_path) }}" download class="btn btn-outline-primary">
                                        <i class="fas fa-download"></i> Download PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

            <div class="module-card">
                <div class="module-header">
                    <h4 class="module-title">Module 1: Introduction to Bartending</h4>
                </div>
                <div class="module-body">
                    <p>Learn the fundamentals of bartending, bar tools, and workplace safety.</p>
                    <div class="progress">
                        <div class="progress-bar" style="width:100%;"></div>
                    </div>
                    <p class="mt-2"><strong>100% Completed</strong></p>
                    <div class="module-actions">
                        <a href="pdf/module1-introduction-to-bartending.pdf" target="_blank" class="btn btn-primary">
                            <i class="fas fa-file-pdf"></i> Open PDF Module
                        </a>
                        <a href="pdf/module1-introduction-to-bartending.pdf" download class="btn btn-outline-primary">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <div class="module-card">
                <div class="module-header">
                    <h4 class="module-title">Module 2: Cocktail Preparation</h4>
                </div>
                <div class="module-body">
                    <p>Learn how to prepare classic and modern cocktails professionally.</p>
                    <div class="progress">
                        <div class="progress-bar" style="width:70%;"></div>
                    </div>
                    <p class="mt-2"><strong>70% Completed</strong></p>
                    <div class="module-actions">
                        <a href="pdf/module2-cocktail-preparation.pdf" target="_blank" class="btn btn-primary">
                            <i class="fas fa-file-pdf"></i> Open PDF Module
                        </a>
                        <a href="pdf/module2-cocktail-preparation.pdf" download class="btn btn-outline-primary">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <div class="module-card">
                <div class="module-header">
                    <h4 class="module-title">Module 3: Customer Service in Bartending</h4>
                </div>
                <div class="module-body">
                    <p>Understand customer interaction, communication skills, and hospitality etiquette.</p>
                    <div class="progress">
                        <div class="progress-bar" style="width:40%;"></div>
                    </div>
                    <p class="mt-2"><strong>40% Completed</strong></p>
                    <div class="module-actions">
                        <a href="pdf/module3-customer-service.pdf" target="_blank" class="btn btn-primary">
                            <i class="fas fa-file-pdf"></i> Open PDF Module
                        </a>
                        <a href="pdf/module3-customer-service.pdf" download class="btn btn-outline-primary">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <div class="module-card">
                <div class="module-header">
                    <h4 class="module-title">Module 4: Wine and Beverage Knowledge</h4>
                </div>
                <div class="module-body">
                    <p>Study different wines, spirits, and beverage classifications.</p>
                    <div class="progress">
                        <div class="progress-bar" style="width:20%;"></div>
                    </div>
                    <p class="mt-2"><strong>20% Completed</strong></p>
                    <div class="module-actions">
                        <a href="pdf/module4-wine-beverages.pdf" target="_blank" class="btn btn-primary">
                            <i class="fas fa-file-pdf"></i> Open PDF Module
                        </a>
                        <a href="pdf/module4-wine-beverages.pdf" download class="btn btn-outline-primary">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
                </div>

                <aside class="course-content-panel" aria-label="Course content">
                    <h3>Course Content</h3>
                    <div class="course-content-summary">Module 1 | 3 topics</div>

                    <div class="course-module">
                        <div class="course-module-heading">
                            <span>Module 1</span>
                            <span>Introduction</span>
                        </div>
                        <ul class="course-topics">
                            <li>
                                <a href="#tutorials">Getting started with bar tools</a>
                                <span class="course-topic-meta"><i class="fas fa-video"></i> Video tutorial</span>
                            </li>
                            <li>
                                <a href="#quizzes">Overview of basic bar tools</a>
                                <span class="course-topic-meta"><i class="fas fa-clipboard-question"></i> Quiz</span>
                            </li>
                            <li>
                                <a href="#modules">Workplace safety and bar setup</a>
                                <span class="course-topic-meta"><i class="fas fa-book-open"></i> Module lesson</span>
                            </li>
                        </ul>
                    </div>

                    <div class="course-module">
                        <div class="course-module-heading"><span>Module 2</span><span>Introduction</span></div>
                    </div>
                    <div class="course-module">
                        <div class="course-module-heading"><span>Module 3</span><span>Introduction</span></div>
                    </div>
                    <div class="course-module">
                        <div class="course-module-heading"><span>Module 4</span><span>Introduction</span></div>
                    </div>
                </aside>
            </div>
        </section>

        <section id="tutorials" class="tutorials-section">
            <h2 class="section-title">
                <i class="fas fa-video"></i>
                Video Tutorials
            </h2>

            <div class="tutorial-grid">
                @foreach ($tutorialVideos ?? [] as $tutorialVideo)
                    <div class="tutorial-card">
                        <div class="ratio ratio-16x9 mb-3">
                            <iframe src="{{ preg_replace('/^https?:\/\/(www\.)?youtube\.com\/watch\?v=/', 'https://www.youtube.com/embed/', preg_replace('/^https?:\/\/(www\.)?youtu\.be\//', 'https://www.youtube.com/embed/', $tutorialVideo->youtube_url)) }}" title="{{ $tutorialVideo->title }}" allowfullscreen></iframe>
                        </div>
                        <h4>{{ $tutorialVideo->title }}</h4>
                        <div class="tutorial-meta">{{ $tutorialVideo->duration_minutes }} minutes</div>
                        <p>{{ $tutorialVideo->description }}</p>
                    </div>
                @endforeach

                <div class="tutorial-card">
                    <div class="tutorial-icon"><i class="fas fa-play-circle"></i></div>
                    <h4>Basic Bar Setup</h4>
                    <div class="tutorial-meta">12 minutes • Beginner</div>
                    <div class="tutorial-actions">
                        <a href="#" class="btn btn-primary"><i class="fas fa-play"></i> Watch</a>
                    </div>
                </div>

                <div class="tutorial-card">
                    <div class="tutorial-icon"><i class="fas fa-wine-glass"></i></div>
                    <h4>Classic Cocktail Mixing</h4>
                    <div class="tutorial-meta">18 minutes • Intermediate</div>
                    <div class="tutorial-actions">
                        <a href="#" class="btn btn-primary"><i class="fas fa-play"></i> Watch</a>
                    </div>
                </div>

                <div class="tutorial-card">
                    <div class="tutorial-icon"><i class="fas fa-user-check"></i></div>
                    <h4>Guest Service Skills</h4>
                    <div class="tutorial-meta">10 minutes • Customer Care</div>
                    <div class="tutorial-actions">
                        <a href="#" class="btn btn-primary"><i class="fas fa-play"></i> Watch</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="quizzes" class="quiz-section">
            <h2 class="section-title">
                <i class="fas fa-clipboard-question"></i>
                Quizzes
            </h2>

            <div class="quiz-grid">
                @foreach ($quizzes ?? [] as $quiz)
                    @php($quizLocked = $quiz->deadline_at && now()->greaterThanOrEqualTo($quiz->deadline_at))
                    <div class="quiz-card">
                        <div class="quiz-icon"><i class="fas fa-clipboard-question"></i></div>
                        <h4>{{ $quiz->title }}</h4>
                        <div class="quiz-meta">
                            {{ $quiz->duration_minutes }} minutes • Passing score: {{ $quiz->passing_score }}%
                            @if ($quiz->deadline_at)
                                <br>Deadline: {{ $quiz->deadline_at->format('M d, Y g:i A') }}
                            @endif
                        </div>
                        <p>{{ $quiz->question_text }}</p>
                        <div class="quiz-actions">
                            <button type="button" class="btn {{ $quizLocked ? 'btn-secondary' : 'btn-primary' }}" {{ $quizLocked ? 'disabled' : '' }}>
                                <i class="fas {{ $quizLocked ? 'fa-lock' : 'fa-pen-to-square' }}"></i>
                                {{ $quizLocked ? 'Quiz Locked' : 'Take Quiz' }}
                            </button>
                        </div>
                    </div>
                @endforeach

                <div class="quiz-card">
                    <div class="quiz-icon"><i class="fas fa-check-double"></i></div>
                    <h4>Safety & Equipment Quiz</h4>
                    <div class="quiz-meta">10 Questions • 15 minutes</div>
                    <div class="quiz-actions">
                        <a href="#" class="btn btn-primary"><i class="fas fa-pen-to-square"></i> Take Quiz</a>
                    </div>
                </div>

                <div class="quiz-card">
                    <div class="quiz-icon"><i class="fas fa-martini-glass-citrus"></i></div>
                    <h4>Cocktail Preparation Quiz</h4>
                    <div class="quiz-meta">12 Questions • 20 minutes</div>
                    <div class="quiz-actions">
                        <a href="#" class="btn btn-primary"><i class="fas fa-pen-to-square"></i> Take Quiz</a>
                    </div>
                </div>

                <div class="quiz-card">
                    <div class="quiz-icon"><i class="fas fa-star"></i></div>
                    <h4>Customer Service Quiz</h4>
                    <div class="quiz-meta">8 Questions • 10 minutes</div>
                    <div class="quiz-actions">
                        <a href="#" class="btn btn-primary"><i class="fas fa-pen-to-square"></i> Take Quiz</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="profile" class="module-card">
            <div class="module-header">
                <h2 class="module-title"><i class="fas fa-user"></i> Student Profile</h2>
            </div>
            <div class="module-body">
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p class="mb-0"><strong>Account Type:</strong> Student</p>
            </div>
        </section>
    </main>
</div>
@endsection
