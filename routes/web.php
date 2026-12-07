<?php

use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AttendanceController::class, 'publicIndex'])->name('home');
Route::post('/attendance/clock-in', [AttendanceController::class, 'publicClockIn'])->middleware('throttle:20,1')->name('attendance.public.clock-in');
Route::post('/attendance/clock-out', [AttendanceController::class, 'publicClockOut'])->middleware('throttle:20,1')->name('attendance.public.clock-out');

Route::middleware('auth')->group(function () {
    Route::get('/me', [AttendanceController::class, 'me'])->name('attendance.me');
    Route::post('/me/clock-in', [AttendanceController::class, 'myClockIn'])->name('attendance.me.clock-in');
    Route::post('/me/clock-out', [AttendanceController::class, 'myClockOut'])->name('attendance.me.clock-out');

    Route::middleware('admin')->group(function () {
        Route::get('/admin/attendance', [AttendanceController::class, 'index'])->name('admin.attendance');
        Route::post('/admin/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
        Route::post('/admin/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clock-out');

        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
        Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');

        Route::get('/admin/sites', [SiteController::class, 'index'])->name('admin.sites');
        Route::post('/admin/sites', [SiteController::class, 'store'])->name('admin.sites.store');
        Route::get('/admin/sites/{site}/edit', [SiteController::class, 'edit'])->name('admin.sites.edit');
        Route::put('/admin/sites/{site}', [SiteController::class, 'update'])->name('admin.sites.update');
        Route::delete('/admin/sites/{site}', [SiteController::class, 'destroy'])->name('admin.sites.destroy');

        Route::get('/admin/employees', [EmployeeController::class, 'index'])->name('admin.employees');
        Route::post('/admin/employees', [EmployeeController::class, 'store'])->name('admin.employees.store');
        Route::get('/admin/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('admin.employees.edit');
        Route::put('/admin/employees/{employee}', [EmployeeController::class, 'update'])->name('admin.employees.update');
        Route::delete('/admin/employees/{employee}', [EmployeeController::class, 'destroy'])->name('admin.employees.destroy');
    });
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
