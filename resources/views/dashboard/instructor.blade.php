@extends('layouts.app')

@section('title', 'Instructor Dashboard')

@push('styles')
<style>
    :root {
        --primary-blue: #003f88;
        --accent-yellow: #ffd60a;
        --light-bg: #f4f7fb;
        --danger: #dc3545;
        --warning: #fff3cd;
        --success: #28a745;
        --soft-blue: #eaf1ff;
    }

    body {
        margin: 0;
        background: var(--light-bg);
        background-image: none !important;
        font-family: Arial, sans-serif;
    }

    .instructor-dashboard-shell {
        display: flex;
        min-height: auto;
        background-image: none !important;
    }

    .sidebar {
        width: 260px;
        min-height: auto;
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

    .sidebar-nav a,
    .sidebar-nav button {
        display: block;
        width: 100%;
        color: #fff;
        text-decoration: none;
        padding: 15px 25px;
        transition: 0.3s;
        font-weight: 500;
        background: transparent;
        border: none;
        text-align: left;
    }

    .sidebar-nav a:hover,
    .sidebar-nav .active,
    .sidebar-nav button:hover {
        background: rgba(255,255,255,0.15);
        border-left: 5px solid var(--accent-yellow);
    }

    .sidebar-icon {
        margin-right: 10px;
    }

    .dashboard-container {
        flex: 1;
        padding: 30px;
        min-height: auto;
    }

    .page-container {
        padding: 0;
    }

    .page-container > .container {
        max-width: none;
        padding: 0;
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
        color: #666;
        margin: 10px 0 0;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
        border-left: 6px solid var(--primary-blue);
    }

    .stat-card.success { border-left-color: var(--success); }
    .stat-card.warning { border-left-color: #fd7e14; }
    .stat-card.danger { border-left-color: var(--danger); }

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
        color: #666;
    }

    .section-heading {
        color: var(--primary-blue);
        margin: 2rem 0 1.5rem;
        font-weight: 700;
    }

    .module-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }

    .module-header {
        background: var(--primary-blue);
        color: #fff;
        padding: 20px;
        text-align: center;
    }

    .module-title {
        margin: 0;
        font-weight: 700;
    }

    .module-body {
        padding: 25px;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--primary-blue);
        font-weight: 600;
    }

    .form-control {
        display: block;
        width: 100%;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        border: 2px solid #e0e0e0;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: var(--accent-yellow);
        box-shadow: 0 0 0 0.2rem rgba(255, 214, 10, 0.2);
        outline: none;
    }

    .upload-area {
        border: 2px dashed #d1d8e0;
        border-radius: 12px;
        padding: 2rem 1rem;
        text-align: center;
        background: #fafcff;
        cursor: pointer;
    }

    .upload-icon {
        font-size: 2rem;
        color: var(--primary-blue);
        margin-bottom: 0.5rem;
    }

    .upload-text {
        margin: 0;
        color: #555;
        font-weight: 500;
    }

    .upload-hint {
        margin-top: 0.3rem;
        color: #888;
        font-size: 0.9rem;
    }

    .youtube-dropzone {
        border: 2px dashed #d1d8e0;
        border-radius: 12px;
        padding: 1rem;
        background: #fafcff;
        transition: 0.2s;
    }

    .youtube-dropzone.is-dragging {
        border-color: var(--primary-blue);
        background: var(--soft-blue);
    }

    .btn-primary {
        background: var(--primary-blue);
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        color: #fff;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary:hover {
        background: #002b5e;
        color: #fff;
    }

    .btn-secondary {
        background: #6c757d;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-blue);
        color: var(--primary-blue);
        background: #fff;
        padding: 10px 20px;
        border-radius: 10px;
        margin-right: 10px;
    }

    .btn-outline-primary:hover {
        background: var(--primary-blue);
        color: #fff;
    }

    .btn-warning {
        background: #f4b942;
        border: none;
        color: #fff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 0.9rem 0.75rem;
        border-bottom: 1px solid #e9ecef;
        text-align: left;
    }

    th {
        color: #4f5d78;
        font-weight: 700;
    }

    .progress {
        height: 20px;
        border-radius: 10px;
        background: #e9ecef;
        overflow: hidden;
    }

    .progress-bar {
        background: linear-gradient(90deg, var(--accent-yellow), #ffb300);
    }

    .badge {
        display: inline-block;
        padding: 0.35rem 0.7rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-active {
        background: #d4edda;
        color: #155724;
    }

    footer {
        background: var(--primary-blue);
        color: #fff;
        text-align: center;
        padding: 20px;
    }

    @media (max-width: 768px) {
        .instructor-dashboard-shell {
            display: block;
        }

        .sidebar {
            position: relative;
            width: 100%;
            min-height: auto;
        }

        .dashboard-container {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="instructor-dashboard-shell" data-dashboard-shell>
    <button type="button" class="sidebar-toggle" aria-controls="instructor-sidebar" aria-expanded="false">
        <i class="fas fa-bars"></i> Menu
    </button>
    <aside class="sidebar" id="instructor-sidebar">
        <ul class="sidebar-nav">
            <li><a href="{{ route('dashboard.instructor') }}" class="active"><i class="fas fa-home sidebar-icon"></i>Dashboard</a></li>
            <li><a href="#modules"><i class="fas fa-book-open sidebar-icon"></i>Upload Modules</a></li>
            <li><a href="#videos"><i class="fas fa-video sidebar-icon"></i>Upload Video</a></li>
            <li><a href="#quizzes"><i class="fas fa-pen-fancy sidebar-icon"></i>Create Quiz</a></li>
            <li><a href="#progress"><i class="fas fa-chart-line sidebar-icon"></i>Student Progress</a></li>
            <li><a href="#profile"><i class="fas fa-user-circle sidebar-icon"></i>Profile</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"> <i class="fas fa-sign-out-alt sidebar-icon"></i>Logout</button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">
                <i class="fas fa-tachometer-alt"></i> Instructor Dashboard
            </h1>
            <p class="user-greeting">Welcome back, <strong>{{ $user->name ?? 'Dr. Sarah Johnson' }}</strong>! 👋</p>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-number">245</div>
                <div class="stat-label">Total Students</div>
            </div>

            <div class="stat-card success">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div class="stat-number">8</div>
                <div class="stat-label">Modules Created</div>
            </div>

            <div class="stat-card warning">
                <div class="stat-icon"><i class="fas fa-video"></i></div>
                <div class="stat-number">32</div>
                <div class="stat-label">Videos Uploaded</div>
            </div>

            <div class="stat-card danger">
                <div class="stat-icon"><i class="fas fa-quiz"></i></div>
                <div class="stat-number">24</div>
                <div class="stat-label">Quizzes Created</div>
            </div>
        </div>

        <h3 class="section-heading"><i class="fas fa-book-open"></i> Upload Learning Module</h3>
        <div class="module-card" id="modules">
            <div class="module-header">
                <h4 class="module-title">New Module Upload</h4>
            </div>
            <div class="module-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('dashboard.instructor.modules.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="moduleName" class="form-label">Module Name</label>
                                <input type="text" class="form-control" id="moduleName" name="name" placeholder="e.g., Web Development Basics" value="{{ old('name') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="moduleType" class="form-label">Module Type</label>
                                <select class="form-control" id="moduleType" name="type" required>
                                    <option value="">Select type</option>
                                    <option value="beginner" {{ old('type') === 'beginner' ? 'selected' : '' }}>Beginner</option>
                                    <option value="intermediate" {{ old('type') === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                    <option value="advanced" {{ old('type') === 'advanced' ? 'selected' : '' }}>Advanced</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="moduleDescription" class="form-label">Module Description</label>
                        <textarea class="form-control" id="moduleDescription" name="description" rows="3" placeholder="Describe the module content" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="moduleDeadline" class="form-label">Module Deadline</label>
                        <input type="datetime-local" class="form-control" id="moduleDeadline" name="deadline_at" value="{{ old('deadline_at') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="moduleFile">Upload Module PDF</label>
                        <div class="upload-area" id="moduleUploadArea" tabindex="0" role="button">
                            <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                            <p class="upload-text" id="moduleUploadText">Drag and drop your PDF here or click to select</p>
                            <p class="upload-hint">Maximum file size: 50MB</p>
                            <input type="file" class="d-none" id="moduleFile" name="module_file" accept="application/pdf,.pdf" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-upload"></i> Upload Module
                    </button>
                </form>
            </div>
        </div>

        <h3 class="section-heading"><i class="fas fa-video"></i> Upload Tutorial Video</h3>
        <div class="module-card" id="videos">
            <div class="module-header">
                <h4 class="module-title">Video Tutorial Upload</h4>
            </div>
            <div class="module-body">
                <form method="POST" action="{{ route('dashboard.instructor.tutorial-videos.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="videoTitle" class="form-label">Video Title</label>
                                <input type="text" class="form-control" id="videoTitle" name="title" placeholder="e.g., Introduction to HTML" value="{{ old('title') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="videoDuration" class="form-label">Estimated Duration (minutes)</label>
                                <input type="number" class="form-control" id="videoDuration" name="duration_minutes" placeholder="e.g., 45" value="{{ old('duration_minutes') }}" min="1" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="videoDescription" class="form-label">Video Description</label>
                        <textarea class="form-control" id="videoDescription" name="description" rows="3" placeholder="Describe what students will learn" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="youtubeUrl" class="form-label">YouTube Video Link</label>
                        <div class="youtube-dropzone" id="youtubeDropzone">
                            <input type="url" class="form-control" id="youtubeUrl" name="youtube_url" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('youtube_url') }}" required>
                            <small class="upload-hint">Paste a YouTube link or drag one here from your browser.</small>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-upload"></i> Upload Video
                    </button>
                </form>
            </div>
        </div>

        <h3 class="section-heading"><i class="fas fa-pen-fancy"></i> Create Quiz</h3>
        <div class="module-card" id="quizzes">
            <div class="module-header">
                <h4 class="module-title">New Quiz Creator</h4>
            </div>
            <div class="module-body">
                <form method="POST" action="{{ route('dashboard.instructor.quizzes.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quizTitle" class="form-label">Quiz Title</label>
                                <input type="text" class="form-control" id="quizTitle" name="title" placeholder="e.g., Module 1 Assessment" value="{{ old('title') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quizModule" class="form-label">Associated Module</label>
                                <select class="form-control" id="quizModule" name="module" required>
                                    <option value="">Select a module</option>
                                    <option value="m1" {{ old('module') === 'm1' ? 'selected' : '' }}>Module 1: Essential Bar Tools</option>
                                    <option value="m2" {{ old('module') === 'm2' ? 'selected' : '' }}>Module 2: The Anatomy of a Cocktail</option>
                                    <option value="m3" {{ old('module') === 'm3' ? 'selected' : '' }}>Module 3: Mixing Methods & Execution</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quizDuration" class="form-label">Quiz Duration (minutes)</label>
                                <input type="number" class="form-control" id="quizDuration" name="duration_minutes" placeholder="e.g., 30" value="{{ old('duration_minutes') }}" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="passingScore" class="form-label">Passing Score (%)</label>
                                <input type="number" class="form-control" id="passingScore" name="passing_score" min="0" max="100" value="{{ old('passing_score', 70) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Question Type</label>
                        <select class="form-control" name="question_type" required>
                            <option value="">Select question type</option>
                            <option value="mcq" {{ old('question_type') === 'mcq' ? 'selected' : '' }}>Multiple Choice</option>
                            <option value="truefalse" {{ old('question_type') === 'truefalse' ? 'selected' : '' }}>True/False</option>
                            <option value="shortanswer" {{ old('question_type') === 'shortanswer' ? 'selected' : '' }}>Short Answer</option>
                            <option value="essay" {{ old('question_type') === 'essay' ? 'selected' : '' }}>Essay</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="questionText" class="form-label">Question Text</label>
                        <textarea class="form-control" id="questionText" name="question_text" rows="3" placeholder="Enter your question" required>{{ old('question_text') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="quizDeadline" class="form-label">Quiz Deadline</label>
                        <input type="datetime-local" class="form-control" id="quizDeadline" name="deadline_at" value="{{ old('deadline_at') }}">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-check"></i> Create Quiz
                    </button>
                </form>
            </div>
        </div>

        <h3 class="section-heading"><i class="fas fa-chart-line"></i> Student Progress Monitoring</h3>
        <div class="module-card" id="progress">
            <div class="module-header">
                <h4 class="module-title">Class Progress Overview</h4>
            </div>
            <div class="module-body">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th><i class="fas fa-user"></i> Student Name</th>
                                <th>Student ID</th>
                                <th>Modules Completed</th>
                                <th>Overall Progress</th>
                                <th>Average Quiz Score</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>John Doe</strong></td>
                                <td>STU001</td>
                                <td>4/8</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 75%;"></div>
                                    </div>
                                </td>
                                <td>85/100</td>
                                <td><span class="badge badge-active">Active</span></td>
                                <td><button class="btn btn-primary" title="View Details"><i class="fas fa-eye"></i></button></td>
                            </tr>
                            <tr>
                                <td><strong>Jane Smith</strong></td>
                                <td>STU002</td>
                                <td>6/8</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 90%;"></div>
                                    </div>
                                </td>
                                <td>92/100</td>
                                <td><span class="badge badge-active">Active</span></td>
                                <td><button class="btn btn-primary" title="View Details"><i class="fas fa-eye"></i></button></td>
                            </tr>
                            <tr>
                                <td><strong>Michael Chen</strong></td>
                                <td>STU003</td>
                                <td>2/8</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 35%;"></div>
                                    </div>
                                </td>
                                <td>68/100</td>
                                <td><span class="badge" style="background:#fff3cd; color:#856404;">At Risk</span></td>
                                <td><button class="btn btn-warning" title="View Details"><i class="fas fa-eye"></i></button></td>
                            </tr>
                            <tr>
                                <td><strong>Emma Wilson</strong></td>
                                <td>STU004</td>
                                <td>5/8</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 65%;"></div>
                                    </div>
                                </td>
                                <td>78/100</td>
                                <td><span class="badge badge-active">Active</span></td>
                                <td><button class="btn btn-primary" title="View Details"><i class="fas fa-eye"></i></button></td>
                            </tr>
                            <tr>
                                <td><strong>David Brown</strong></td>
                                <td>STU005</td>
                                <td>3/8</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 45%;"></div>
                                    </div>
                                </td>
                                <td>71/100</td>
                                <td><span class="badge" style="background:#fff3cd; color:#856404;">At Risk</span></td>
                                <td><button class="btn btn-warning" title="View Details"><i class="fas fa-eye"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <button class="btn btn-outline-primary"><i class="fas fa-download"></i> Export Report</button>
                    <button class="btn btn-outline-primary"><i class="fas fa-envelope"></i> Send Notifications</button>
                </div>
            </div>
        </div>
    </main>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const moduleUploadArea = document.getElementById('moduleUploadArea');
        const moduleFile = document.getElementById('moduleFile');
        const moduleUploadText = document.getElementById('moduleUploadText');

        if (moduleUploadArea && moduleFile) {
            const showSelectedFile = function () {
                if (moduleFile.files.length) {
                    moduleUploadText.textContent = moduleFile.files[0].name;
                }
            };

            moduleUploadArea.addEventListener('click', function () {
                moduleFile.click();
            });
            moduleUploadArea.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    moduleFile.click();
                }
            });
            moduleFile.addEventListener('change', showSelectedFile);
            moduleUploadArea.addEventListener('dragover', function (event) {
                event.preventDefault();
                moduleUploadArea.classList.add('is-dragging');
            });
            moduleUploadArea.addEventListener('dragleave', function () {
                moduleUploadArea.classList.remove('is-dragging');
            });
            moduleUploadArea.addEventListener('drop', function (event) {
                event.preventDefault();
                moduleUploadArea.classList.remove('is-dragging');
                if (event.dataTransfer.files.length) {
                    moduleFile.files = event.dataTransfer.files;
                    showSelectedFile();
                }
            });
        }

        const dropzone = document.getElementById('youtubeDropzone');
        const youtubeUrl = document.getElementById('youtubeUrl');

        if (!dropzone || !youtubeUrl) {
            return;
        }

        dropzone.addEventListener('dragover', function (event) {
            event.preventDefault();
            dropzone.classList.add('is-dragging');
        });

        dropzone.addEventListener('dragleave', function () {
            dropzone.classList.remove('is-dragging');
        });

        dropzone.addEventListener('drop', function (event) {
            event.preventDefault();
            dropzone.classList.remove('is-dragging');

            const droppedUrl = event.dataTransfer.getData('text/uri-list')
                || event.dataTransfer.getData('text/plain');

            if (droppedUrl) {
                youtubeUrl.value = droppedUrl.trim().split('\n')[0];
                youtubeUrl.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
    });
</script>
@endpush
