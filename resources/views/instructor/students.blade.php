@extends('layouts.instructor')

@section('title', 'Students')

@section('instructor-content')
<header class="instructor-page-header"><div><h1>Students</h1><p>Students who have started a lesson in your courses.</p></div></header>
<section class="instructor-card">
    <form method="GET" action="{{ route('instructor.students') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <label class="form-label" for="student-search">Search students</label>
            <input id="student-search" name="search" class="form-control" value="{{ $search }}" placeholder="Name or email">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="student-course">Course</label>
            <select id="student-course" name="course_id" class="form-select">
                <option value="">All courses</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected($selectedCourseId === $course->id)>{{ $course->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Filter</button></div>
    </form>
    <div class="instructor-table-wrap">
        <table class="instructor-table">
            <thead><tr><th>Student</th><th>Course</th><th>Progress</th><th>Average score</th><th>Last active</th></tr></thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->course_name }}</td>
                    <td>{{ $student->total_topics ? (int) round($student->opened_topics / $student->total_topics * 100) : 0 }}%</td>
                    <td>{{ $student->average_score === null ? '—' : number_format((float) $student->average_score, 1) . '%' }}</td>
                    <td>{{ $student->last_active ? \Illuminate\Support\Carbon::parse($student->last_active)->diffForHumans() : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="instructor-empty-state">No students match this course or search.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $students->links() }}
</section>
@endsection
