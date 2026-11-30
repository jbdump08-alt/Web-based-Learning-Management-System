@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('admin-dashboard-content')
<div class="student-dashboard-shell admin-dashboard-shell" data-dashboard-shell data-sidebar-toggle-external>
    @include('dashboard.sidebar')

    <div class="dashboard-container">
        <div class="dashboard-header" id="dashboard">
            <h1 class="dashboard-title"><i class="fas fa-tachometer-alt"></i> Administrator Dashboard</h1>
            <p class="user-greeting">Welcome back, <strong>{{ $user->name }}</strong>!</p>
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary"><i class="fas fa-users"></i> Manage Users</a>
        </div>

        <div class="stats-container admin-panel-section" data-admin-section="dashboard">
                <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
                <div class="stat-number">{{ $students->count() }}</div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chalkboard-user"></i></div>
                <div class="stat-number">{{ $instructorCount }}</div>
                <div class="stat-label">Total Instructors</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div class="stat-number">{{ $activeCourseCount }}</div>
                <div class="stat-label">Learning Modules</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                <div class="stat-number">{{ $completionRate }}%</div>
                <div class="stat-label">Lesson Completion Rate</div>
            </div>
        </div>

        <h3 class="admin-section-title admin-panel-section" id="analytics" data-admin-section="dashboard"><i class="fas fa-chart-bar"></i> Analytics</h3>
        <div class="admin-card-grid admin-panel-section" data-admin-section="dashboard">
            <div class="module-card">
                <div class="module-header"><h5 class="module-title">Student Enrollment Status</h5></div>
                <div class="module-body">
                    @php
                        $activeStudents = $analytics['active_students'];
                        $inactiveStudents = $analytics['inactive_students'];
                        $studentTotal = $analytics['student_total'];
                        $activePercentage = $analytics['active_percentage'];
                        $inactivePercentage = $analytics['inactive_percentage'];
                        $completedTopics = $analytics['completed_topics'];
                        $inProgressTopics = $analytics['in_progress_topics'];
                        $progressTotal = $analytics['progress_total'];
                        $completedPercentage = $analytics['completed_percentage'];
                        $inProgressPercentage = $analytics['in_progress_percentage'];
                    @endphp
                    <div class="progress-section">
                        <div class="progress-label"><span>Active Students</span><strong>{{ $activeStudents }} ({{ $activePercentage }}%)</strong></div>
                        <div class="progress"><div class="progress-bar" style="width: {{ $activePercentage }}%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <div class="progress-label"><span>Inactive Students</span><strong>{{ $inactiveStudents }} ({{ $inactivePercentage }}%)</strong></div>
                        <div class="progress"><div class="progress-bar progress-danger" style="width: {{ $inactivePercentage }}%;"></div></div>
                    </div>
                    <p class="admin-note"><i class="fas fa-info-circle"></i> Based on {{ $studentTotal }} approved student account{{ $studentTotal === 1 ? '' : 's' }}.</p>
                </div>
            </div>
            <div class="module-card">
                <div class="module-header"><h5 class="module-title">Lesson Completion Status</h5></div>
                <div class="module-body">
                    <div class="progress-section">
                        <div class="progress-label"><span>Completed</span><strong>{{ $completedTopics }} ({{ $completedPercentage }}%)</strong></div>
                        <div class="progress"><div class="progress-bar" style="width: {{ $completedPercentage }}%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <div class="progress-label"><span>Opened, not completed</span><strong>{{ $inProgressTopics }} ({{ $inProgressPercentage }}%)</strong></div>
                        <div class="progress"><div class="progress-bar progress-neutral" style="width: {{ $inProgressPercentage }}%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <p class="admin-note mb-0">{{ $progressTotal }} tracked student lesson record{{ $progressTotal === 1 ? '' : 's' }}.</p>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="admin-section-title admin-panel-section" id="courses" data-admin-section="courses"><i class="fas fa-book"></i> Course Content</h3>
        <div class="admin-content-grid admin-panel-section" data-admin-section="courses">
            <div class="module-card" id="modules">
                <div class="module-header"><h4 class="module-title"><i class="fas fa-book-open"></i> Modules</h4></div>
                <div class="module-body">
                    @forelse($learningModules as $module)
                        <a class="content-item" href="{{ asset('storage/' . $module->file_path) }}" target="_blank" rel="noopener">
                            <strong>Module Name: {{ $module->name }}</strong>
                            <span>{{ $module->type_label }} module{{ $module->instructor ? ' - Uploaded by ' . $module->instructor->name : '' }}</span>
                            <small>{{ $module->description }}</small>
                            <span class="content-action"><i class="fas fa-file-pdf"></i> Open Module PDF</span>
                        </a>
                    @empty
                        <p class="admin-note">No modules have been uploaded yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="module-card" id="tutorials">
                <div class="module-header"><h4 class="module-title"><i class="fas fa-video"></i> Video Tutorials</h4></div>
                <div class="module-body">
                    @forelse($videoTutorialLinks as $video)
                        <a class="content-item" href="{{ $video['url'] }}" target="_blank" rel="noopener noreferrer">
                            <strong>{{ $video['title'] }}</strong>
                            <span>{{ $video['module'] ? 'Module: ' . $video['module'] . ' - ' : '' }}Uploaded by {{ $video['instructor'] ?? 'Unknown instructor' }}</span>
                            <span class="content-action"><i class="fas fa-play-circle"></i> Open Video Tutorial</span>
                        </a>
                    @empty
                        <p class="admin-note">No video tutorials have been added yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="module-card" id="quizzes">
                <div class="module-header"><h4 class="module-title"><i class="fas fa-clipboard-question"></i> Quizzes</h4></div>
                <div class="module-body">
                    @forelse($quizzes as $quiz)
                        <a class="content-item" href="#quizzes">
                            <strong>{{ $quiz->title }}</strong><span>Passing score {{ $quiz->passing_score }}%</span>
                        </a>
                    @empty
                        <p class="admin-note">No quizzes have been created yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <h3 class="admin-section-title admin-panel-section" id="reports" data-admin-section="reports"><i class="fas fa-file-export"></i> Generate Reports</h3>
        <section class="module-card admin-panel admin-panel-section admin-report-card" data-admin-section="reports" aria-labelledby="admin-report-heading">
            <div class="module-header">
                <h4 class="module-title" id="admin-report-heading"><i class="fas fa-file-lines"></i> Report Center</h4>
                <p class="mb-0 mt-2">Choose a report to preview, download as CSV, or print / save as PDF.</p>
            </div>
            <div class="module-body">
                <form id="admin-report-form" class="admin-report-toolbar">
                    <div class="admin-report-selector">
                        <label class="form-label" for="reportType">Report type</label>
                        <select class="form-select" id="reportType" required>
                            <option value="">Choose a report</option>
                            <option value="student-scores">Student quiz scores</option>
                            <option value="module-activity">Module activity</option>
                            <option value="at-risk-students">Students needing attention</option>
                        </select>
                    </div>
                    <div class="admin-report-actions">
                        <button type="submit" class="btn btn-primary" id="admin-report-csv" disabled><i class="fas fa-file-csv"></i> Download CSV</button>
                        <button type="button" class="btn btn-outline-primary" id="admin-report-print" disabled><i class="fas fa-print"></i> Print / Save PDF</button>
                    </div>
                </form>
                <p id="admin-report-status" class="admin-note" role="status" aria-live="polite">Select a report to show its preview and export options.</p>
                <div class="admin-report-preview" id="admin-report-preview" hidden>
                    <div class="admin-report-preview-header">
                        <div>
                            <h5 id="admin-report-preview-title" class="mb-1"></h5>
                            <p id="admin-report-preview-meta" class="mb-0 text-muted small"></p>
                        </div>
                        <span id="admin-report-row-count" class="badge rounded-pill text-bg-light"></span>
                    </div>
                    <div class="admin-report-summary" id="admin-report-summary" aria-live="polite"></div>
                    <p class="admin-report-guidance" id="admin-report-guidance"></p>
                    <div class="table-responsive">
                        <div id="admin-report-preview-content"></div>
                    </div>
                </div>
            </div>
        </section>
        <section id="admin-print-report" aria-hidden="true"></section>

        <h3 class="admin-section-title admin-panel-section" id="students" data-admin-section="students"><i class="fas fa-users"></i> Student Scores and Module Activity</h3>
        <div class="module-card admin-panel admin-panel-section" data-admin-section="students">
            <div class="module-body">
                <label class="form-label" for="admin-student-filter">Filter all student tables by student</label>
                <select class="form-select" id="admin-student-filter">
                    <option value="">All students</option>
                    @foreach (($users ?? collect())->where('role', 'student')->sortBy('name') as $filterStudent)
                        <option value="{{ $filterStudent->id }}">{{ $filterStudent->name }} ({{ $filterStudent->email }})</option>
                    @endforeach
                </select>
                <p class="admin-note mt-2 mb-0">This filter applies to the three tables below. Report Center exports include all records.</p>
            </div>
        </div>
        <div class="module-card admin-panel admin-panel-section" data-admin-section="students">
            <div class="module-header"><h4 class="module-title">Student Quiz Scores</h4></div>
            <div class="module-body table-responsive">
                <table id="student-scores-table" class="table admin-table"><thead><tr><th>Student Name</th><th>Email</th><th>Quiz</th><th>Module</th><th>Score</th><th>Result</th><th>Submitted</th></tr></thead>
                    <tbody>
                        @forelse ($quizAttempts ?? [] as $attempt)
                            <tr data-student-id="{{ $attempt->student_id }}">
                                <td>{{ $attempt->student->name }}</td>
                                <td>{{ $attempt->student->email }}</td>
                                <td>{{ $attempt->quiz->title }}</td>
                                <td>{{ $attempt->quiz->learningModule?->name ?? 'Unassigned' }}</td>
                                <td>{{ $attempt->percentage }}%</td>
                                <td>{{ $attempt->passed ? 'Passed' : 'Needs review' }}</td>
                                <td>{{ $attempt->submitted_at->format('M d, Y g:i A') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="admin-note">No quiz scores have been recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <p class="admin-note" data-student-filter-empty="student-scores-table" role="status" hidden>No quiz scores found for this student.</p>
            </div>
        </div>

        <h3 class="admin-section-title admin-panel-section" data-admin-section="students"><i class="fas fa-book-open"></i> Module Activity</h3>
        <div class="module-card admin-panel admin-panel-section" data-admin-section="students">
            <div class="module-header"><h4 class="module-title">Recently Opened and Completed Lessons</h4></div>
            <div class="module-body table-responsive">
                <table id="module-activity-table" class="table admin-table">
                    <thead><tr><th>Student Name</th><th>Email</th><th>Module</th><th>Topic</th><th>Opened</th><th>Completed</th></tr></thead>
                    <tbody>
                        @forelse ($moduleActivity ?? [] as $activity)
                            <tr data-student-id="{{ $activity->student_id }}">
                                <td>{{ $activity->student->name }}</td>
                                <td>{{ $activity->student->email }}</td>
                                <td>{{ $activity->learningModule->name }}</td>
                                <td>{{ $activity->topic->title }}</td>
                                <td>{{ $activity->opened_at?->format('M d, Y g:i A') ?? 'Not opened' }}</td>
                                <td>{{ $activity->completed_at?->format('M d, Y g:i A') ?? 'Not completed' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="admin-note">No module activity has been recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <p class="admin-note" data-student-filter-empty="module-activity-table" role="status" hidden>No lesson activity found for this student.</p>
            </div>
        </div>

        <h3 class="admin-section-title admin-panel-section" data-admin-section="students"><i class="fas fa-triangle-exclamation"></i> Students Needing Attention</h3>
        <div class="module-card admin-panel admin-panel-section" data-admin-section="students">
            <div class="module-header"><h4 class="module-title">Low Performance / Inactive Students</h4></div>
            <div class="module-body table-responsive">
                <table id="at-risk-students-table" class="table admin-table"><thead><tr><th>Student Name</th><th>Email</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse (($quizAttempts ?? collect())->where('passed', false) as $attempt)
                            <tr data-student-id="{{ $attempt->student_id }}">
                                <td>{{ $attempt->student->name }}</td>
                                <td>{{ $attempt->student->email }}</td>
                                <td>{{ $attempt->quiz->title }}: {{ $attempt->percentage }}% (below {{ $attempt->quiz->passing_score }}%)</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="admin-note">No failed quiz attempts need attention.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <p class="admin-note" data-student-filter-empty="at-risk-students-table" role="status" hidden>No failed quiz attempts found for this student.</p>
                <button type="button" class="btn btn-outline-primary" data-export-table="at-risk-students-table" data-export-filename="at-risk-students.csv"><i class="fas fa-download"></i> Export Filtered At-Risk List</button>
            </div>
        </div>

        <h3 class="admin-section-title admin-panel-section" id="settings" data-admin-section="settings"><i class="fas fa-cog"></i> System Settings</h3>
        <div class="module-card admin-panel admin-panel-section" data-admin-section="settings">
            <div class="module-header"><h4 class="module-title">System Configuration</h4></div>
            <div class="module-body">
                <form method="POST" action="{{ route('dashboard.admin.maintenance-mode.update') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="maintenance_mode" value="0">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" name="maintenance_mode" value="1" id="maintenanceMode" @checked($maintenanceMode ?? false)>
                        <label class="form-check-label" for="maintenanceMode"><strong>Maintenance Mode</strong> (Disables student/instructor access)</label>
                    </div>
                    <p class="admin-note mt-2">Admin access remains available while maintenance is enabled.</p>
                    <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save"></i> Save Maintenance Setting</button>
                </form>
            </div>
        </div>

        <h3 class="admin-section-title admin-panel-section" id="pending-approvals" data-admin-section="pending-approvals"><i class="fas fa-user-clock"></i> Pending Student Approvals</h3>
        <div class="module-card admin-panel admin-panel-section" data-admin-section="pending-approvals">
            <div class="module-header"><h4 class="module-title">Student accounts awaiting approval</h4></div>
            <div class="module-body table-responsive">
                <table class="table admin-table align-middle">
                    <thead><tr><th>Student</th><th>Email</th><th>Registered</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                        @forelse (($users ?? collect())->where('role', 'student')->where('is_approved', false)->where('is_rejected', false) as $pendingStudent)
                            <tr>
                                <td>{{ $pendingStudent->name }}</td>
                                <td>{{ $pendingStudent->email }}</td>
                                <td>{{ $pendingStudent->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="approval-actions">
                                        <form method="POST" action="{{ route('admin.users.status', $pendingStudent) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="return_to" value="pending-approvals">
                                            <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.decline', $pendingStudent) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-xmark"></i> Decline</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="admin-note">No student accounts are waiting for approval.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <h3 class="admin-section-title admin-panel-section" id="user-management" data-admin-section="user-management"><i class="fas fa-user-cog"></i> User Management</h3>
        <div class="module-card admin-panel admin-panel-section" data-admin-section="user-management">
            <div class="module-header"><h4 class="module-title">Manage LMS Users</h4></div>
            <div class="module-body">
                <div class="d-flex gap-2 mb-3">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add User</a>
                    <button type="submit" form="dashboard-bulk-delete-users" class="btn btn-danger">Delete Selected</button>
                </div>
                <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4">
                    <div class="row g-2">
                        <div class="col-md-6"><input type="search" name="search" class="form-control" placeholder="Search by name or email" aria-label="Search users"></div>
                        <div class="col-md-2"><select name="role" class="form-select" aria-label="Filter by role"><option value="">All roles</option><option value="student">Student</option><option value="instructor">Instructor</option><option value="admin">Admin</option></select></div>
                        <div class="col-md-2"><select name="status" class="form-select" aria-label="Filter by status"><option value="">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option><option value="pending">Pending approval</option><option value="declined">Declined</option></select></div>
                        <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Search</button></div>
                    </div>
                </form>
                <form id="dashboard-bulk-delete-users" method="POST" action="{{ route('admin.users.destroy-selected') }}" onsubmit="return confirm('Delete the selected users?');">@csrf @method('DELETE')</form>
                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead><tr><th><input type="checkbox" id="dashboard-select-all-users" aria-label="Select all users"></th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                            @forelse ($users ?? [] as $managedUser)
                                <tr>
                                    <td><input type="checkbox" name="selected_users[]" value="{{ $managedUser->id }}" class="dashboard-user-checkbox" form="dashboard-bulk-delete-users" aria-label="Select {{ $managedUser->name }}"></td>
                                    <td>{{ $managedUser->name }}</td><td>{{ $managedUser->email }}</td><td class="text-capitalize">{{ $managedUser->role }}</td>
                                    <td><span class="badge {{ $managedUser->role === 'student' && $managedUser->is_rejected ? 'bg-danger' : ($managedUser->role === 'student' && ! $managedUser->is_approved ? 'bg-warning text-dark' : ($managedUser->is_active ? 'bg-success' : 'bg-secondary')) }}">{{ $managedUser->role === 'student' && $managedUser->is_rejected ? 'Declined' : ($managedUser->role === 'student' && ! $managedUser->is_approved ? 'Pending approval' : ($managedUser->is_active ? 'Active' : 'Inactive')) }}</span></td>
                                    <td>{{ $managedUser->created_at->format('M d, Y') }}</td>
                                    <td class="text-end"><a href="{{ route('admin.users.edit', $managedUser) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        @if ($managedUser->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.status', $managedUser) }}" class="d-inline-block">@csrf @method('PATCH')<button type="submit" class="btn btn-sm {{ ($managedUser->role === 'student' && (! $managedUser->is_approved || $managedUser->is_rejected)) || ! $managedUser->is_active ? 'btn-success' : 'btn-warning' }}">{{ $managedUser->role === 'student' && $managedUser->is_rejected ? 'Reopen review' : ($managedUser->role === 'student' && ! $managedUser->is_approved ? 'Approve' : ($managedUser->is_active ? 'Deactivate' : 'Activate')) }}</button></form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $managedUser) }}" class="d-inline-block">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger">Delete</button></form>
                                        @else
                                            <span class="text-muted small">Current user</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="admin-note">No users found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <nav class="admin-mobile-nav" aria-label="Admin quick navigation">
        <a href="#dashboard" data-admin-panel="dashboard">
            <i class="fas fa-house" aria-hidden="true"></i><span>Home</span>
        </a>
        <a href="#courses" data-admin-panel="courses">
            <i class="fas fa-book" aria-hidden="true"></i><span>Courses</span>
        </a>
        <a href="#reports" data-admin-panel="reports">
            <i class="fas fa-chart-column" aria-hidden="true"></i><span>Reports</span>
        </a>
        <a href="#students" data-admin-panel="students">
            <i class="fas fa-users" aria-hidden="true"></i><span>Students</span>
        </a>
        <button type="button" aria-controls="admin-sidebar" aria-expanded="false" data-admin-more>
            <i class="fas fa-ellipsis" aria-hidden="true"></i><span>More</span>
        </button>
    </nav>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const links = document.querySelectorAll('[data-admin-panel]');
        const sections = document.querySelectorAll('[data-admin-section]');
        const header = document.querySelector('.student-dashboard-shell .dashboard-header');
        const validPanels = ['dashboard', 'reports', 'students', 'pending-approvals', 'courses', 'user-management', 'settings'];
        const selectAllUsers = document.getElementById('dashboard-select-all-users');
        const studentFilter = document.getElementById('admin-student-filter');
        const reportForm = document.getElementById('admin-report-form');
        const reportStatus = document.getElementById('admin-report-status');
        const reportSelect = document.getElementById('reportType');
        const reportPreview = document.getElementById('admin-report-preview');
        const reportPreviewContent = document.getElementById('admin-report-preview-content');
        const reportPreviewTitle = document.getElementById('admin-report-preview-title');
        const reportPreviewMeta = document.getElementById('admin-report-preview-meta');
        const reportRowCount = document.getElementById('admin-report-row-count');
        const reportSummary = document.getElementById('admin-report-summary');
        const reportGuidance = document.getElementById('admin-report-guidance');
        const csvButton = document.getElementById('admin-report-csv');
        const printButton = document.getElementById('admin-report-print');
        const printReport = document.getElementById('admin-print-report');
        const reportDefinitions = {
            'student-scores': { tableId: 'student-scores-table', title: 'Student Quiz Scores' },
            'module-activity': { tableId: 'module-activity-table', title: 'Module Activity' },
            'at-risk-students': { tableId: 'at-risk-students-table', title: 'Students Needing Attention' }
        };
        const moreButton = document.querySelector('[data-admin-more]');
        const sidebar = document.getElementById('admin-sidebar');
        const sidebarToggle = document.querySelector('.navbar-sidebar-toggle[aria-controls="admin-sidebar"]');

        if (selectAllUsers) {
            selectAllUsers.addEventListener('change', function () {
                document.querySelectorAll('.dashboard-user-checkbox').forEach(function (checkbox) {
                    checkbox.checked = selectAllUsers.checked;
                });
            });
        }

        function filterStudentTables() {
            document.querySelectorAll('[data-student-filter-empty]').forEach(function (message) {
                const table = document.getElementById(message.dataset.studentFilterEmpty);
                const rows = Array.from(table.querySelectorAll('tbody tr[data-student-id]'));
                rows.forEach(function (row) {
                    row.hidden = Boolean(studentFilter.value) && row.dataset.studentId !== studentFilter.value;
                });
                table.querySelectorAll('tbody tr:not([data-student-id])').forEach(function (row) {
                    row.hidden = Boolean(studentFilter.value);
                });
                message.hidden = !studentFilter.value || rows.some(function (row) { return !row.hidden; });
            });
        }

        if (studentFilter) {
            studentFilter.addEventListener('change', filterStudentTables);
            filterStudentTables();
        }

        function showAdminPanel(panelName) {
            sections.forEach(function (section) {
                section.style.display = section.dataset.adminSection === panelName ? '' : 'none';
            });
            header.style.display = panelName === 'dashboard' ? '' : 'none';
            links.forEach(function (link) {
                link.classList.toggle('active', link.dataset.adminPanel === panelName);
            });
        }

        function exportTableAsCsv(table, filename, visibleOnly = false) {
            const rows = Array.from(table.querySelectorAll('tr'))
                .filter(function (row) { return !visibleOnly || !row.hidden; })
                .map(function (row) {
                    return {
                        isPlaceholder: Boolean(row.querySelector('.admin-note')),
                        cells: Array.from(row.querySelectorAll('th, td')).map(function (cell) {
                            return '"' + cell.textContent.trim().replace(/"/g, '""') + '"';
                        })
                    };
                })
                .filter(function (row) {
                    return !row.isPlaceholder;
                });
            const csv = rows.map(function (row) { return row.cells.join(','); }).join('\r\n');
            const blob = new Blob(['\uFEFF', csv], { type: 'text/csv;charset=utf-8;' });
            const downloadUrl = URL.createObjectURL(blob);
            const downloadLink = document.createElement('a');
            downloadLink.href = downloadUrl;
            downloadLink.download = filename;
            document.body.appendChild(downloadLink);
            downloadLink.click();
            downloadLink.remove();
            window.setTimeout(function () { URL.revokeObjectURL(downloadUrl); }, 1000);
        }

        function selectedReport() {
            const definition = reportDefinitions[reportSelect.value];
            const table = definition ? document.getElementById(definition.tableId) : null;
            return definition && table ? { ...definition, table: table } : null;
        }

        function summarizeReport(report, rows) {
            const uniqueStudentCount = new Set(rows.map(function (row) {
                return row.cells[1]?.textContent.trim();
            }).filter(Boolean)).size;

            if (reportSelect.value === 'student-scores') {
                const scores = rows.map(function (row) {
                    return Number.parseFloat(row.cells[4]?.textContent.replace('%', '').trim());
                }).filter(Number.isFinite);
                const passedCount = rows.filter(function (row) {
                    return row.cells[5]?.textContent.trim() === 'Passed';
                }).length;
                const average = scores.length
                    ? Math.round(scores.reduce(function (total, score) { return total + score; }, 0) / scores.length)
                    : 0;
                const passRate = scores.length ? Math.round((passedCount / scores.length) * 100) : 0;

                return {
                    guidance: scores.length
                        ? 'This report shows each submitted quiz attempt. The average score is across attempts; the pass rate is the share of attempts that met the quiz passing score.'
                        : 'No quiz attempts have been submitted yet, so there are no scores to summarize.',
                    metrics: [
                        { label: 'Quiz attempts', value: scores.length },
                        { label: 'Students', value: uniqueStudentCount },
                        { label: 'Average score', value: scores.length ? average + '%' : '—' },
                        { label: 'Pass rate', value: scores.length ? passRate + '%' : '—' }
                    ]
                };
            }

            if (reportSelect.value === 'module-activity') {
                const completedCount = rows.filter(function (row) {
                    return row.cells[5]?.textContent.trim() !== 'Not completed';
                }).length;
                const completionRate = rows.length ? Math.round((completedCount / rows.length) * 100) : 0;

                return {
                    guidance: rows.length
                        ? 'Activity includes lessons that students have opened. Completion rate is completed lessons divided by these tracked lesson records; lessons not opened are not included.'
                        : 'No lessons have been opened yet, so there is no module activity to summarize.',
                    metrics: [
                        { label: 'Tracked lessons', value: rows.length },
                        { label: 'Completed', value: completedCount },
                        { label: 'Not completed', value: rows.length - completedCount },
                        { label: 'Completion rate', value: rows.length ? completionRate + '%' : '—' }
                    ]
                };
            }

            return {
                guidance: rows.length
                    ? 'Each row is a failed quiz attempt. Students listed here may benefit from review or instructor support; multiple rows can belong to the same student.'
                    : 'There are no failed quiz attempts in this report.',
                metrics: [
                    { label: 'Failed attempts', value: rows.length },
                    { label: 'Students to review', value: uniqueStudentCount }
                ]
            };
        }

        function renderReportSummary(report, rows, target) {
            const summary = summarizeReport(report, rows);
            const summaryGrid = document.createElement('div');
            summaryGrid.className = 'admin-report-summary-grid';

            summary.metrics.forEach(function (metric) {
                const card = document.createElement('div');
                card.className = 'admin-report-summary-item';
                const value = document.createElement('strong');
                value.textContent = metric.value;
                const label = document.createElement('span');
                label.textContent = metric.label;
                card.append(value, label);
                summaryGrid.appendChild(card);
            });

            target.replaceChildren(summaryGrid);
            return summary.guidance;
        }

        function updateReportPreview() {
            const report = selectedReport();
            reportPreviewContent.replaceChildren();
            reportSummary.replaceChildren();
            reportGuidance.textContent = '';

            if (!report) {
                reportPreview.hidden = true;
                csvButton.disabled = true;
                printButton.disabled = true;
                reportStatus.textContent = 'Select a report to show its preview and export options.';
                return;
            }

            const previewTable = report.table.cloneNode(true);
            previewTable.removeAttribute('id');
            previewTable.querySelectorAll('tr[hidden]').forEach(function (row) { row.hidden = false; });
            previewTable.classList.add('admin-report-preview-table');
            const dataRows = Array.from(previewTable.querySelectorAll('tbody tr'))
                .filter(function (row) { return !row.querySelector('.admin-note'); });
            reportGuidance.textContent = renderReportSummary(report, dataRows, reportSummary);
            reportPreviewContent.appendChild(previewTable);
            reportPreviewTitle.textContent = report.title;
            reportPreviewMeta.textContent = 'Generated ' + new Intl.DateTimeFormat(undefined, {
                dateStyle: 'medium',
                timeStyle: 'short'
            }).format(new Date());
            reportRowCount.textContent = dataRows.length + (dataRows.length === 1 ? ' record' : ' records');
            reportPreview.hidden = false;
            csvButton.disabled = false;
            printButton.disabled = false;
            reportStatus.textContent = report.title + ' preview is ready.';
        }

        links.forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                const panelName = link.dataset.adminPanel;
                window.history.replaceState(null, '', '#' + panelName);
                showAdminPanel(panelName);
                const target = document.getElementById(link.dataset.adminScrollTarget || panelName);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                if (sidebar) {
                    document.querySelector('.admin-dashboard-shell').classList.remove('sidebar-open');
                    moreButton?.setAttribute('aria-expanded', 'false');
                    sidebarToggle?.setAttribute('aria-expanded', 'false');
                }
            });
        });

        if (moreButton) {
            moreButton.addEventListener('click', function () {
                const isOpen = document.querySelector('.admin-dashboard-shell').classList.toggle('sidebar-open');
                moreButton.setAttribute('aria-expanded', String(isOpen));
                sidebarToggle?.setAttribute('aria-expanded', String(isOpen));
            });
        }

        document.querySelectorAll('[data-export-table]').forEach(function (button) {
            button.addEventListener('click', function () {
                const table = document.getElementById(button.dataset.exportTable);
                if (table) {
                    exportTableAsCsv(table, button.dataset.exportFilename, true);
                }
            });
        });

        if (reportForm && reportStatus) {
            reportSelect.addEventListener('change', updateReportPreview);

            reportForm.addEventListener('submit', function (event) {
                event.preventDefault();

                const report = selectedReport();

                if (!report) {
                    updateReportPreview();
                    return;
                }

                exportTableAsCsv(report.table, reportSelect.value + '.csv');
                reportStatus.textContent = report.title + ' downloaded as CSV.';
            });

            printButton.addEventListener('click', function () {
                const report = selectedReport();
                if (!report) {
                    updateReportPreview();
                    return;
                }

                const printTable = report.table.cloneNode(true);
                printTable.removeAttribute('id');
                printTable.querySelectorAll('tr[hidden]').forEach(function (row) { row.hidden = false; });
                printTable.classList.add('admin-report-print-table');
                printReport.replaceChildren();

                const organization = document.createElement('p');
                organization.textContent = @json(config('app.name', 'LMS'));
                const heading = document.createElement('h1');
                heading.textContent = report.title;
                const details = document.createElement('p');
                details.textContent = 'Generated ' + new Intl.DateTimeFormat(undefined, {
                    dateStyle: 'long',
                    timeStyle: 'short'
                }).format(new Date());
                const summaryContainer = document.createElement('div');
                summaryContainer.className = 'admin-report-summary';
                const guidance = document.createElement('p');
                guidance.className = 'admin-report-guidance';
                const printRows = Array.from(report.table.querySelectorAll('tbody tr'))
                    .filter(function (row) { return !row.querySelector('.admin-note'); });
                guidance.textContent = renderReportSummary(report, printRows, summaryContainer);
                printReport.append(organization, heading, details, summaryContainer, guidance, printTable);
                printReport.setAttribute('aria-hidden', 'false');
                window.print();
                printReport.setAttribute('aria-hidden', 'true');
                reportStatus.textContent = 'Print dialog opened. Choose "Save as PDF" to create a PDF report.';
            });
        }

        const initialPanel = window.location.hash.replace('#', '');
        showAdminPanel(validPanels.includes(initialPanel) ? initialPanel : 'dashboard');
    });
</script>
@endpush
