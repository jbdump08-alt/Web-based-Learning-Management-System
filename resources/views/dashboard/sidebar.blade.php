<div class="sidebar" id="admin-sidebar">
    <ul class="sidebar-nav">
        @if(auth()->user()->role === 'admin')
            <li><a class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}" href="{{ route('dashboard.admin') }}#dashboard"><i class="fas fa-home sidebar-icon"></i> Dashboard</a></li>
            <li><a href="{{ route('dashboard.admin') }}#reports"><i class="fas fa-file-export sidebar-icon"></i> Reports</a></li>
            <li><a href="{{ route('dashboard.admin') }}#students"><i class="fas fa-users sidebar-icon"></i> Students</a></li>
            <li><a href="{{ route('dashboard.admin') }}#instructors"><i class="fas fa-chalkboard-user sidebar-icon"></i> Instructors</a></li>
            <li><a href="{{ route('dashboard.admin') }}#courses"><i class="fas fa-book sidebar-icon"></i> Courses</a></li>
            <li><a href="{{ route('dashboard.admin') }}#analytics"><i class="fas fa-chart-bar sidebar-icon"></i> Analytics</a></li>
            <li><a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="fas fa-user-cog sidebar-icon"></i> User Management</a></li>
            <li><a href="{{ route('dashboard.admin') }}#settings"><i class="fas fa-cog sidebar-icon"></i> Settings</a></li>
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
