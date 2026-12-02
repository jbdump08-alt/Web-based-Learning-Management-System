@extends('layouts.app')

@section('title', 'Manage ' . $quiz->title)

@push('styles')
<style>
    .instructor-quiz-page {
        min-height: calc(100vh - 180px);
    }

    html[data-theme="dark"] body {
        background: #090b0f !important;
        color: #e9edf5;
    }

    html[data-theme="dark"] body:has(.instructor-quiz-page) .navbar,
    html[data-theme="dark"] body:has(.instructor-quiz-page) footer {
        border-color: #242a33;
        background: #111318;
    }

    html[data-theme="dark"] .instructor-quiz-page .card {
        border-color: #2a303a;
        background: #15181e;
        box-shadow: 0 6px 24px rgba(0, 0, 0, .18);
        color: #e9edf5;
    }

    html[data-theme="dark"] .instructor-quiz-page .card-header {
        border-color: #2a303a;
        background: #11161e;
        color: #72aaff;
    }

    html[data-theme="dark"] .instructor-quiz-page h1,
    html[data-theme="dark"] .instructor-quiz-page h2,
    html[data-theme="dark"] .instructor-quiz-page .form-label {
        color: #72aaff;
    }

    html[data-theme="dark"] .instructor-quiz-page .text-muted,
    html[data-theme="dark"] .instructor-quiz-page .small,
    html[data-theme="dark"] .instructor-quiz-page .form-text {
        color: #aebbd0 !important;
    }

    html[data-theme="dark"] .instructor-quiz-page .border-bottom {
        border-color: #2a303a !important;
    }

    html[data-theme="dark"] .instructor-quiz-page .form-control,
    html[data-theme="dark"] .instructor-quiz-page .form-select,
    html[data-theme="dark"] .instructor-quiz-page textarea {
        border-color: #38414f;
        background: #101319;
        color: #eef1f6;
    }

    html[data-theme="dark"] .instructor-quiz-page input::placeholder,
    html[data-theme="dark"] .instructor-quiz-page textarea::placeholder {
        color: #aebbd0;
        opacity: 1;
    }

    html[data-theme="dark"] .instructor-quiz-page .btn-outline-secondary,
    html[data-theme="dark"] .instructor-quiz-page .btn-outline-danger {
        border-color: #38414f;
        background: #11161e;
    }

    html[data-theme="dark"] .instructor-quiz-page .btn-outline-secondary {
        color: #d5dae3;
    }

    html[data-theme="dark"] .instructor-quiz-page .btn-outline-danger {
        border-color: #dc3545;
        color: #ff929b;
    }

    html[data-theme="dark"] .instructor-quiz-page .btn-primary {
        border-color: #0d6efd;
        background: #0d6efd;
        color: #fff;
    }

    html[data-theme="dark"] .instructor-quiz-page .badge.bg-info {
        background: #176b87 !important;
        color: #e9f8ff !important;
    }
</style>
@endpush

@section('content')
<main class="container py-4 instructor-quiz-page">
    <a href="{{ route('dashboard.instructor') }}#quizzes" class="btn btn-outline-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Back to quizzes
    </a>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="h3 mb-1">{{ $quiz->title }}</h1>
                <p class="text-muted mb-1">
                    {{ $quiz->learningModule?->name ?? 'Module unavailable' }}
                    · Passing score {{ $quiz->passing_score }}%
                    · {{ ($quiz->attempt_limit ?? 5) === 0 ? 'Unlimited attempts' : ($quiz->attempt_limit ?? 5) . ' attempts allowed' }}
                </p>
                <span class="badge {{ $quiz->is_published ? 'bg-success' : 'bg-secondary' }}">
                    {{ $quiz->is_published ? 'Published' : 'Draft' }}
                </span>
                @if ($quiz->requires_lessons)
                    <span class="badge bg-info text-dark">Requires module lessons first</span>
                @endif
                @if ($quiz->deadline_at)
                    <span class="badge {{ $quiz->deadline_at->isPast() ? 'bg-danger' : 'bg-warning text-dark' }}">
                        {{ $quiz->deadline_at->isPast() ? 'Deadline passed' : 'Submit by ' . $quiz->deadline_at->format('M d, Y g:i A') }}
                    </span>
                @endif
            </div>
            <form method="POST" action="{{ route('dashboard.instructor.quizzes.publish', $quiz) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn {{ $quiz->is_published ? 'btn-outline-secondary' : 'btn-primary' }}">
                    <i class="fas {{ $quiz->is_published ? 'fa-eye-slash' : 'fa-globe' }}"></i>
                    {{ $quiz->is_published ? 'Unpublish' : 'Publish quiz' }}
                </button>
            </form>
        </div>
    </section>

    <section class="card mb-4">
        <div class="card-header"><h2 class="h5 mb-0">Quiz deadline</h2></div>
        <div class="card-body">
            <p class="text-muted mb-3">
                @if ($quiz->deadline_at?->isPast())
                    This quiz is closed to students because its deadline has passed. Extend the deadline to reopen it or remove the deadline to keep it open.
                @else
                    Set or change when students must finish this quiz. Removing the deadline keeps the quiz open.
                @endif
            </p>
            <form method="POST" action="{{ route('dashboard.instructor.quizzes.deadline', $quiz) }}" class="row g-3 align-items-end">
                @csrf
                @method('PATCH')
                <div class="col-12 col-md-6">
                    <label for="quizDeadline" class="form-label">Submission deadline</label>
                    <input
                        type="datetime-local"
                        class="form-control"
                        id="quizDeadline"
                        name="deadline_at"
                        value="{{ old('deadline_at', $quiz->deadline_at?->format('Y-m-d\TH:i')) }}"
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                    >
                </div>
                <div class="col-12 col-md-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-calendar-check"></i> Update deadline
                    </button>
                </div>
            </form>
            @if ($quiz->deadline_at)
                <form method="POST" action="{{ route('dashboard.instructor.quizzes.deadline', $quiz) }}" class="mt-3">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="deadline_at" value="">
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-calendar-xmark"></i> Remove deadline
                    </button>
                </form>
            @endif
        </div>
    </section>

    <section class="card mb-4">
        <div class="card-header"><h2 class="h5 mb-0">Questions ({{ $quiz->questions->count() }})</h2></div>
        <div class="card-body">
            @forelse ($quiz->questions as $index => $question)
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom py-3">
                    <div>
                        <strong>{{ $index + 1 }}. {{ $question->prompt }}</strong>
                        <div class="text-muted small">
                            {{ $question->type === 'identification' ? 'Identification' : 'Multiple choice' }}
                            · Correct answer: {{ $question->correct_answer }}
                        </div>
                        @if ($question->options)
                            <div class="small">Options: {{ implode(', ', $question->options) }}</div>
                        @endif
                        @if ($question->accepted_answers)
                            <div class="small">Other accepted answers: {{ implode(', ', $question->accepted_answers) }}</div>
                        @endif
                        @if ($question->linkedLesson)
                            <div class="small">Linked lesson: {{ $question->linkedLesson->title }}</div>
                        @endif
                    </div>
                    @if ($canEditQuestions)
                        <form method="POST" action="{{ route('dashboard.instructor.quizzes.questions.destroy', [$quiz, $question]) }}" onsubmit="return confirm('Remove this question from the quiz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-muted mb-0">No questions yet. Add at least one question before publishing.</p>
            @endforelse
        </div>
    </section>

    @if ($canEditQuestions)
        <section class="card">
            <div class="card-header"><h2 class="h5 mb-0">Add a question</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('dashboard.instructor.quizzes.questions.store', $quiz) }}" id="addQuizQuestionForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="manageQuestionType">Question type</label>
                    <select class="form-select" name="type" id="manageQuestionType" required>
                        <option value="multiple_choice">Multiple choice</option>
                        <option value="identification">Identification</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="manageQuestionPrompt">Question</label>
                    <textarea class="form-control" name="prompt" id="manageQuestionPrompt" rows="2" maxlength="5000" required>{{ old('prompt') }}</textarea>
                </div>
                <div class="mb-3" id="manageOptionsGroup">
                    <span class="form-label d-block">Answer choices (enter A-D)</span>
                    <div class="row g-2">
                        @foreach (['A', 'B', 'C', 'D'] as $choiceLetter)
                            <div class="col-sm-6">
                                <label class="form-label" for="manageQuestionChoice{{ $choiceLetter }}">Choice {{ $choiceLetter }}</label>
                                <input class="form-control" type="text" id="manageQuestionChoice{{ $choiceLetter }}" name="options[]" maxlength="255" value="{{ old('options.' . $loop->index) }}">
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="manageCorrectAnswer">Correct answer</label>
                    <input class="form-control" type="text" name="correct_answer" id="manageCorrectAnswerText" maxlength="255" value="{{ old('correct_answer') }}" required>
                    <select class="form-select" id="manageCorrectAnswer" required disabled>
                        <option value="">Choose the correct answer</option>
                    </select>
                </div>
                <div class="mb-3" id="manageAcceptedAnswersGroup">
                    <label class="form-label" for="manageAcceptedAnswers">Other accepted answers (comma separated)</label>
                    <input class="form-control" type="text" name="accepted_answers_text" id="manageAcceptedAnswers" maxlength="5200" value="{{ old('accepted_answers_text') }}">
                    <div id="managedAcceptedAnswerInputs"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="manageLinkedLesson">Linked lesson (shown in student review)</label>
                    <select class="form-select" name="linked_topic_id" id="manageLinkedLesson">
                        <option value="">No linked lesson</option>
                        @foreach ($quiz->learningModule?->topics?->where('type', '!=', 'quiz') ?? [] as $topic)
                            <option value="{{ $topic->id }}" {{ (string) old('linked_topic_id') === (string) $topic->id ? 'selected' : '' }}>{{ $topic->title }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add question</button>
                </form>
            </div>
        </section>
    @elseif ($quizHasAttempts)
        <div class="alert alert-info" role="status">
            Questions cannot be changed because students have already taken this quiz. Create a new quiz to add updated questions while preserving existing results.
        </div>
    @else
        <div class="alert alert-info" role="status">
            Questions cannot be changed after a quiz is published. Create a new quiz to use updated questions.
        </div>
    @endif
</main>
@endsection

@push('scripts')
@if ($canEditQuestions)
<script>
    const manageType = document.getElementById('manageQuestionType');
    const manageOptionsGroup = document.getElementById('manageOptionsGroup');
    const manageOptionInputs = Array.from(manageOptionsGroup.querySelectorAll('input[name="options[]"]'));
    const manageCorrectAnswer = document.getElementById('manageCorrectAnswer');
    const manageCorrectAnswerText = document.getElementById('manageCorrectAnswerText');
    const manageAcceptedAnswers = document.getElementById('manageAcceptedAnswers');
    const acceptedAnswerInputs = document.getElementById('managedAcceptedAnswerInputs');
    const manageAcceptedAnswersGroup = document.getElementById('manageAcceptedAnswersGroup');

    manageType.addEventListener('change', function () {
        manageOptionsGroup.hidden = manageType.value === 'identification';
        manageOptionInputs.forEach(function (input) {
            input.disabled = manageType.value !== 'multiple_choice';
            input.required = manageType.value === 'multiple_choice';
        });
        const multipleChoice = manageType.value === 'multiple_choice';
        manageCorrectAnswer.disabled = !multipleChoice;
        manageCorrectAnswer.required = multipleChoice;
        manageCorrectAnswer.name = multipleChoice ? 'correct_answer' : '';
        manageCorrectAnswerText.disabled = multipleChoice;
        manageCorrectAnswerText.required = !multipleChoice;
        manageCorrectAnswerText.name = multipleChoice ? '' : 'correct_answer';
        if (multipleChoice) {
            updateManagedCorrectAnswers();
        }
        manageAcceptedAnswersGroup.hidden = manageType.value !== 'identification';
    });
    manageType.dispatchEvent(new Event('change'));

    function updateManagedCorrectAnswers() {
        const selectedAnswer = manageCorrectAnswer.value || manageCorrectAnswerText.value;
        manageCorrectAnswer.replaceChildren(new Option('Choose the correct answer', ''));
        manageOptionInputs.forEach(function (input, index) {
            const choice = input.value.trim();
            if (choice) {
                const letter = String.fromCharCode(65 + index);
                const option = new Option(letter + '. ' + choice, choice);
                option.selected = choice === selectedAnswer;
                manageCorrectAnswer.appendChild(option);
            }
        });
    }

    manageOptionInputs.forEach(function (input) {
        input.addEventListener('input', updateManagedCorrectAnswers);
    });

    document.getElementById('addQuizQuestionForm').addEventListener('submit', function (event) {
        acceptedAnswerInputs.replaceChildren();
        const acceptedAnswers = manageAcceptedAnswers.value.split(',').map(function (answer) {
            return answer.trim();
        }).filter(Boolean);
        if (acceptedAnswers.length > 20 || acceptedAnswers.some(function (answer) { return answer.length > 255; })) {
            event.preventDefault();
            alert('Enter up to 20 accepted answers, each no more than 255 characters.');
            return;
        }
        acceptedAnswers.forEach(function (answer) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'accepted_answers[]';
            input.value = answer;
            acceptedAnswerInputs.appendChild(input);
        });
        if (manageType.value !== 'multiple_choice') {
            return;
        }

        const options = manageOptionInputs.map(function (input) {
            return input.value.trim();
        });
        if (options.some(function (option) { return !option; }) || new Set(options).size !== options.length) {
            event.preventDefault();
            alert('Enter four unique answer choices, one for each of A, B, C, and D.');
            return;
        }
        updateManagedCorrectAnswers();
        if (!manageCorrectAnswer.value) {
            event.preventDefault();
            alert('Choose the correct answer from choices A-D.');
        }
    });
</script>
@endif
@endpush
