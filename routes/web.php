<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);

    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/student', [DashboardController::class, 'student'])->name('dashboard.student');
    Route::get('dashboard/instructor', [DashboardController::class, 'instructor'])->name('dashboard.instructor');
    Route::post('dashboard/instructor/modules', [DashboardController::class, 'storeModule'])->name('dashboard.instructor.modules.store');
    Route::post('dashboard/instructor/tutorial-videos', [DashboardController::class, 'storeTutorialVideo'])->name('dashboard.instructor.tutorial-videos.store');
    Route::post('dashboard/instructor/quizzes', [DashboardController::class, 'storeQuiz'])->name('dashboard.instructor.quizzes.store');
    Route::get('dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('users', [\App\Http\Controllers\AdminUserController::class, 'index'])->name('users.index');
        Route::get('users/create', [\App\Http\Controllers\AdminUserController::class, 'create'])->name('users.create');
        Route::post('users', [\App\Http\Controllers\AdminUserController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [\App\Http\Controllers\AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [\App\Http\Controllers\AdminUserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [\App\Http\Controllers\AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});
