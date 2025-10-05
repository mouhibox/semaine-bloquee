<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;

use App\Http\Controllers\PedagogicalDistributionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlockedWeekController;
 
// Public Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/schedules/print', [ScheduleController::class, 'print'])->name('schedules.print');

Route::get('/password/reset', [AuthController::class, 'showResetForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showNewPasswordForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard'); // Only here
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/password/change', [ProfileController::class, 'changePasswordForm'])->name('password.change.form');
    Route::post('/password/change', [ProfileController::class, 'changePassword'])->name('password.change');
    Route::resource('schedules', ScheduleController::class)->middleware('auth');

    Route::resource('teachers', TeacherController::class);
    Route::resource('levels', LevelController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('pedagogical-distributions', PedagogicalDistributionController::class);
    Route::resource('blocked-weeks', BlockedWeekController::class);
});
