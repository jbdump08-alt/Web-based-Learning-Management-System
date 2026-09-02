<?php

namespace App\Http\Controllers;

use App\Models\TutorialVideo;
use App\Models\LearningModule;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => View::make('dashboard.admin', [
                'user' => $user,
                'learningModules' => LearningModule::with('instructor')->latest()->get(),
                'tutorialVideos' => TutorialVideo::with('instructor')->latest()->get(),
                'quizzes' => Quiz::with('instructor')->latest()->get(),
            ]),
            'instructor' => View::make('dashboard.instructor', [
                'user' => $user,
                'tutorialVideos' => TutorialVideo::latest()->get(),
                'quizzes' => Quiz::where('user_id', $user->id)->latest()->get(),
            ]),
            default => View::make('dashboard.student', [
                'user' => $user,
                'learningModules' => LearningModule::latest()->get(),
                'tutorialVideos' => TutorialVideo::latest()->get(),
                'quizzes' => Quiz::latest()->get(),
                'deadlines' => LearningModule::whereNotNull('deadline_at')->get()
                    ->map(fn ($module) => (object) [
                        'title' => $module->name,
                        'type' => 'Module',
                        'deadline_at' => $module->deadline_at,
                    ])
                    ->merge(Quiz::whereNotNull('deadline_at')->get()->map(fn ($quiz) => (object) [
                        'title' => $quiz->title,
                        'type' => 'Quiz',
                        'deadline_at' => $quiz->deadline_at,
                    ]))
                    ->sortBy('deadline_at'),
            ]),
        };
    }

    public function student()
    {
        return View::make('dashboard.student', [
            'user' => auth()->user(),
            'learningModules' => LearningModule::latest()->get(),
            'tutorialVideos' => TutorialVideo::latest()->get(),
            'quizzes' => Quiz::latest()->get(),
            'deadlines' => LearningModule::whereNotNull('deadline_at')->get()
                ->map(fn ($module) => (object) [
                    'title' => $module->name,
                    'type' => 'Module',
                    'deadline_at' => $module->deadline_at,
                ])
                ->merge(Quiz::whereNotNull('deadline_at')->get()->map(fn ($quiz) => (object) [
                    'title' => $quiz->title,
                    'type' => 'Quiz',
                    'deadline_at' => $quiz->deadline_at,
                ]))
                ->sortBy('deadline_at'),
        ]);
    }

    public function instructor()
    {
        return View::make('dashboard.instructor', [
            'user' => auth()->user(),
            'tutorialVideos' => TutorialVideo::where('user_id', auth()->id())->latest()->get(),
            'quizzes' => Quiz::where('user_id', auth()->id())->latest()->get(),
        ]);
    }

    public function storeQuiz(Request $request)
    {
        abort_if(auth()->user()?->role !== 'instructor', 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'module' => ['required', 'in:m1,m2,m3'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
            'question_type' => ['required', 'in:mcq,truefalse,shortanswer,essay'],
            'question_text' => ['required', 'string', 'max:5000'],
            'deadline_at' => ['nullable', 'date'],
        ]);

        Quiz::create([
            ...$data,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('dashboard.instructor')->with('success', 'Quiz created successfully.');
    }

    public function storeModule(Request $request)
    {
        abort_if(auth()->user()?->role !== 'instructor', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:beginner,intermediate,advanced'],
            'description' => ['required', 'string', 'max:5000'],
            'module_file' => ['required', 'file', 'mimes:pdf', 'max:51200'],
            'deadline_at' => ['nullable', 'date'],
        ]);

        $file = $request->file('module_file');

        LearningModule::create([
            'user_id' => auth()->id(),
            'name' => $data['name'],
            'type' => $data['type'],
            'description' => $data['description'],
            'file_path' => $file->store('modules', 'public'),
            'original_filename' => $file->getClientOriginalName(),
            'deadline_at' => $data['deadline_at'] ?? null,
        ]);

        return redirect()->route('dashboard.instructor')->with('success', 'PDF module uploaded successfully.');
    }

    public function storeTutorialVideo(Request $request)
    {
        abort_if(auth()->user()?->role !== 'instructor', 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'description' => ['required', 'string', 'max:5000'],
            'youtube_url' => [
                'required',
                'url',
                'max:2048',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=[\w-]+|youtu\.be\/[\w-]+)/i',
            ],
        ], [
            'youtube_url.regex' => 'Enter a valid YouTube watch or youtu.be link.',
        ]);

        TutorialVideo::create([
            ...$data,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('dashboard.instructor')->with('success', 'Tutorial video added successfully.');
    }

    public function admin()
    {
        return View::make('dashboard.admin', [
            'user' => auth()->user(),
            'learningModules' => LearningModule::with('instructor')->latest()->get(),
            'tutorialVideos' => TutorialVideo::with('instructor')->latest()->get(),
            'quizzes' => Quiz::with('instructor')->latest()->get(),
        ]);
    }
}
