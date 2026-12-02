<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstructorDashboardController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\PreventDashboardCaching;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('login/captcha', [AuthController::class, 'refreshLoginCaptcha'])->name('login.captcha');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'requestPasswordReset'])->middleware('throttle:password-reset-request')->name('password.request.store');
    Route::get('reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:password-reset-request')->name('password.update');

    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:register');
});

Route::prefix('instructor')->name('instructor.')->middleware(['auth', 'role:instructor'])->group(function () {
    Route::put('profile', [DashboardController::class, 'updateInstructorProfile'])->name('profile.update');
    Route::put('profile/password', [DashboardController::class, 'updateProfilePassword'])->name('profile.password.update');
    Route::get('courses', [InstructorDashboardController::class, 'courses'])->name('courses');
    Route::get('courses/{course}', [InstructorDashboardController::class, 'course'])->name('courses.show');
    Route::get('students', [InstructorDashboardController::class, 'students'])->name('students');
});

Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::put('profile', [DashboardController::class, 'updateStudentProfile'])->name('profile.update');
    Route::put('profile/password', [DashboardController::class, 'updateProfilePassword'])->name('profile.password.update');
});

Route::middleware(['auth', PreventDashboardCaching::class])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('session/activity', fn () => response()->noContent())
        ->middleware('throttle:60,1')
        ->name('session.activity');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/student', [DashboardController::class, 'student'])->name('dashboard.student');
    Route::post('dashboard/student/topics/{topic}/open', [DashboardController::class, 'markTopicOpened'])->name('dashboard.student.topics.open');
    Route::post('dashboard/student/topics/{topic}/complete', [DashboardController::class, 'markTopicCompleted'])->name('dashboard.student.topics.complete');
    Route::get('dashboard/student/quizzes/{quiz}', [DashboardController::class, 'takeQuiz'])->name('dashboard.student.quizzes.take');
    Route::post('dashboard/student/quizzes/{quiz}/submit', [DashboardController::class, 'submitQuiz'])->name('dashboard.student.quizzes.submit');
    Route::middleware('role:instructor')->group(function () {
        Route::get('dashboard/instructor', [DashboardController::class, 'instructor'])->name('dashboard.instructor');
        Route::patch('dashboard/instructor/course-editor-settings', [DashboardController::class, 'updateCourseEditorSettings'])->name('dashboard.instructor.course-editor-settings.update');
        Route::post('dashboard/instructor/modules', [DashboardController::class, 'storeModule'])->name('dashboard.instructor.modules.store');
        Route::delete('dashboard/instructor/modules/{learningModule}', [DashboardController::class, 'destroyModule'])->name('dashboard.instructor.modules.destroy');
        Route::post('dashboard/instructor/tutorial-videos', [DashboardController::class, 'storeTutorialVideo'])->name('dashboard.instructor.tutorial-videos.store');
        Route::patch('dashboard/instructor/tutorial-videos/{tutorialVideo}', [DashboardController::class, 'updateTutorialVideo'])->name('dashboard.instructor.tutorial-videos.update');
        Route::delete('dashboard/instructor/tutorial-videos/{tutorialVideo}', [DashboardController::class, 'destroyTutorialVideo'])->name('dashboard.instructor.tutorial-videos.destroy');
        Route::post('dashboard/instructor/quizzes', [DashboardController::class, 'storeQuiz'])->name('dashboard.instructor.quizzes.store');
        Route::delete('dashboard/instructor/quizzes/{quiz}', [DashboardController::class, 'destroyQuiz'])->name('dashboard.instructor.quizzes.destroy');
        Route::get('dashboard/instructor/quizzes/{quiz}', [DashboardController::class, 'manageQuiz'])->name('dashboard.instructor.quizzes.manage');
        Route::post('dashboard/instructor/quizzes/{quiz}/questions', [DashboardController::class, 'storeQuizQuestion'])->name('dashboard.instructor.quizzes.questions.store');
        Route::post('dashboard/instructor/batches', [DashboardController::class, 'storeInstructorBatch'])->name('dashboard.instructor.batches.store');
        Route::patch('dashboard/instructor/batches/{batch}', [DashboardController::class, 'renameInstructorBatch'])->name('dashboard.instructor.batches.update');
        Route::post('dashboard/instructor/batches/{batch}/students', [DashboardController::class, 'assignStudentToBatch'])->name('dashboard.instructor.batches.students.store');
        Route::delete('dashboard/instructor/batches/{batch}/students/{student}', [DashboardController::class, 'removeStudentFromBatch'])->name('dashboard.instructor.batches.students.destroy');
        Route::delete('dashboard/instructor/quizzes/{quiz}/questions/{question}', [DashboardController::class, 'destroyQuizQuestion'])->name('dashboard.instructor.quizzes.questions.destroy');
        Route::patch('dashboard/instructor/quizzes/{quiz}/publish', [DashboardController::class, 'toggleQuizPublished'])->name('dashboard.instructor.quizzes.publish');
        Route::patch('dashboard/instructor/quizzes/{quiz}/deadline', [DashboardController::class, 'updateQuizDeadline'])->name('dashboard.instructor.quizzes.deadline');
        Route::patch('dashboard/instructor/modules/{learningModule}/lock', [DashboardController::class, 'toggleModuleLock'])->name('dashboard.instructor.modules.lock');
        Route::patch('dashboard/instructor/modules/{learningModule}', [DashboardController::class, 'updateModule'])->name('dashboard.instructor.modules.update');
        Route::post('dashboard/instructor/modules/{learningModule}/topics', [DashboardController::class, 'storeModuleTopic'])->name('dashboard.instructor.module-topics.store');
        Route::post('dashboard/instructor/module-topics/{topic}/pdf', [DashboardController::class, 'storeModuleTopicPdf'])->name('dashboard.instructor.module-topics.pdf.store');
        Route::patch('dashboard/instructor/module-topics/{topic}', [DashboardController::class, 'updateModuleTopic'])->name('dashboard.instructor.module-topics.update');
        Route::delete('dashboard/instructor/module-topics/{topic}', [DashboardController::class, 'destroyModuleTopic'])->name('dashboard.instructor.module-topics.destroy');
        Route::patch('dashboard/instructor/quizzes/{quiz}/lock', [DashboardController::class, 'toggleQuizLock'])->name('dashboard.instructor.quizzes.lock');
    });
    Route::get('dashboard/admin', [DashboardController::class, 'admin'])->middleware(EnsureAdmin::class)->name('dashboard.admin');
    Route::patch('dashboard/admin/maintenance-mode', [DashboardController::class, 'updateMaintenanceMode'])
        ->middleware(EnsureAdmin::class)
        ->name('dashboard.admin.maintenance-mode.update');

    Route::prefix('admin')->name('admin.')->middleware([EnsureAdmin::class, 'throttle:admin-actions'])->group(function () {
        Route::get('users', [\App\Http\Controllers\AdminUserController::class, 'index'])->name('users.index');
        Route::get('users/create', [\App\Http\Controllers\AdminUserController::class, 'create'])->name('users.create');
        Route::post('users', [\App\Http\Controllers\AdminUserController::class, 'store'])->name('users.store');
        Route::delete('users', [\App\Http\Controllers\AdminUserController::class, 'destroySelected'])->name('users.destroy-selected');
        Route::get('users/{user}/edit', [\App\Http\Controllers\AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [\App\Http\Controllers\AdminUserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [\App\Http\Controllers\AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::patch('users/{user}/status', [\App\Http\Controllers\AdminUserController::class, 'toggleStatus'])->name('users.status');
        Route::patch('users/{user}/decline', [\App\Http\Controllers\AdminUserController::class, 'decline'])->name('users.decline');
        Route::patch('password-reset-requests/{passwordResetRequest}', [\App\Http\Controllers\AdminUserController::class, 'resetRequestedUserPassword'])->name('password-reset-requests.update');
    });
});
