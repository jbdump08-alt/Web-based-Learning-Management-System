@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/instructor-dashboard.css') }}">
@endpush

@section('content')
<div class="instructor-app-shell" data-dashboard-shell data-sidebar-toggle-external>
    @include('dashboard.partials.navigation', ['navItems' => $nav, 'sidebarId' => 'instructor-sidebar', 'navLabel' => 'Instructor navigation'])
    <main class="instructor-main">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @yield('instructor-content')
    </main>
</div>
@endsection
