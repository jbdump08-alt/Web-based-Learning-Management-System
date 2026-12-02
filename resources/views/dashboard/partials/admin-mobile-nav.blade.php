<nav class="admin-mobile-nav" aria-label="Admin navigation">
    <a href="{{ route('dashboard.admin') }}#dashboard" data-admin-panel="dashboard">
        <i class="fas fa-house" aria-hidden="true"></i><span>Home</span>
    </a>
    <a href="{{ route('dashboard.admin') }}#courses" data-admin-panel="courses">
        <i class="fas fa-book" aria-hidden="true"></i><span>Courses</span>
    </a>
    <a href="{{ route('dashboard.admin') }}#reports" data-admin-panel="reports">
        <i class="fas fa-chart-column" aria-hidden="true"></i><span>Reports</span>
    </a>
    <a href="{{ route('dashboard.admin') }}#students" data-admin-panel="students">
        <i class="fas fa-users" aria-hidden="true"></i><span>Students</span>
    </a>
    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="fas fa-user-gear" aria-hidden="true"></i><span>Manage</span>
    </a>
</nav>
