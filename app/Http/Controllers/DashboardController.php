<?php

namespace App\Http\Controllers;

use App\Models\QuizQuestion;
use App\Models\TutorialVideo;
use App\Models\LearningModule;
use App\Models\LearningModuleTopic;
use App\Models\InstructorBatch;
use App\Models\InstructorCourseEditorSetting;
use App\Models\InstructorCourseEditorSection;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\StudentTopicProgress;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Support\InputSanitizer;
use App\Support\CourseCompetencies;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DashboardController extends Controller
{
    private const MAX_QUIZ_ATTEMPTS = 5;
    private const INSTRUCTOR_QUALIFICATIONS = [
        'BARISTA NC II',
        'BARTENDING NC II',
        'FOOD AND BEVERAGE SERVICES NC II',
    ];
    private const COURSE_LEVELS = [
        'BASIC COMPETENCIES' => 'Competency 1',
        'COMMON COMPETENCIES' => 'Competency 2',
        'CORE COMPETENCIES' => 'Competency 3',
    ];
    public function index()
    {
        $user = auth()->user();
        $instructorModules = $user->role === 'instructor'
            ? LearningModule::with(['topics', 'courseEditorSection'])->where('user_id', $user->id)->orderBy('id')->get()
            : null;
        $instructorStudents = $user->role === 'instructor'
            ? User::where('role', 'student')->where('is_approved', true)->where('is_active', true)->orderBy('name')->get()
            : collect();
        $instructorQualifications = $user->role === 'instructor'
            ? $this->instructorQualifications($user)
            : collect();
        $instructorTutorialVideos = $user->role === 'instructor'
            ? TutorialVideo::where('user_id', $user->id)->latest()->get()
            : collect();

        return match ($user->role) {
            'admin' => View::make('dashboard.admin', $this->adminDashboardData($user)),
            'instructor' => View::make('dashboard.instructor', [
                'user' => $user,
                'learningModules' => $instructorModules,
                'courseProgressByModule' => $this->instructorCourseProgress($instructorModules, $instructorStudents),
                'courseEditorLabels' => $this->courseEditorLabels($user),
                'courseEditorIntroBars' => $instructorQualifications,
                'courseEditorUploadSection' => null,
                'courseEditorUploadType' => null,
                ...$this->instructorQualificationData($user, $instructorModules, $instructorStudents, $instructorQualifications),
                'tutorialVideos' => $instructorTutorialVideos,
                'videoCount' => $this->instructorVideoCount($instructorModules, $instructorTutorialVideos),
                'quizzes' => ($instructorQuizzes = Quiz::where('user_id', $user->id)->latest()->get()),
                'studentCount' => $instructorStudents->count(),
                'students' => $instructorStudents,
                'studentScores' => $this->studentQuizScores($instructorQuizzes->pluck('id')),
                'instructorBatches' => InstructorBatch::with(['students' => fn ($query) => $query->where('users.is_approved', true)->where('users.is_active', true)])->where('instructor_id', $user->id)->orderBy('id')->get(),
                'unassignedStudents' => User::where('role', 'student')->where('is_approved', true)->where('is_active', true)->whereDoesntHave('instructorBatchesForStudent', fn ($query) => $query->where('instructor_id', $user->id))->orderBy('name')->get(),
                'studentAttemptsByStudent' => $this->instructorAttemptsByStudent($instructorQuizzes->pluck('id')),
            ]),
            default => View::make('dashboard.student', [
                'user' => $user,
                'studentBatches' => $user->instructorBatchesForStudent()->with('instructor')->orderBy('name')->get(),
                'learningModules' => LearningModule::with(['topics', 'instructor', 'courseEditorSection'])->where('is_locked', false)->orderBy('id')->get(),
                'courseEditorSections' => $this->studentCourseEditorSections(),
                'tutorialVideos' => TutorialVideo::latest()->get(),
                ...$this->studentQuizData($user),
                'deadlines' => $this->upcomingDeadlines(),
                'openedTopicIdsByModule' => $this->openedTopicIdsByModule($user->id),
                'completedTopicIdsByModule' => $this->completedTopicIdsByModule($user->id),
                'navItems' => $this->studentNavigation(),
            ]),
        };
    }

    public function student()
    {
        $user = auth()->user();

        return View::make('dashboard.student', [
            'user' => $user,
            'studentBatches' => $user->instructorBatchesForStudent()->with('instructor')->orderBy('name')->get(),
            'learningModules' => LearningModule::with(['topics', 'instructor', 'courseEditorSection'])->where('is_locked', false)->orderBy('id')->get(),
            'courseEditorSections' => $this->studentCourseEditorSections(),
            'tutorialVideos' => TutorialVideo::latest()->get(),
            ...$this->studentQuizData($user),
            'deadlines' => $this->upcomingDeadlines(),
            'openedTopicIdsByModule' => $this->openedTopicIdsByModule($user->id),
            'completedTopicIdsByModule' => $this->completedTopicIdsByModule($user->id),
            'navItems' => $this->studentNavigation(),
        ]);
    }

    private function studentHasPassedUnlimitedQuiz(Quiz $quiz, int $studentId): bool
    {
        return QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $studentId)
            ->where('percentage', '>=', $quiz->passing_score)
            ->exists();
    }

    public function updateStudentProfile(Request $request)
    {
        $user = $request->user();
        abort_unless($user?->role === 'student', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($data);

        return redirect()
            ->to(route('dashboard.student') . '#profile')
            ->with('success', 'Profile updated successfully.');
    }

    public function updateInstructorProfile(Request $request)
    {
        $user = $request->user();
        abort_unless($user?->role === 'instructor', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($data);

        return redirect()
            ->to(route('dashboard.instructor') . '#profile')
            ->with('success', 'Profile updated successfully.');
    }

    public function updateProfilePassword(Request $request)
    {
        $user = $request->user();
        abort_unless(in_array($user?->role, ['student', 'instructor'], true), 403);

        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => [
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
            'new_password.regex' => 'Password must include an uppercase letter, a lowercase letter, a number, and a symbol.',
        ]);

        $user->update([
            'password' => Hash::make($data['new_password']),
        ]);

        $dashboardRoute = $user->role === 'student' ? 'dashboard.student' : 'dashboard.instructor';

        return redirect()
            ->to(route($dashboardRoute) . '#profile')
            ->with('success', 'Password updated successfully.');
    }

    public function markTopicOpened(LearningModuleTopic $topic)
    {
        abort_unless(auth()->user()?->role === 'student', 403);
        abort_if($topic->learningModule->is_locked, 404);

        $progress = StudentTopicProgress::firstOrCreate(
            [
                'student_id' => auth()->id(),
                'learning_module_topic_id' => $topic->id,
            ],
            [
                'learning_module_id' => $topic->learning_module_id,
                'opened_at' => now(),
            ],
        );

        // Watching a video lesson counts as finishing it.
        if ($topic->type === 'video' && ! $progress->completed_at) {
            $progress->completed_at = now();
            $progress->save();
        }

        $openedTopicIds = StudentTopicProgress::where('student_id', auth()->id())
            ->where('learning_module_id', $topic->learning_module_id)
            ->pluck('learning_module_topic_id');
        $topicCount = $topic->learningModule->topics()->count();

        return response()->json([
            'learning_module_id' => $topic->learning_module_id,
            'topic_id' => $topic->id,
            'opened_topic_ids' => $openedTopicIds,
            'opened_count' => $openedTopicIds->count(),
            'topic_count' => $topicCount,
            'percentage' => $topicCount ? (int) round(($openedTopicIds->count() / $topicCount) * 100) : 0,
        ]);
    }

    private function openedTopicIdsByModule(int $studentId)
    {
        return StudentTopicProgress::where('student_id', $studentId)
            ->get(['learning_module_id', 'learning_module_topic_id'])
            ->groupBy('learning_module_id')
            ->map(fn ($progress) => $progress->pluck('learning_module_topic_id')->map(fn ($id) => (int) $id)->all());
    }

    private function completedTopicIdsByModule(int $studentId)
    {
        return StudentTopicProgress::where('student_id', $studentId)
            ->whereNotNull('completed_at')
            ->get(['learning_module_id', 'learning_module_topic_id'])
            ->groupBy('learning_module_id')
            ->map(fn ($progress) => $progress->pluck('learning_module_topic_id')->map(fn ($id) => (int) $id)->all());
    }

    private function studentCourseEditorSections(): Collection
    {
        $sections = InstructorCourseEditorSection::with([
            'learningModules' => fn ($query) => $query
                ->with(['topics', 'instructor'])
                ->where('is_locked', false)
                ->orderBy('id'),
        ])->orderBy('sort_order')->orderBy('id')->get();

        return $sections
            ->groupBy(fn (InstructorCourseEditorSection $section) => preg_replace(
                '/[^A-Z0-9]/',
                '',
                strtoupper($section->title),
            ))
            ->map(function (Collection $matches) {
                $section = $matches->first();
                $modules = $matches
                    ->flatMap(fn (InstructorCourseEditorSection $match) => $match->learningModules)
                    ->unique('id')
                    ->values();

                $section->setRelation('learningModules', $modules);

                return $section;
            })
            ->sortBy(fn (InstructorCourseEditorSection $section) => $section->sort_order)
            ->values();
    }

    public function markTopicCompleted(LearningModuleTopic $topic)
    {
        abort_unless(auth()->user()?->role === 'student', 403);
        abort_if($topic->type === 'quiz' || $topic->learningModule->is_locked, 404);

        $progress = StudentTopicProgress::where([
            'student_id' => auth()->id(),
            'learning_module_topic_id' => $topic->id,
        ])->first();
        abort_unless($progress, 409, 'Open the lesson before completing it.');

        $progress->completed_at ??= now();
        $progress->save();

        return response()->json([
            'topic_id' => $topic->id,
            'learning_module_id' => $topic->learning_module_id,
            'completed' => true,
        ]);
    }

    private function upcomingDeadlines()
    {
        $now = now();

        return LearningModule::where('is_locked', false)
            ->where('deadline_at', '>', $now)
            ->get()
            ->map(fn ($module) => (object) [
                'id' => $module->id,
                'title' => $module->name,
                'type' => 'Module',
                'deadline_at' => $module->deadline_at,
            ])
            ->concat(
                Quiz::where('is_locked', false)
                    ->where('is_published', true)
                    ->where('deadline_at', '>', $now)
                    ->get()
                    ->map(fn ($quiz) => (object) [
                        'id' => $quiz->id,
                        'title' => $quiz->title,
                        'type' => 'Quiz',
                        'deadline_at' => $quiz->deadline_at,
                    ])
            )
            ->sortBy('deadline_at')
            ->values();
    }

    private function studentNavigation(): array
    {
        return [
            ['label' => 'Dashboard', 'mobile' => 'Home', 'icon' => 'fa-house', 'href' => '#dashboard', 'panel' => 'dashboard'],
            ['label' => 'My Courses', 'mobile' => 'Courses', 'icon' => 'fa-book', 'href' => '#modules', 'panel' => 'modules'],
            ['label' => 'Grades', 'mobile' => 'Grades', 'icon' => 'fa-chart-column', 'href' => '#grades', 'panel' => 'grades'],
            ['label' => 'Quizzes', 'mobile' => false, 'icon' => 'fa-clipboard-question', 'href' => '#quizzes', 'panel' => 'quizzes'],
            ['label' => 'Calendar', 'mobile' => 'Calendar', 'icon' => 'fa-calendar-days', 'href' => '#calendar', 'panel' => 'calendar'],
            ['label' => 'Profile', 'mobile' => 'Profile', 'icon' => 'fa-user', 'href' => '#profile', 'panel' => 'profile'],
        ];
    }

    private function studentQuizData(User $student): array
    {
        $quizzes = Quiz::with(['learningModule.topics', 'questions', 'prerequisites'])
            ->where('is_published', true)
            ->latest()
            ->get();
        $latestQuizAttempts = QuizAttempt::with('quiz')
            ->where('student_id', $student->id)
            ->latest('submitted_at')
            ->latest('id')
            ->get()
            ->unique('quiz_id')
            ->keyBy('quiz_id');
        $bestQuizAttempts = QuizAttempt::with('quiz')
            ->where('student_id', $student->id)
            ->orderByDesc('percentage')
            ->latest('submitted_at')
            ->latest('id')
            ->get()
            ->unique('quiz_id')
            ->keyBy('quiz_id');
        $quizAttemptCounts = QuizAttempt::where('student_id', $student->id)
            ->selectRaw('quiz_id, COUNT(*) as attempts_count')
            ->groupBy('quiz_id')
            ->pluck('attempts_count', 'quiz_id');
        $studentQuizAttempts = QuizAttempt::with('quiz')
            ->where('student_id', $student->id)
            ->latest('submitted_at')
            ->get();
        $quizScoreAttempts = $studentQuizAttempts
            ->reject(fn (QuizAttempt $attempt) => $attempt->quiz?->attempt_limit === 0)
            ->merge($bestQuizAttempts->filter(fn (QuizAttempt $attempt) => $attempt->quiz?->attempt_limit === 0))
            ->values();
        $passedQuizIds = $latestQuizAttempts
            ->filter(function (QuizAttempt $attempt) use ($bestQuizAttempts): bool {
                if ($attempt->quiz?->attempt_limit === 0) {
                    return (bool) ($bestQuizAttempts[$attempt->quiz_id]?->passed ?? false);
                }

                return $attempt->passed;
            })
            ->keys()
            ->map(fn ($quizId) => (int) $quizId)
            ->all();
        $moduleIds = $quizzes->pluck('learning_module_id')->filter()->unique();
        $viewedTopicIdsByModule = StudentTopicProgress::where('student_id', $student->id)
            ->whereIn('learning_module_id', $moduleIds)
            ->whereNotNull('opened_at')
            ->get(['learning_module_id', 'learning_module_topic_id'])
            ->groupBy('learning_module_id')
            ->map(fn ($progress) => $progress->pluck('learning_module_topic_id')->map(fn ($id) => (int) $id));
        $topicsLockedQuizIds = $quizzes
            ->filter(function (Quiz $quiz) use ($viewedTopicIdsByModule): bool {
                $topics = $quiz->learningModule?->topics ?? collect();
                $viewedTopicIds = $viewedTopicIdsByModule->get($quiz->learning_module_id, collect());

                return $topics->contains(fn (LearningModuleTopic $topic) => ! $viewedTopicIds->contains((int) $topic->id));
            })
            ->pluck('id')
            ->all();
        $lessonsLockedQuizIds = $quizzes
            ->filter(fn (Quiz $quiz) => $quiz->requires_lessons
                && ! $this->hasCompletedRequiredLessons($quiz, $student->id))
            ->pluck('id')
            ->all();
        $incompletePrerequisitesByQuiz = $quizzes
            ->filter(fn (Quiz $quiz) => in_array($quiz->id, $lessonsLockedQuizIds, true))
            ->mapWithKeys(function (Quiz $quiz) use ($student): array {
                $completedTopicIds = StudentTopicProgress::where('student_id', $student->id)
                    ->where('learning_module_id', $quiz->learning_module_id)
                    ->whereIn('learning_module_topic_id', $quiz->prerequisites->pluck('id'))
                    ->whereNotNull('completed_at')
                    ->pluck('learning_module_topic_id')
                    ->map(fn ($id) => (int) $id)
                    ->all();

                return [
                    $quiz->id => $quiz->prerequisites
                        ->reject(fn (LearningModuleTopic $topic) => in_array((int) $topic->id, $completedTopicIds, true))
                        ->pluck('title')
                        ->values(),
                ];
            });
        $lockedQuizIds = $quizzes
            ->filter(fn (Quiz $quiz) => $quiz->is_locked
                || ! $quiz->learningModule
                || $quiz->learningModule->is_locked
                || ($quiz->deadline_at && now()->greaterThanOrEqualTo($quiz->deadline_at))
                || (($quiz->attempt_limit ?? self::MAX_QUIZ_ATTEMPTS) > 0
                    && ($quizAttemptCounts[$quiz->id] ?? 0) >= ($quiz->attempt_limit ?? self::MAX_QUIZ_ATTEMPTS))
                || ($quiz->attempt_limit === 0 && in_array($quiz->id, $passedQuizIds, true))
                || in_array($quiz->id, $topicsLockedQuizIds, true)
                || ! $this->hasCompletedRequiredLessons($quiz, $student->id))
            ->pluck('id')
            ->all();

        return [
            'quizzes' => $quizzes,
            'quizAttempts' => $studentQuizAttempts,
            'quizScoreAttempts' => $quizScoreAttempts,
            'latestQuizAttempts' => $latestQuizAttempts,
            'bestQuizAttempts' => $bestQuizAttempts,
            'quizAttemptCounts' => $quizAttemptCounts,
            'passedQuizIds' => $passedQuizIds,
            'lockedQuizIds' => $lockedQuizIds,
            'topicsLockedQuizIds' => $topicsLockedQuizIds,
            'lessonsLockedQuizIds' => $lessonsLockedQuizIds,
            'incompletePrerequisitesByQuiz' => $incompletePrerequisitesByQuiz,
        ];
    }

    private function hasViewedAllModuleTopics(Quiz $quiz, int $studentId): bool
    {
        $module = $quiz->learningModule;
        if (! $module) {
            return false;
        }

        $topicIds = $module->topics()->pluck('id');
        if ($topicIds->isEmpty()) {
            return true;
        }

        $viewedCount = StudentTopicProgress::where('student_id', $studentId)
            ->where('learning_module_id', $module->id)
            ->whereIn('learning_module_topic_id', $topicIds)
            ->whereNotNull('opened_at')
            ->distinct()
            ->count('learning_module_topic_id');

        return $viewedCount === $topicIds->count();
    }

    private function studentQuizScores(Collection $quizIds): Collection
    {
        return QuizAttempt::with('quiz')
            ->whereIn('quiz_id', $quizIds)
            ->whereHas('student', fn ($query) => $query->where('role', 'student')->where('is_approved', true)->where('is_active', true))
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->get()
            ->groupBy('student_id')
            ->map(function ($attempts) {
                $scoredAttempts = $attempts->groupBy('quiz_id')->flatMap(function ($quizAttempts) {
                    $latestAttempt = $quizAttempts->first();
                    if ($latestAttempt->quiz->attempt_limit !== 0) {
                        return $quizAttempts;
                    }

                    return [$quizAttempts->firstWhere('percentage', $quizAttempts->max('percentage'))];
                })->values();
                $acceptedByQuiz = $attempts->groupBy('quiz_id')->map(function ($quizAttempts) {
                    $latestAttempt = $quizAttempts->first();
                    $isUnlimited = $latestAttempt->quiz->attempt_limit === 0;
                    $acceptedAttempt = $isUnlimited
                        ? $quizAttempts->firstWhere('percentage', $quizAttempts->max('percentage'))
                        : $latestAttempt;

                    return [
                        'attempt_id' => $acceptedAttempt->id,
                        'title' => $acceptedAttempt->quiz->title,
                        'percentage' => $acceptedAttempt->percentage,
                        'passed' => $acceptedAttempt->passed,
                        'passing_score' => $latestAttempt->quiz->passing_score,
                    ];
                })->values();

                return [
                    'average' => round($scoredAttempts->avg('percentage')),
                    'latest' => $attempts->first()->percentage,
                    'attempts' => $attempts->count(),
                    'accepted_by_quiz' => $acceptedByQuiz,
                ];
            });
    }

    public function storeInstructorBatch(Request $request)
    {
        abort_unless(auth()->user()?->role === 'instructor', 403);
        $request->merge(InputSanitizer::clean($request->all()));
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('instructor_batches')->where('instructor_id', auth()->id())],
        ]);
        InstructorBatch::create([
            'instructor_id' => auth()->id(),
            'name' => $data['name'],
        ]);

        return redirect()->to(route('dashboard.instructor') . '#progress')->with('success', 'Batch created.');
    }

    public function renameInstructorBatch(Request $request, InstructorBatch $batch)
    {
        abort_unless(auth()->user()?->role === 'instructor', 403);
        abort_unless($batch->instructor_id === auth()->id(), 404);
        $request->merge(InputSanitizer::clean($request->all()));
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('instructor_batches')->where('instructor_id', auth()->id())->ignore($batch->id)],
        ]);
        $batch->update(['name' => $data['name']]);

        return redirect()->to(route('dashboard.instructor') . '#progress')->with('success', 'Batch name updated.');
    }

    public function assignStudentToBatch(Request $request, InstructorBatch $batch)
    {
        abort_unless(auth()->user()?->role === 'instructor', 403);
        abort_unless($batch->instructor_id === auth()->id(), 404);
        $data = $request->validate([
            'student_id' => ['required', 'integer', Rule::exists('users', 'id')->where(fn ($query) => $query
                ->where('role', 'student')
                ->where('is_approved', true)
                ->where('is_active', true))],
        ]);
        $alreadyAssigned = DB::table('instructor_batch_students')
            ->join('instructor_batches', 'instructor_batches.id', '=', 'instructor_batch_students.instructor_batch_id')
            ->where('instructor_batches.instructor_id', auth()->id())
            ->where('instructor_batch_students.student_id', $data['student_id'])
            ->exists();
        if ($alreadyAssigned) {
            throw ValidationException::withMessages(['student_id' => 'This student is already assigned to one of your batches.']);
        }
        $batch->students()->attach($data['student_id']);

        return redirect()->to(route('dashboard.instructor') . '#progress')->with('success', 'Student added to the batch.');
    }

    public function removeStudentFromBatch(InstructorBatch $batch, User $student)
    {
        abort_unless(auth()->user()?->role === 'instructor', 403);
        abort_unless($batch->instructor_id === auth()->id(), 404);
        $batch->students()->detach($student->id);

        return redirect()->to(route('dashboard.instructor') . '#progress')->with('success', 'Student removed from the batch.');
    }

    private function hasCompletedRequiredLessons(Quiz $quiz, int $studentId): bool
    {
        if (! $quiz->requires_lessons) {
            return true;
        }

        $module = $quiz->learningModule;
        if (! $module || $module->is_locked) {
            return false;
        }

        $lessonIds = $quiz->prerequisites()->pluck('learning_module_topics.id');
        if ($lessonIds->isEmpty()) {
            return true;
        }

        $completedCount = StudentTopicProgress::where('student_id', $studentId)
            ->where('learning_module_id', $module->id)
            ->whereIn('learning_module_topic_id', $lessonIds)
            ->whereNotNull('completed_at')
            ->distinct()
            ->count('learning_module_topic_id');

        return $completedCount === $lessonIds->count();
    }

    public function takeQuiz(Quiz $quiz)
    {
        abort_unless(auth()->user()?->role === 'student', 403);
        abort_unless($quiz->is_published && ($quiz->questions()->exists() || $quiz->question_text), 404);
        abort_if($quiz->is_locked || ! $quiz->learningModule || $quiz->learningModule->is_locked, 404);
        abort_if($quiz->deadline_at && now()->greaterThanOrEqualTo($quiz->deadline_at), 404);
        abort_unless($this->hasViewedAllModuleTopics($quiz, auth()->id()), 403, 'Open all course topics before taking this quiz.');
        abort_unless($this->hasCompletedRequiredLessons($quiz, auth()->id()), 403, 'Complete all module lessons before taking this quiz.');
        $attemptLimit = $quiz->attempt_limit ?? self::MAX_QUIZ_ATTEMPTS;
        if ($attemptLimit === 0 && $this->studentHasPassedUnlimitedQuiz($quiz, auth()->id())) {
            return redirect()
                ->to(route('dashboard.student') . '#quizzes')
                ->with('quiz_notice', 'You have already passed this quiz.');
        }
        if ($attemptLimit > 0 && QuizAttempt::where('quiz_id', $quiz->id)->where('student_id', auth()->id())->count() >= $attemptLimit) {
            return redirect()
                ->to(route('dashboard.student') . '#quizzes')
                ->with('quiz_notice', 'You have used all ' . $attemptLimit . ' attempts for this quiz.');
        }

        $questions = $this->shuffledQuizQuestions($this->quizQuestionItems($quiz));

        return View::make('dashboard.quiz', [
            'user' => auth()->user(),
            'quiz' => $quiz,
            'questions' => $questions,
            'attemptLimit' => $attemptLimit,
        ]);
    }

    public function submitQuiz(Request $request, Quiz $quiz, ActivityLogger $activityLogger)
    {
        abort_if(auth()->user()?->role !== 'student', 403);
        abort_unless($quiz->is_published && ($quiz->questions()->exists() || $quiz->question_text), 404);
        abort_if($quiz->is_locked || ! $quiz->learningModule || $quiz->learningModule->is_locked, 404);
        abort_if($quiz->deadline_at && now()->greaterThanOrEqualTo($quiz->deadline_at), 404);
        abort_unless($this->hasViewedAllModuleTopics($quiz, auth()->id()), 403, 'Open all course topics before taking this quiz.');
        abort_unless($this->hasCompletedRequiredLessons($quiz, auth()->id()), 403, 'Complete all module lessons before taking this quiz.');
        $attemptLimit = $quiz->attempt_limit ?? self::MAX_QUIZ_ATTEMPTS;
        abort_if(
            $attemptLimit === 0 && $this->studentHasPassedUnlimitedQuiz($quiz, auth()->id()),
            403,
            'You have already passed this quiz.',
        );
        abort_if(
            $attemptLimit > 0 && QuizAttempt::where('quiz_id', $quiz->id)->where('student_id', auth()->id())->count() >= $attemptLimit,
            403,
            'You have used all ' . $attemptLimit . ' attempts for this quiz.',
        );

        $questions = $this->quizQuestionItems($quiz);
        abort_if($questions->isEmpty(), 404);

        $submittedAnswers = $request->input('answers');
        $structuredAnswers = is_array($submittedAnswers)
            && ($submittedAnswers === [] || is_array(reset($submittedAnswers)));

        if ($structuredAnswers) {
            $data = $request->validate([
                'answers' => ['required', 'array', 'size:' . $questions->count()],
                'answers.*.question_id' => ['required', 'integer', 'distinct'],
                'answers.*.answer' => ['required', 'string', 'max:255'],
            ]);
            $questionsById = $questions->keyBy(fn (QuizQuestion $question) => $question->getKey());
            $submittedQuestionIds = collect($data['answers'])->pluck('question_id')->map(fn ($id) => (int) $id);
            $expectedQuestionIds = $questions->modelKeys();
            sort($expectedQuestionIds);
            abort_if(
                $submittedQuestionIds->sort()->values()->all()
                    !== $expectedQuestionIds,
                422,
                'The quiz questions changed. Refresh the quiz and try again.',
            );

            $questions = collect($data['answers'])
                ->map(fn (array $item) => $questionsById->get((int) $item['question_id']));
            $answers = collect($data['answers'])->pluck('answer')->all();
        } else {
            if (! is_array($submittedAnswers)
                || array_keys($submittedAnswers) !== range(0, $questions->count() - 1)) {
                throw ValidationException::withMessages([
                    'answers' => 'Answer every question before submitting the quiz.',
                ]);
            }

            $answers = $request->validate([
                'answers' => ['required', 'array', 'size:' . $questions->count()],
                'answers.*' => ['required', 'string', 'max:255'],
            ])['answers'];
        }

        $totalQuestions = $questions->count();
        $review = $questions->values()->map(function ($question, $index) use ($answers): array {
            $answer = $answers[$index];
            $correctAnswer = (string) $question->correct_answer;
            $isCorrect = $question->type === 'identification'
                ? in_array(mb_strtolower(trim($answer)), array_map(
                    fn ($candidate) => mb_strtolower(trim((string) $candidate)),
                    [$correctAnswer, ...($question->accepted_answers ?? [])],
                ), true)
                : $answer === $correctAnswer;

            return [
                'question_id' => $question->id,
                'prompt' => $question->prompt,
                'answer' => $answer,
                'correct_answer' => $correctAnswer,
                'is_correct' => $isCorrect,
                'linked_lesson' => $question->linkedLesson?->title,
            ];
        });
        $correctAnswers = $review->where('is_correct', true)->count();
        $percentage = (int) round(($correctAnswers / $totalQuestions) * 100);

        $attemptNumber = DB::transaction(function () use ($quiz, $totalQuestions, $correctAnswers, $percentage, $review, $activityLogger, $attemptLimit): int {
            Quiz::whereKey($quiz->id)->lockForUpdate()->firstOrFail();
            abort_if(
                $attemptLimit === 0 && $this->studentHasPassedUnlimitedQuiz($quiz, auth()->id()),
                403,
                'You have already passed this quiz.',
            );
            $attemptCount = QuizAttempt::where('quiz_id', $quiz->id)
                ->where('student_id', auth()->id())
                ->count();
            abort_if($attemptLimit > 0 && $attemptCount >= $attemptLimit, 403, 'You have used all ' . $attemptLimit . ' attempts for this quiz.');
            $attemptNumber = $attemptCount + 1;
            $attempt = QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'student_id' => auth()->id(),
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctAnswers,
                'percentage' => $percentage,
                'passed' => $percentage >= $quiz->passing_score,
                'submitted_at' => now(),
                'answers' => $review->map(fn ($item) => [
                    'question_id' => $item['question_id'],
                    'answer' => $item['answer'],
                    'is_correct' => $item['is_correct'],
                ])->all(),
            ]);
            $activityLogger->log(auth()->user(), 'quiz_submitted', $quiz, [
                'attempt_id' => $attempt->id,
                'percentage' => $percentage,
            ]);

            return $attemptNumber;
        });

        return response()->json([
            'score' => $correctAnswers,
            'total' => $totalQuestions,
            'percentage' => $percentage,
            'passed' => $percentage >= $quiz->passing_score,
            'passing_score' => $quiz->passing_score,
            'attempt_number' => $attemptNumber,
            'attempt_limit' => $attemptLimit,
            'can_retake' => $percentage < $quiz->passing_score
                && ($attemptLimit === 0 || $attemptNumber < $attemptLimit),
            'review' => $review,
        ]);
    }

    public function instructor(Request $request)
    {
        $quizzes = Quiz::with(['learningModule', 'questions'])->where('user_id', auth()->id())->latest()->get();
        $studentScores = $this->studentQuizScores($quizzes->pluck('id'));
        $learningModules = LearningModule::with(['topics', 'courseEditorSection'])->where('user_id', auth()->id())->orderBy('id')->get();
        $courseEditorUploadSectionId = $request->query('instructor_course_editor_section_id');
        $courseEditorUploadSection = $courseEditorUploadSectionId
            ? InstructorCourseEditorSection::where('instructor_id', auth()->id())->findOrFail($courseEditorUploadSectionId)
            : null;
        $courseEditorUploadType = $request->query('module_type');
        $students = User::where('role', 'student')->where('is_approved', true)->where('is_active', true)->orderBy('name')->get();
        $qualifications = $this->instructorQualifications(auth()->user());
        $tutorialVideos = TutorialVideo::where('user_id', auth()->id())->latest()->get();
        abort_if(
            $courseEditorUploadType !== null
                && ! in_array($courseEditorUploadType, ['introduction', 'basic', 'common', 'core', 'INTRODUCTION', 'BASIC COMPETENCIES', 'COMMON COMPETENCIES', 'CORE COMPETENCIES'], true),
            422,
            'The requested module type is invalid.',
        );

        return View::make('dashboard.instructor', [
            'user' => auth()->user(),
            'learningModules' => $learningModules,
            'courseProgressByModule' => $this->instructorCourseProgress($learningModules, $students),
            'courseEditorLabels' => $this->courseEditorLabels(auth()->user()),
            'courseEditorIntroBars' => $qualifications,
            'courseEditorUploadSection' => $courseEditorUploadSection,
            'courseEditorUploadType' => $courseEditorUploadType,
            ...$this->instructorQualificationData(auth()->user(), $learningModules, $students, $qualifications),
            'tutorialVideos' => $tutorialVideos,
            'videoCount' => $this->instructorVideoCount($learningModules, $tutorialVideos),
            'quizzes' => $quizzes,
            'studentCount' => $students->count(),
            'students' => $students,
            'studentScores' => $studentScores,
            'instructorBatches' => InstructorBatch::with(['students' => fn ($query) => $query->where('users.is_approved', true)->where('users.is_active', true)])->where('instructor_id', auth()->id())->orderBy('id')->get(),
            'unassignedStudents' => User::where('role', 'student')->where('is_approved', true)->where('is_active', true)->whereDoesntHave('instructorBatchesForStudent', fn ($query) => $query->where('instructor_id', auth()->id()))->orderBy('name')->get(),
            'studentAttemptsByStudent' => $this->instructorAttemptsByStudent($quizzes->pluck('id')),
        ]);
    }

    private function instructorVideoCount(Collection $learningModules, Collection $tutorialVideos): int
    {
        $videoTopics = $learningModules->sum(
            fn (LearningModule $module) => $module->topics->where('type', 'video')->count(),
        );
        $uploadedVideoModules = $learningModules->where('content_type', 'video')->count();

        return $videoTopics + $uploadedVideoModules + $tutorialVideos->count();
    }

    private function instructorAttemptsByStudent(Collection $quizIds): Collection
    {
        return QuizAttempt::with(['quiz.questions', 'student'])
            ->whereIn('quiz_id', $quizIds)
            ->whereHas('student', fn ($query) => $query->where('role', 'student')->where('is_approved', true)->where('is_active', true))
            ->latest('submitted_at')
            ->get()
            ->groupBy('student_id');
    }

    private function instructorCourseProgress(Collection $learningModules, Collection $students): Collection
    {
        $topicCounts = $learningModules->mapWithKeys(fn ($module) => [$module->id => $module->topics->count()]);
        $progressByModule = StudentTopicProgress::query()
            ->select('learning_module_id', 'student_id', DB::raw('count(*) as opened_topics'))
            ->whereIn('learning_module_id', $learningModules->modelKeys())
            ->whereIn('student_id', $students->modelKeys())
            ->groupBy('learning_module_id', 'student_id')
            ->get()
            ->groupBy('learning_module_id');

        return $progressByModule->mapWithKeys(function ($progressRows, $moduleId) use ($topicCounts, $students) {
            $topicCount = $topicCounts->get($moduleId, 0);
            $averageProgress = $topicCount > 0 && $students->isNotEmpty()
                ? (int) round(min(100, ($progressRows->sum('opened_topics') / ($topicCount * $students->count())) * 100))
                : 0;

            return [$moduleId => $averageProgress];
        });
    }

    private function instructorQualifications(User $instructor): Collection
    {
        return $this->courseEditorIntroBars($instructor)
            ->filter(fn (InstructorCourseEditorSection $section) => in_array(
                strtoupper(preg_replace('/\s+/', ' ', trim($section->title))),
                self::INSTRUCTOR_QUALIFICATIONS,
                true,
            ))
            ->sortBy(fn (InstructorCourseEditorSection $section) => array_search(
                strtoupper(preg_replace('/\s+/', ' ', trim($section->title))),
                self::INSTRUCTOR_QUALIFICATIONS,
                true,
            ))
            ->values();
    }

    private function instructorQualificationData(
        User $instructor,
        Collection $learningModules,
        ?Collection $students = null,
        ?Collection $qualifications = null,
    ): array {
        $students ??= User::where('role', 'student')->where('is_approved', true)->where('is_active', true)->orderBy('name')->get();
        $qualifications ??= $this->instructorQualifications($instructor);
        $moduleIds = $learningModules->modelKeys();
        $progressByStudentModule = StudentTopicProgress::query()
            ->whereIn('learning_module_id', $moduleIds)
            ->whereIn('student_id', $students->modelKeys())
            ->get(['student_id', 'learning_module_id', 'learning_module_topic_id'])
            ->groupBy('student_id')
            ->map(fn (Collection $rows) => $rows->groupBy('learning_module_id')
                ->map(fn (Collection $moduleRows) => $moduleRows->pluck('learning_module_topic_id')->unique()->values()));
        $moduleViewerCounts = StudentTopicProgress::query()
            ->whereIn('learning_module_id', $moduleIds)
            ->whereIn('student_id', $students->modelKeys())
            ->select('learning_module_id', DB::raw('count(distinct student_id) as viewer_count'))
            ->groupBy('learning_module_id')
            ->pluck('viewer_count', 'learning_module_id');
        $qualificationSummaries = $qualifications->map(function (InstructorCourseEditorSection $qualification) use (
            $learningModules,
            $students,
            $progressByStudentModule,
            $moduleViewerCounts,
        ) {
            $qualificationModules = $learningModules->where('instructor_course_editor_section_id', $qualification->id)->values();
            $competencyDefinitions = CourseCompetencies::forQualification($qualification->title);
            $levelOptions = $competencyDefinitions !== []
                ? collect($competencyDefinitions)->map(fn (array $definition) => [
                    'type' => $definition['key'],
                    'label' => $definition['label'],
                    'competency_key' => $definition['key'],
                ])
                : collect(self::COURSE_LEVELS)->map(function (string $label, string $type) {
                    return [
                        'type' => $type,
                        'label' => $label,
                        'level' => match ($type) {
                            'BASIC COMPETENCIES' => 'basic',
                            'COMMON COMPETENCIES' => 'common',
                            'CORE COMPETENCIES' => 'core',
                            default => $type,
                        },
                    ];
                })->values();
            $levels = $levelOptions->map(function (array $level) use (
                $qualificationModules,
                $students,
                $progressByStudentModule,
                $moduleViewerCounts,
            ) {
                $levelModules = isset($level['competency_key'])
                    ? $qualificationModules->where('competency_key', $level['competency_key'])->values()
                    : $qualificationModules->where('course_level', $level['level'])->values();
                $studentRows = $students->map(function (User $student) use ($levelModules, $progressByStudentModule) {
                    $viewedModules = $levelModules->filter(function (LearningModule $module) use ($progressByStudentModule, $student) {
                        return ($progressByStudentModule->get($student->id)?->get($module->id)?->isNotEmpty()) ?? false;
                    })->values();
                    $totalTopics = $levelModules->sum(fn (LearningModule $module) => $module->topics->count());
                    $openedTopics = $levelModules->sum(fn (LearningModule $module) => $progressByStudentModule
                        ->get($student->id)?->get($module->id, collect())->count() ?? 0);

                    return [
                        'student' => $student,
                        'units_viewed' => $viewedModules->count(),
                        'percent' => $totalTopics > 0 ? (int) round(($openedTopics / $totalTopics) * 100) : 0,
                        'viewed_modules' => $viewedModules,
                        'unviewed_modules' => $levelModules->reject(fn (LearningModule $module) => $viewedModules->contains('id', $module->id))->values(),
                    ];
                });

                return [
                    'type' => $level['type'],
                    'label' => $level['label'],
                    'units' => $levelModules,
                    'unit_count' => $levelModules->count(),
                    'progress' => $students->isNotEmpty()
                        ? (int) round($studentRows->avg('percent'))
                        : 0,
                    'module_viewer_counts' => $moduleViewerCounts,
                    'student_rows' => $studentRows,
                ];
            });
            $totalTopics = $qualificationModules->sum(fn (LearningModule $module) => $module->topics->count());
            $qualificationProgress = $students->isNotEmpty() && $totalTopics > 0
                ? (int) round($students->avg(function (User $student) use ($qualificationModules, $progressByStudentModule, $totalTopics) {
                    $openedTopics = $qualificationModules->sum(fn (LearningModule $module) => $progressByStudentModule
                        ->get($student->id)?->get($module->id, collect())->count() ?? 0);

                    return ($openedTopics / $totalTopics) * 100;
                }))
                : 0;

            return [
                'section' => $qualification,
                'modules' => $qualificationModules,
                'unit_count' => $qualificationModules->count(),
                'student_count' => $students->count(),
                'progress' => $qualificationProgress,
                'levels' => $levels,
            ];
        });

        return [
            'qualificationSummaries' => $qualificationSummaries,
            'moduleViewerCounts' => $moduleViewerCounts,
            'courseLevels' => self::COURSE_LEVELS,
        ];
    }

    public function toggleModuleLock(LearningModule $learningModule)
    {
        abort_unless($learningModule->user_id === auth()->id(), 403);

        $learningModule->update(['is_locked' => ! $learningModule->is_locked]);

        return redirect()->to(route('dashboard.instructor') . '#module-access')->with('success', 'Module lock status updated.');
    }

    public function destroyModule(LearningModule $learningModule)
    {
        abort_unless($learningModule->user_id === auth()->id(), 403);

        $this->deleteLearningModule($learningModule, auth()->id());

        return redirect()->to(route('dashboard.instructor') . '#module-access')->with('success', 'Module and its linked quizzes were deleted.');
    }

    private function deleteLearningModule(LearningModule $learningModule, ?int $quizOwnerId = null): void
    {
        $filePath = $learningModule->file_path;
        $lessonPdfPaths = $learningModule->topics()->whereNotNull('lesson_pdf_path')->pluck('lesson_pdf_path');
        DB::transaction(function () use ($learningModule, $quizOwnerId): void {
            $quizzes = Quiz::where('learning_module_id', $learningModule->id);

            if ($quizOwnerId !== null) {
                $quizzes->where('user_id', $quizOwnerId);
            }

            $quizzes->delete();
            $learningModule->delete();
        });

        if ($filePath && ! Storage::disk('public')->delete($filePath)) {
            throw new \RuntimeException('The module was deleted, but its stored file could not be removed.');
        }

        foreach ($lessonPdfPaths as $lessonPdfPath) {
            if (! Storage::disk('public')->delete($lessonPdfPath)) {
                throw new \RuntimeException('The module was deleted, but a lesson PDF could not be removed.');
            }
        }
    }

    public function updateModule(Request $request, LearningModule $learningModule)
    {
        abort_unless($learningModule->user_id === auth()->id(), 403);
        $request->merge(InputSanitizer::clean($request->all()));

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string', 'max:5000'],
            'instructor_course_editor_section_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('instructor_course_editor_sections', 'id')
                    ->where(fn ($query) => $query->where('instructor_id', auth()->id())),
            ],
            'type' => ['sometimes', 'required', Rule::in(['introduction', 'basic', 'common', 'core', 'INTRODUCTION', 'BASIC COMPETENCIES', 'COMMON COMPETENCIES', 'CORE COMPETENCIES', 'COMPETENCY'])],
            'competency_key' => ['sometimes', 'nullable', 'string', 'max:80'],
            'return_to' => ['sometimes', 'in:upload'],
        ]);

        abort_if(empty($data), 422, 'No changes provided.');

        $targetQualificationId = $data['instructor_course_editor_section_id'] ?? $learningModule->instructor_course_editor_section_id;
        $targetQualification = InstructorCourseEditorSection::where('instructor_id', auth()->id())->find($targetQualificationId);
        $competencies = CourseCompetencies::forQualification($targetQualification?->title);
        if ($competencies !== []) {
            $explicitCompetencyKey = $data['competency_key'] ?? null;
            $definition = $explicitCompetencyKey !== null
                ? CourseCompetencies::find($targetQualification?->title, $explicitCompetencyKey)
                : CourseCompetencies::find($targetQualification?->title, $learningModule->competency_key);
            if ($explicitCompetencyKey !== null) {
                abort_unless($definition, 422, 'Select a valid competency for this qualification.');
            } else {
                $definition ??= CourseCompetencies::defaultFor($targetQualification?->title, $data['type'] ?? $learningModule->course_level);
            }
            abort_unless($definition, 422, 'Select a valid competency for this qualification.');
            $data['competency_key'] = $definition['key'];
            $data['type'] = $definition['type'];
        } elseif ($learningModule->competency_key !== null || array_key_exists('competency_key', $data)) {
            $data['competency_key'] = null;
            $data['type'] = self::storedModuleType($data['type'] ?? $learningModule->course_level);
        }
        if (! empty($data['type']) && $data['type'] !== 'COMPETENCY') {
            $data['type'] = self::storedModuleType($data['type']);
        }

        $returnToUpload = ($data['return_to'] ?? null) === 'upload';
        unset($data['return_to']);
        $learningModule->update($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'module' => $learningModule->only(['id', 'name', 'description'])]);
        }

        if ($returnToUpload) {
            return redirect()->to(route('dashboard.instructor') . '#upload')
                ->with('success', 'Module moved to the selected qualification and level.');
        }

        return redirect()->to(route('dashboard.instructor') . '#module-access')
            ->with('success', 'Module updated successfully.');
    }

    public function updateCourseEditorSettings(Request $request)
    {
        abort_unless($request->user()?->role === 'instructor', 403);
        $request->merge(InputSanitizer::clean($request->all()));

        $data = $request->validate([
            'labels' => ['required', 'array:introduction,basic,common,core'],
            'labels.introduction' => ['required', 'string', 'max:80'],
            'labels.basic' => ['required', 'string', 'max:80'],
            'labels.common' => ['required', 'string', 'max:80'],
            'labels.core' => ['required', 'string', 'max:80'],
            'intro_bars' => ['sometimes', 'array', 'max:20'],
            'intro_bars.*' => ['required', 'string', 'max:80'],
        ]);

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = InstructorCourseEditorSetting::updateOrCreate(
                ['instructor_id' => $request->user()->id],
                ['section_labels' => $data['labels']],
            );

            foreach ($data['intro_bars'] ?? [] as $sortOrder => $title) {
                InstructorCourseEditorSection::updateOrCreate(
                    ['instructor_id' => $request->user()->id, 'sort_order' => $sortOrder],
                    ['title' => $title],
                );
            }

            return $setting;
        });

        return response()->json([
            'success' => true,
            'labels' => $setting->section_labels,
            'intro_bars' => $this->courseEditorIntroBars($request->user())->map(fn ($section) => [
                'id' => $section->id,
                'title' => $section->title,
            ]),
        ]);
    }

    private function courseEditorLabels(User $instructor): array
    {
        $sectionLabels = InstructorCourseEditorSetting::where('instructor_id', $instructor->id)->first()?->section_labels ?? [];

        $labels = array_merge([
            'introduction' => 'Introduction',
            'basic' => 'Competency 1',
            'common' => 'Competency 2',
            'core' => 'Competency 3',
        ], array_intersect_key($sectionLabels, array_flip(['introduction', 'basic', 'common', 'core'])));

        foreach ([
            'basic' => ['Basic', 'Basic Competencies', 'BASIC COMPETENCIES'],
            'common' => ['Common', 'Common Competencies', 'COMMON COMPETENCIES'],
            'core' => ['Core', 'Core Competencies', 'CORE COMPETENCIES'],
        ] as $key => $legacyLabels) {
            if (in_array($labels[$key], $legacyLabels, true)) {
                $labels[$key] = 'Competency ' . match ($key) {
                    'basic' => '1',
                    'common' => '2',
                    'core' => '3',
                };
            }
        }

        return $labels;
    }

    private function courseEditorIntroBars(User $instructor): Collection
    {
        $sections = InstructorCourseEditorSection::where('instructor_id', $instructor->id)->orderBy('sort_order')->get();
        $knownTitles = $sections->map(fn (InstructorCourseEditorSection $section) => strtoupper(preg_replace('/\s+/', ' ', trim($section->title))));
        $nextSortOrder = $sections->isEmpty() ? 0 : ((int) $sections->max('sort_order')) + 1;

        foreach (self::INSTRUCTOR_QUALIFICATIONS as $title) {
            if (! $knownTitles->contains($title)) {
                InstructorCourseEditorSection::create([
                    'instructor_id' => $instructor->id,
                    'title' => $title,
                    'sort_order' => $nextSortOrder++,
                ]);
            }
        }

        return InstructorCourseEditorSection::where('instructor_id', $instructor->id)->orderBy('sort_order')->get();
    }

    public function storeModuleTopic(Request $request, LearningModule $learningModule)
    {
        abort_unless($learningModule->user_id === auth()->id(), 403);
        $request->merge(InputSanitizer::clean($request->all()));

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:video,quiz,lesson'],
            'content_type' => ['sometimes', 'in:pdf,text'],
            'content' => ['nullable', 'string', 'max:20000'],
            'lesson_text' => ['nullable', 'string', 'max:20000'],
        ]);

        if ($data['type'] === 'video') {
            Validator::make($data, [
                'content' => [
                    'required',
                    'url',
                    'max:2048',
                    'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=[A-Za-z0-9_-]{11}|youtu\.be\/[A-Za-z0-9_-]{11})(?:[?&][^\s]*)?$/i',
                ],
            ], [
                'content.regex' => 'Enter a valid YouTube watch or youtu.be link.',
            ])->validate();
        }

        $topic = $learningModule->topics()->create([
            ...$data,
            'sort_order' => ((int) $learningModule->topics()->max('sort_order')) + 1,
        ]);

        return response()->json(['success' => true, 'topic' => $topic]);
    }

    public function updateModuleTopic(Request $request, LearningModuleTopic $topic)
    {
        abort_unless($topic->learningModule->user_id === auth()->id(), 403);
        $returnToVideos = $request->input('return_to') === 'videos';
        if ($returnToVideos) {
            abort_unless($topic->type === 'video', 404);
        }
        $request->merge(InputSanitizer::clean($request->all()));

        $validator = Validator::make($request->all(), [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'type' => ['sometimes', 'required', 'in:video,quiz,lesson'],
            'content_type' => ['sometimes', 'in:pdf,text'],
            'content' => ['nullable', 'string', 'max:20000'],
            'lesson_text' => ['nullable', 'string', 'max:20000'],
        ]);
        if ($returnToVideos && $validator->fails()) {
            throw (new ValidationException($validator))->redirectTo(route('dashboard.instructor') . '#videos');
        }
        $data = $validator->validate();
        abort_if(empty($data), 422, 'No changes provided.');

        $targetType = $data['type'] ?? $topic->type;
        if ($targetType === 'video' && (array_key_exists('content', $data) || ($data['type'] ?? null) === 'video')) {
            Validator::make($data + ['content' => $topic->content], [
                'content' => [
                    'required',
                    'url',
                    'max:2048',
                    'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=[A-Za-z0-9_-]{11}|youtu\.be\/[A-Za-z0-9_-]{11})(?:[?&][^\s]*)?$/i',
                ],
            ], [
                'content.regex' => 'Enter a valid YouTube watch or youtu.be link.',
            ])->validate();
        }

        $topic->update($data);

        if ($returnToVideos) {
            return redirect()->to(route('dashboard.instructor') . '#videos')->with('success', 'Video lesson title updated.');
        }

        return response()->json(['success' => true, 'topic' => $topic]);
    }

    public function storeModuleTopicPdf(Request $request, LearningModuleTopic $topic)
    {
        abort_unless($topic->learningModule->user_id === auth()->id(), 403);
        abort_unless($topic->type === 'lesson', 422, 'PDF files can only be uploaded to lesson topics.');

        $data = $request->validate([
            'lesson_pdf' => ['required', 'file', 'mimes:pdf', 'max:51200'],
        ]);

        $newPath = $data['lesson_pdf']->store('lesson-pdfs', 'public');
        if (! $newPath) {
            throw new \RuntimeException('The lesson PDF could not be stored.');
        }

        $oldPath = $topic->lesson_pdf_path;
        $topic->update([
            'lesson_pdf_path' => $newPath,
            'lesson_pdf_filename' => $data['lesson_pdf']->getClientOriginalName(),
        ]);

        if ($oldPath && ! Storage::disk('public')->delete($oldPath)) {
            throw new \RuntimeException('The new lesson PDF was saved, but the previous PDF could not be removed.');
        }

        return response()->json([
            'success' => true,
            'pdf_url' => '/storage/' . $newPath,
            'filename' => $topic->lesson_pdf_filename,
        ]);
    }

    public function destroyModuleTopic(Request $request, LearningModuleTopic $topic)
    {
        abort_unless($topic->learningModule->user_id === auth()->id(), 403);
        $returnToVideos = $request->input('return_to') === 'videos';
        if ($returnToVideos) {
            abort_unless($topic->type === 'video', 404);
        }
        $lessonPdfPath = $topic->lesson_pdf_path;
        $topic->delete();

        if ($lessonPdfPath && ! Storage::disk('public')->delete($lessonPdfPath)) {
            throw new \RuntimeException('The lesson was deleted, but its stored PDF could not be removed.');
        }

        if ($returnToVideos) {
            return redirect()->to(route('dashboard.instructor') . '#videos')->with('success', 'Video lesson deleted.');
        }

        return response()->json(['success' => true]);
    }

    public function toggleQuizLock(Quiz $quiz)
    {
        Gate::authorize('manage', $quiz);

        $quiz->update(['is_locked' => ! $quiz->is_locked]);

        return redirect()->to(route('dashboard.instructor') . '#quiz-access')->with('success', 'Quiz lock status updated.');
    }

    public function updateQuizDeadline(Request $request, Quiz $quiz)
    {
        Gate::authorize('manage', $quiz);

        $data = $request->validate([
            'deadline_at' => ['nullable', 'date', 'after:now'],
        ]);

        $quiz->update([
            'deadline_at' => $data['deadline_at'] ?? null,
        ]);

        return redirect()->route('dashboard.instructor.quizzes.manage', $quiz)
            ->with('success', $quiz->deadline_at ? 'Quiz deadline extended.' : 'Quiz deadline removed.');
    }

    public function destroyQuiz(Quiz $quiz)
    {
        Gate::authorize('manage', $quiz);
        $quiz->delete();

        return redirect()->to(route('dashboard.instructor') . '#quiz-access')->with('success', 'Quiz and its student attempts were deleted.');
    }

    public function storeQuiz(Request $request, ActivityLogger $activityLogger)
    {
        abort_if(auth()->user()?->role !== 'instructor', 403);
        $request->merge(InputSanitizer::clean($request->all()));

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'learning_module_id' => [
                'required',
                Rule::exists('learning_modules', 'id')->where('user_id', auth()->id()),
            ],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
            'attempt_limit' => ['sometimes', 'integer', 'min:0', 'max:5'],
            'requires_lessons' => ['sometimes', 'boolean'],
            'prerequisite_topic_ids' => ['required_if:requires_lessons,1', 'array', 'min:1'],
            'prerequisite_topic_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('learning_module_topics', 'id'),
            ],
            'deadline_at' => ['nullable', 'date', 'after:now'],
            'questions_json' => ['required', 'string', 'max:100000'],
        ]);

        $questions = json_decode($data['questions_json'], true);
        if (! is_array($questions) || $questions === [] || count($questions) > 50) {
            throw ValidationException::withMessages([
                'questions_json' => 'Add between 1 and 50 quiz questions.',
            ]);
        }

        foreach ($questions as $questionIndex => $question) {
            if (! is_array($question)) {
                throw ValidationException::withMessages([
                    'questions_json' => 'Question ' . ($questionIndex + 1) . ' has an invalid format.',
                ]);
            }

            $questions[$questionIndex] = $this->validateQuizQuestion($question);
        }

        $linkedTopicIds = collect($questions)
            ->pluck('linked_topic_id')
            ->filter()
            ->unique()
            ->values();
        if ($linkedTopicIds->isNotEmpty()) {
            $validLinkedTopicCount = LearningModuleTopic::where('learning_module_id', $data['learning_module_id'])
                ->where('type', '!=', 'quiz')
                ->whereIn('id', $linkedTopicIds)
                ->count();
            if ($validLinkedTopicCount !== $linkedTopicIds->count()) {
                throw ValidationException::withMessages([
                    'questions_json' => 'Link each question only to a lesson or topic in the selected module.',
                ]);
            }
        }

        $prerequisiteTopicIds = $data['prerequisite_topic_ids'] ?? [];
        $validPrerequisiteCount = LearningModuleTopic::where('learning_module_id', $data['learning_module_id'])
            ->where('type', '!=', 'quiz')
            ->whereIn('id', $prerequisiteTopicIds)
            ->count();
        if ($validPrerequisiteCount !== count($prerequisiteTopicIds)) {
            throw ValidationException::withMessages([
                'prerequisite_topic_ids' => 'Choose only lessons or topics from the selected module.',
            ]);
        }

        if (($data['requires_lessons'] ?? true) && count($prerequisiteTopicIds) === 0) {
            throw ValidationException::withMessages([
                'prerequisite_topic_ids' => 'Choose at least one prerequisite lesson or topic.',
            ]);
        }

        $quiz = DB::transaction(function () use ($data, $questions, $prerequisiteTopicIds, $activityLogger): Quiz {
            $module = LearningModule::findOrFail($data['learning_module_id']);
            $quiz = Quiz::create([
                'user_id' => auth()->id(),
                'learning_module_id' => $module->id,
                'requires_lessons' => $data['requires_lessons'] ?? true,
                'title' => $data['title'],
                'module' => (string) $module->id,
                'duration_minutes' => 0, // Retained for the legacy non-null database column.
                'passing_score' => $data['passing_score'],
                'attempt_limit' => $data['attempt_limit'] ?? self::MAX_QUIZ_ATTEMPTS,
                'question_type' => 'group',
                'question_text' => $data['title'],
                'question_number' => 1,
                'deadline_at' => $data['deadline_at'] ?? null,
                'is_published' => false,
            ]);
            foreach ($questions as $index => $question) {
                $quiz->questions()->create([
                    ...$question,
                    'sort_order' => $index + 1,
                ]);
            }
            $selectedPrerequisiteIds = ($data['requires_lessons'] ?? true) ? $prerequisiteTopicIds : [];
            $quiz->prerequisites()->sync($selectedPrerequisiteIds);
            $activityLogger->log(auth()->user(), 'quiz_created', $quiz, [
                'learning_module_id' => $module->id,
                'question_count' => count($questions),
                'prerequisite_topic_ids' => $selectedPrerequisiteIds,
            ]);

            return $quiz;
        });

        return redirect()->route('dashboard.instructor.quizzes.manage', $quiz)
            ->with('success', 'Quiz created as a draft. Add or review questions before publishing.');
    }

    public function manageQuiz(Quiz $quiz)
    {
        Gate::authorize('manage', $quiz);
        $quiz->load(['learningModule.topics', 'questions.linkedLesson']);

        return View::make('dashboard.instructor-quiz', [
            'user' => auth()->user(),
            'quiz' => $quiz,
            'quizHasAttempts' => $quiz->attempts()->exists(),
            'canEditQuestions' => ! $quiz->is_published && ! $quiz->attempts()->exists(),
        ]);
    }

    public function storeQuizQuestion(Request $request, Quiz $quiz, ActivityLogger $activityLogger)
    {
        Gate::authorize('manage', $quiz);
        abort_if($quiz->is_published || $quiz->attempts()->exists(), 403, 'Create a new quiz to change published questions.');
        $request->merge(InputSanitizer::clean($request->all()));
        $data = $this->validateQuizQuestion($request->all());
        if (! empty($data['linked_topic_id'])) {
            $isValidTopic = LearningModuleTopic::where('learning_module_id', $quiz->learning_module_id)
                ->where('type', '!=', 'quiz')
                ->whereKey($data['linked_topic_id'])
                ->exists();
            if (! $isValidTopic) {
                throw ValidationException::withMessages([
                    'linked_topic_id' => 'Choose a lesson or topic from this quiz module.',
                ]);
            }
        }

        DB::transaction(function () use ($quiz, $data, $activityLogger): void {
            $question = $quiz->questions()->create([
                ...$data,
                'sort_order' => ((int) $quiz->questions()->max('sort_order')) + 1,
            ]);
            $activityLogger->log(auth()->user(), 'quiz_question_added', $quiz, [
                'question_id' => $question->id,
                'type' => $question->type,
            ]);
        });

        return redirect()->route('dashboard.instructor.quizzes.manage', $quiz)
            ->with('success', 'Question added to the quiz.');
    }

    public function destroyQuizQuestion(Quiz $quiz, \App\Models\QuizQuestion $question, ActivityLogger $activityLogger)
    {
        Gate::authorize('manage', $quiz);
        abort_if($quiz->is_published || $quiz->attempts()->exists(), 403, 'Create a new quiz to change published questions.');
        abort_unless($question->quiz_id === $quiz->id, 404);

        DB::transaction(function () use ($quiz, $question, $activityLogger): void {
            $question->delete();
            $activityLogger->log(auth()->user(), 'quiz_question_removed', $quiz, [
                'question_id' => $question->id,
            ]);

            if ($quiz->is_published && ! $quiz->questions()->exists()) {
                $quiz->update(['is_published' => false]);
                $activityLogger->log(auth()->user(), 'quiz_unpublished', $quiz, [
                    'reason' => 'last_question_removed',
                ]);
            }

            $quiz->questions()->orderBy('sort_order')->get()
                ->each(fn ($item, $index) => $item->update(['sort_order' => $index + 1]));
        });

        return redirect()->route('dashboard.instructor.quizzes.manage', $quiz)
            ->with('success', 'Question removed from the quiz.');
    }

    public function toggleQuizPublished(Quiz $quiz, ActivityLogger $activityLogger)
    {
        Gate::authorize('manage', $quiz);

        if (! $quiz->is_published && ! $quiz->learning_module_id) {
            return redirect()->route('dashboard.instructor.quizzes.manage', $quiz)
                ->withErrors(['publish' => 'Associate this quiz with a module before publishing.']);
        }

        if (! $quiz->is_published && ! $quiz->questions()->exists()) {
            return redirect()->route('dashboard.instructor.quizzes.manage', $quiz)
                ->withErrors(['publish' => 'Add at least one question before publishing this quiz.']);
        }

        DB::transaction(function () use ($quiz, $activityLogger): void {
            $quiz->update(['is_published' => ! $quiz->is_published]);
            $activityLogger->log(auth()->user(), $quiz->is_published ? 'quiz_published' : 'quiz_unpublished', $quiz);
        });
        $message = $quiz->is_published ? 'Quiz published for students.' : 'Quiz unpublished.';

        return redirect()->route('dashboard.instructor.quizzes.manage', $quiz)->with('success', $message);
    }

    private function validateQuizQuestion(array $question): array
    {
        $data = Validator::make($question, [
            'type' => ['required', 'in:multiple_choice,identification'],
            'prompt' => ['required', 'string', 'max:5000'],
            'options' => ['required_if:type,multiple_choice', 'nullable', 'array', 'min:2', 'max:10'],
            'options.*' => ['required', 'string', 'max:255', 'distinct'],
            'correct_answer' => ['required', 'string', 'max:255'],
            'accepted_answers' => ['nullable', 'array', 'max:20'],
            'accepted_answers.*' => ['required', 'string', 'max:255', 'distinct'],
            'linked_topic_id' => ['nullable', 'integer', 'exists:learning_module_topics,id'],
        ])->validate();

        if ($data['type'] === 'multiple_choice' && ! in_array($data['correct_answer'], $data['options'], true)) {
            throw ValidationException::withMessages([
                'correct_answer' => 'Choose a correct answer that matches one of the options.',
            ]);
        }

        if ($data['type'] === 'identification') {
            $data['options'] = null;
        }

        return $data;
    }

    private function quizQuestionItems(Quiz $quiz): Collection
    {
        $questions = $quiz->questions()->get();
        if ($questions->isNotEmpty()) {
            return $questions;
        }

        if (! $quiz->question_text || ! $quiz->question_type) {
            return collect();
        }

        $options = array_values(array_filter([
            $quiz->choice_a,
            $quiz->choice_b,
            $quiz->choice_c,
            $quiz->choice_d,
        ]));
        $correctAnswer = $quiz->question_type === 'identification'
            ? $quiz->correct_choice
            : ($quiz->{'choice_' . strtolower((string) $quiz->correct_choice)} ?? '');

        return collect([new QuizQuestion([
            'type' => $quiz->question_type === 'identification' ? 'identification' : 'multiple_choice',
            'prompt' => $quiz->question_text,
            'options' => $options,
            'correct_answer' => $correctAnswer,
        ])]);
    }

    private function shuffledQuizQuestions(Collection $questions): Collection
    {
        if ($questions->count() < 2) {
            return $questions;
        }

        $originalOrder = $questions->map(fn (QuizQuestion $question) => $question->getKey())->all();
        $shuffled = $questions->shuffle()->values();

        if ($shuffled->map(fn (QuizQuestion $question) => $question->getKey())->all() === $originalOrder) {
            $shuffled->push($shuffled->shift());
        }

        return $shuffled->values();
    }

    public function storeModule(Request $request)
    {
        abort_if(auth()->user()?->role !== 'instructor', 403);
        $request->merge(InputSanitizer::clean($request->all()));
        $selectedQualification = InstructorCourseEditorSection::where('instructor_id', auth()->id())
            ->find($request->input('instructor_course_editor_section_id'));
        $competencies = CourseCompetencies::forQualification($selectedQualification?->title);
        $allowedModuleTypes = $competencies === []
            ? array_merge(array_keys(self::COURSE_LEVELS), ['introduction', 'INTRODUCTION', 'BASIC COMPETENCIES', 'COMMON COMPETENCIES', 'CORE COMPETENCIES'])
            : array_values(array_unique(array_merge(
                array_column($competencies, 'type'),
                array_map(
                    fn (string $level) => match ($level) {
                        'introduction' => 'INTRODUCTION',
                        'basic' => 'BASIC COMPETENCIES',
                        'common' => 'COMMON COMPETENCIES',
                        'core' => 'CORE COMPETENCIES',
                    },
                    array_column($competencies, 'level'),
                ),
            )));

        try {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'type' => ['required', Rule::in($allowedModuleTypes)],
                'competency_key' => $competencies !== []
                    ? ['sometimes', 'nullable', 'string', Rule::in(array_column($competencies, 'key'))]
                    : ['prohibited'],
                'instructor_course_editor_section_id' => [
                    'required',
                    'integer',
                    Rule::exists('instructor_course_editor_sections', 'id')
                        ->where(fn ($query) => $query->where('instructor_id', auth()->id())),
                ],
                'content_type' => ['required', 'in:pdf,ppt,video,photo,text'],
                'description' => ['required_if:content_type,text', 'nullable', 'string', 'max:20000'],
                'module_file' => match ($request->input('content_type')) {
                    'photo' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
                    'pdf' => ['required', 'file', 'mimes:pdf', 'max:51200'],
                    'ppt' => ['required', 'file', 'mimes:ppt,pptx', 'max:51200'],
                    'video' => ['required', 'file', 'mimes:mp4,webm,mov', 'max:40000'],
                    default => ['nullable', 'file'],
                },
            ]);
            $definition = array_key_exists('competency_key', $data) && $data['competency_key'] !== null
                ? CourseCompetencies::find($selectedQualification?->title, $data['competency_key'])
                : CourseCompetencies::defaultFor($selectedQualification?->title, $data['type']);
            if ($competencies !== [] && $data['type'] === 'COMPETENCY' && empty($data['competency_key'])) {
                throw ValidationException::withMessages(['competency_key' => 'Select a competency for this qualification.']);
            }
            if ($competencies !== [] && ! $definition) {
                throw ValidationException::withMessages(['competency_key' => 'Select a valid competency for this qualification.']);
            }
            if ($definition) {
                $data['type'] = $definition['type'];
                $data['competency_key'] = $definition['key'];
            } else {
                $data['type'] = self::storedModuleType($data['type']);
            }
        } catch (ValidationException $exception) {
            if ($request->expectsJson()) {
                throw $exception;
            }

            return redirect()->to(route('dashboard.instructor') . '#upload')
                ->withErrors($exception->validator)
                ->withInput();
        }

        $file = $request->file('module_file');
        $filePath = $file?->store('modules', 'public');
        if ($file && ! $filePath) {
            throw new \RuntimeException('The module file could not be stored.');
        }

        $module = LearningModule::create([
            'user_id' => auth()->id(),
            'instructor_course_editor_section_id' => $data['instructor_course_editor_section_id'],
            'competency_key' => $data['competency_key'] ?? null,
            'name' => $data['name'],
            'type' => $data['type'],
            'description' => $data['description'] ?? '',
            'content_type' => $data['content_type'],
            'file_path' => $filePath,
            'original_filename' => $file?->getClientOriginalName(),
        ]);

        $module->topics()->create([
            'title' => $module->name,
            'type' => 'lesson',
            'sort_order' => 0,
        ]);

        $redirectUrl = route('dashboard.instructor') . '#upload';
        $qualification = $module->courseEditorSection()->value('title');
        $level = $definition['label'] ?? (self::COURSE_LEVELS[$module->type] ?? $module->type);

        return redirect()->to($redirectUrl)->with('success', "Saved to {$qualification}, {$level}.");
    }

    private static function storedModuleType(string $type): string
    {
        return match ($type) {
            'introduction', 'INTRODUCTION' => 'INTRODUCTION',
            'basic' => 'BASIC COMPETENCIES',
            'common' => 'COMMON COMPETENCIES',
            'core' => 'CORE COMPETENCIES',
            default => $type,
        };
    }

    public function storeTutorialVideo(Request $request)
    {
        abort_if(auth()->user()?->role !== 'instructor', 403);
        $request->merge(InputSanitizer::clean($request->all()));

        $validator = Validator::make($request->all(), [
            'learning_module_id' => [
                'required',
                'integer',
                Rule::exists('learning_modules', 'id')->where('user_id', auth()->id()),
            ],
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => [
                'required',
                'url',
                'max:2048',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=[A-Za-z0-9_-]{11}|youtu\.be\/[A-Za-z0-9_-]{11})(?:[?&][^\s]*)?$/i',
            ],
        ], [
            'youtube_url.regex' => 'Enter a valid YouTube watch or youtu.be link.',
        ]);
        if ($validator->fails()) {
            throw (new ValidationException($validator))->redirectTo(route('dashboard.instructor') . '#videos');
        }
        $data = $validator->validated();

        $module = LearningModule::where('user_id', auth()->id())->findOrFail($data['learning_module_id']);
        $module->topics()->create([
            'title' => $data['title'],
            'type' => 'video',
            'content' => $data['youtube_url'],
            'sort_order' => ((int) $module->topics()->max('sort_order')) + 1,
        ]);

        return redirect()->to(route('dashboard.instructor') . '#videos')
            ->with('success', 'Video lesson added to ' . $module->name . '.');
    }

    public function destroyTutorialVideo(TutorialVideo $tutorialVideo)
    {
        abort_unless($tutorialVideo->user_id === auth()->id(), 403);
        $tutorialVideo->delete();

        return redirect()->to(route('dashboard.instructor') . '#videos')->with('success', 'Tutorial video was deleted.');
    }

    public function updateTutorialVideo(Request $request, TutorialVideo $tutorialVideo)
    {
        abort_unless(auth()->user()?->role === 'instructor' && $tutorialVideo->user_id === auth()->id(), 403);
        $request->merge(InputSanitizer::clean($request->all()));
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
        ]);
        if ($validator->fails()) {
            throw (new ValidationException($validator))->redirectTo(route('dashboard.instructor') . '#videos');
        }

        $tutorialVideo->update($validator->validated());

        return redirect()->to(route('dashboard.instructor') . '#videos')->with('success', 'Tutorial video title updated.');
    }

    public function admin()
    {
        return View::make('dashboard.admin', $this->adminDashboardData(auth()->user()));
    }

    public function updateMaintenanceMode(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $enabled = $request->boolean('maintenance_mode');
        SystemSetting::setMaintenanceMode($enabled);

        return redirect()
            ->to(route('dashboard.admin') . '#settings')
            ->with('success', $enabled
                ? 'Maintenance mode is enabled. Student and instructor access is blocked.'
                : 'Maintenance mode is disabled. Normal access is restored.');
    }

    private function adminDashboardData(User $user): array
    {
        $learningModules = LearningModule::with(['instructor', 'topics'])->orderBy('id')->get();
        $videoTutorialLinks = $learningModules->flatMap(function (LearningModule $module): Collection {
            return $module->topics
                ->where('type', 'video')
                ->map(fn (LearningModuleTopic $topic): array => [
                    'title' => $topic->title,
                    'url' => $topic->content,
                    'module' => $module->name,
                    'instructor' => $module->instructor?->name,
                ]);
        })->merge(
            TutorialVideo::with('instructor')->latest()->get()->map(fn (TutorialVideo $video): array => [
                'title' => $video->title,
                'url' => $video->youtube_url,
                'module' => null,
                'instructor' => $video->instructor?->name,
            ]),
        );
        $students = User::where('role', 'student')->where('is_approved', true)->latest()->get();
        $users = User::orderBy('role')->orderBy('name')->get();
        $moduleActivity = StudentTopicProgress::with(['student', 'topic', 'learningModule'])
            ->whereHas('student', fn ($query) => $query
                ->where('role', 'student')
                ->where('is_approved', true))
            ->latest('opened_at')
            ->get();
        $studentTotal = $students->count();
        $activeStudents = $students->where('is_active', true)->count();
        $inactiveStudents = $studentTotal - $activeStudents;
        $availableLessonIds = $learningModules
            ->where('is_locked', false)
            ->flatMap(fn (LearningModule $module) => $module->topics
                ->where('type', '!=', 'quiz')
                ->pluck('id'));
        $lessonProgress = $moduleActivity->whereIn('learning_module_topic_id', $availableLessonIds);
        $completedTopics = $lessonProgress->whereNotNull('completed_at')->count();
        $inProgressTopics = $lessonProgress->count() - $completedTopics;
        $progressTotal = $availableLessonIds->count() * $studentTotal;
        $notStartedTopics = max(0, $progressTotal - $completedTopics - $inProgressTopics);
        $activePercentage = $studentTotal ? (int) round(($activeStudents / $studentTotal) * 100) : 0;
        $completedPercentage = $progressTotal ? (int) round(($completedTopics / $progressTotal) * 100) : 0;
        $inProgressPercentage = $progressTotal ? (int) round(($inProgressTopics / $progressTotal) * 100) : 0;

        return [
            'user' => $user,
            'learningModules' => $learningModules,
            'videoTutorialLinks' => $videoTutorialLinks,
            'quizzes' => Quiz::with('instructor')->latest()->get(),
            'students' => $students,
            'users' => $users,
            'studentCount' => $students->where('is_active', true)->count(),
            'instructorCount' => $users
                ->where('role', 'instructor')
                ->where('is_approved', true)
                ->where('is_active', true)
                ->count(),
            'activeCourseCount' => $learningModules->count(),
            'analytics' => [
                'active_students' => $activeStudents,
                'inactive_students' => $inactiveStudents,
                'active_percentage' => $activePercentage,
                'inactive_percentage' => $studentTotal ? 100 - $activePercentage : 0,
                'student_total' => $studentTotal,
                'completed_topics' => $completedTopics,
                'in_progress_topics' => $inProgressTopics,
                'not_started_topics' => $notStartedTopics,
                'completed_percentage' => $completedPercentage,
                'in_progress_percentage' => $inProgressPercentage,
                'not_started_percentage' => $progressTotal
                    ? max(0, 100 - $completedPercentage - $inProgressPercentage)
                    : 0,
                'progress_total' => $progressTotal,
            ],
            'quizAttempts' => QuizAttempt::with(['student', 'quiz.learningModule'])
                ->whereHas('student', fn ($query) => $query->where('role', 'student'))
                ->latest('submitted_at')
                ->get(),
            'moduleActivity' => $moduleActivity,
            'maintenanceMode' => SystemSetting::maintenanceMode(),
        ];
    }
}
