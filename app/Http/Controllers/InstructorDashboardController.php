<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostAnnouncementRequest;
use App\Http\Requests\PostQuickAnnouncementRequest;
use App\Models\Announcement;
use App\Models\LearningModule;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstructorDashboardController extends Controller
{
    public function courses(): View
    {
        $courses = LearningModule::withCount('topics')
            ->where('user_id', auth()->id())
            ->orderBy('id')
            ->get();

        return view('instructor.courses', [
            'user' => auth()->user(),
            'nav' => $this->navigation('instructor.courses'),
            'courses' => $courses,
        ]);
    }

    public function course(LearningModule $course): View
    {
        abort_unless($course->user_id === auth()->id(), 403);

        $course->load([
            'topics',
            'announcements.instructor',
        ]);
        $students = User::query()
            ->join('student_topic_progress', 'student_topic_progress.student_id', '=', 'users.id')
            ->where('users.role', 'student')
            ->where('users.is_approved', true)
            ->where('users.is_active', true)
            ->where('student_topic_progress.learning_module_id', $course->id)
            ->select('users.*')
            ->distinct()
            ->orderBy('users.name')
            ->get();

        return view('instructor.course', [
            'user' => auth()->user(),
            'nav' => $this->navigation('instructor.courses'),
            'course' => $course,
            'students' => $students,
        ]);
    }

    public function storeAnnouncement(PostAnnouncementRequest $request, LearningModule $course)
    {
        Announcement::create([
            ...$request->validated(),
            'learning_module_id' => $course->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('instructor.courses.show', $course)->with('success', 'Announcement posted.');
    }

    public function storeQuickAnnouncement(PostQuickAnnouncementRequest $request)
    {
        $validated = $request->validated();
        Announcement::create([
            'learning_module_id' => $validated['course_id'],
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()->route('dashboard.instructor')->with('success', 'Announcement posted.');
    }

    public function students(Request $request): View
    {
        $courses = LearningModule::where('user_id', auth()->id())->orderBy('name')->get();
        $courseId = $request->integer('course_id');
        abort_if($courseId && ! $courses->contains('id', $courseId), 403);

        $quizScores = DB::table('quiz_attempts')
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->select('quiz_attempts.student_id as user_id', 'quizzes.learning_module_id')
            ->selectRaw('quiz_attempts.percentage as score_percentage')
            ->where('quizzes.user_id', auth()->id())
            ->whereNotNull('quizzes.learning_module_id');
        $courseScores = DB::query()
            ->fromSub($quizScores, 'score_rows')
            ->select('user_id', 'learning_module_id')
            ->selectRaw('avg(score_percentage) as average_score')
            ->groupBy('user_id', 'learning_module_id');

        $studentQuery = User::query()
            ->join('student_topic_progress', 'student_topic_progress.student_id', '=', 'users.id')
            ->join('learning_modules', 'learning_modules.id', '=', 'student_topic_progress.learning_module_id')
            ->leftJoinSub($courseScores, 'course_scores', function ($join): void {
                $join->on('course_scores.user_id', '=', 'users.id')
                    ->on('course_scores.learning_module_id', '=', 'learning_modules.id');
            })
            ->where('users.role', 'student')
            ->where('users.is_approved', true)
            ->where('users.is_active', true)
            ->where('learning_modules.user_id', auth()->id())
            ->when($courseId, fn ($query) => $query->where('learning_modules.id', $courseId))
            ->when($request->string('search')->trim()->toString(), function ($query, $search): void {
                $query->where(fn ($query) => $query->where('users.name', 'like', '%' . $search . '%')
                    ->orWhere('users.email', 'like', '%' . $search . '%'));
            })
            ->select('users.id', 'users.name', 'users.email')
            ->selectRaw('learning_modules.id as learning_module_id, learning_modules.name as course_name')
            ->selectRaw('count(distinct student_topic_progress.learning_module_topic_id) as opened_topics')
            ->selectRaw('(select count(*) from learning_module_topics where learning_module_topics.learning_module_id = learning_modules.id) as total_topics')
            ->selectRaw('max(student_topic_progress.updated_at) as last_active, course_scores.average_score')
            ->groupBy('users.id', 'users.name', 'users.email', 'learning_modules.id', 'learning_modules.name', 'course_scores.average_score')
            ->orderBy('users.name');

        $students = $studentQuery->paginate(20)->withQueryString();

        return view('instructor.students', [
            'user' => auth()->user(),
            'nav' => $this->navigation('instructor.students'),
            'courses' => $courses,
            'students' => $students,
            'selectedCourseId' => $courseId,
            'search' => $request->string('search')->toString(),
        ]);
    }

    private function navigation(string $activeRoute): array
    {
        return [
            ['label' => 'Overview', 'icon' => 'fa-house', 'route' => 'dashboard.instructor', 'active' => $activeRoute === 'dashboard.instructor'],
            ['label' => 'My courses', 'icon' => 'fa-book-open', 'route' => 'instructor.courses', 'active' => $activeRoute === 'instructor.courses'],
            ['label' => 'Students', 'icon' => 'fa-users', 'route' => 'instructor.students', 'active' => $activeRoute === 'instructor.students'],
        ];
    }
}
