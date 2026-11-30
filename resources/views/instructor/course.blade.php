@extends('layouts.instructor')

@section('title', $course->name)

@section('instructor-content')
<header class="instructor-page-header">
    <div><h1>{{ $course->name }}</h1><p>{{ $course->type_label }} · {{ $course->topics->count() }} lessons</p></div>
    <a href="{{ route('dashboard.instructor') }}#course-editor" class="btn btn-outline-primary">Open course editor</a>
</header>

<div class="instructor-tabs" role="tablist" aria-label="{{ $course->name }} sections">
    @foreach (['lessons' => 'Lessons', 'students' => 'Students'] as $panel => $label)
        <button type="button" role="tab" id="course-tab-{{ $panel }}" aria-controls="course-panel-{{ $panel }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-course-panel-tab="{{ $panel }}">{{ $label }}</button>
    @endforeach
</div>

<section id="course-panel-lessons" class="instructor-card instructor-tab-panel" role="tabpanel" aria-labelledby="course-tab-lessons">
    @forelse ($course->topics as $topic)
        <article class="border-bottom py-3">
            <h2 class="h6 mb-1">{{ $topic->title }}</h2>
            <span class="text-body-secondary">{{ ucfirst($topic->type) }}</span>
        </article>
    @empty
        <p class="instructor-empty-state">No lessons have been added to this course.</p>
    @endforelse
</section>

<section id="course-panel-students" class="instructor-card instructor-tab-panel" role="tabpanel" aria-labelledby="course-tab-students" hidden>
    <div class="instructor-table-wrap">
        <table class="instructor-table">
            <thead><tr><th>Student</th><th>Email</th></tr></thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td><td>{{ $student->email }}</td>
                </tr>
            @empty
                <tr><td colspan="2" class="instructor-empty-state">No students have started lessons in this course.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-course-panel-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('[data-course-panel-tab]').forEach(function (candidate) {
                const selected = candidate === tab;
                candidate.setAttribute('aria-selected', String(selected));
                document.getElementById('course-panel-' + candidate.dataset.coursePanelTab).hidden = !selected;
            });
        });
    });
</script>
@endpush
