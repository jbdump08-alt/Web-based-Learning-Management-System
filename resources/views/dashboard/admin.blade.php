@extends('layouts.app')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    :root {
        --primary-blue: #003f88;
        --accent-yellow: #ffd60a;
        --light-bg: #f4f7fb;
        --text-muted: #666;
    }

    body {
        background: var(--light-bg);
        background-image: none !important;
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .page-container {
        padding: 0;
    }

    .page-container > .container {
        max-width: none;
        padding: 0;
    }

    .student-dashboard-shell {
        display: flex;
        min-height: 100vh;
        background-image: none !important;
    }

    .sidebar {
        width: 260px;
        min-height: 100vh;
        background: var(--primary-blue);
        color: #fff;
        position: sticky;
        top: 0;
        padding-top: 20px;
        flex-shrink: 0;
    }

    .sidebar-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-nav li {
        margin: 10px 0;
    }

    .sidebar-nav a {
        display: block;
        color: #fff;
        text-decoration: none;
        padding: 15px 25px;
        transition: 0.3s;
        font-weight: 500;
    }

    .sidebar-nav a:hover,
    .sidebar-nav .active {
        background: rgba(255,255,255,0.15);
        border-left: 5px solid var(--accent-yellow);
    }

    .sidebar-link-button {
        width: 100%;
        background: transparent;
        border: 0;
        color: #fff;
        cursor: pointer;
        font: inherit;
        padding: 15px 25px;
        text-align: left;
    }

    .sidebar-link-button:hover {
        background: rgba(255,255,255,0.15);
        border-left: 5px solid var(--accent-yellow);
    }

    .sidebar-icon {
        margin-right: 10px;
    }

    .dashboard-container {
        flex: 1;
        padding: 30px;
        min-height: 100vh;
    }

    .dashboard-header {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        text-align: center;
    }

    .dashboard-title {
        color: var(--primary-blue);
        font-weight: 700;
        margin: 0;
    }

    .user-greeting {
        color: var(--text-muted);
        margin: 10px 0 0;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        font-size: 2rem;
        color: var(--primary-blue);
        margin-bottom: 10px;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-blue);
    }

    .stat-label {
        color: var(--text-muted);
    }

    .admin-section-title {
        color: var(--primary-blue);
        margin: 2rem 0 1.5rem;
        font-weight: 700;
    }

    .admin-card-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .admin-content-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .content-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        padding: 0.85rem 0;
        border-bottom: 1px solid #e9ecef;
        color: var(--primary-blue);
        text-decoration: none;
    }

    .content-item:last-child {
        border-bottom: 0;
    }

    .content-item:hover strong {
        text-decoration: underline;
    }

    .content-item span {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .content-item small {
        color: var(--text-muted);
        line-height: 1.4;
    }

    .content-item .content-action {
        color: var(--primary-blue);
        font-weight: 600;
    }

    .admin-panel {
        margin-bottom: 30px;
    }

    .progress-section + .progress-section {
        margin-top: 1.25rem;
    }

    .progress-label {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 0.5rem;
        color: var(--primary-blue);
    }

    .progress-danger {
        background: #dc3545;
    }

    .progress-warning {
        background: #ffc107;
    }

    .progress-neutral {
        background: #e0e0e0;
    }

    .admin-note {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin: 1rem 0 0;
    }

    .admin-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .admin-table {
        min-width: 760px;
        margin-bottom: 1.5rem;
    }

    .admin-table th {
        color: var(--primary-blue);
        white-space: nowrap;
    }

    .admin-table td {
        vertical-align: middle;
    }

    .score-good {
        color: var(--success);
        font-weight: 600;
    }

    .score-danger {
        color: var(--danger);
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .student-dashboard-shell {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            min-height: auto;
            position: static;
        }

        .dashboard-container {
            padding: 20px;
        }

        .admin-card-grid,
        .admin-content-grid,
        .admin-form-grid {
            grid-template-columns: 1fr;
        }

        .admin-section-title {
            font-size: 1.25rem;
        }
    }
</style>
@endpush

@section('content')
<div class="student-dashboard-shell" data-dashboard-shell>
    <button type="button" class="sidebar-toggle" aria-controls="admin-sidebar" aria-expanded="false">
        <i class="fas fa-bars"></i> Menu
    </button>
    @include('dashboard.sidebar')

    <div class="dashboard-container">
        <div class="dashboard-header" id="dashboard">
            <h1 class="dashboard-title"><i class="fas fa-tachometer-alt"></i> Administrator Dashboard</h1>
            <p class="user-greeting">Welcome back, <strong>{{ $user->name }}</strong>!</p>
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary"><i class="fas fa-users"></i> Manage Users</a>
        </div>

        <div class="stats-container">
                <div class="stat-card" id="instructors">
                <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
                <div class="stat-number">1,245</div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chalkboard-user"></i></div>
                <div class="stat-number">48</div>
                <div class="stat-label">Total Instructors</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div class="stat-number">156</div>
                <div class="stat-label">Active Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                <div class="stat-number">78%</div>
                <div class="stat-label">Overall Completion Rate</div>
            </div>
        </div>

        <h3 class="admin-section-title" id="analytics"><i class="fas fa-chart-bar"></i> System Overview</h3>
        <div class="admin-card-grid">
            <div class="module-card">
                <div class="module-header"><h5 class="module-title">Student Enrollment Status</h5></div>
                <div class="module-body">
                    <div class="progress-section">
                        <div class="progress-label"><span>Active Students</span><strong>1,100 (88%)</strong></div>
                        <div class="progress"><div class="progress-bar" style="width: 88%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <div class="progress-label"><span>Inactive Students</span><strong>145 (12%)</strong></div>
                        <div class="progress"><div class="progress-bar progress-danger" style="width: 12%;"></div></div>
                    </div>
                    <p class="admin-note"><i class="fas fa-info-circle"></i> Inactive students have not logged in for 30+ days.</p>
                </div>
            </div>
            <div class="module-card">
                <div class="module-header"><h5 class="module-title">Course Completion Rates</h5></div>
                <div class="module-body">
                    <div class="progress-section">
                        <div class="progress-label"><span>Completed</span><strong>715 students (57%)</strong></div>
                        <div class="progress"><div class="progress-bar" style="width: 57%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <div class="progress-label"><span>In Progress</span><strong>385 students (31%)</strong></div>
                        <div class="progress"><div class="progress-bar progress-warning" style="width: 31%;"></div></div>
                    </div>
                    <div class="progress-section">
                        <div class="progress-label"><span>Not Started</span><strong>145 students (12%)</strong></div>
                        <div class="progress"><div class="progress-bar progress-neutral" style="width: 12%;"></div></div>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="admin-section-title" id="courses"><i class="fas fa-book"></i> Course Content</h3>
        <div class="admin-content-grid">
            <div class="module-card" id="modules">
                <div class="module-header"><h4 class="module-title"><i class="fas fa-book-open"></i> Modules</h4></div>
                <div class="module-body">
                    @forelse($learningModules as $module)
                        <a class="content-item" href="{{ asset('storage/' . $module->file_path) }}" target="_blank" rel="noopener">
                            <strong>Module Name: {{ $module->name }}</strong>
                            <span>{{ ucfirst($module->type) }} module{{ $module->instructor ? ' - Uploaded by ' . $module->instructor->name : '' }}</span>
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
                    @forelse($tutorialVideos as $video)
                        <a class="content-item" href="{{ $video->youtube_url }}" target="_blank" rel="noopener">
                            <strong>{{ $video->title }}</strong><span>{{ $video->duration_minutes }} minutes</span>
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
                            <strong>{{ $quiz->title }}</strong><span>{{ $quiz->duration_minutes }} minutes - Passing score {{ $quiz->passing_score }}%</span>
                        </a>
                    @empty
                        <p class="admin-note">No quizzes have been created yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <h3 class="admin-section-title" id="reports"><i class="fas fa-file-export"></i> Generate Reports</h3>
        <div class="module-card admin-panel">
            <div class="module-header"><h4 class="module-title">Report Generator</h4></div>
            <div class="module-body">
                <div class="admin-form-grid">
                    <div><label class="form-label" for="reportType">Report Type</label><select class="form-control" id="reportType"><option>Select report type</option><option>Student Progress Report</option><option>Course Performance Report</option><option>Instructor Activity Report</option><option>System Analytics Report</option></select></div>
                    <div><label class="form-label" for="reportPeriod">Time Period</label><select class="form-control" id="reportPeriod"><option>This Month</option><option>This Quarter</option><option>This Semester</option><option>This Year</option></select></div>
                    <div><label class="form-label" for="reportCourse">Course/Department</label><select class="form-control" id="reportCourse"><option>All Courses</option><option>Computer Science</option><option>Information Technology</option><option>Engineering</option><option>Business</option></select></div>
                    <div><label class="form-label" for="reportFormat">Export Format</label><select class="form-control" id="reportFormat"><option>PDF Document</option><option>Excel Spreadsheet</option><option>CSV File</option><option>Print Preview</option></select></div>
                </div>
                <div class="report-actions">
                    <a href="#students" class="btn btn-primary"><i class="fas fa-chart-line"></i> View Student Scores</a>
                    <a href="#courses" class="btn btn-outline-primary"><i class="fas fa-book-open"></i> View Module Activity</a>
                </div>
            </div>
        </div>

        <h3 class="admin-section-title" id="students"><i class="fas fa-users"></i> Student Scores and Module Activity</h3>
        <div class="module-card admin-panel">
            <div class="module-header"><h4 class="module-title">Student Performance and Recently Opened Modules</h4></div>
            <div class="module-body table-responsive">
                <table class="table admin-table"><thead><tr><th>#</th><th>Student Name</th><th>Student ID</th><th>Department</th><th>Avg. Score</th><th>Module Opened</th><th>Courses Completed</th><th>Status</th></tr></thead>
                    <tbody>
                        <tr><td><strong>1</strong></td><td><strong>Sophia Rodriguez</strong></td><td>STU0145</td><td>Computer Science</td><td class="score-good">96/100</td><td>Introduction to Bartending</td><td>8/8</td><td><span class="badge bg-success">Excellent</span></td></tr>
                        <tr><td><strong>2</strong></td><td><strong>James Martinez</strong></td><td>STU0256</td><td>Engineering</td><td class="score-good">94/100</td><td>Cocktail Preparation</td><td>8/8</td><td><span class="badge bg-success">Excellent</span></td></tr>
                        <tr><td><strong>3</strong></td><td><strong>Lia Park</strong></td><td>STU0367</td><td>Information Technology</td><td class="score-good">92/100</td><td>Customer Service in Bartending</td><td>7/8</td><td><span class="badge bg-success">Excellent</span></td></tr>
                        <tr><td><strong>4</strong></td><td><strong>Ahmed Hassan</strong></td><td>STU0478</td><td>Business Administration</td><td class="score-good">89/100</td><td>Wine and Beverage Knowledge</td><td>6/8</td><td><span class="badge bg-success">Very Good</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <h3 class="admin-section-title"><i class="fas fa-triangle-exclamation"></i> Students Needing Attention</h3>
        <div class="module-card admin-panel">
            <div class="module-header"><h4 class="module-title">Low Performance / Inactive Students</h4></div>
            <div class="module-body table-responsive">
                <table class="table admin-table"><thead><tr><th>Student Name</th><th>Student ID</th><th>Department</th><th>Avg. Score</th><th>Last Active</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        <tr><td><strong>Michael Davis</strong></td><td>STU0890</td><td>Computer Science</td><td class="score-danger">45/100</td><td>45 days ago</td><td><span class="badge bg-danger">At Risk</span></td><td><button class="btn btn-sm btn-warning" title="Send Notification"><i class="fas fa-envelope"></i></button></td></tr>
                        <tr><td><strong>Jessica Wong</strong></td><td>STU0701</td><td>Engineering</td><td class="score-danger">52/100</td><td>38 days ago</td><td><span class="badge bg-danger">Inactive</span></td><td><button class="btn btn-sm btn-warning" title="Send Notification"><i class="fas fa-envelope"></i></button></td></tr>
                        <tr><td><strong>Robert Kumar</strong></td><td>STU0812</td><td>Business Administration</td><td class="score-danger">48/100</td><td>52 days ago</td><td><span class="badge bg-danger">Critical</span></td><td><button class="btn btn-sm btn-danger" title="Send Alert"><i class="fas fa-phone"></i></button></td></tr>
                    </tbody>
                </table>
                <button class="btn btn-outline-primary"><i class="fas fa-envelope-open-text"></i> Send Mass Notification</button>
                <button class="btn btn-outline-primary"><i class="fas fa-download"></i> Export At-Risk List</button>
            </div>
        </div>

        <h3 class="admin-section-title" id="settings"><i class="fas fa-cog"></i> System Settings</h3>
        <div class="module-card admin-panel">
            <div class="module-header"><h4 class="module-title">System Configuration</h4></div>
            <div class="module-body">
                <div class="admin-form-grid"><div><label class="form-label" for="sessionTimeout">Session Timeout (minutes)</label><input id="sessionTimeout" type="number" class="form-control" value="30"></div><div><label class="form-label" for="loginAttempts">Max Login Attempts</label><input id="loginAttempts" type="number" class="form-control" value="5"></div></div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="emailNotifications" checked><label class="form-check-label" for="emailNotifications">Enable email notifications for low-performing students</label></div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="maintenanceMode"><label class="form-check-label" for="maintenanceMode"><strong>Maintenance Mode</strong> (Disables student/instructor access)</label></div>
                <button class="btn btn-primary"><i class="fas fa-save"></i> Save Settings</button>
            </div>
        </div>
    </div>
</div>
@endsection
