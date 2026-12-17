<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Employee\PortalController;
use App\Http\Controllers\Management;
use App\Http\Controllers\Management\RegistrationCodeRequestController;
use App\Http\Controllers\PayslipPrintController;
use Illuminate\Support\Facades\Route;

/* ---------- Public / auth ---------- */
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/registration-code-requests', [RegistrationCodeRequestController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('registration-code-requests.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ---------- Any signed-in user ---------- */
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'redirectHome'])->name('dashboard');
    Route::get('/payslips/{payslip}/print', [PayslipPrintController::class, 'show'])->name('payslips.print');
});

/* ---------- Employee portal ---------- */
Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/payslips', [PortalController::class, 'payslips'])->name('payslips');
    Route::get('/attendance', [PortalController::class, 'attendance'])->name('attendance');
    Route::post('/attendance/clock-in', [PortalController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [PortalController::class, 'clockOut'])->name('attendance.clock-out');
    Route::get('/leave', [PortalController::class, 'attendance'])->name('leave');
    Route::post('/leave', [PortalController::class, 'storeLeave'])->name('leave.store');
    Route::get('/profile', [PortalController::class, 'profile'])->name('profile');
    Route::put('/profile', [PortalController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/photo', [PortalController::class, 'updateProfilePhoto'])->name('profile.photo');
    Route::put('/profile/password', [PortalController::class, 'updatePassword'])->name('profile.password');
});

/* ---------- Admin area ---------- */
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports');
        Route::get('/reports/export/{type}', [Admin\ReportController::class, 'export'])->name('reports.export');

        Route::get('/employees', [Admin\EmployeeController::class, 'index'])->name('employees');
        Route::post('/employees', [Admin\EmployeeController::class, 'store'])->name('employees.store');
        Route::put('/employees/{employee}', [Admin\EmployeeController::class, 'update'])->name('employees.update');
        Route::delete('/employees/{employee}', [Admin\EmployeeController::class, 'destroy'])->name('employees.destroy');
        Route::patch('/employees/{employee}/approve', [Admin\EmployeeController::class, 'approve'])->name('employees.approve');
        Route::patch('/employees/{employee}/deny', [Admin\EmployeeController::class, 'deny'])->name('employees.deny');

        Route::get('/attendance', [Admin\AttendanceController::class, 'index'])->name('attendance');
        Route::post('/attendance', [Admin\AttendanceController::class, 'store'])->name('attendance.store');
        Route::delete('/attendance/{log}', [Admin\AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::patch('/leaves/{leave}', [Admin\AttendanceController::class, 'reviewLeave'])->name('leaves.review');

        Route::get('/payroll-processing', [Admin\PayrollController::class, 'index'])->name('payroll.processing');
        Route::post('/payroll-processing/run', [Admin\PayrollController::class, 'run'])->name('payroll.run');
        Route::post('/payroll-processing/{period}/lock', [Admin\PayrollController::class, 'lock'])->name('payroll.lock');
        Route::post('/payroll-processing/{period}/unlock', [Admin\PayrollController::class, 'unlock'])->name('payroll.unlock');

        Route::get('/payslips', [Admin\PayslipController::class, 'index'])->name('payslips');
        Route::post('/payslips/generate', [Admin\PayslipController::class, 'generate'])->name('payslips.generate');
        Route::post('/payslips/send', [Admin\PayslipController::class, 'send'])->name('payslips.send');

        Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::put('/settings/users/{user}', [Admin\SettingController::class, 'updateRole'])->name('settings.roles');
    });
});

/* ---------- Management area (Management role; admins may also open it) ---------- */
Route::middleware(['auth', 'role:management,admin'])->prefix('management')->name('management.')->group(function () {
    Route::get('/dashboard', [Management\DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:hr,admin')->group(function () {
        Route::get('/registration-code-requests', [RegistrationCodeRequestController::class, 'index'])->name('registration-code-requests');
        Route::post('/registration-code-requests/{registrationCodeRequest}/issue', [RegistrationCodeRequestController::class, 'issue'])
            ->name('registration-code-requests.issue');
    });

    Route::get('/payroll-processing', [Management\PayrollController::class, 'index'])->name('payroll.processing');
    Route::post('/payroll-processing/run', [Management\PayrollController::class, 'run'])->name('payroll.run');
    Route::post('/payroll-processing/{period}/lock', [Management\PayrollController::class, 'lock'])->name('payroll.lock');
    Route::post('/payroll-processing/{period}/unlock', [Management\PayrollController::class, 'unlock'])->name('payroll.unlock');

    Route::get('/reports', [Management\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export/{type}', [Management\ReportController::class, 'export'])->name('reports.export');

    Route::get('/register/code-status', [AuthController::class, 'checkCodeStatus'])
    ->name('register.code-status');
});