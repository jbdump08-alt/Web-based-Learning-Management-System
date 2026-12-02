@extends('layouts.admin')

@section('title', 'Edit User')

@section('admin-dashboard-content')
<div class="student-dashboard-shell admin-dashboard-shell" data-dashboard-shell data-sidebar-toggle-external>
    @include('dashboard.sidebar')

    <div class="dashboard-container">
        <div class="dashboard-header">
            <div>
                <h1 class="dashboard-title">Edit User</h1>
                <p class="user-greeting">Update user details and role.</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Back to Users</a>
        </div>

        <div class="module-card">
            <div class="module-header">
                <h2 class="module-title">User Details</h2>
            </div>
            <div class="module-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Student</option>
                        <option value="instructor" {{ old('role', $user->role) === 'instructor' ? 'selected' : '' }}>Instructor</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="mb-3 password-wrapper">
                    <label class="form-label" for="password">New Password (optional)</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password" name="password" class="form-control">
                        <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3 password-wrapper">
                    <label class="form-label" for="password_confirmation">Confirm New Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" aria-label="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
            </div>
        </div>
    </div>
    @include('dashboard.partials.admin-mobile-nav')
</div>
@endsection
