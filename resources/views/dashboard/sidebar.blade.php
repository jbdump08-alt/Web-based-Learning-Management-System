<div class="sidebar admin-sidebar" id="admin-sidebar">
    <ul class="sidebar-nav">
        @if(auth()->user()->role === 'admin')
            @php($pendingStudentCount = ($users ?? collect())->where('role', 'student')->where('is_approved', false)->where('is_rejected', false)->count())
            <li><a class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}" href="{{ route('dashboard.admin') }}#dashboard" data-admin-panel="dashboard"><i class="fas fa-home sidebar-icon"></i> Dashboard</a></li>
            <li><a href="{{ route('dashboard.admin') }}#reports" data-admin-panel="reports"><i class="fas fa-file-export sidebar-icon"></i> Reports</a></li>
            <li><a href="{{ route('dashboard.admin') }}#students" data-admin-panel="students"><i class="fas fa-users sidebar-icon"></i> Students</a></li>
            <li><a class="sidebar-approval-link" href="{{ route('dashboard.admin') }}#pending-approvals" data-admin-panel="pending-approvals"><span><i class="fas fa-user-clock sidebar-icon"></i> Pending Approvals</span>@if($pendingStudentCount)<span class="sidebar-approval-count" aria-label="{{ $pendingStudentCount }} student{{ $pendingStudentCount === 1 ? '' : 's' }} waiting for approval">{{ $pendingStudentCount }}</span>@endif</a></li>
            <li><a href="{{ route('dashboard.admin') }}#courses" data-admin-panel="courses"><i class="fas fa-book sidebar-icon"></i> Courses</a></li>
            <li><a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('dashboard.admin') }}#user-management" data-admin-panel="user-management"><i class="fas fa-user-cog sidebar-icon"></i> User Management</a></li>
            <li><a href="{{ route('dashboard.admin') }}#settings" data-admin-panel="settings"><i class="fas fa-cog sidebar-icon"></i> Settings</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link-button"><i class="fas fa-sign-out-alt sidebar-icon"></i> Logout</button>
                </form>
            </li>
        @else
            <li><a class="active" href="#"><i class="fas fa-chart-line sidebar-icon"></i> Overview</a></li>
            <li><a href="#"><i class="fas fa-book-open sidebar-icon"></i> Courses</a></li>
            <li><a href="#"><i class="fas fa-play-circle sidebar-icon"></i> Modules</a></li>
            <li><a href="#"><i class="fas fa-chart-pie sidebar-icon"></i> Analytics</a></li>
            <li><a href="#"><i class="fas fa-cog sidebar-icon"></i> Settings</a></li>
        @endif
    </ul>
</div>
