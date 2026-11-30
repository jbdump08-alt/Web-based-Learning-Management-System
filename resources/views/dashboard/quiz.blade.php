@extends('layouts.app')

@section('title', $quiz->title)

@push('styles')
<style>
    .quiz-page {
        min-height: calc(100vh - 80px);
        padding: 3rem 1rem;
        background: var(--light-bg, #f4f7fb);
    }

    .quiz-window {
        max-width: 900px;
        margin: 0 auto;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .quiz-window-header {
        position: relative;
        padding: 2rem 2.5rem;
        background: var(--primary-blue, #003f88);
        color: #fff;
    }

    .quiz-dashboard-button {
        display: inline-block;
        margin-top: 1rem;
        padding: 0.6rem 0.9rem;
        border: 1px solid rgba(255, 255, 255, 0.75);
        border-radius: 8px;
        color: #fff;
        font-size: 0.9rem;
        text-decoration: none;
    }

    .quiz-dashboard-button:hover {
        background: rgba(255, 255, 255, 0.12);
        color: var(--accent-yellow, #ffd60a);
    }

    .quiz-window-header h1 {
        margin: 0 0 0.5rem;
        font-size: 2rem;
    }

    .quiz-window-header p {
        margin: 0;
        opacity: 0.9;
    }

    .quiz-window-body {
        padding: 2.5rem;
    }

    .quiz-question {
        margin-bottom: 2rem;
        color: #222;
        font-size: 1.35rem;
        line-height: 1.5;
    }

    .quiz-progress {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        color: #666;
        font-weight: 600;
    }

    .quiz-progress-track {
        height: 6px;
        margin-bottom: 1.5rem;
        overflow: hidden;
        border-radius: 4px;
        background: #e6ebf1;
    }

    .quiz-progress-track span {
        display: block;
        height: 100%;
        background: var(--primary-blue, #0d6efd);
        transition: width 0.2s ease;
    }

    .quiz-nav {
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }

    .quiz-choice {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1rem 1.25rem;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
    }

    .quiz-choice:hover,
    .quiz-choice:has(input:checked) {
        border-color: var(--primary-blue, #003f88);
        background: var(--soft-blue, #eaf1ff);
    }

    .quiz-choice input {
        width: 1.1rem;
        height: 1.1rem;
        accent-color: var(--primary-blue, #003f88);
    }

    .quiz-choice-key {
        flex: 0 0 1.5rem;
        font-weight: 700;
        color: var(--primary-blue, #003f88);
    }

    .quiz-result {
        display: none;
        margin-top: 1.5rem;
        padding: 1.25rem;
        border: 1px solid #dfe5ed;
        border-radius: 16px;
        background: #fff;
        color: #222;
    }

    .quiz-window.has-results {
        overflow: visible;
        border: 1px solid #dfe5ed;
        background: #fff;
        color: #222;
    }

    .quiz-window.has-results .quiz-window-header {
        display: none;
    }

    .quiz-window.has-results .quiz-window-body {
        padding: 1.25rem;
    }

    .quiz-result[hidden],
    .quiz-result-question[hidden] {
        display: none !important;
    }

    .quiz-result-heading {
        display: grid;
        grid-template-columns: 108px minmax(0, 1fr);
        gap: 1rem;
        align-items: center;
        margin-bottom: 1rem;
    }

    .quiz-result-ring {
        display: grid;
        width: 104px;
        height: 104px;
        place-content: center;
        border-radius: 50%;
        background: conic-gradient(var(--primary-blue, #003f88) var(--quiz-score-angle, 0deg), #e6ebf1 0);
        text-align: center;
    }

    .quiz-result-ring-inner {
        display: grid;
        width: 82px;
        height: 82px;
        align-content: center;
        border-radius: 50%;
        background: #fff;
    }

    .quiz-result-ring strong {
        font-size: 1.55rem;
        line-height: 1.2;
    }

    .quiz-result-ring span,
    .quiz-result-copy p,
    .quiz-result-stat span {
        color: #666;
        font-size: 0.86rem;
    }

    .quiz-result-copy h2 {
        margin: 0.45rem 0 0.1rem;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .quiz-result-copy p {
        margin: 0;
    }

    .quiz-result-badge,
    .quiz-review-status {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.2rem 0.65rem;
        border-radius: 999px;
        background: #d1e7dd;
        color: #0f5132;
        font-size: 0.83rem;
        font-weight: 700;
    }

    .quiz-result-badge.is-failed,
    .quiz-review-status.is-incorrect {
        background: #d93636;
        color: #fff;
    }

    .quiz-result-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.65rem;
        margin-bottom: 1rem;
    }

    .quiz-result-stat {
        padding: 0.7rem 0.8rem;
        border: 1px solid #dfe5ed;
        border-radius: 11px;
        background: #fff;
    }

    .quiz-result-stat span,
    .quiz-result-stat strong {
        display: block;
    }

    .quiz-result-stat strong {
        font-size: 1rem;
    }

    .quiz-review-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin: 0 0 0.85rem;
    }

    .quiz-review-filter,
    .quiz-review-hint {
        padding: 0.35rem 0.8rem;
        border: 1px solid #dfe5ed;
        border-radius: 999px;
        background: #fff;
        color: #555;
        font-size: 0.88rem;
        font-weight: 600;
    }

    .quiz-review-filter[aria-pressed="true"] {
        border-color: var(--primary-blue, #003f88);
        background: var(--soft-blue, #eaf1ff);
        color: var(--primary-blue, #003f88);
    }

    .quiz-review-filter:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .quiz-review-hint {
        margin-left: auto;
        cursor: default;
    }

    .quiz-result-questions {
        display: grid;
        gap: 0.55rem;
    }

    .quiz-result-question {
        overflow: hidden;
        border: 1px solid #dfe5ed;
        border-radius: 11px;
        background: #fff;
    }

    .quiz-result-question summary {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto 14px;
        align-items: center;
        gap: 0.7rem;
        padding: 0.8rem 0.9rem;
        cursor: pointer;
        list-style: none;
    }

    .quiz-result-question summary::-webkit-details-marker {
        display: none;
    }

    .quiz-result-question summary::after {
        content: '⌄';
        color: #666;
        font-size: 1.1rem;
    }

    .quiz-result-question[open] summary::after {
        content: '⌃';
    }

    .quiz-review-prompt,
    .quiz-review-number {
        display: block;
    }

    .quiz-review-number {
        margin-bottom: 0.1rem;
        color: #666;
        font-size: 0.82rem;
    }

    .quiz-review-prompt {
        font-weight: 700;
        line-height: 1.35;
    }

    .quiz-review-answer {
        display: grid;
        gap: 0.55rem;
        padding: 0.2rem 0.9rem 0.9rem;
        color: #555;
        font-size: 0.9rem;
    }

    .quiz-review-answer strong {
        color: #222;
    }

    .quiz-result-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 1rem;
    }

    .quiz-result-actions .quiz-dashboard-button {
        margin-top: 0;
        border-color: var(--primary-blue, #003f88);
        color: var(--primary-blue, #003f88);
    }

    .quiz-result-actions .quiz-dashboard-button:hover {
        background: var(--soft-blue, #eaf1ff);
        color: var(--primary-blue, #003f88);
    }

    .quiz-submit-error {
        margin: 1rem 0 0;
        color: #b42318;
    }

    @media (max-width: 576px) {
        .quiz-window.has-results .quiz-window-body {
            padding: 0.85rem;
        }

        .quiz-result-heading {
            grid-template-columns: 84px minmax(0, 1fr);
            gap: 0.75rem;
        }

        .quiz-result-ring {
            width: 82px;
            height: 82px;
        }

        .quiz-result-ring-inner {
            width: 66px;
            height: 66px;
        }

        .quiz-result-ring strong {
            font-size: 1.25rem;
        }

        .quiz-result-stats {
            gap: 0.4rem;
        }

        .quiz-result-stat {
            padding: 0.55rem;
        }

        .quiz-window.has-results {
            border-radius: 16px;
        }

        .quiz-result-question summary {
            grid-template-columns: minmax(0, 1fr) auto 12px;
            gap: 0.4rem;
            padding: 0.7rem;
        }

        .quiz-review-status {
            padding: 0.18rem 0.45rem;
            font-size: 0.76rem;
        }

        .quiz-review-hint {
            margin-left: 0;
        }
    }

    @media (max-width: 576px) {
        .quiz-page {
            min-height: calc(100vh - 64px);
            min-height: calc(100svh - 64px);
            padding: 12px 10px calc(12px + env(safe-area-inset-bottom, 0px));
        }

        .quiz-window {
            border-radius: 14px;
        }

        .quiz-window-header {
            padding: 1.25rem 1rem;
            overflow-wrap: anywhere;
        }

        .quiz-window-header h1 {
            font-size: clamp(1.35rem, 6vw, 1.75rem);
        }

        .quiz-window-body {
            padding: 1.25rem 1rem;
        }

        .quiz-question {
            font-size: 1.1rem;
            overflow-wrap: anywhere;
        }

        .quiz-progress {
            gap: 8px;
            font-size: 0.88rem;
        }

        .quiz-progress > :last-child {
            text-align: right;
        }

        .quiz-nav {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .quiz-nav .btn {
            min-height: 44px;
            margin-top: 0 !important;
        }

        .quiz-choice {
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.9rem;
            border-radius: 10px;
            overflow-wrap: anywhere;
        }

        .quiz-choice input {
            flex: 0 0 auto;
            margin-top: 0.2rem;
        }

        .quiz-review-toolbar {
            align-items: stretch;
        }

        .quiz-review-filter {
            min-height: 44px;
        }

        .quiz-review-hint {
            flex-basis: 100%;
            padding-left: 0;
        }

        .quiz-result-actions {
            display: grid;
            grid-template-columns: 1fr;
        }

        .quiz-result-actions .quiz-dashboard-button {
            min-height: 44px;
            text-align: center;
        }
    }

    @media (max-width: 360px) {
        .quiz-page {
            padding-right: 6px;
            padding-left: 6px;
        }

        .quiz-window-header,
        .quiz-window-body {
            padding-right: 0.8rem;
            padding-left: 0.8rem;
        }

        .quiz-result-heading {
            grid-template-columns: 72px minmax(0, 1fr);
            gap: 0.55rem;
        }

        .quiz-result-ring {
            width: 70px;
            height: 70px;
        }

        .quiz-result-ring-inner {
            width: 56px;
            height: 56px;
        }

        .quiz-result-ring strong {
            font-size: 1.05rem;
        }
    }

    html[data-theme="dark"] {
        color-scheme: dark;
        --light-bg: #090b0f;
        --soft-blue: #17233a;
    }

    html[data-theme="dark"] body,
    html[data-theme="dark"] .page-container:has(.quiz-page),
    html[data-theme="dark"] .quiz-page {
        background: #090b0f !important;
        color: #e9edf5;
    }

    html[data-theme="dark"] body:has(.quiz-page) .navbar,
    html[data-theme="dark"] body:has(.quiz-page) footer {
        border-color: #242a33;
        background: #111318;
        color: #e9edf5;
    }

    html[data-theme="dark"] .quiz-window,
    html[data-theme="dark"] .quiz-window.has-results,
    html[data-theme="dark"] .quiz-result,
    html[data-theme="dark"] .quiz-result-stat,
    html[data-theme="dark"] .quiz-result-question {
        border-color: #2a303a;
        background: #15181e;
        box-shadow: 0 6px 24px rgba(0, 0, 0, .22);
        color: #e9edf5;
    }

    html[data-theme="dark"] .quiz-window-header {
        background: linear-gradient(135deg, #173b7c 0%, #1e3f83 100%);
    }

    html[data-theme="dark"] .quiz-question,
    html[data-theme="dark"] .quiz-result-copy h2,
    html[data-theme="dark"] .quiz-review-prompt,
    html[data-theme="dark"] .quiz-review-answer strong {
        color: #eef1f6;
    }

    html[data-theme="dark"] .quiz-progress,
    html[data-theme="dark"] .quiz-result-ring span,
    html[data-theme="dark"] .quiz-result-copy p,
    html[data-theme="dark"] .quiz-result-stat span,
    html[data-theme="dark"] .quiz-review-number,
    html[data-theme="dark"] .quiz-review-answer {
        color: #aebbd0;
    }

    html[data-theme="dark"] .quiz-progress-track {
        background: #2a303a;
    }

    html[data-theme="dark"] .quiz-progress-track span {
        background: #ffd60a;
    }

    html[data-theme="dark"] .quiz-choice {
        border-color: #38414f;
        background: #11161e;
        color: #e9edf5;
    }

    html[data-theme="dark"] .quiz-choice:hover,
    html[data-theme="dark"] .quiz-choice:has(input:checked) {
        border-color: #5479b5;
        background: #17233a;
    }

    html[data-theme="dark"] .quiz-choice-key {
        color: #72aaff;
    }

    html[data-theme="dark"] .quiz-page .form-control {
        border-color: #ffd60a;
        background: #101319;
        color: #eef1f6;
    }

    html[data-theme="dark"] .quiz-result-ring {
        background: conic-gradient(#ffd60a var(--quiz-score-angle, 0deg), #2a303a 0);
    }

    html[data-theme="dark"] .quiz-result-ring-inner {
        background: #15181e;
    }

    html[data-theme="dark"] .quiz-review-filter,
    html[data-theme="dark"] .quiz-review-hint {
        border-color: #38414f;
        background: #11161e;
        color: #aebbd0;
    }

    html[data-theme="dark"] .quiz-review-filter[aria-pressed="true"] {
        border-color: #5479b5;
        background: #214f91;
        color: #fff;
    }

    html[data-theme="dark"] .quiz-result-actions .quiz-dashboard-button,
    html[data-theme="dark"] .quiz-nav .btn-outline-primary {
        border-color: #5479b5;
        background: #11161e;
        color: #8dbdff;
    }

    html[data-theme="dark"] .quiz-result-actions .quiz-dashboard-button:hover,
    html[data-theme="dark"] .quiz-nav .btn-outline-primary:hover {
        background: #17233a;
        color: #dcecff;
    }

    html[data-theme="dark"] .quiz-submit-error {
        color: #ff929b;
    }
</style>
@endpush

@section('content')
<main class="quiz-page" data-passing-score="{{ $quiz->passing_score }}" data-attempt-limit="{{ $attemptLimit ?? 5 }}">
    <div class="quiz-window" id="quizWindow">
        <header class="quiz-window-header">
            <h1>{{ $quiz->title }}</h1>
            <p>Passing score: {{ $quiz->passing_score }}% · Maximum attempts: {{ ($attemptLimit ?? 5) === 0 ? 'Unlimited' : ($attemptLimit ?? 5) }}</p>
            @if ($quiz->deadline_at)
                <p><i class="fas fa-calendar-check"></i> Submit by {{ $quiz->deadline_at->format('M d, Y g:i A') }}</p>
            @endif
        </header>

        <div class="quiz-window-body">
            <form id="quizForm" method="POST" action="{{ route('dashboard.student.quizzes.submit', $quiz) }}">
                @csrf
                <div class="quiz-progress"><span>Unit quiz</span><span>Question <span id="currentQuestion">1</span> of {{ $questions->count() }}</span></div>
                <div class="quiz-progress-track" aria-hidden="true"><span id="quizProgressFill"></span></div>
                @foreach ($questions as $index => $question)
                    <section class="quiz-step" data-step="{{ $index }}" data-question-id="{{ $question->getKey() }}" style="{{ $index === 0 ? '' : 'display:none;' }}">
                        <p class="quiz-question">{{ $question->prompt }}</p>

                        @if ($question->type === 'identification')
                            <label class="sr-only" for="answer_{{ $index }}">Your answer</label>
                            <input class="form-control" type="text" id="answer_{{ $index }}" name="answer_{{ $index }}" maxlength="255" autocomplete="off" autocorrect="off" spellcheck="false" required>
                        @else
                            @foreach ($question->options ?? [] as $optionIndex => $option)
                                <label class="quiz-choice">
                                    <input type="radio" name="answer_{{ $index }}" value="{{ $option }}" required>
                                    <span class="quiz-choice-key">{{ chr(65 + $optionIndex) }}.</span>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        @endif
                    </section>
                @endforeach

                <div class="quiz-nav">
                    <button type="button" id="prevQuestion" class="btn btn-outline-primary mt-3" disabled><i class="fas fa-arrow-left" aria-hidden="true"></i> Previous</button>
                    <button type="button" id="nextQuestion" class="btn btn-primary mt-3">Next <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                    <button type="submit" id="submitQuiz" class="btn btn-primary mt-3" style="display:none;">Submit</button>
                </div>
            </form>
            <p class="quiz-submit-error" id="quizSubmitError" role="alert" hidden></p>
            <section class="quiz-result" id="quizResult" aria-labelledby="quizResultTitle" hidden>
                <div class="quiz-result-heading">
                    <div class="quiz-result-ring" id="quizResultRing" role="img" aria-label="Quiz score">
                        <div class="quiz-result-ring-inner">
                            <strong id="quizPercentage"></strong>
                            <span id="quizScore"></span>
                        </div>
                    </div>
                    <div class="quiz-result-copy">
                        <span class="quiz-result-badge" id="quizOutcome"></span>
                        <h2 id="quizResultTitle"></h2>
                        <p id="quizCompletionNote"></p>
                    </div>
                </div>
                <div class="quiz-result-stats" aria-label="Quiz result details">
                    <div class="quiz-result-stat">
                        <span>Passing mark</span>
                        <strong id="quizPassingMark"></strong>
                    </div>
                    <div class="quiz-result-stat">
                        <span>Attempt</span>
                        <strong id="quizAttemptNumber"></strong>
                    </div>
                </div>
                <div class="quiz-review-toolbar" aria-label="Filter question review">
                    <button type="button" class="quiz-review-filter" data-review-filter="all" aria-pressed="true"></button>
                    <button type="button" class="quiz-review-filter" data-review-filter="incorrect" aria-pressed="false"></button>
                    <span class="quiz-review-hint">Expand a question to review your answer</span>
                </div>
                <div class="quiz-result-questions" id="quizResultQuestions"></div>
                <div class="quiz-result-actions">
                    <a href="{{ route('dashboard.student.quizzes.take', $quiz) }}" class="quiz-dashboard-button" id="retakeQuiz"><i class="fas fa-rotate-right" aria-hidden="true"></i> Retake quiz</a>
                    <a href="{{ route('dashboard.student') }}#modules" class="quiz-dashboard-button"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back to unit</a>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    const quizForm = document.getElementById('quizForm');
    const quizSteps = Array.from(document.querySelectorAll('.quiz-step'));
    const nextQuestion = document.getElementById('nextQuestion');
    const prevQuestion = document.getElementById('prevQuestion');
    const submitQuiz = document.getElementById('submitQuiz');
    const currentQuestion = document.getElementById('currentQuestion');
    const quizWindow = document.getElementById('quizWindow');
    const quizPage = document.querySelector('.quiz-page');
    const quizResult = document.getElementById('quizResult');
    const quizSubmitError = document.getElementById('quizSubmitError');
    const quizResultQuestions = document.getElementById('quizResultQuestions');
    const quizReviewFilters = Array.from(document.querySelectorAll('[data-review-filter]'));
    let activeStep = 0;

    quizForm.addEventListener('copy', function (event) {
        event.preventDefault();
    });
    quizForm.addEventListener('cut', function (event) {
        event.preventDefault();
    });
    quizForm.addEventListener('paste', function (event) {
        event.preventDefault();
    });
    quizForm.addEventListener('drop', function (event) {
        event.preventDefault();
    });
    quizForm.addEventListener('contextmenu', function (event) {
        if (event.target.matches('input')) {
            event.preventDefault();
        }
    });
    quizForm.addEventListener('keydown', function (event) {
        if ((event.ctrlKey || event.metaKey) && ['a', 'c', 'v', 'x'].includes(event.key.toLowerCase())) {
            event.preventDefault();
        }
        if (event.key !== 'Enter' || event.isComposing || !event.target.matches('.quiz-step input')) {
            return;
        }

        event.preventDefault();
        if (event.repeat || event.ctrlKey || event.metaKey || event.altKey || event.shiftKey || activeStep === quizSteps.length - 1) {
            return;
        }

        const previousStep = activeStep;
        nextQuestion.click();
        if (activeStep !== previousStep) {
            quizSteps[activeStep].querySelector('input').focus();
        }
    });

    quizForm.querySelectorAll('.quiz-step input[type="text"]').forEach(function (input) {
        input.addEventListener('input', function () {
            input.setCustomValidity('');
        });
    });

    function validateStep(step) {
        const stepInput = step.querySelector('input');
        const selected = step.querySelector('input[type="radio"]:checked');
        const textAnswer = step.querySelector('input[type="text"]');
        if (textAnswer) {
            textAnswer.setCustomValidity(textAnswer.value.trim() ? '' : 'Please enter an answer.');
        }
        if (!selected && !(textAnswer && textAnswer.value.trim())) {
            stepInput.reportValidity();
            return false;
        }
        return true;
    }

    function showStep(step) {
        if (!quizSteps[step]) {
            return;
        }
        quizSteps.forEach(function (item, index) {
            item.style.display = index === step ? 'block' : 'none';
        });
        currentQuestion.textContent = step + 1;
        document.getElementById('quizProgressFill').style.width = ((step + 1) / quizSteps.length * 100) + '%';
        prevQuestion.disabled = step === 0;
        nextQuestion.style.display = step === quizSteps.length - 1 ? 'none' : 'inline-block';
        submitQuiz.style.display = step === quizSteps.length - 1 ? 'inline-block' : 'none';
    }

    showStep(0);

    prevQuestion.addEventListener('click', function () {
        if (activeStep > 0) {
            activeStep -= 1;
            showStep(activeStep);
        }
    });

    nextQuestion.addEventListener('click', function () {
        if (!validateStep(quizSteps[activeStep])) {
            return;
        }
        activeStep += 1;
        showStep(activeStep);
    });

    quizForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const answers = {};

        const unansweredIndex = quizSteps.findIndex(function (step) {
            const selected = step.querySelector('input[type="radio"]:checked');
            const textAnswer = step.querySelector('input[type="text"]');
            return !selected && !(textAnswer && textAnswer.value.trim());
        });
        if (unansweredIndex !== -1) {
            activeStep = unansweredIndex;
            showStep(activeStep);
            validateStep(quizSteps[activeStep]);
            return;
        }

        quizSteps.forEach(function (step) {
            const answer = step.querySelector('input[type="radio"]:checked') || step.querySelector('input[type="text"]');
            const value = answer ? answer.value : null;
            if (step.dataset.questionId) {
                answers[Object.keys(answers).length] = {
                    question_id: Number(step.dataset.questionId),
                    answer: value,
                };
            } else {
                answers[Object.keys(answers).length] = value;
            }
        });

        submitQuiz.disabled = true;
        quizSubmitError.hidden = true;
        quizSubmitError.textContent = '';
        try {
            const response = await fetch(quizForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ answers: answers }),
            });
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Unable to submit the quiz. Please try again.');
            }

            showQuizResult(data);
        } catch (error) {
            quizSubmitError.textContent = error.message;
            quizSubmitError.hidden = false;
            submitQuiz.disabled = false;
        }
    });

    function createReviewQuestion(question, index) {
        const item = document.createElement('details');
        item.className = 'quiz-result-question';
        item.dataset.correct = String(question.is_correct);

        const summary = document.createElement('summary');
        const title = document.createElement('span');
        const number = document.createElement('span');
        number.className = 'quiz-review-number';
        number.textContent = 'Question ' + (index + 1);
        const prompt = document.createElement('span');
        prompt.className = 'quiz-review-prompt';
        prompt.textContent = question.prompt;
        title.append(number, prompt);

        const status = document.createElement('span');
        status.className = 'quiz-review-status' + (question.is_correct ? '' : ' is-incorrect');
        status.textContent = question.is_correct ? '✓ Correct' : '× Incorrect';
        summary.append(title, status);

        const answer = document.createElement('div');
        answer.className = 'quiz-review-answer';
        const yourAnswer = document.createElement('span');
        yourAnswer.append('Your answer: ');
        const yourAnswerValue = document.createElement('strong');
        yourAnswerValue.textContent = question.answer;
        yourAnswer.appendChild(yourAnswerValue);
        answer.appendChild(yourAnswer);
        if (question.linked_lesson) {
            const linkedLesson = document.createElement('span');
            linkedLesson.textContent = 'Linked lesson: ' + question.linked_lesson;
            answer.appendChild(linkedLesson);
        }

        item.append(summary, answer);
        return item;
    }

    function showQuizResult(data) {
        const passingScore = Number(data.passing_score ?? quizPage.dataset.passingScore);
        const incorrectCount = data.review.filter(function (question) {
            return !question.is_correct;
        }).length;
        const badge = document.getElementById('quizOutcome');
        const resultTitle = document.getElementById('quizResultTitle');
        const retakeQuiz = document.getElementById('retakeQuiz');
        const correctCountText = document.getElementById('quizScore');
        const percentageText = document.getElementById('quizPercentage');
        const scoreRing = document.getElementById('quizResultRing');
        const filterAll = quizReviewFilters.find(function (filter) {
            return filter.dataset.reviewFilter === 'all';
        });
        const filterIncorrect = quizReviewFilters.find(function (filter) {
            return filter.dataset.reviewFilter === 'incorrect';
        });

        badge.textContent = data.passed ? '✓ Passed' : 'Not passed yet';
        badge.classList.toggle('is-failed', !data.passed);
        resultTitle.textContent = data.passed ? 'Great work — you passed!' : 'You need ' + passingScore + '% to pass.';
        document.getElementById('quizCompletionNote').textContent = data.passed
            ? 'You can go back to the unit or move on.'
            : 'Look over the questions below, then try again when you are ready.';
        percentageText.textContent = data.percentage + '%';
        correctCountText.textContent = data.score + ' of ' + data.total;
        document.getElementById('quizPassingMark').textContent = passingScore + '%';
        document.getElementById('quizAttemptNumber').textContent = String(data.attempt_number);
        retakeQuiz.remove();
        if (data.can_retake !== false) {
            document.querySelector('.quiz-result-actions').prepend(retakeQuiz);
        }
        scoreRing.style.setProperty('--quiz-score-angle', (data.percentage * 3.6) + 'deg');
        scoreRing.setAttribute('aria-label', data.percentage + '%; ' + data.score + ' of ' + data.total + ' correct');

        quizResultQuestions.replaceChildren();
        data.review.forEach(function (question, index) {
            quizResultQuestions.appendChild(createReviewQuestion(question, index));
        });
        filterAll.textContent = 'All (' + data.total + ')';
        filterIncorrect.textContent = 'Incorrect (' + incorrectCount + ')';
        filterIncorrect.disabled = incorrectCount === 0;
        quizReviewFilters.forEach(function (filter) {
            filter.addEventListener('click', function () {
                quizReviewFilters.forEach(function (item) {
                    item.setAttribute('aria-pressed', String(item === filter));
                });
                quizResultQuestions.querySelectorAll('.quiz-result-question').forEach(function (question) {
                    question.hidden = filter.dataset.reviewFilter === 'incorrect' && question.dataset.correct === 'true';
                });
            });
        });

        quizForm.hidden = true;
        quizSubmitError.hidden = true;
        quizWindow.classList.add('has-results');
        quizResult.hidden = false;
        quizResult.style.display = 'block';
        quizWindow.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
</script>
@endpush