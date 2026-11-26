@extends('layouts.instructor')

@section('title', 'My courses')

@section('instructor-content')
<header class="instructor-page-header">
    <div><h1>My courses</h1><p>Courses are your existing learning modules and lessons.</p></div>
    <a href="{{ route('dashboard.instructor') }}#modules" class="btn btn-outline-primary">Upload course</a>
</header>
<section class="instructor-card" aria-label="Instructor courses">
    <div class="instructor-card-grid">
        @forelse ($courses as $course)
            <a href="{{ route('instructor.courses.show', $course) }}" class="instructor-stat-card">
                <strong class="fs-5">{{ $course->name }}</strong>
                <span>{{ $course->topics_count }} lessons</span>
                <span class="mt-2 fw-semibold">View course <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        @empty
            <p class="instructor-empty-state">No courses yet. Use the existing course editor to upload a learning module.</p>
        @endforelse
    </div>
</section>
@endsection
