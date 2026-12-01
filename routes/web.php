<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\FaceRecognitionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserAccountController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'attendance.scanner')->name('scanner');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'account.enabled', 'verified', 'can:manage-admin'])
    ->name('dashboard');

Route::get('/my-attendance', EmployeeDashboardController::class)
    ->middleware(['auth', 'account.enabled', 'verified'])
    ->name('employee.dashboard');

Route::post('/attendance/recognize', [AttendanceController::class, 'recognize'])
    ->middleware('throttle:20,1')
    ->name('attendance.recognize');

Route::middleware(['auth', 'account.enabled'])->group(function () {
    Route::middleware('can:manage-admin')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::get('/employees/{employee}/id-card', [EmployeeController::class, 'idCard'])->name('employees.id-card');
        Route::get('/employees/{employee}/face-enrollment', [FaceRecognitionController::class, 'edit'])->name('employees.face-enrollment');
        Route::post('/employees/{employee}/face-data', [FaceRecognitionController::class, 'store'])->name('employees.face-data.store');
        Route::delete('/employees/{employee}/face-data', [FaceRecognitionController::class, 'destroy'])->name('employees.face-data.destroy');
        Route::resource('departments', DepartmentController::class)->except('show');
        Route::resource('positions', PositionController::class)->except('show');
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance/manual', [AttendanceController::class, 'storeManual'])->name('attendance.manual');
        Route::patch('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/user-accounts', [UserAccountController::class, 'index'])->name('user-accounts.index');
        Route::patch('/user-accounts/{user}/role', [UserAccountController::class, 'updateRole'])->name('user-accounts.role');
        Route::patch('/user-accounts/{user}/status', [UserAccountController::class, 'updateStatus'])->name('user-accounts.status');
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
