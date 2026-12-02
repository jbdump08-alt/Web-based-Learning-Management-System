@extends('layouts.admin')

@section('title', 'User Management')

@section('admin-dashboard-content')
<div class="student-dashboard-shell admin-dashboard-shell" data-dashboard-shell data-sidebar-toggle-external>
    @include('dashboard.sidebar')

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title"><i class="fas fa-user-cog"></i> User Management</h1>
            <p class="user-greeting">Manage all student, instructor, and admin accounts from one place.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="module-card">
            <div class="module-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h2 class="module-title user-management-title">Manage LMS Users</h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add User</a>
                    <button type="submit" form="bulk-delete-users" class="btn btn-danger">Delete Selected</button>
                </div>
            </div>
            <div class="module-body">
        <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-lg-5">
                    <label class="visually-hidden" for="user-search">Search users</label>
                    <input type="search" id="user-search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Search by name or email">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="visually-hidden" for="user-role">Filter by role</label>
                    <select id="user-role" name="role" class="form-select">
                        <option value="">All roles</option>
                        @foreach(['student', 'instructor', 'admin'] as $role)
                            <option value="{{ $role }}" {{ ($filters['role'] ?? '') === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="visually-hidden" for="user-status">Filter by status</label>
                    <select id="user-status" name="status" class="form-select">
                        <option value="">Status</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending approval</option>
                        <option value="declined" {{ ($filters['status'] ?? '') === 'declined' ? 'selected' : '' }}>Declined</option>
                    </select>
                </div>
                <div class="col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill text-nowrap">Search</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary flex-fill text-nowrap">Reset</a>
                </div>
            </div>
        </form>

        <form id="bulk-delete-users" method="POST" action="{{ route('admin.users.destroy-selected') }}" onsubmit="return confirm('Delete the selected users?');">
            @csrf
            @method('DELETE')
        </form>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="select-all-users" aria-label="Select all users"></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <input type="checkbox" name="selected_users[]" value="{{ $user->id }}" class="user-checkbox" form="bulk-delete-users" aria-label="Select {{ $user->name }}">
                            </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-capitalize">{{ $user->role }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'student' && $user->is_rejected ? 'bg-danger' : ($user->role === 'student' && ! $user->is_approved ? 'bg-warning text-dark' : ($user->is_active ? 'bg-success' : 'bg-secondary')) }}">
                                    {{ $user->role === 'student' && $user->is_rejected ? 'Declined' : ($user->role === 'student' && ! $user->is_approved ? 'Pending approval' : ($user->is_active ? 'Active' : 'Inactive')) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.status', $user) }}" class="d-inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ ($user->role === 'student' && (! $user->is_approved || $user->is_rejected)) || ! $user->is_active ? 'btn-success' : 'btn-warning' }}">
                                            {{ $user->role === 'student' && $user->is_rejected ? 'Reopen review' : ($user->role === 'student' && ! $user->is_approved ? 'Approve' : ($user->is_active ? 'Deactivate' : 'Activate')) }}
                                        </button>
                                    </form>
                                @endif

                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @else
                                    <span class="text-muted small">Current user</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            </div>
            @include('dashboard.partials.admin-mobile-nav')
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('select-all-users').addEventListener('change', function () {
        document.querySelectorAll('.user-checkbox').forEach(function (checkbox) {
            checkbox.checked = this.checked;
        }, this);
    });
</script>
@endpush
