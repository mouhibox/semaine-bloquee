<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BasicScheduleController;
use App\Http\Controllers\BlockedWeekController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\PedagogicalDistributionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\WeeklyScheduleController;
use App\Models\WeeklySchedule;
use Illuminate\Support\Facades\Route;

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


Route::get('/basic-schedule', [BasicScheduleController::class, 'index'])->name('basicSchedule.index');
Route::post('/basic-schedule', [BasicScheduleController::class, 'store'])->name('basicSchedule.store');

Route::get('/weekly-schedule', [WeeklyScheduleController::class, 'index'])
    ->name('weekly-schedule.index');

Route::post('/weekly-schedule/update', [WeeklyScheduleController::class, 'update'])
    ->name('weekly-schedule.update');

Route::delete('/weekly-schedules/destroy-all', function () {
    WeeklySchedule::truncate(); // Deletes all records

    return redirect()->back()->with('success', 'تم حذف جميع الجداول بنجاح');
})->name('weekly-schedules.destroyAll');
