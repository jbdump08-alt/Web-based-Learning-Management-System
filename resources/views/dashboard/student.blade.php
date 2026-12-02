@extends('layouts.student')

@section('title', 'Student Dashboard')

@section('student-dashboard-content')
<div class="student-dashboard-shell" data-dashboard-shell data-sidebar-toggle-external>
    @include('dashboard.partials.navigation', ['navItems' => $navItems, 'sidebarId' => 'student-sidebar', 'navLabel' => 'Student navigation'])

    <main class="dashboard-container" data-quiz-refresh-dashboard data-quiz-refresh-url="{{ route('dashboard.student') }}">
        <div class="alert alert-warning" role="alert" data-quiz-refresh-error hidden>
            Quiz availability could not be updated. Your lesson progress was saved.
            <button type="button" class="btn btn-sm btn-outline-dark" data-retry-quiz-refresh>Retry</button>
        </div>
        <div class="dashboard-header" id="studentDashboardHeader">
            <div class="dashboard-header-content">
                <div class="dashboard-kicker">Bartending NCII Learning Hub</div>
                <h1 class="dashboard-title">Good day, {{ $user->name ?? 'Student' }}</h1>
                <p class="user-greeting">Your courses and upcoming work, all in one place.</p>
                <div class="dashboard-actions">
                    <a href="#modules" data-student-panel="modules" class="btn btn-primary"><i class="fas fa-book-open"></i> Explore courses</a>
                </div>
            </div>
        </div>

        @if (session('quiz_notice'))
            <div class="alert alert-warning" role="status">
                {{ session('quiz_notice') }}
            </div>
        @endif

        @php
            $dashboardWeekStart = now()->startOfWeek();
            $dashboardWeek = collect(range(0, 6))->map(fn ($offset) => $dashboardWeekStart->copy()->addDays($offset));
            $todayDeadlines = ($deadlines ?? collect())->filter(fn ($deadline) => $deadline->deadline_at->isToday());
        @endphp

        <section class="student-panel dashboard-overview" data-student-section="dashboard">
            <div class="dashboard-primary-column">
                <section class="dashboard-focus-card" aria-labelledby="due-soon-heading">
                    <div class="overview-heading">
                        <h2 id="due-soon-heading">Due soon</h2>
                        <a href="#calendar" data-student-panel="calendar">View calendar</a>
                    </div>
                    <div class="deadline-list">
                        @forelse (($deadlines ?? collect())->take(4) as $deadline)
                            <a class="deadline-item" href="#{{ $deadline->type === 'Quiz' ? 'quizzes' : 'modules' }}" data-student-panel="{{ $deadline->type === 'Quiz' ? 'quizzes' : 'modules' }}">
                                <span class="deadline-date"><small>{{ $deadline->deadline_at->format('M') }}</small>{{ $deadline->deadline_at->format('d') }}</span>
                                <span class="deadline-details"><strong>{{ $deadline->title }}</strong><span>{{ $deadline->type }} · {{ $deadline->deadline_at->diffForHumans() }}</span></span>
                            </a>
                        @empty
                            <p class="deadline-empty mb-0">Nothing due soon. New deadlines will appear here.</p>
                        @endforelse
                    </div>
                </section>

                <section class="dashboard-course-section" aria-labelledby="my-courses-heading">
                    <div class="dashboard-section-heading">
                        <h2 id="my-courses-heading">My courses</h2>
                        <a href="#modules" data-student-panel="modules">View all</a>
                    </div>
                    <div class="dashboard-course-grid">
                        @forelse ($learningModules->take(4) as $learningModule)
                            @php
                                $openedTopicIds = $openedTopicIdsByModule[$learningModule->id] ?? [];
                                $courseTopicCount = $learningModule->topics->count();
                                $courseProgress = $courseTopicCount ? (int) round((count($openedTopicIds) / $courseTopicCount) * 100) : 0;
                            @endphp
                            <a href="#modules" data-student-panel="modules" class="dashboard-course-card">
                                <strong>{{ $learningModule->name }}</strong>
                                <span>{{ $learningModule->instructor?->name ?? $learningModule->type_label }}</span>
                                <span>{{ $courseTopicCount }} topics</span>
                                <span class="course-progress">
                                    <span class="course-progress-track"><span class="course-progress-fill" data-progress-fill="{{ $learningModule->id }}" style="width: {{ $courseProgress }}%"></span></span>
                                    <span class="course-progress-label" data-progress-label="{{ $learningModule->id }}">{{ $courseProgress }}% viewed</span>
                                </span>
                            </a>
                        @empty
                            <div class="dashboard-rail-card"><p>No courses are available yet.</p></div>
                        @endforelse
                    </div>
                </section>
            </div>

            <aside class="dashboard-rail" aria-label="Learning summary">
                <a href="#grades" data-student-panel="grades" class="dashboard-rail-card text-decoration-none">
                    <h2>Grade snapshot</h2>
                    <strong class="dashboard-grade-value">{{ $quizScoreAttempts->isNotEmpty() ? round($quizScoreAttempts->avg('percentage')) . '%' : '—' }}</strong>
                    <p>Quiz average · {{ $quizAttempts->count() }} {{ \Illuminate\Support\Str::plural('attempt', $quizAttempts->count()) }}</p>
                </a>

                <section class="dashboard-rail-card" aria-labelledby="week-heading">
                    <h2 id="week-heading">This week</h2>
                    <div class="dashboard-mini-calendar">
                        @foreach ($dashboardWeek as $weekDay)
                            @php
                                $hasDeadline = ($deadlines ?? collect())->contains(fn ($deadline) => $deadline->deadline_at->isSameDay($weekDay));
                            @endphp
                            <a href="#calendar" data-student-panel="calendar" class="dashboard-calendar-day {{ $weekDay->isToday() ? 'is-today' : '' }} {{ $hasDeadline ? 'has-deadline' : '' }}" aria-label="{{ $weekDay->format('l, F j') }}{{ $hasDeadline ? ', deadline scheduled' : '' }}">
                                <span>{{ $weekDay->format('D') }}</span>{{ $weekDay->format('j') }}
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="dashboard-rail-card" aria-labelledby="today-heading">
                    <h2 id="today-heading">Today · {{ now()->format('M j') }}</h2>
                    @forelse ($todayDeadlines as $deadline)
                        <a class="dashboard-rail-link" href="#{{ $deadline->type === 'Quiz' ? 'quizzes' : 'modules' }}" data-student-panel="{{ $deadline->type === 'Quiz' ? 'quizzes' : 'modules' }}">
                            <strong>{{ $deadline->title }}</strong>
                            <span>{{ $deadline->type }} deadline · {{ $deadline->deadline_at->format('g:i A') }}</span>
                        </a>
                    @empty
                        <p class="mb-0">No deadlines scheduled for today.</p>
                    @endforelse
                </section>

                <section class="dashboard-rail-card" aria-labelledby="recent-content-heading">
                    <h2 id="recent-content-heading">Recently added</h2>
                    <div class="dashboard-rail-list">
                        @forelse ($learningModules->take(2) as $learningModule)
                            <a class="dashboard-rail-link" href="#modules" data-student-panel="modules">
                                <strong>{{ $learningModule->name }}</strong>
                                <span>Course · {{ $learningModule->created_at->diffForHumans() }}</span>
                            </a>
                        @empty
                            <p class="mb-0">New learning content will appear here.</p>
                        @endforelse
                    </div>
                </section>
            </aside>
        </section>

        <section id="progress" class="student-panel stats-container" data-student-section="progress">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div class="stat-number">{{ $learningModules->count() }}</div>
                <div class="stat-label">Courses available</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-list-check"></i></div>
                <div class="stat-number">{{ $learningModules->sum(fn ($module) => $module->topics->count()) }}</div>
                <div class="stat-label">Topics available</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clipboard-check"></i></div>
                <div class="stat-number">{{ $quizAttempts->count() }}</div>
                <div class="stat-label">Quiz attempts</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-award"></i></div>
                <div class="stat-number">{{ $quizScoreAttempts->isNotEmpty() ? round($quizScoreAttempts->avg('percentage')) . '%' : '—' }}</div>
                <div class="stat-label">Quiz average</div>
            </div>
        </section>

        <section id="calendar" class="student-panel deadline-calendar" data-student-section="calendar">
            <h2 class="deadline-calendar-title"><i class="fas fa-calendar-days"></i> Upcoming Deadlines</h2>
            <div class="deadline-list">
                @forelse ($deadlines ?? [] as $deadline)
                    <a class="deadline-item" href="#{{ $deadline->type === 'Quiz' ? 'quizzes' : 'modules' }}" data-student-panel="{{ $deadline->type === 'Quiz' ? 'quizzes' : 'modules' }}">
                        <div class="deadline-date">
                            <small>{{ $deadline->deadline_at->format('M') }}</small>
                            {{ $deadline->deadline_at->format('d') }}
                        </div>
                        <div class="deadline-details">
                            <strong>{{ $deadline->title }}</strong>
                            <span>{{ $deadline->type }} deadline · {{ $deadline->deadline_at->format('M d, Y g:i A') }} ({{ $deadline->deadline_at->diffForHumans() }})</span>
                        </div>
                    </a>
                @empty
                    <p class="deadline-empty mb-0">No course or quiz deadlines have been set yet.</p>
                @endforelse
            </div>
        </section>

        <section id="grades" class="student-panel grades-panel" data-student-section="grades" aria-labelledby="grades-title">
            <h2 id="grades-title"><i class="fas fa-chart-column"></i> Quiz grades</h2>
            <div class="grades-summary">
                <div class="grades-summary-item">
                    <strong>{{ $quizScoreAttempts->isNotEmpty() ? round($quizScoreAttempts->avg('percentage')) . '%' : '—' }}</strong>
                    <span>Average score</span>
                </div>
                <div class="grades-summary-item">
                    <strong>{{ $quizAttempts->count() }}</strong>
                    <span>Attempts submitted</span>
                </div>
                <div class="grades-summary-item">
                    <strong>{{ $quizScoreAttempts->where('passed', true)->count() }}</strong>
                    <span>Passed</span>
                </div>
            </div>
            <div class="deadline-list">
                @forelse ($quizAttempts as $attempt)
                    @php
                        $isAcceptedHighest = $attempt->quiz?->attempt_limit === 0
                            && ($bestQuizAttempts[$attempt->quiz_id]?->id ?? null) === $attempt->id;
                    @endphp
                    <div class="deadline-item">
                        <div class="deadline-date"><small>{{ $attempt->submitted_at->format('M') }}</small>{{ $attempt->submitted_at->format('d') }}</div>
                        <div class="deadline-details">
                            <strong>{{ $attempt->quiz?->title ?? 'Quiz' }}</strong>
                            <span>Submitted {{ $attempt->submitted_at->format('M d, Y g:i A') }} · {{ $attempt->correct_answers }}/{{ $attempt->total_questions }} correct{{ $isAcceptedHighest ? ' · Highest accepted score' : '' }}</span>
                        </div>
                        <strong class="ms-auto text-nowrap">{{ $attempt->percentage }}% · {{ $attempt->passed ? 'Passed' : 'Not passed' }}</strong>
                    </div>
                @empty
                    <p class="deadline-empty mb-0">Your submitted quiz results will appear here.</p>
                @endforelse
            </div>
        </section>

        <section id="modules" class="student-panel modules-section" data-student-section="modules">
            <div class="course-catalog" data-course-catalog>
                <div class="dashboard-section-heading">
                    <h2>My courses</h2>
                </div>
                <div data-student-course-catalog>
                    @php
                        $modulesByCompetency = $learningModules
                            ->whereNull('instructor_course_editor_section_id')
                            ->groupBy(fn ($module) => $module->course_level);
                        $competencySections = [
                            ['key' => 'introduction', 'title' => 'Introduction', 'slug' => 'introduction', 'jump' => false],
                            ['key' => 'basic', 'title' => 'Competency 1', 'slug' => 'basic', 'jump' => true],
                            ['key' => 'common', 'title' => 'Competency 2', 'slug' => 'common', 'jump' => true],
                            ['key' => 'core', 'title' => 'Competency 3', 'slug' => 'core', 'jump' => true],
                        ];
                    @endphp
                    @php
                        $moduleStats = collect($competencySections)->map(function ($section) use ($modulesByCompetency, $openedTopicIdsByModule) {
                            $units = $modulesByCompetency->get($section['key'], collect())->map(function ($unit) use ($openedTopicIdsByModule) {
                                $topicCount = $unit->topics->count();
                                $progress = $topicCount ? (int) round((count($openedTopicIdsByModule[$unit->id] ?? []) / $topicCount) * 100) : 0;

                                return ['model' => $unit, 'topicCount' => $topicCount, 'progress' => $progress];
                            });
                            $section['units'] = $units;
                            $section['progress'] = $units->isNotEmpty() ? (int) round($units->avg('progress')) : 0;

                            return $section;
                        });
                    @endphp

                    <div data-module-list>
                        <div class="student-course-editor-qualification-grid" aria-label="My qualifications">
                            @foreach ($courseEditorSections as $courseEditorSection)
                                @php
                                    $qualificationModules = $courseEditorSection->learningModules;
                                    $qualificationTitleKey = \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $courseEditorSection->title));
                                    $qualificationLevelCount = match ($qualificationTitleKey) {
                                        'BARISTANCII' => 5,
                                        'BARTENDINGNCII' => 4,
                                        default => str_contains($qualificationTitleKey, 'FOODANDBEVERAGE') ? 4 : 3,
                                    };
                                    $qualificationModuleProgress = $qualificationModules->map(function ($module) use ($openedTopicIdsByModule) {
                                        $topicCount = $module->topics->count();
                                        return $topicCount
                                            ? (int) round((count($openedTopicIdsByModule[$module->id] ?? []) / $topicCount) * 100)
                                            : 0;
                                    });
                                    $qualificationProgress = $qualificationModuleProgress->isNotEmpty()
                                        ? (int) round($qualificationModuleProgress->avg())
                                        : 0;
                                @endphp
                                <button type="button" class="student-course-editor-qualification-card" data-open-qualification="{{ $courseEditorSection->id }}">
                                    <span class="student-course-editor-cover" aria-hidden="true"><i class="fas fa-book-open"></i></span>
                                    <strong>{{ $courseEditorSection->title }}</strong>
                                    <span data-qualification-progress-label="{{ $courseEditorSection->id }}">{{ $qualificationLevelCount }} {{ Illuminate\Support\Str::plural('competency', $qualificationLevelCount) }} · {{ $qualificationModules->count() }} {{ Illuminate\Support\Str::plural('item', $qualificationModules->count()) }} · {{ $qualificationProgress }}% complete</span>
                                    <span class="course-progress-track"><span class="course-progress-fill" data-qualification-progress-fill="{{ $courseEditorSection->id }}" style="width: {{ $qualificationProgress }}%"></span></span>
                                </button>
                            @endforeach
                            @if ($moduleStats->sum(fn ($section) => $section['units']->count()) > 0)
                                @php
                                    $standardModuleCount = $moduleStats->sum(fn ($section) => $section['units']->count());
                                    $standardProgress = (int) round($moduleStats->flatMap(fn ($section) => $section['units'])->avg('progress'));
                                @endphp
                                <button type="button" class="student-course-editor-qualification-card" data-open-standard-qualification>
                                    <span class="student-course-editor-cover" aria-hidden="true"><i class="fas fa-book-open"></i></span>
                                    <strong>Standard Competencies</strong>
                                    <span>3 levels · {{ $standardModuleCount }} {{ Illuminate\Support\Str::plural('item', $standardModuleCount) }} · {{ $standardProgress }}% complete</span>
                                    <span class="course-progress-track"><span class="course-progress-fill" style="width: {{ $standardProgress }}%"></span></span>
                                </button>
                            @endif
                        </div>
                    </div>

                    @if ($moduleStats->sum(fn ($section) => $section['units']->count()) > 0)
                        <section class="student-custom-course-section" data-student-standard-course-section hidden>
                            <div class="student-course-editor-qualification-tabs">
                                <button type="button" data-back-to-qualifications><i class="fas fa-arrow-left" aria-hidden="true"></i> My courses</button>
                            </div>
                            <div class="module-card-grid">
                                @foreach ($moduleStats as $section)
                                    @continue($section['slug'] === 'introduction' && $section['units']->isEmpty())
                                    <button type="button" class="module-card student-course-editor-level-card" data-open-module="{{ $section['slug'] }}" data-course-editor-type-card="{{ $section['key'] }}">
                                        <span class="module-card-cover" aria-hidden="true"><i class="fas fa-book-open"></i></span>
                                        <strong>{{ $section['title'] }}</strong>
                                        <span>{{ $section['units']->count() }} {{ Illuminate\Support\Str::plural('item', $section['units']->count()) }} · {{ $section['progress'] }}% complete</span>
                                        <span class="course-progress-track"><span class="course-progress-fill" style="width: {{ $section['progress'] }}%"></span></span>
                                    </button>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @foreach ($courseEditorSections as $courseEditorSection)
                        @php
                            $customSectionUnits = $courseEditorSection->learningModules->map(function ($unit) use ($openedTopicIdsByModule) {
                                $topicCount = $unit->topics->count();
                                $progress = $topicCount
                                    ? (int) round((count($openedTopicIdsByModule[$unit->id] ?? []) / $topicCount) * 100)
                                    : 0;

                                return ['model' => $unit, 'topicCount' => $topicCount, 'progress' => $progress];
                            });
                            $customCompetencySections = collect([
                                ['key' => 'introduction', 'title' => 'Introduction', 'slug' => 'introduction'],
                                ['key' => 'basic', 'title' => 'Basic', 'slug' => 'basic'],
                                ['key' => 'common', 'title' => 'Common', 'slug' => 'common'],
                                ['key' => 'core', 'title' => 'Core', 'slug' => 'core'],
                            ])->map(function ($section) use ($customSectionUnits, $courseEditorSection) {
                                $section['pageSlug'] = 'custom-' . $courseEditorSection->id . '-' . $section['slug'];
                                $section['units'] = $customSectionUnits->filter(
                                    fn ($unit) => $unit['model']->course_level === $section['key'],
                                );
                                $section['progress'] = $section['units']->isNotEmpty()
                                    ? (int) round($section['units']->avg('progress'))
                                    : 0;

                                return $section;
                            });
                            $courseEditorTitleKey = \Illuminate\Support\Str::upper(preg_replace('/\s+/', '', $courseEditorSection->title));
                            $isBartendingCourseEditor = $courseEditorTitleKey === 'BARTENDINGNCII';
                            $isBaristaCourseEditor = $courseEditorTitleKey === 'BARISTANCII';
                            $isFoodBeverageCourseEditor = str_contains($courseEditorTitleKey, 'FOODANDBEVERAGE');
                            $customOverviewCards = collect(\App\Support\CourseCompetencies::forQualification($courseEditorSection->title))
                                ->map(function ($definition, $index) use ($customCompetencySections, $customSectionUnits, $openedTopicIdsByModule, $courseEditorSection) {
                                    $section = $customCompetencySections->firstWhere('slug', $definition['level']);
                                    $section['units'] = $customSectionUnits
                                        ->where('model.competency_key', $definition['key'])
                                        ->map(function ($unit) use ($openedTopicIdsByModule) {
                                            $unit['progress'] = $unit['topicCount']
                                                ? (int) round((count($openedTopicIdsByModule[$unit['model']->id] ?? []) / $unit['topicCount']) * 100)
                                                : 0;

                                            return $unit;
                                        })
                                        ->values();
                                    $section['progress'] = $section['units']->isNotEmpty()
                                        ? (int) round($section['units']->avg('progress'))
                                        : 0;
                                    $section['overviewTitle'] = $definition['label'];
                                    $section['competencyKey'] = $definition['key'];
                                    $qualificationPrefix = \App\Support\CourseCompetencies::qualificationKey($courseEditorSection->title);
                                    $cardPrefix = match ($qualificationPrefix) {
                                        'BARISTANCII' => 'barista-',
                                        'BARTENDINGNCII' => 'bartending-',
                                        default => 'food-beverage-',
                                    };
                                    $section['overviewCardKey'] = $cardPrefix . ($index + 1);
                                    $section['pageSlug'] = 'custom-' . $courseEditorSection->id . '-competency-' . $definition['key'];

                                    return $section;
                                });
                            $modulePageSections = $customOverviewCards->isNotEmpty() ? $customOverviewCards : $customCompetencySections;
                        @endphp
                        <section class="student-custom-course-section" data-student-course-editor-section="{{ $courseEditorSection->id }}" hidden>
                            <nav class="student-course-editor-qualification-tabs" aria-label="Qualifications">
                                <button type="button" data-back-to-qualifications><i class="fas fa-arrow-left" aria-hidden="true"></i> My courses</button>
                            </nav>
                            <div class="module-card-grid {{ ($isBartendingCourseEditor || $isBaristaCourseEditor || $isFoodBeverageCourseEditor) ? 'module-overview-add-grid' : '' }}">
                                @foreach (($isBartendingCourseEditor || $isBaristaCourseEditor || $isFoodBeverageCourseEditor) ? $customOverviewCards : $customCompetencySections as $section)
                                    @continue($section['key'] === 'introduction' && $section['units']->isEmpty() && ! $isBartendingCourseEditor)
                                    <button type="button" class="module-card {{ $section['key'] === 'introduction' ? 'student-course-editor-intro-level' : 'student-course-editor-level-card' }}" data-open-module="{{ $section['pageSlug'] }}" data-course-editor-type-card="{{ $section['key'] }}" @isset($section['overviewCardKey']) data-course-editor-competency-card="{{ $section['overviewCardKey'] }}" @endisset>
                                        <span class="module-card-cover" aria-hidden="true"><i class="fas fa-book-open"></i></span>
                                        <strong>{{ $section['overviewTitle'] ?? $section['title'] }}</strong>
                                        <span data-competency-progress-label="{{ $section['pageSlug'] }}">{{ $section['units']->count() }} {{ Illuminate\Support\Str::plural('item', $section['units']->count()) }} · {{ $section['progress'] }}% complete</span>
                                        <span class="course-progress-track"><span class="course-progress-fill" data-competency-progress-fill="{{ $section['pageSlug'] }}" style="width: {{ $section['progress'] }}%"></span></span>
                                    </button>
                                @endforeach
                            </div>
                        </section>
                        @foreach ($modulePageSections as $section)
                            <section class="module-page student-course-editor-level-page" data-module-page="{{ $section['pageSlug'] }}" hidden>
                                <nav class="module-breadcrumb" aria-label="Breadcrumb">
                                    <span>{{ $courseEditorSection->title }} · {{ $section['overviewTitle'] ?? $section['title'] }}</span>
                                </nav>
                                <div class="student-course-editor-item-list module-unit-grid">
                                    @forelse ($section['units'] as $unit)
                                        @php
                                            $learningModule = $unit['model'];
                                            $openedTopics = $openedTopicIdsByModule[$learningModule->id] ?? [];
                                        @endphp
                                        <span hidden data-module-progress="{{ $learningModule->id }}" data-module-progress-value="{{ $unit['progress'] }}"></span>
                                        @foreach ($learningModule->topics as $topic)
                                            @php
                                                $topicType = match ($topic->type) {
                                                    'video' => 'Video',
                                                    'quiz' => 'Quiz',
                                                    default => 'File',
                                                };
                                                $topicIcon = match ($topic->type) {
                                                    'video' => 'fa-circle-play',
                                                    'quiz' => 'fa-clipboard-question',
                                                    default => 'fa-file-lines',
                                                };
                                                $topicIsOpened = in_array($topic->id, $openedTopics);
                                            @endphp
                                            <div class="student-course-editor-item-row">
                                                <span class="student-course-editor-item-icon" aria-hidden="true"><i class="fas {{ $topicIcon }}"></i></span>
                                                <span class="student-course-editor-item-title">{{ $topicType }} · {{ $topic->title }}</span>
                                                <span class="student-course-editor-item-status {{ $topicIsOpened ? 'is-done' : '' }}" data-topic-status="{{ $topic->id }}">{{ $topicIsOpened ? 'Viewed' : 'Not viewed' }}</span>
                                                <button type="button" class="student-course-editor-item-action" data-open-course="{{ $learningModule->id }}" data-open-topic-target="{{ $topic->id }}">
                                                    {{ $topic->type === 'video' ? 'Watch' : ($topicIsOpened ? 'Review' : 'Open') }}
                                                </button>
                                            </div>
                                        @endforeach
                                        @foreach (($quizzes ?? collect())->where('learning_module_id', $learningModule->id) as $quiz)
                                            @php
                                                $latestQuizAttempt = $latestQuizAttempts[$quiz->id] ?? null;
                                                $scoreAttempt = $quiz->attempt_limit === 0 ? ($bestQuizAttempts[$quiz->id] ?? $latestQuizAttempt) : $latestQuizAttempt;
                                                $quizHasPassed = in_array($quiz->id, $passedQuizIds, true);
                                                $attemptCount = (int) ($quizAttemptCounts[$quiz->id] ?? 0);
                                                $attemptLimit = $quiz->attempt_limit ?? 5;
                                                $quizAttemptsExhausted = $attemptLimit > 0 && $attemptCount >= $attemptLimit;
                                                $quizIsLocked = in_array($quiz->id, $lockedQuizIds, true);
                                                $quizLockMessage = $quizAttemptsExhausted
                                                    ? 'Not passed'
                                                    : (in_array($quiz->id, $topicsLockedQuizIds, true)
                                                        ? 'Open all topics first'
                                                        : (in_array($quiz->id, $lessonsLockedQuizIds, true) ? 'Finish required lessons first' : 'Unavailable'));
                                            @endphp
                                            <div class="student-course-editor-item-row is-quiz" data-course-editor-quiz="{{ $quiz->id }}" data-course-editor-module="{{ $learningModule->id }}" data-live-quiz-module="{{ $learningModule->id }}" data-live-quiz-key="custom-{{ $learningModule->id }}-{{ $quiz->id }}">
                                                <span class="student-course-editor-item-icon" aria-hidden="true"><i class="fas fa-clipboard-question"></i></span>
                                                <span class="student-course-editor-item-title">Quiz · {{ $quiz->title }} · {{ $quiz->questions->count() }} {{ Illuminate\Support\Str::plural('question', $quiz->questions->count()) }}{{ $scoreAttempt ? ' · ' . ($quiz->attempt_limit === 0 ? 'Highest' : 'Latest') . ' score ' . $scoreAttempt->percentage . '%' : '' }}</span>
                                                @if ($quizHasPassed)
                                                    <span class="student-course-editor-item-status is-done">Done · Passed</span>
                                                    <span class="student-course-editor-item-action is-disabled" aria-disabled="true">Passed</span>
                                                @elseif ($quizIsLocked)
                                                    <span class="student-course-editor-item-status">{{ $quizLockMessage }}</span>
                                                    <span class="student-course-editor-item-action is-disabled" aria-disabled="true">Locked</span>
                                                @else
                                                    <span class="student-course-editor-item-status {{ $latestQuizAttempt && ! $latestQuizAttempt->passed ? '' : 'is-done' }}">{{ $latestQuizAttempt && ! $latestQuizAttempt->passed ? 'Not passed' : 'Published' }}</span>
                                                    <a class="student-course-editor-item-action" href="{{ route('dashboard.student.quizzes.take', $quiz) }}">{{ $latestQuizAttempt ? 'Retake' : 'Start' }}</a>
                                                @endif
                                            </div>
                                        @endforeach
                                    @empty
                                        <div class="student-competency-empty">No courses are available in this section yet.</div>
                                    @endforelse
                                </div>
                            </section>
                        @endforeach
                    @endforeach

                    @foreach ($moduleStats as $section)
                        @continue($section['slug'] === 'introduction' && $section['units']->isEmpty())
                        <section class="module-page" data-module-page="{{ $section['slug'] }}" hidden>
                            <nav class="module-breadcrumb" aria-label="Breadcrumb">
                                <span>{{ $section['title'] }}</span>
                            </nav>
                            <div class="course-catalog-grid module-unit-grid">
                                @forelse ($section['units'] as $unit)
                                    @php
                                        $learningModule = $unit['model'];
                                        $courseTopicCount = $unit['topicCount'];
                                        $courseProgress = $unit['progress'];
                                        $unitStatus = $courseProgress >= 100 ? 'Completed' : ($courseProgress > 0 ? 'In progress' : 'Not started');
                                    @endphp
                                    <button type="button" class="course-catalog-card" data-open-module="course-{{ $learningModule->id }}">
                                        <strong>{{ $learningModule->name }}</strong>
                                        <span class="course-progress">
                                            <span class="course-progress-track"><span class="course-progress-fill" data-progress-fill="{{ $learningModule->id }}" style="width: {{ $courseProgress }}%"></span></span>
                                        </span>
                                        <span class="unit-status {{ $courseProgress >= 100 ? 'is-done' : ($courseProgress > 0 ? 'is-active' : '') }}">{{ $unitStatus }}</span>
                                        <span class="course-progress-label" data-progress-label="{{ $learningModule->id }}">{{ $courseTopicCount }} {{ Illuminate\Support\Str::plural('topic', $courseTopicCount) }} · {{ $courseProgress }}% viewed</span>
                                        @php
                                            $moduleQuizCount = ($quizzes ?? collect())->where('learning_module_id', $learningModule->id)->count();
                                        @endphp
                                        @if ($moduleQuizCount > 0)
                                            <span class="course-progress-label">{{ $moduleQuizCount }} {{ Illuminate\Support\Str::plural('published quiz', $moduleQuizCount) }}</span>
                                        @endif
                                    </button>
                                @empty
                                    <div class="student-competency-empty">No courses are available in this section yet.</div>
                                @endforelse
                            </div>
                        </section>
                        @foreach ($section['units'] as $unit)
                            @php
                                $learningModule = $unit['model'];
                                $openedTopics = $openedTopicIdsByModule[$learningModule->id] ?? [];
                                $moduleQuizzes = ($quizzes ?? collect())->where('learning_module_id', $learningModule->id);
                                $allTopicsViewed = $learningModule->topics->isNotEmpty()
                                    && $learningModule->topics->every(fn ($topic) => in_array($topic->id, $openedTopics));
                            @endphp
                            <section class="module-page" data-module-page="course-{{ $learningModule->id }}" hidden>
                                <nav class="student-course-editor-qualification-tabs" aria-label="Course navigation">
                                    <button type="button" data-open-module="{{ $section['slug'] }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ $section['title'] }}</button>
                                </nav>
                                <nav class="module-breadcrumb" aria-label="Breadcrumb">
                                    <span>{{ $learningModule->name }}</span>
                                </nav>
                                <div class="student-course-editor-item-list module-unit-grid">
                                    @foreach ($learningModule->topics as $topic)
                                        @php
                                            $topicIsOpened = in_array($topic->id, $openedTopics);
                                            $topicIcon = match ($topic->type) {
                                                'video' => 'fa-circle-play',
                                                'quiz' => 'fa-clipboard-question',
                                                default => 'fa-file-lines',
                                            };
                                        @endphp
                                        <div class="student-course-editor-item-row">
                                            <span class="student-course-editor-item-icon" aria-hidden="true"><i class="fas {{ $topicIcon }}"></i></span>
                                            <span class="student-course-editor-item-title">{{ $topic->title }}</span>
                                            <span class="student-course-editor-item-status {{ $topicIsOpened ? 'is-done' : '' }}" data-topic-status="{{ $topic->id }}">{{ $topicIsOpened ? 'Viewed' : 'Not viewed' }}</span>
                                            <button type="button" class="student-course-editor-item-action" data-open-course="{{ $learningModule->id }}" data-open-topic-target="{{ $topic->id }}">
                                                {{ $topic->type === 'video' ? 'Watch' : ($topicIsOpened ? 'Review' : 'Open') }}
                                            </button>
                                        </div>
                                    @endforeach
                                    @foreach ($moduleQuizzes as $quiz)
                                        @php
                                            $latestAttempt = $latestQuizAttempts[$quiz->id] ?? null;
                                            $scoreAttempt = $quiz->attempt_limit === 0 ? ($bestQuizAttempts[$quiz->id] ?? $latestAttempt) : $latestAttempt;
                                            $quizHasPassed = in_array($quiz->id, $passedQuizIds, true);
                                            $attemptCount = (int) ($quizAttemptCounts[$quiz->id] ?? 0);
                                            $attemptLimit = $quiz->attempt_limit ?? 5;
                                            $quizAttemptsExhausted = $attemptLimit > 0 && $attemptCount >= $attemptLimit;
                                            $quizIsLocked = ! $allTopicsViewed || in_array($quiz->id, $lockedQuizIds, true);
                                        @endphp
                                        <div class="student-course-editor-item-row is-quiz" data-live-quiz-module="{{ $learningModule->id }}" data-live-quiz-key="catalog-{{ $learningModule->id }}-{{ $quiz->id }}">
                                            <span class="student-course-editor-item-icon" aria-hidden="true"><i class="fas fa-clipboard-question"></i></span>
                                            <span class="student-course-editor-item-title">Quiz · {{ $quiz->title }} · {{ $quiz->questions->count() }} {{ Illuminate\Support\Str::plural('question', $quiz->questions->count()) }}{{ $scoreAttempt ? ' · ' . ($quiz->attempt_limit === 0 ? 'Highest' : 'Latest') . ' score ' . $scoreAttempt->percentage . '%' : '' }}</span>
                                            @if ($quizHasPassed)
                                                <span class="student-course-editor-item-status is-done">Done · Passed</span>
                                            @elseif ($quizAttemptsExhausted)
                                                <span class="student-course-editor-item-status">Not passed</span>
                                            @elseif ($quizIsLocked)
                                                <span class="student-course-editor-item-status">{{ ! $allTopicsViewed || in_array($quiz->id, $topicsLockedQuizIds, true) ? 'Open all topics first' : (in_array($quiz->id, $lessonsLockedQuizIds, true) ? 'Finish required lessons first' : 'Unavailable') }}</span>
                                            @else
                                                <a class="student-course-editor-item-action" href="{{ route('dashboard.student.quizzes.take', $quiz) }}">{{ $latestAttempt ? 'Retake' : 'Start' }}</a>
                                            @endif
                                        </div>
                                    @endforeach
                                    @if ($learningModule->topics->isEmpty() && $moduleQuizzes->isEmpty())
                                        <div class="student-competency-empty">No lessons or quizzes are available yet.</div>
                                    @endif
                                </div>
                            </section>
                        @endforeach
                    @endforeach

                    @if ($learningModules->isEmpty())
                        <p class="course-detail-empty">No courses have been uploaded yet.</p>
                    @endif
                </div>
            </div>

            @foreach ($learningModules as $learningModule)
                @php
                    $courseDeadlines = ($deadlines ?? collect())->filter(fn ($deadline) => $deadline->type === 'Module' && $deadline->title === $learningModule->name);
                    $quizTopics = $learningModule->topics->where('type', 'quiz');
                    $moduleQuizzes = ($quizzes ?? collect())->where('learning_module_id', $learningModule->id);
                    $openedTopicIds = $openedTopicIdsByModule[$learningModule->id] ?? [];
                    $completedTopicIds = $completedTopicIdsByModule[$learningModule->id] ?? [];
                    $courseTopicCount = $learningModule->topics->count();
                    $courseProgress = $courseTopicCount ? (int) round((count($openedTopicIds) / $courseTopicCount) * 100) : 0;
                    $courseQualification = $learningModule->courseEditorSection?->title ?? 'Standard Competencies';
                    $courseLevel = $learningModule->type_label;
                    $coursePage = $learningModule->courseEditorSection
                        ? 'custom-' . $learningModule->courseEditorSection->id . '-' . $learningModule->course_level
                        : 'course-' . $learningModule->id;
                @endphp
                    <div class="student-course-reader-view" data-course-detail="{{ $learningModule->id }}" data-course-qualification="{{ $courseQualification }}" data-course-level="{{ $courseLevel }}" data-course-page="{{ $coursePage }}" hidden>
                        <button type="button" class="course-detail-back" data-back-to-courses><i class="fas fa-arrow-left" aria-hidden="true"></i> My courses</button>
                    <div class="course-detail-header">
                        <h2>{{ $learningModule->name }}</h2>
                        <p>{{ $learningModule->instructor?->name ?? $learningModule->type_label }} · {{ $courseTopicCount }} topics</p>
                        <span class="course-progress">
                            <span class="course-progress-track"><span class="course-progress-fill" data-progress-fill="{{ $learningModule->id }}" style="width: {{ $courseProgress }}%"></span></span>
                            <span class="course-progress-label" data-progress-label="{{ $learningModule->id }}">{{ $courseProgress }}% viewed</span>
                        </span>
                    </div>
                    <div class="course-detail-tabs" role="tablist" aria-label="{{ $learningModule->name }} content">
                        <button type="button" class="course-detail-tab" role="tab" aria-selected="true" data-course-tab="lessons">Lessons</button>
                        <button type="button" class="course-detail-tab" role="tab" aria-selected="false" data-course-tab="quizzes">Quiz</button>
                        <button type="button" class="course-detail-tab" role="tab" aria-selected="false" data-course-tab="videos">Video</button>
                    </div>

                    <div class="course-detail-content">
                        <section class="course-detail-panel" role="tabpanel" data-course-tab-panel="lessons">
                            @php
                                $upNextTopicId = optional($learningModule->topics->first(fn ($candidate) => ! in_array($candidate->id, $openedTopicIds)))->id;
                                $allTopicsViewed = $courseTopicCount > 0 && $upNextTopicId === null;
                            @endphp
                            <div class="unit-topic-list">
                                @forelse ($learningModule->topics as $topicIndex => $topic)
                                    @php
                                        $topicIsOpened = in_array($topic->id, $openedTopicIds);
                                        $topicIsUpNext = $topic->id === $upNextTopicId;
                                        $topicMark = $topicIsOpened ? '<i class="fas fa-check" aria-hidden="true"></i>' : ($topicIsUpNext ? '<i class="fas fa-play" aria-hidden="true"></i>' : '<i class="far fa-circle" aria-hidden="true"></i>');
                                    @endphp
                                    <button type="button" class="unit-topic-row {{ $topicIsUpNext ? 'is-next' : '' }}" data-open-topic="{{ $topic->id }}" data-progress-url="{{ route('dashboard.student.topics.open', $topic, false) }}" aria-expanded="false">
                                        <span class="unit-topic-mark" aria-hidden="true">{!! $topicMark !!}</span>
                                        <span class="course-topic-title">Topic {{ $topicIndex + 1 }}: {{ $topic->title }}</span>
                                        <span class="course-topic-state {{ $topicIsOpened ? 'is-opened' : ($topicIsUpNext ? 'is-first' : '') }}">{{ $topicIsOpened ? 'Viewed' : ($topicIsUpNext ? 'Up next' : 'Available') }}</span>
                                    </button>
                                @empty
                                    <p class="course-detail-empty">No topics have been added to this course yet.</p>
                                @endforelse

                                @foreach ($moduleQuizzes as $quiz)
                                    @php
                                        $latestAttempt = $latestQuizAttempts[$quiz->id] ?? null;
                                        $scoreAttempt = $quiz->attempt_limit === 0 ? ($bestQuizAttempts[$quiz->id] ?? $latestAttempt) : $latestAttempt;
                                        $quizHasPassed = in_array($quiz->id, $passedQuizIds, true);
                                        $attemptCount = (int) ($quizAttemptCounts[$quiz->id] ?? 0);
                                        $attemptLimit = $quiz->attempt_limit ?? 5;
                                        $quizAttemptsExhausted = $attemptLimit > 0 && $attemptCount >= $attemptLimit;
                                        $quizIsLocked = ! $allTopicsViewed || in_array($quiz->id, $lockedQuizIds, true);
                                    @endphp
                                    @if ($quizHasPassed)
                                        <div class="unit-topic-row is-locked is-quiz" aria-disabled="true" data-live-quiz-module="{{ $learningModule->id }}" data-live-quiz-key="lesson-{{ $learningModule->id }}-{{ $quiz->id }}">
                                            <span class="unit-topic-mark" aria-hidden="true"><i class="fas fa-check"></i></span>
                                            <span class="course-topic-title">{{ $quiz->title }} · {{ $quiz->questions->count() }} questions{{ $scoreAttempt ? ' · ' . ($quiz->attempt_limit === 0 ? 'Highest' : 'Last') . ' score ' . $scoreAttempt->percentage . '%' : '' }}</span>
                                            <span class="course-topic-state is-opened">Done · Passed</span>
                                        </div>
                                    @elseif ($quizAttemptsExhausted)
                                        <div class="unit-topic-row is-locked is-quiz" aria-disabled="true" data-live-quiz-module="{{ $learningModule->id }}" data-live-quiz-key="lesson-{{ $learningModule->id }}-{{ $quiz->id }}">
                                            <span class="unit-topic-mark" aria-hidden="true"><i class="fas fa-circle-exclamation"></i></span>
                                            <span class="course-topic-title">{{ $quiz->title }} · {{ $quiz->questions->count() }} questions{{ $scoreAttempt ? ' · ' . ($quiz->attempt_limit === 0 ? 'Highest' : 'Last') . ' score ' . $scoreAttempt->percentage . '%' : '' }}</span>
                                            <span class="course-topic-state">Not passed</span>
                                        </div>
                                    @elseif ($quizIsLocked)
                                        <div class="unit-topic-row is-locked" aria-disabled="true" data-live-quiz-module="{{ $learningModule->id }}" data-live-quiz-key="lesson-{{ $learningModule->id }}-{{ $quiz->id }}">
                                            <span class="unit-topic-mark" aria-hidden="true"><i class="fas fa-lock"></i></span>
                                            <span class="course-topic-title">{{ $quiz->title }}</span>
                                            <span class="course-topic-state">{{ ! $allTopicsViewed || in_array($quiz->id, $topicsLockedQuizIds, true) ? 'Open all topics first' : (in_array($quiz->id, $lessonsLockedQuizIds, true) ? 'Finish lessons first' : 'Unavailable') }}</span>
                                        </div>
                                    @else
                                        <a href="{{ route('dashboard.student.quizzes.take', $quiz) }}" class="unit-topic-row is-quiz" data-live-quiz-module="{{ $learningModule->id }}" data-live-quiz-key="lesson-{{ $learningModule->id }}-{{ $quiz->id }}">
                                            <span class="unit-topic-mark" aria-hidden="true"><i class="fas fa-clipboard-question"></i></span>
                                            <span class="course-topic-title">{{ $quiz->title }} · {{ $quiz->questions->count() }} questions{{ $latestAttempt ? ' · Last score ' . $latestAttempt->percentage . '%' : '' }}</span>
                                            <span class="course-topic-state is-first">{{ $latestAttempt ? 'Retake' : 'Start' }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                            @if ($moduleQuizzes->isNotEmpty() && ! $allTopicsViewed)
                                <p class="unit-quiz-hint" data-live-quiz-module="{{ $learningModule->id }}" data-live-quiz-key="hint-{{ $learningModule->id }}">Open every topic in this course before starting the quiz.</p>
                            @endif
                        </section>

                        <section class="course-detail-panel" role="tabpanel" data-course-tab-panel="quizzes" hidden>
                            @foreach ($courseDeadlines as $deadline)
                                <div class="deadline-item">
                                    <span class="deadline-date"><small>{{ $deadline->deadline_at->format('M') }}</small>{{ $deadline->deadline_at->format('d') }}</span>
                                    <span class="deadline-details"><strong>{{ $deadline->title }}</strong><span>Due {{ $deadline->deadline_at->format('M d, Y g:i A') }}</span></span>
                                </div>
                            @endforeach
                            @foreach ($quizTopics as $topic)
                                <div class="deadline-item">
                                    <span class="learning-path-icon"><i class="fas fa-clipboard-question" aria-hidden="true"></i></span>
                                    <span class="deadline-details"><strong>{{ $topic->title }}</strong><span>Quiz topic</span></span>
                                    <a href="#quizzes" data-student-panel="quizzes" class="btn btn-outline-primary ms-auto">View quizzes</a>
                                </div>
                            @endforeach
                            @foreach ($moduleQuizzes as $quiz)
                                @php
                                    $latestAttempt = $latestQuizAttempts[$quiz->id] ?? null;
                                    $scoreAttempt = $quiz->attempt_limit === 0 ? ($bestQuizAttempts[$quiz->id] ?? $latestAttempt) : $latestAttempt;
                                    $quizHasPassed = in_array($quiz->id, $passedQuizIds, true);
                                    $attemptCount = (int) ($quizAttemptCounts[$quiz->id] ?? 0);
                                    $attemptLimit = $quiz->attempt_limit ?? 5;
                                    $quizAttemptsExhausted = $attemptLimit > 0 && $attemptCount >= $attemptLimit;
                                    $incompletePrerequisites = $incompletePrerequisitesByQuiz[$quiz->id] ?? collect();
                                @endphp
                                <div class="deadline-item" data-live-quiz-module="{{ $learningModule->id }}" data-live-quiz-key="tab-{{ $learningModule->id }}-{{ $quiz->id }}">
                                    <span class="learning-path-icon"><i class="fas fa-clipboard-question" aria-hidden="true"></i></span>
                                    <span class="deadline-details">
                                        <strong>{{ $quiz->title }}</strong>
                                        <span>{{ $quiz->questions->count() }} questions
                                            @if ($quiz->deadline_at)
                                                · Submit by {{ $quiz->deadline_at->format('M d, Y g:i A') }}
                                            @endif
                                            @if ($scoreAttempt)
                                                · {{ $quiz->attempt_limit === 0 ? 'Highest' : 'Latest' }} score {{ $scoreAttempt->percentage }}%
                                            @endif
                                            @if ($quizHasPassed)
                                                <span class="d-block text-success">Done · Passed</span>
                                            @endif
                                            @if ($incompletePrerequisites->isNotEmpty())
                                                <span class="d-block text-warning">Locked: finish lesson first — {{ $incompletePrerequisites->implode(', ') }}</span>
                                            @endif
                                            @if (in_array($quiz->id, $topicsLockedQuizIds, true))
                                                <span class="d-block text-warning">Locked: open every topic in this course first.</span>
                                            @endif
                                        </span>
                                    </span>
                                    @if ($quizHasPassed)
                                        <span class="badge bg-success ms-auto">Done · Passed</span>
                                    @elseif ($quizAttemptsExhausted)
                                        <span class="badge bg-danger ms-auto">Not passed</span>
                                    @elseif (in_array($quiz->id, $lockedQuizIds, true))
                                        <span class="badge bg-warning text-dark ms-auto">
                                            {{ in_array($quiz->id, $topicsLockedQuizIds, true) ? 'Open all topics first' : (in_array($quiz->id, $lessonsLockedQuizIds, true) ? 'Locked: finish lesson first' : ($quiz->deadline_at && $quiz->deadline_at->isPast() ? 'Locked: deadline passed' : 'Unavailable')) }}
                                        </span>
                                    @else
                                        <a href="{{ route('dashboard.student.quizzes.take', $quiz) }}" class="btn btn-outline-primary ms-auto">
                                            {{ $latestAttempt ? 'Retake quiz' : 'Start quiz' }}
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                            @if ($courseDeadlines->isEmpty() && $quizTopics->isEmpty() && $moduleQuizzes->isEmpty())
                                <p class="course-detail-empty">No quizzes are linked to this course yet.</p>
                            @endif
                        </section>

                        <section class="course-detail-panel" role="tabpanel" data-course-tab-panel="videos" hidden>
                            <div class="tutorial-grid">
                                @forelse ($tutorialVideos ?? [] as $tutorialVideo)
                                    <article class="tutorial-card">
                                        <div class="ratio ratio-16x9 mb-3">
                                            <iframe src="{{ preg_replace('/^https?:\/\/(www\.)?youtube\.com\/watch\?v=/', 'https://www.youtube.com/embed/', preg_replace('/^https?:\/\/(www\.)?youtu\.be\//', 'https://www.youtube.com/embed/', $tutorialVideo->youtube_url)) }}" title="{{ $tutorialVideo->title }}" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                        </div>
                                        <h4>{{ $tutorialVideo->title }}</h4>
                                        <div class="tutorial-meta">{{ $tutorialVideo->duration_minutes }} minutes</div>
                                        <p>{{ $tutorialVideo->description }}</p>
                                    </article>
                                @empty
                                    <p class="course-detail-empty">No video tutorials are available yet.</p>
                                @endforelse
                            </div>
                        </section>
                    </div>

                    <div id="course-lesson-reader-{{ $learningModule->id }}" class="course-lesson-reader student-course-reader" data-course-lesson-reader hidden>
                        @foreach ($learningModule->topics as $topicIndex => $topic)
                            @php
                                $topicTotal = $learningModule->topics->count();
                                $topicPosition = $topicIndex + 1;
                                $nextTopic = $learningModule->topics->get($topicPosition);
                                $topicIsCompleted = in_array($topic->id, $completedTopicIds, true);
                                $lessonPdfPath = $topic->lesson_pdf_path
                                    ?? ($learningModule->content_type === 'pdf' && $learningModule->file_path && !($topic->content_type === 'text' && $topic->content)
                                        ? $learningModule->file_path
                                        : null);
                                $topicVideos = collect();
                                if ($topic->type === 'video') {
                                    $topicVideoMatches = [];
                                    preg_match('~(?:youtu\.be/|youtube\.com/watch\?v=)([A-Za-z0-9_-]{11})~', $topic->content ?? '', $topicVideoMatches);
                                    if (! empty($topicVideoMatches[1])) {
                                        $topicVideos = collect([(object) [
                                            'id' => 'topic-' . $topic->id,
                                            'title' => $topic->title,
                                            'youtube_url' => $topic->content,
                                        ]]);
                                    } else {
                                        $normalizedTopicTitle = \Illuminate\Support\Str::lower(trim($topic->title));
                                        $matchingVideos = ($tutorialVideos ?? collect())->filter(function ($video) use ($normalizedTopicTitle) {
                                            return \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($video->title), $normalizedTopicTitle);
                                        });
                                        $topicVideos = $matchingVideos->isNotEmpty() ? $matchingVideos : ($tutorialVideos ?? collect());
                                    }
                                }
                            @endphp
                            <article class="course-lesson-screen" data-course-lesson="{{ $topic->id }}" data-progress-url="{{ route('dashboard.student.topics.open', $topic, false) }}" hidden>
                                @php
                                    $readerTopicType = match ($topic->type) {
                                        'video' => 'Video',
                                        'quiz' => 'Quiz',
                                        default => 'File',
                                    };
                                    $readerTopicIcon = match ($topic->type) {
                                        'video' => 'fa-circle-play',
                                        'quiz' => 'fa-clipboard-question',
                                        default => 'fa-file-lines',
                                    };
                                @endphp
                                <header class="student-course-reader-heading">
                                    <div class="student-course-reader-heading-actions">
                                        <button type="button" class="student-course-reader-back" data-back-to-lessons>
                                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                                            Back to {{ $courseQualification }} › {{ $courseLevel }}
                                        </button>
                                        <button type="button" class="student-course-reader-fullscreen" data-toggle-reader-fullscreen aria-controls="course-lesson-reader-{{ $learningModule->id }}" aria-pressed="false" aria-label="Enter full screen">
                                            <i class="fas fa-expand" data-fullscreen-icon aria-hidden="true"></i>
                                            <span data-fullscreen-label>Full screen</span>
                                        </button>
                                    </div>
                                    <div class="student-course-reader-meta">
                                        <span>{{ $courseQualification }}</span>
                                        <span aria-hidden="true">·</span>
                                        <span><i class="fas {{ $readerTopicIcon }}" aria-hidden="true"></i> {{ $readerTopicType }}</span>
                                        <span aria-hidden="true">·</span>
                                        <span>Item {{ $topicPosition }} of {{ $topicTotal }}</span>
                                    </div>
                                    <h1>{{ $topic->title }}</h1>
                                </header>
                                <div class="course-lesson-stage">
                                    @if ($topic->type === 'video')
                                        @if ($topicVideos->isNotEmpty())
                                            <div class="course-lesson-video-options" data-video-options>
                                                @foreach ($topicVideos as $tutorialVideo)
                                                    @php
                                                        preg_match('~(?:youtu\.be/|youtube\.com/watch\?v=)([A-Za-z0-9_-]{11})~', $tutorialVideo->youtube_url, $youtubeMatches);
                                                        $youtubeVideoId = $youtubeMatches[1] ?? null;
                                                    @endphp
                                                    @if ($youtubeVideoId)
                                                        <button type="button" class="course-lesson-video-choice" data-play-video="{{ $tutorialVideo->id }}" aria-label="Play {{ $tutorialVideo->title }}">
                                                            <span class="course-lesson-video-thumb">
                                                                <img src="https://img.youtube.com/vi/{{ $youtubeVideoId }}/hqdefault.jpg" alt="{{ $tutorialVideo->title }} video cover" loading="lazy">
                                                                <span class="course-lesson-video-play"><i class="fas fa-play" aria-hidden="true"></i></span>
                                                            </span>
                                                            <span class="course-lesson-video-title">{{ $tutorialVideo->title }}</span>
                                                        </button>
                                                    @endif
                                                @endforeach
                                            </div>
                                            @foreach ($topicVideos as $tutorialVideo)
                                                @php
                                                    preg_match('~(?:youtu\.be/|youtube\.com/watch\?v=)([A-Za-z0-9_-]{11})~', $tutorialVideo->youtube_url, $youtubeMatches);
                                                    $youtubeVideoId = $youtubeMatches[1] ?? null;
                                                @endphp
                                                @if ($youtubeVideoId)
                                                    <div class="course-lesson-video-player" data-video-player="{{ $tutorialVideo->id }}" hidden>
                                                        <iframe data-src="https://www.youtube.com/embed/{{ $youtubeVideoId }}?rel=0" title="{{ $tutorialVideo->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            <p class="course-lesson-empty-state">No video tutorials are available for this topic yet.</p>
                                        @endif
                                    @elseif ($topic->type === 'quiz')
                                        <div class="course-lesson-empty-state">
                                            <i class="fas fa-clipboard-question fa-2x" aria-hidden="true"></i>
                                            <p class="mb-2">This topic is a quiz. Continue to this module's Quiz tab to start it.</p>
                                            <button type="button" class="btn btn-outline-primary" data-view-module-quizzes>View module quizzes</button>
                                            <p class="text-danger small mt-2" data-topic-open-error role="alert" hidden></p>
                                        </div>
                                    @elseif ($lessonPdfPath)
                                        <div class="course-lesson-pdf-viewer" data-pdf-viewer data-pdf-url="{{ '/storage/' . $lessonPdfPath }}" data-completion-url="{{ route('dashboard.student.topics.complete', $topic, false) }}" data-lesson-completed="{{ $topicIsCompleted ? 'true' : 'false' }}" aria-label="{{ $topic->title }} lesson PDF">
                                            <button type="button" class="course-lesson-pdf-fullscreen-close" data-pdf-fullscreen-close aria-label="Close full-screen PDF">
                                                <i class="fas fa-xmark" aria-hidden="true"></i>
                                            </button>
                                            <div class="course-lesson-pdf-canvas-area">
                                                <canvas data-pdf-canvas aria-label="{{ $topic->title }} PDF page"></canvas>
                                            </div>
                                            <div class="course-lesson-pdf-controls" aria-label="PDF page controls">
                                                <button type="button" data-pdf-previous aria-label="Previous PDF page" disabled>
                                                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                                                </button>
                                                <span class="course-lesson-pdf-page-status" data-pdf-page-status aria-live="polite">Loading PDF...</span>
                                                <button type="button" data-pdf-next aria-label="Next PDF page" disabled>
                                                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                                </button>
                                                <span class="course-lesson-pdf-fullscreen-counter" data-pdf-fullscreen-counter aria-live="polite">1 / 1</span>
                                            </div>
                                            <div class="course-lesson-pdf-progress" data-pdf-progress aria-hidden="true"><span data-pdf-progress-fill></span></div>
                                            <p class="course-lesson-pdf-toast" data-pdf-toast role="status" aria-live="polite" hidden></p>
                                            <p class="course-lesson-pdf-rotate-hint"><i class="fas fa-rotate" aria-hidden="true"></i> Rotate for a bigger view</p>
                                            <p class="course-lesson-pdf-error" data-pdf-error role="alert" hidden></p>
                                        </div>
                                    @elseif ($topic->content_type === 'text' && $topic->content)
                                        <div class="course-lesson-copy">{{ $topic->content }}</div>
                                    @elseif ($learningModule->content_type === 'text')
                                        <div class="course-lesson-copy">{{ $learningModule->description }}</div>
                                    @elseif ($learningModule->content_type === 'photo' && $learningModule->file_path)
                                        <img src="{{ asset('storage/' . $learningModule->file_path) }}" alt="{{ $learningModule->name }} learning material">
                                    @elseif ($learningModule->content_type === 'video' && $learningModule->file_path)
                                        <video controls preload="metadata" class="w-100" aria-label="{{ $learningModule->name }} lesson video"><source src="{{ asset('storage/' . $learningModule->file_path) }}"></video>
                                    @elseif ($learningModule->content_type === 'ppt' && $learningModule->file_path)
                                        <a class="btn btn-outline-primary" href="{{ asset('storage/' . $learningModule->file_path) }}" target="_blank" rel="noopener">Open {{ $learningModule->original_filename ?: 'PowerPoint file' }}</a>
                                    @else
                                        <p class="course-lesson-empty-state">Your instructor has not added lesson content yet.</p>
                                    @endif
                                </div>
                                <div class="student-course-reader-actions" aria-label="Lesson topic navigation">
                                    @if ($topicIndex > 0)
                                        <button type="button" class="student-course-reader-action" data-prev-topic="{{ $learningModule->topics->get($topicIndex - 1)->id }}">
                                            <i class="fas fa-arrow-left" aria-hidden="true"></i> Previous
                                        </button>
                                    @else
                                        <button type="button" class="student-course-reader-action" disabled>
                                            <i class="fas fa-arrow-left" aria-hidden="true"></i> Previous
                                        </button>
                                    @endif
                                    @if ($topic->type !== 'quiz')
                                        <button type="button" class="student-course-reader-action is-done {{ $topicIsCompleted ? 'is-complete' : '' }}" data-mark-topic-complete data-completion-url="{{ route('dashboard.student.topics.complete', $topic, false) }}" @if ($lessonPdfPath && ! $topicIsCompleted) hidden @endif @if ($topicIsCompleted) disabled @endif>
                                            <i class="fas fa-check" aria-hidden="true"></i> {{ $topicIsCompleted ? 'Done' : 'Mark done' }}
                                        </button>
                                    @endif
                                    @if ($topic->type === 'lesson' && $lessonPdfPath)
                                        <a href="{{ '/storage/' . $lessonPdfPath }}" download data-pdf-download class="student-course-reader-action course-lesson-pdf-action" aria-label="Download PDF" title="Download lesson PDF"><i class="fas fa-download" aria-hidden="true"></i> Download</a>
                                    @endif
                                    @if ($nextTopic)
                                        <button type="button" class="student-course-reader-action is-next" data-next-topic="{{ $nextTopic->id }}" @if ($topic->type !== 'quiz') data-completion-url="{{ route('dashboard.student.topics.complete', $topic, false) }}" @endif @if ($lessonPdfPath && ! $topicIsCompleted) hidden @endif>
                                            Next <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                        </button>
                                    @elseif ($moduleQuizzes->isNotEmpty())
                                        <button type="button" class="student-course-reader-action is-next" data-next-module-quizzes @if ($topic->type !== 'quiz') data-completion-url="{{ route('dashboard.student.topics.complete', $topic, false) }}" @endif @if ($lessonPdfPath && ! $topicIsCompleted) hidden @endif>
                                            Next <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                        </button>
                                    @elseif ($topic->type !== 'quiz')
                                        <button type="button" class="student-course-reader-action is-next" data-finish-topic data-completion-url="{{ route('dashboard.student.topics.complete', $topic, false) }}" @if ($lessonPdfPath && ! $topicIsCompleted) hidden @endif>
                                            Finish <i class="fas fa-check" aria-hidden="true"></i>
                                        </button>
                                    @else
                                        <button type="button" class="student-course-reader-action is-next" disabled>
                                            Next <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                    <span class="text-danger small" data-completion-error role="alert" hidden></span>
                                    @if ($nextTopic)
                                        <span class="visually-hidden" aria-live="polite" data-lesson-navigation-status></span>
                                    @endif
                                </div>
                                @if ($lessonPdfPath && ! $topicIsCompleted)
                                    <p class="course-lesson-meta mt-2" data-pdf-completion-notice>View every PDF page with the page controls before moving to the next topic.</p>
                                @endif
                                @if ($topic->type === 'lesson' && $topic->lesson_text)
                                    <div class="course-lesson-description">{{ $topic->lesson_text }}</div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </section>

        <section id="tutorials" class="student-panel tutorials-section" data-student-section="tutorials">
            <h2 class="section-title">
                <i class="fas fa-video"></i>
                Video Tutorials
            </h2>

            <div class="tutorial-grid">
                @foreach ($tutorialVideos ?? [] as $tutorialVideo)
                    <div class="tutorial-card" id="tutorial-{{ $tutorialVideo->id }}" data-notification-item>
                        <div class="ratio ratio-16x9 mb-3">
                            <iframe src="{{ preg_replace('/^https?:\/\/(www\.)?youtube\.com\/watch\?v=/', 'https://www.youtube.com/embed/', preg_replace('/^https?:\/\/(www\.)?youtu\.be\//', 'https://www.youtube.com/embed/', $tutorialVideo->youtube_url)) }}" title="{{ $tutorialVideo->title }}" allowfullscreen></iframe>
                        </div>
                        <h4>{{ $tutorialVideo->title }}</h4>
                        <div class="tutorial-meta">{{ $tutorialVideo->duration_minutes }} minutes</div>
                        <p>{{ $tutorialVideo->description }}</p>
                    </div>
                @endforeach

                @if (($tutorialVideos ?? collect())->isEmpty())
                    <p class="text-muted mb-0">No video tutorials are available yet.</p>
                @endif
            </div>
        </section>

        <section id="quizzes" class="student-panel quiz-section" data-student-section="quizzes">
            <h2 class="section-title">
                <i class="fas fa-clipboard-question"></i>
                Quizzes
            </h2>

            <div class="quiz-grid">
                @foreach ($quizzes ?? [] as $quiz)
                    @php
                        $quizLocked = in_array($quiz->id, $lockedQuizIds, true);
                        $latestAttempt = $latestQuizAttempts[$quiz->id] ?? null;
                        $scoreAttempt = $quiz->attempt_limit === 0 ? ($bestQuizAttempts[$quiz->id] ?? $latestAttempt) : $latestAttempt;
                        $quizHasPassed = in_array($quiz->id, $passedQuizIds, true);
                        $attemptCount = (int) ($quizAttemptCounts[$quiz->id] ?? 0);
                        $attemptLimit = $quiz->attempt_limit ?? 5;
                        $quizAttemptsExhausted = $attemptLimit > 0 && $attemptCount >= $attemptLimit;
                        $incompletePrerequisites = $incompletePrerequisitesByQuiz[$quiz->id] ?? collect();
                    @endphp
                    <div class="quiz-card" id="quiz-{{ $quiz->id }}" data-notification-item data-live-quiz-module="{{ $quiz->learning_module_id }}" data-live-quiz-key="card-{{ $quiz->id }}">
                        <div class="quiz-icon"><i class="fas fa-clipboard-question"></i></div>
                        <h4>{{ $quiz->title }}</h4>
                        <div class="quiz-meta">
                            Passing score: {{ $quiz->passing_score }}%
                            <br>Module: {{ $quiz->learningModule?->name ?? 'Module unavailable' }}
                            <br>{{ $quiz->questions->count() }} questions
                            @if ($quiz->deadline_at)
                                <br>Deadline: {{ $quiz->deadline_at->format('M d, Y g:i A') }}
                            @endif
                        </div>
                        @if ($scoreAttempt)
                            <p class="text-muted">{{ $quiz->attempt_limit === 0 ? 'Highest' : 'Latest' }} score: {{ $scoreAttempt->percentage }}%{{ $scoreAttempt->passed ? ' (Passed)' : ' (Not passed)' }}</p>
                        @endif
                        @if (! $quizHasPassed && $quizAttemptsExhausted)
                            <p class="text-danger">Not passed after {{ $attemptLimit }} attempts.</p>
                        @endif
                        @if ($incompletePrerequisites->isNotEmpty())
                            <p class="text-warning">Locked: finish lesson first — {{ $incompletePrerequisites->implode(', ') }}</p>
                        @endif
                        @if (in_array($quiz->id, $topicsLockedQuizIds, true))
                            <p class="text-warning">Locked: open every topic in this course before starting this quiz.</p>
                        @endif
                        <p class="text-muted">Attempts used: {{ $attemptLimit === 0 ? $attemptCount.' of Unlimited' : $attemptCount.' of '.$attemptLimit }}</p>
                        <div class="quiz-actions">
                            @if ($quizHasPassed)
                                <span class="badge bg-success">Done · Passed</span>
                            @elseif ($quizAttemptsExhausted)
                                <span class="badge bg-danger">Not passed</span>
                            @elseif ($quizLocked)
                                <button type="button" class="btn btn-secondary" disabled>
                                    <i class="fas fa-lock"></i>
                                    @if (in_array($quiz->id, $lessonsLockedQuizIds, true))
                                        Locked: finish lesson first
                                    @elseif (in_array($quiz->id, $topicsLockedQuizIds, true))
                                        Open all course topics first
                                    @elseif ($quiz->deadline_at && $quiz->deadline_at->isPast())
                                        Locked: deadline passed
                                    @else
                                        Quiz Unavailable
                                    @endif
                                </button>
                            @else
                                <a href="{{ route('dashboard.student.quizzes.take', $quiz) }}" class="btn btn-primary">
                                    <i class="fas fa-up-right-from-square"></i> {{ $latestAttempt ? 'Retake Quiz' : 'Start Quiz' }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if (($quizzes ?? collect())->isEmpty())
                    <p class="text-muted mb-0">No quizzes are available yet.</p>
                @endif
            </div>
        </section>

        <section id="profile" class="student-panel module-card" data-student-section="profile">
            <div class="module-header">
                <h2 class="module-title"><i class="fas fa-user"></i> Student Profile</h2>
            </div>
            <div class="module-body">
                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">Please correct the highlighted fields.</div>
                @endif
                <form method="POST" action="{{ route('student.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="student-profile-name" class="form-label">Name</label>
                        <input id="student-profile-name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" maxlength="255" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="student-profile-email" class="form-label">Email</label>
                        <input id="student-profile-email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" maxlength="255" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <span class="form-label d-block">Assigned batch{{ ($studentBatches ?? collect())->count() === 1 ? '' : 'es' }}</span>
                        @forelse ($studentBatches ?? collect() as $studentBatch)
                            <p class="form-control-plaintext mb-1">
                                {{ $studentBatch->name }}
                                @if ($studentBatch->instructor)
                                    <span class="text-muted">· {{ $studentBatch->instructor->name }}</span>
                                @endif
                            </p>
                        @empty
                            <p class="form-control-plaintext text-muted mb-0">No batch assigned</p>
                        @endforelse
                        <small class="form-text text-muted">Your instructor manages batch assignments.</small>
                    </div>
                    <p class="mb-3"><strong>Account Type:</strong> Student</p>
                    <button type="submit" class="btn btn-primary">Save profile</button>
                </form>
                <hr class="my-4">
                <h3 class="h5 mb-3">Change password</h3>
                <form method="POST" action="{{ route('student.profile.password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="student-current-password" class="form-label">Current password</label>
                        <input id="student-current-password" name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="student-new-password" class="form-label">New password</label>
                        <input id="student-new-password" name="new_password" type="password" class="form-control @error('new_password') is-invalid @enderror" autocomplete="new-password" required>
                        @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="form-text text-muted">Use at least 8 characters with an uppercase letter, a lowercase letter, a number, and a symbol.</small>
                    </div>
                    <div class="mb-3">
                        <label for="student-new-password-confirmation" class="form-label">Confirm new password</label>
                        <input id="student-new-password-confirmation" name="new_password_confirmation" type="password" class="form-control @error('new_password') is-invalid @enderror" autocomplete="new-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update password</button>
                </form>
            </div>
        </section>
    </main>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const panelLinks = document.querySelectorAll('[data-student-panel]');
        const panels = document.querySelectorAll('[data-student-section]');
        const dashboardHeader = document.getElementById('studentDashboardHeader');

        function showPanel(panelName) {
            const panelNames = [panelName];
            const selectedPanels = panelNames.map(function (name) {
                return document.querySelector('[data-student-section="' + name + '"]');
            }).filter(Boolean);
            if (!selectedPanels.length) {
                return;
            }

            panels.forEach(function (panel) {
                panel.style.display = selectedPanels.includes(panel) ? '' : 'none';
            });
            dashboardHeader.style.display = panelName === 'dashboard' ? '' : 'none';
            panelLinks.forEach(function (link) {
                const active = link.dataset.studentPanel === panelName;
                link.classList.toggle('active', active);
                if (active) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
            document.querySelectorAll('.sidebar-nav a').forEach(function (link) {
                const active = link.dataset.studentPanel === panelName;
                link.classList.toggle('active', active);
                if (active) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        const courseCatalog = document.querySelector('[data-course-catalog]');
        const courseDetails = Array.from(document.querySelectorAll('[data-course-detail]'));
        const quizDashboard = document.querySelector('[data-quiz-refresh-dashboard]');
        const quizRefreshError = document.querySelector('[data-quiz-refresh-error]');
        const failedQuizRefreshes = new Set();
        let quizRefreshQueue = Promise.resolve();

        function refreshQuizViews(moduleId) {
            moduleId = String(moduleId);
            if (!Array.from(document.querySelectorAll('[data-live-quiz-module]')).some(function (element) {
                return element.dataset.liveQuizModule === moduleId;
            })) {
                return;
            }

            quizRefreshQueue = quizRefreshQueue.then(function () {
                return fetch(quizDashboard.dataset.quizRefreshUrl, {
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: { 'Accept': 'text/html' }
                }).then(function (response) {
                    if (!response.ok || response.redirected) {
                        throw new Error('Could not load current quiz availability.');
                    }
                    return response.text();
                }).then(function (html) {
                    const updatedDashboard = new DOMParser().parseFromString(html, 'text/html');
                    if (!updatedDashboard.querySelector('[data-quiz-refresh-dashboard]')) {
                        throw new Error('The student dashboard was not returned.');
                    }

                    const updatedViews = new Map(Array.from(updatedDashboard.querySelectorAll('[data-live-quiz-module]'))
                        .filter(function (element) { return element.dataset.liveQuizModule === moduleId; })
                        .map(function (element) { return [element.dataset.liveQuizKey, element]; }));
                    document.querySelectorAll('[data-live-quiz-module]').forEach(function (element) {
                        if (element.dataset.liveQuizModule !== moduleId) {
                            return;
                        }
                        const updated = updatedViews.get(element.dataset.liveQuizKey);
                        if (updated) {
                            element.replaceWith(updated);
                        } else {
                            element.remove();
                        }
                    });
                    failedQuizRefreshes.delete(moduleId);
                    quizRefreshError.hidden = failedQuizRefreshes.size === 0;
                });
            }).catch(function (error) {
                console.error('Could not update quiz availability.', error);
                failedQuizRefreshes.add(moduleId);
                quizRefreshError.hidden = false;
            });
        }

        document.querySelector('[data-retry-quiz-refresh]').addEventListener('click', function () {
            Array.from(failedQuizRefreshes).forEach(refreshQuizViews);
        });

        const pdfjsPromise = document.querySelector('[data-pdf-viewer]')
            ? import('https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.min.mjs').then(function (pdfjs) {
                pdfjs.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.worker.min.mjs';
                return pdfjs;
            })
            : Promise.resolve(null);
        const pdfCompletionRequests = new Map();

        function completePdfLesson(viewer) {
            if (viewer.dataset.lessonCompleted === 'true') {
                return Promise.resolve(true);
            }

            const lesson = viewer.closest('[data-course-lesson]');
            const topicId = lesson.dataset.courseLesson;
            if (pdfCompletionRequests.has(topicId)) {
                return pdfCompletionRequests.get(topicId);
            }

            const request = fetch(viewer.dataset.completionUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).then(function (response) {
                return response.json().then(function (result) {
                    if (!response.ok || !result.completed) {
                        throw new Error(result.message || 'Could not save lesson completion.');
                    }

                    return true;
                });
            }).catch(function (error) {
                console.error('Could not save PDF lesson completion.', error);
                const errorMessage = lesson.querySelector('[data-completion-error]');
                errorMessage.textContent = error.message;
                errorMessage.hidden = false;
                return false;
            }).then(function (completed) {
                pdfCompletionRequests.delete(topicId);
                if (!completed) {
                    return false;
                }

                viewer.dataset.lessonCompleted = 'true';
                const nextButton = lesson.querySelector('[data-next-topic][data-completion-url], [data-next-module-quizzes][data-completion-url], [data-finish-topic][data-completion-url]');
                if (nextButton) {
                    nextButton.hidden = false;
                }
                const markDoneButton = lesson.querySelector('[data-mark-topic-complete]');
                if (markDoneButton) {
                    markDoneButton.hidden = false;
                    markDoneButton.disabled = true;
                    markDoneButton.classList.add('is-complete');
                    markDoneButton.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i> Done';
                }

                const notice = lesson.querySelector('[data-pdf-completion-notice]');
                if (notice) {
                    notice.hidden = true;
                }

                const completedMessage = lesson.querySelector('[data-completed-message]');
                if (completedMessage) {
                    completedMessage.hidden = false;
                }

                const errorMessage = lesson.querySelector('[data-completion-error]');
                errorMessage.hidden = true;
                errorMessage.textContent = '';
                refreshQuizViews(lesson.closest('[data-course-detail]').dataset.courseDetail);
                return true;
            });

            pdfCompletionRequests.set(topicId, request);
            return request;
        }

        function initializeLessonPdf(viewer) {
            if (viewer.dataset.pdfInitialized) {
                return;
            }
            viewer.dataset.pdfInitialized = 'true';

            const canvas = viewer.querySelector('[data-pdf-canvas]');
            const canvasArea = viewer.querySelector('.course-lesson-pdf-canvas-area');
            const pageStatus = viewer.querySelector('[data-pdf-page-status]');
            const previousButton = viewer.querySelector('[data-pdf-previous]');
            const nextButton = viewer.querySelector('[data-pdf-next]');
            const errorMessage = viewer.querySelector('[data-pdf-error]');
            const fullscreenCounter = viewer.querySelector('[data-pdf-fullscreen-counter]');
            const progressFill = viewer.querySelector('[data-pdf-progress-fill]');
            let pageNumber = 1;
            let highestViewedPage = 0;
            let pendingRenders = 0;
            const viewedPages = new Set();
            let hideControlsTimer = null;
            let wheelChangeTimer = null;
            let lastWheelChangeAt = 0;

            function showError() {
                pageStatus.textContent = '';
                previousButton.disabled = true;
                nextButton.disabled = true;
                errorMessage.textContent = 'This lesson PDF could not be loaded. Please try again later.';
                errorMessage.hidden = false;
            }

            pdfjsPromise.then(function (pdfjs) {
                return pdfjs.getDocument(viewer.dataset.pdfUrl).promise;
            }).then(function (pdf) {
                let renderQueue = Promise.resolve();

                function updatePageControls(requestedPage) {
                    pageStatus.textContent = 'Page ' + requestedPage + ' of ' + pdf.numPages;
                    fullscreenCounter.textContent = requestedPage + ' / ' + pdf.numPages;
                    previousButton.disabled = pendingRenders > 0 || requestedPage <= 1 || !errorMessage.hidden;
                    nextButton.disabled = pendingRenders > 0 || requestedPage >= pdf.numPages || requestedPage > highestViewedPage || !errorMessage.hidden;
                    progressFill.style.width = (requestedPage / pdf.numPages) * 100 + '%';
                }

                function goToPage(targetPage) {
                    const nextPage = Math.min(pdf.numPages, Math.max(1, Math.floor(targetPage)));
                    if (!Number.isFinite(nextPage) || nextPage === pageNumber || pendingRenders > 0 || nextPage > highestViewedPage + 1) {
                        return;
                    }
                    pageNumber = nextPage;
                    renderPage();
                }

                function renderPage() {
                    pendingRenders += 1;
                    const renderRequest = renderQueue.then(async function () {
                        const requestedPage = pageNumber;
                        const page = await pdf.getPage(requestedPage);
                        const availableArea = canvasArea.getBoundingClientRect();
                        if (!availableArea.width || !availableArea.height) {
                            return;
                        }

                        const pageSize = page.getViewport({ scale: 1 });
                        const scale = Math.min(
                            availableArea.width / pageSize.width,
                            availableArea.height / pageSize.height
                        );
                        const viewport = page.getViewport({ scale: scale });
                        const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
                        const context = canvas.getContext('2d');

                        canvas.width = Math.floor(viewport.width * pixelRatio);
                        canvas.height = Math.floor(viewport.height * pixelRatio);
                        canvas.style.width = viewport.width + 'px';
                        canvas.style.height = viewport.height + 'px';
                        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

                        await page.render({
                            canvasContext: context,
                            viewport: viewport
                        }).promise;

                        viewedPages.add(requestedPage);
                        highestViewedPage = Math.max(highestViewedPage, requestedPage);
                        updatePageControls(requestedPage);
                        if (viewedPages.size === pdf.numPages && viewer.dataset.lessonCompleted !== 'true') {
                            completePdfLesson(viewer);
                        }
                    });
                    renderQueue = renderRequest.catch(function (error) {
                        console.error('Could not render lesson PDF page.', error);
                        showError();
                    }).finally(function () {
                        pendingRenders = Math.max(0, pendingRenders - 1);
                        if (errorMessage.hidden) {
                            updatePageControls(pageNumber);
                        }
                    });
                }

                previousButton.addEventListener('click', function () {
                    goToPage(pageNumber - 1);
                });
                nextButton.addEventListener('click', function () {
                    goToPage(pageNumber + 1);
                });

                viewer.addEventListener('pointermove', function (event) {
                    if (document.fullscreenElement !== viewer) {
                        return;
                    }
                    viewer.classList.add('is-pdf-controls-visible');
                    window.clearTimeout(hideControlsTimer);
                    hideControlsTimer = window.setTimeout(function () {
                        viewer.classList.remove('is-pdf-controls-visible');
                    }, 2000);
                    viewer.dataset.controlsTimer = String(hideControlsTimer);
                });
                viewer.addEventListener('click', function (event) {
                    if (document.fullscreenElement !== viewer || event.target.closest('button')) {
                        return;
                    }
                    const bounds = viewer.getBoundingClientRect();
                    const position = event.clientX - bounds.left;
                    if (position <= bounds.width * .2) {
                        goToPage(pageNumber - 1);
                    } else if (position >= bounds.width * .8) {
                        goToPage(pageNumber + 1);
                    }
                });
                viewer.addEventListener('wheel', function (event) {
                    if (document.fullscreenElement !== viewer) {
                        return;
                    }
                    event.preventDefault();
                    if (Math.abs(event.deltaY) < 24 || Date.now() - lastWheelChangeAt < 450) {
                        return;
                    }
                    lastWheelChangeAt = Date.now();
                    goToPage(pageNumber + (event.deltaY > 0 ? 1 : -1));
                    window.clearTimeout(wheelChangeTimer);
                    wheelChangeTimer = window.setTimeout(function () {
                        lastWheelChangeAt = 0;
                    }, 450);
                }, { passive: false });

                document.addEventListener('keydown', function (event) {
                    if (document.fullscreenElement !== viewer || (event.target instanceof Element && event.target.closest('input, textarea, select, [contenteditable="true"]'))) {
                        return;
                    }
                    if (event.key === 'ArrowLeft') {
                        event.preventDefault();
                        goToPage(pageNumber - 1);
                    } else if (event.key === 'ArrowRight' || event.key === ' ') {
                        event.preventDefault();
                        goToPage(pageNumber + 1);
                    }
                });

                const resizeObserver = new ResizeObserver(renderPage);
                resizeObserver.observe(canvasArea);
                requestAnimationFrame(renderPage);
            }).catch(function (error) {
                console.error('Could not load lesson PDF.', error);
                showError();
            });
        }

        const moduleList = document.querySelector('[data-module-list]');
        const modulePages = Array.from(document.querySelectorAll('[data-module-page]'));
        const courseEditorSections = Array.from(document.querySelectorAll('[data-student-course-editor-section]'));
        const standardCourseEditorSection = document.querySelector('[data-student-standard-course-section]');
        let lastModule = null;
        let lastCompetencyCardKey = null;

        function showQualification(qualificationId) {
            if (moduleList) {
                moduleList.hidden = true;
            }
            if (standardCourseEditorSection) {
                standardCourseEditorSection.hidden = true;
            }
            courseEditorSections.forEach(function (section) {
                section.hidden = section.dataset.studentCourseEditorSection !== String(qualificationId);
                section.querySelectorAll('.student-course-editor-qualification-tabs button').forEach(function (tab) {
                    const isActive = tab.dataset.openQualification === String(qualificationId);
                    tab.classList.toggle('is-active', isActive);
                    tab.setAttribute('aria-current', String(isActive));
                });
            });
            modulePages.forEach(function (page) {
                page.hidden = true;
            });
            lastModule = null;
        }

        function showStandardQualification() {
            if (moduleList) {
                moduleList.hidden = true;
            }
            if (standardCourseEditorSection) {
                standardCourseEditorSection.hidden = false;
            }
            courseEditorSections.forEach(function (section) {
                section.hidden = true;
            });
            modulePages.forEach(function (page) {
                page.hidden = true;
            });
            lastModule = null;
        }

        function showQualificationCatalog() {
            if (moduleList) {
                moduleList.hidden = false;
            }
            if (standardCourseEditorSection) {
                standardCourseEditorSection.hidden = true;
            }
            courseEditorSections.forEach(function (section) {
                section.hidden = true;
            });
            modulePages.forEach(function (page) {
                page.hidden = true;
            });
            lastModule = null;
        }

        function showModule(slug, competencyCardKey) {
            lastModule = slug;
            if (arguments.length > 1) {
                lastCompetencyCardKey = competencyCardKey;
            }
            if (moduleList) {
                moduleList.hidden = Boolean(slug);
            }
            if (standardCourseEditorSection) {
                standardCourseEditorSection.hidden = true;
            }
            let selectedQualificationId = null;
            if (slug) {
                courseEditorSections.forEach(function (section) {
                    const sectionPrefix = 'custom-' + section.dataset.studentCourseEditorSection + '-';
                    if (slug.indexOf(sectionPrefix) === 0) {
                        selectedQualificationId = section.dataset.studentCourseEditorSection;
                    }
                });
            }
            courseEditorSections.forEach(function (section) {
                section.hidden = section.dataset.studentCourseEditorSection !== selectedQualificationId;
                if (selectedQualificationId) {
                    section.querySelectorAll('.student-course-editor-qualification-tabs button').forEach(function (tab) {
                        const isActive = tab.dataset.openQualification === selectedQualificationId;
                        tab.classList.toggle('is-active', isActive);
                        tab.setAttribute('aria-current', String(isActive));
                    });
                    section.querySelectorAll('[data-course-editor-type-card]').forEach(function (card) {
                        const isActive = card.dataset.courseEditorCompetencyCard
                            ? card.dataset.courseEditorCompetencyCard === lastCompetencyCardKey
                            : card.dataset.openModule === slug;
                        card.classList.toggle('is-active', isActive);
                    });
                }
            });
            modulePages.forEach(function (page) {
                page.hidden = page.dataset.modulePage !== slug;
            });
        }

        document.querySelectorAll('[data-open-qualification]').forEach(function (button) {
            button.addEventListener('click', function () {
                showQualification(button.dataset.openQualification);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        document.querySelectorAll('[data-open-standard-qualification]').forEach(function (button) {
            button.addEventListener('click', function () {
                showStandardQualification();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        document.querySelectorAll('[data-back-to-qualifications]').forEach(function (button) {
            button.addEventListener('click', function () {
                showQualificationCatalog();
            });
        });

        document.querySelectorAll('[data-open-module]').forEach(function (button) {
            button.addEventListener('click', function () {
                const moduleSlug = button.dataset.openModule;
                showModule(moduleSlug, button.dataset.courseEditorCompetencyCard || null);
                const itemList = modulePages
                    .find(function (page) {
                        return page.dataset.modulePage === moduleSlug;
                    })
                    ?.querySelector('.student-course-editor-item-list');
                if (itemList?.querySelector('.student-course-editor-item-row')) {
                    itemList.scrollIntoView({ behavior: 'smooth', block: 'start' });
                } else {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });

        let activePdfViewer = null;
        let pdfToastTimer = null;

        function showPdfToast(viewer, message, duration = 2200) {
            const toast = viewer.querySelector('[data-pdf-toast]');
            if (!toast) {
                return;
            }

            window.clearTimeout(pdfToastTimer);
            toast.textContent = message;
            toast.hidden = false;
            pdfToastTimer = window.setTimeout(function () {
                toast.hidden = true;
            }, duration);
        }

        function syncPdfFullscreenState() {
            document.querySelectorAll('[data-pdf-viewer]').forEach(function (viewer) {
                const isFullscreen = document.fullscreenElement === viewer;
                const reader = viewer.closest('[data-course-lesson-reader]');
                if (!reader) {
                    return;
                }

                if (!isFullscreen) {
                    window.clearTimeout(viewer.dataset.controlsTimer);
                    viewer.classList.remove('is-pdf-controls-visible');
                    viewer.querySelector('[data-pdf-toast]').hidden = true;
                }
                reader.classList.toggle(
                    'is-pdf-desktop-fullscreen',
                    reader.querySelector('[data-pdf-viewer]:fullscreen') !== null
                );
                reader.querySelectorAll('[data-toggle-reader-fullscreen]').forEach(function (button) {
                    if (button.closest('[data-course-lesson]') !== viewer.closest('[data-course-lesson]')) {
                        return;
                    }
                    button.setAttribute('aria-pressed', String(isFullscreen));
                    button.setAttribute('aria-label', isFullscreen ? 'Exit full screen' : 'Enter full screen');
                    button.querySelector('[data-fullscreen-icon]').classList.toggle('fa-expand', !isFullscreen);
                    button.querySelector('[data-fullscreen-icon]').classList.toggle('fa-compress', isFullscreen);
                    button.querySelector('[data-fullscreen-label]').textContent = isFullscreen ? 'Exit full screen' : 'Full screen';
                });
            });
        }

        document.addEventListener('fullscreenchange', syncPdfFullscreenState);

        function enterDesktopPdfFullscreen(viewer) {
            if (!viewer || typeof viewer.requestFullscreen !== 'function') {
                if (viewer) {
                    showPdfToast(viewer, 'Full screen is not supported by this browser.');
                }
                return;
            }

            viewer.requestFullscreen().then(function () {
                showPdfToast(viewer, 'Press Esc to exit');
            }).catch(function (error) {
                console.error('Could not enter PDF full screen.', error);
                showPdfToast(viewer, 'Could not enter full screen. Please try again.');
            });
        }

        function setCourseReaderFullscreen(reader, isFullscreen) {
            reader.classList.toggle('is-fullscreen', isFullscreen);
            if (!isFullscreen) {
                reader.classList.remove('is-pdf-fullscreen');
            }
            document.body.classList.toggle(
                'student-course-reader-fullscreen-open',
                Boolean(document.querySelector('.student-course-reader.is-fullscreen'))
            );
            reader.querySelectorAll('[data-toggle-reader-fullscreen]').forEach(function (button) {
                button.setAttribute('aria-pressed', String(isFullscreen));
                button.setAttribute('aria-label', isFullscreen ? 'Exit full screen' : 'Enter full screen');
                button.querySelector('[data-fullscreen-icon]').classList.toggle('fa-expand', !isFullscreen);
                button.querySelector('[data-fullscreen-icon]').classList.toggle('fa-compress', isFullscreen);
                button.querySelector('[data-fullscreen-label]').textContent = isFullscreen ? 'Exit full screen' : 'Full screen';
            });
        }

        function closeCourseReaderFullscreen() {
            document.querySelectorAll('.student-course-reader.is-fullscreen').forEach(function (reader) {
                setCourseReaderFullscreen(reader, false);
            });
            if (document.fullscreenElement && document.fullscreenElement.matches('[data-pdf-viewer]')) {
                document.exitFullscreen().catch(function (error) {
                    console.error('Could not exit PDF full screen.', error);
                });
            }
        }

        document.addEventListener('keydown', function (event) {
            const isEditing = event.target instanceof Element && event.target.closest('input, textarea, select, [contenteditable="true"]');
            if (event.key.toLowerCase() !== 'f' || isEditing || window.matchMedia('(max-width: 640px), (pointer: coarse) and (max-height: 500px)').matches) {
                return;
            }

            if (document.fullscreenElement && document.fullscreenElement.matches('[data-pdf-viewer]')) {
                event.preventDefault();
                document.exitFullscreen().catch(function (error) {
                    console.error('Could not exit PDF full screen.', error);
                });
                return;
            }

            if (activePdfViewer && activePdfViewer.isConnected && !activePdfViewer.closest('[hidden]')) {
                event.preventDefault();
                enterDesktopPdfFullscreen(activePdfViewer);
            }
        });

        function showCourseCatalog() {
            if (!courseCatalog) {
                return;
            }

            closeCourseReaderFullscreen();
            courseCatalog.hidden = false;
            showModule(lastModule);
            courseDetails.forEach(function (course) {
                course.hidden = true;
            });
        }

        function openCourse(courseId, topicId = null) {
            const selectedCourse = courseDetails.find(function (course) {
                return course.dataset.courseDetail === courseId;
            });
            if (!selectedCourse) {
                return;
            }

            const requestedTopicId = topicId || selectedCourse.querySelector('[data-course-lesson]')?.dataset.courseLesson;
            if (!requestedTopicId) {
                return;
            }

            closeCourseReaderFullscreen();
            lastModule = lastModule || selectedCourse.dataset.coursePage;
            selectedCourse.classList.remove('is-lesson-open');
            showPanel('modules');
            courseCatalog.hidden = true;
            courseDetails.forEach(function (course) {
                course.hidden = course !== selectedCourse;
            });
            selectedCourse.querySelector('[data-course-lesson-reader]').hidden = true;
            selectedCourse.querySelector('[data-open-topic="' + requestedTopicId + '"]')?.click();
            window.history.replaceState(null, '', '#modules');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        panelLinks.forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                const panelName = link.dataset.studentPanel;
                window.history.replaceState(null, '', '#' + panelName);
                showPanel(panelName);
                const dashboardShell = link.closest('[data-dashboard-shell]');
                if (dashboardShell?.classList.contains('sidebar-open')) {
                    dashboardShell.classList.remove('sidebar-open');
                    document.querySelector('.navbar-sidebar-toggle')?.setAttribute('aria-expanded', 'false');
                }
                if (panelName === 'modules') {
                    lastModule = null;
                    showCourseCatalog();
                }
                const targetModule = link.dataset.notificationModule;
                const targetQuiz = link.dataset.notificationQuiz;
                const targetTutorial = link.dataset.notificationTutorial;
                if (targetModule) {
                    openCourse(targetModule);
                } else if (targetQuiz || targetTutorial) {
                    const target = document.getElementById((targetQuiz ? 'quiz-' : 'tutorial-') + (targetQuiz || targetTutorial));
                    target?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (target) {
                        target.classList.add('notification-target');
                        window.setTimeout(function () {
                            target.classList.remove('notification-target');
                        }, 2500);
                    }
                } else {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
                if (link.closest('.header-notifications') && link.hash) {
                    window.history.replaceState(null, '', link.hash);
                }
                const notificationMenu = link.closest('.header-notifications');
                if (notificationMenu) {
                    notificationMenu.open = false;
                }
            });
        });

        document.querySelectorAll('[data-open-course]').forEach(function (button) {
            button.addEventListener('click', function () {
                openCourse(button.dataset.openCourse, button.dataset.openTopicTarget || null);
            });
        });

        document.querySelectorAll('[data-back-to-courses]').forEach(function (button) {
            button.addEventListener('click', function () {
                showCourseCatalog();
                window.history.replaceState(null, '', '#modules');
            });
        });

        courseDetails.forEach(function (course) {
            const lessonReader = course.querySelector('[data-course-lesson-reader]');
            const lessonScreens = Array.from(course.querySelectorAll('[data-course-lesson]'));
            const topicOpenRequests = new Map();

            function showLesson(topicId, scrollToReader = true) {
                const selectedLesson = lessonScreens.find(function (lesson) {
                    return lesson.dataset.courseLesson === topicId;
                });
                if (!selectedLesson) {
                    return;
                }

                activePdfViewer = selectedLesson.querySelector('[data-pdf-viewer]');
                course.classList.add('is-lesson-open');
                lessonReader.hidden = false;
                lessonScreens.forEach(function (lesson) {
                    lesson.hidden = lesson !== selectedLesson;
                });
                const pdfViewer = selectedLesson.querySelector('[data-pdf-viewer]');
                if (pdfViewer) {
                    initializeLessonPdf(pdfViewer);
                }
                recordTopicOpen(topicId).catch(function (error) {
                    console.error(error);
                });
                if (scrollToReader) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }

            function recordTopicOpen(topicId) {
                if (topicOpenRequests.has(topicId)) {
                    return topicOpenRequests.get(topicId);
                }

                const lesson = course.querySelector('[data-course-lesson="' + topicId + '"]');
                if (!lesson || !lesson.dataset.progressUrl) {
                    return Promise.reject(new Error('Could not find this lesson in the course.'));
                }

                const request = fetch(lesson.dataset.progressUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).then(function (response) {
                    if (!response.ok) {
                        throw new Error('Could not save topic progress.');
                    }

                    return response.json();
                }).then(function (progress) {
                    document.querySelectorAll('[data-topic-status="' + topicId + '"]').forEach(function (topicState) {
                        topicState.textContent = 'Viewed';
                        topicState.classList.remove('is-first');
                        topicState.classList.add('is-opened', 'is-done');
                    });

                    document.querySelectorAll('[data-progress-fill="' + progress.learning_module_id + '"]').forEach(function (fill) {
                        fill.style.width = progress.percentage + '%';
                    });
                    document.querySelectorAll('[data-progress-label="' + progress.learning_module_id + '"]').forEach(function (label) {
                        label.textContent = progress.percentage + '% viewed';
                    });
                    document.querySelectorAll('[data-module-progress="' + progress.learning_module_id + '"]').forEach(function (marker) {
                        marker.dataset.moduleProgressValue = String(progress.percentage);
                        const qualification = marker.closest('[data-student-course-editor-section]');
                        if (!qualification) {
                            return;
                        }

                        const averageProgress = function (markers) {
                            const values = markers.map(function (item) {
                                return Number(item.dataset.moduleProgressValue || 0);
                            });
                            return values.length
                                ? Math.round(values.reduce(function (total, value) { return total + value; }, 0) / values.length)
                                : 0;
                        };
                        const qualificationMarkers = Array.from(qualification.querySelectorAll('[data-module-progress]'));
                        const qualificationProgress = averageProgress(qualificationMarkers);
                        const qualificationId = qualification.dataset.studentCourseEditorSection;
                        const qualificationLabel = document.querySelector('[data-qualification-progress-label="' + qualificationId + '"]');
                        const qualificationFill = document.querySelector('[data-qualification-progress-fill="' + qualificationId + '"]');
                        if (qualificationLabel) {
                            qualificationLabel.textContent = qualificationLabel.textContent.replace(/\d+% complete$/, qualificationProgress + '% complete');
                        }
                        if (qualificationFill) {
                            qualificationFill.style.width = qualificationProgress + '%';
                        }

                        qualification.querySelectorAll('[data-competency-progress-label]').forEach(function (label) {
                            const pageSlug = label.dataset.competencyProgressLabel;
                            const page = Array.from(qualification.querySelectorAll('[data-module-page]')).find(function (item) {
                                return item.dataset.modulePage === pageSlug;
                            });
                            const pageMarkers = page ? Array.from(page.querySelectorAll('[data-module-progress]')) : [];
                            const competencyProgress = averageProgress(pageMarkers);
                            label.textContent = label.textContent.replace(/\d+% complete$/, competencyProgress + '% complete');
                            const fill = qualification.querySelector('[data-competency-progress-fill="' + pageSlug + '"]');
                            if (fill) {
                                fill.style.width = competencyProgress + '%';
                            }
                        });
                    });
                    refreshQuizViews(progress.learning_module_id);
                });

                topicOpenRequests.set(topicId, request);
                request.catch(function () {
                    topicOpenRequests.delete(topicId);
                });

                return request;
            }

            function completeLesson(button, nextTopicId, onComplete) {
                const lesson = button.closest('[data-course-lesson]');
                const topicId = lesson.dataset.courseLesson;
                const errorMessage = lesson.querySelector('[data-completion-error]');
                const navigationStatus = lesson.querySelector('[data-lesson-navigation-status]');
                button.disabled = true;
                errorMessage.hidden = true;
                errorMessage.textContent = '';
                if (navigationStatus) {
                    navigationStatus.textContent = 'Saving lesson completion.';
                }

                recordTopicOpen(topicId).then(function () {
                    return fetch(button.dataset.completionUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                }).then(function (response) {
                    return response.json().then(function (result) {
                        if (!response.ok || !result.completed) {
                            throw new Error(result.message || 'Could not save lesson completion.');
                        }
                    });
                }).then(function () {
                    refreshQuizViews(course.dataset.courseDetail);
                    const completedMessage = lesson.querySelector('[data-completed-message]');
                    if (completedMessage) {
                        completedMessage.hidden = false;
                    }
                    if (button.hasAttribute('data-mark-topic-complete')) {
                        button.disabled = true;
                        button.classList.add('is-complete');
                        button.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i> Done';
                    }

                    if (nextTopicId) {
                        showLesson(nextTopicId, false);
                        return;
                    }

                    if (onComplete) {
                        onComplete();
                        return;
                    }

                    button.disabled = true;
                    if (navigationStatus) {
                        navigationStatus.textContent = 'Lesson completed.';
                    }
                }).catch(function (error) {
                    errorMessage.textContent = error.message;
                    errorMessage.hidden = false;
                    button.disabled = false;
                    if (navigationStatus) {
                        navigationStatus.textContent = 'Lesson completion could not be saved.';
                    }
                });
            }

            course.querySelectorAll('[data-next-topic][data-completion-url]').forEach(function (button) {
                button.addEventListener('click', function () {
                    completeLesson(button, button.dataset.nextTopic);
                });
            });

            course.querySelectorAll('[data-finish-topic]').forEach(function (button) {
                button.addEventListener('click', function () {
                    completeLesson(button, null);
                });
            });

            course.querySelectorAll('[data-mark-topic-complete]').forEach(function (button) {
                button.addEventListener('click', function () {
                    completeLesson(button, null);
                });
            });

            lessonScreens.forEach(function (lesson) {
                const videoOptions = lesson.querySelector('[data-video-options]');
                if (!videoOptions) {
                    return;
                }

                videoOptions.querySelectorAll('[data-play-video]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        const videoPlayer = lesson.querySelector('[data-video-player="' + button.dataset.playVideo + '"]');
                        const iframe = videoPlayer?.querySelector('iframe');
                        if (!videoPlayer || !iframe) {
                            return;
                        }

                        videoOptions.hidden = true;
                        videoPlayer.hidden = false;
                        iframe.src = iframe.dataset.src + '&autoplay=1&playsinline=1';
                    });
                });
            });

            course.querySelectorAll('[data-open-topic]').forEach(function (button) {
                button.addEventListener('click', function () {
                    showLesson(button.dataset.openTopic);
                });
            });

            course.querySelectorAll('[data-view-module-quizzes]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const lesson = button.closest('[data-course-lesson]');
                    const errorMessage = lesson.querySelector('[data-topic-open-error]');
                    button.disabled = true;
                    errorMessage.hidden = true;
                    errorMessage.textContent = '';

                    recordTopicOpen(lesson.dataset.courseLesson).then(function () {
                        openModuleQuizzes();
                    }).catch(function (error) {
                        errorMessage.textContent = error.message;
                        errorMessage.hidden = false;
                        button.disabled = false;
                    });
                });
            });

            function openModuleQuizzes() {
                showCourseCatalog();
                showPanel('modules');
                window.history.replaceState(null, '', '#modules');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            course.querySelectorAll('[data-next-module-quizzes]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (button.dataset.completionUrl) {
                        completeLesson(button, null, openModuleQuizzes);
                        return;
                    }

                    const lesson = button.closest('[data-course-lesson]');
                    const errorMessage = lesson.querySelector('[data-completion-error]');
                    button.disabled = true;
                    errorMessage.hidden = true;
                    errorMessage.textContent = '';
                    recordTopicOpen(lesson.dataset.courseLesson).then(openModuleQuizzes).catch(function (error) {
                        errorMessage.textContent = error.message;
                        errorMessage.hidden = false;
                        button.disabled = false;
                    });
                });
            });

            course.querySelectorAll('[data-prev-topic]').forEach(function (button) {
                button.addEventListener('click', function () {
                    showLesson(button.dataset.prevTopic, false);
                });
            });

            course.querySelectorAll('[data-next-topic]:not([data-completion-url])').forEach(function (button) {
                button.addEventListener('click', function () {
                    showLesson(button.dataset.nextTopic, false);
                });
            });

            course.querySelectorAll('[data-back-to-lessons]').forEach(function (button) {
                button.addEventListener('click', function () {
                    closeCourseReaderFullscreen();
                    showCourseCatalog();
                    window.history.replaceState(null, '', '#modules');
                });
            });

            course.querySelectorAll('[data-toggle-reader-fullscreen]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const reader = button.closest('[data-course-lesson-reader]');
                    const lesson = button.closest('[data-course-lesson]');
                    const viewer = lesson.querySelector('[data-pdf-viewer]');
                    const isMobile = window.matchMedia('(max-width: 640px), (pointer: coarse) and (max-height: 500px)').matches;
                    if (viewer && !isMobile) {
                        if (document.fullscreenElement === viewer) {
                            document.exitFullscreen().catch(function (error) {
                                console.error('Could not exit PDF full screen.', error);
                            });
                        } else {
                            enterDesktopPdfFullscreen(viewer);
                        }
                    } else {
                        const isFullscreen = !reader.classList.contains('is-fullscreen');
                        reader.classList.toggle('is-pdf-fullscreen', isFullscreen && Boolean(viewer));
                        setCourseReaderFullscreen(reader, isFullscreen);
                    }
                    if (viewer && document.fullscreenElement !== viewer && reader.classList.contains('is-fullscreen')) {
                        reader.scrollTop = 0;
                    }
                });
            });

            course.querySelectorAll('[data-pdf-fullscreen-close]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const reader = button.closest('[data-course-lesson-reader]');
                    const viewer = button.closest('[data-pdf-viewer]');
                    if (document.fullscreenElement === viewer) {
                        document.exitFullscreen().catch(function (error) {
                            console.error('Could not exit PDF full screen.', error);
                        });
                        return;
                    }
                    reader.classList.remove('is-pdf-fullscreen');
                    setCourseReaderFullscreen(reader, false);
                });
            });
        });

        const navigationEntry = performance.getEntriesByType('navigation')[0];
        const initialPanel = navigationEntry?.type === 'reload'
            ? 'dashboard'
            : window.location.hash.replace('#', '');
        showPanel(['dashboard', 'modules', 'tutorials', 'quizzes', 'calendar', 'grades', 'progress', 'profile'].includes(initialPanel) ? initialPanel : 'dashboard');
        const pageUrl = new URL(window.location.href);
        const requestedCourseId = pageUrl.searchParams.get('openCourse');
        if (requestedCourseId) {
            const requestedCourse = courseDetails.find(function (course) {
                return course.dataset.courseDetail === requestedCourseId;
            });
            if (requestedCourse) {
                pageUrl.searchParams.delete('openCourseTab');
                openCourse(requestedCourseId);
                const requestedTab = pageUrl.searchParams.get('openCourseTab');
                if (['lessons', 'quizzes', 'videos'].includes(requestedTab)) {
                    requestedCourse.querySelector('[data-course-tab="' + requestedTab + ']').click();
                }
                pageUrl.searchParams.delete('openCourse');
                pageUrl.searchParams.delete('openCourseTab');
                window.history.replaceState(null, '', pageUrl.pathname + pageUrl.search + pageUrl.hash);
            }
        }
    });
</script>
@endpush
