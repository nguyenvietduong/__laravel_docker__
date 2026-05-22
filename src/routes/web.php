<?php
// routes/web.php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\JobPostingController;
use App\Http\Controllers\Admin\KpiController;
use App\Http\Controllers\Admin\LeaveRequestController;
use App\Http\Controllers\Admin\LeaveTypeController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkScheduleController;
use App\Http\Controllers\Auth\AuthController;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Root redirect
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role ?? 'employee';
        return redirect(in_array($role, ['super_admin', 'hr_manager', 'manager'])
            ? route('admin.dashboard')
            : route('dashboard'));
    }
    return redirect()->route('login');
});

// -------------------------------------------------------
// GUEST ONLY
// -------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login',          [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',         [AuthController::class, 'login'])->name('login.post');

    Route::get('/register',       [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',      [AuthController::class, 'register'])->name('register.post');

    Route::get('/forgot-password',  [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password',        [AuthController::class, 'resetPassword'])->name('password.update');
});

// -------------------------------------------------------
// AUTH REQUIRED
// -------------------------------------------------------
Route::middleware(['auth', 'must.change.password'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'stats' => [
                'employees'     => Employee::count(),
                'departments'   => Department::count(),
                'leave_pending' => LeaveRequest::where('status', 'pending')->count(),
                'users'         => User::count(),
            ],
        ]);
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/change-password',  [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.change.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// -------------------------------------------------------
// ADMIN PANEL
// -------------------------------------------------------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'must.change.password'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'stats' => [
                'employees'     => Employee::count(),
                'departments'   => Department::count(),
                'leave_pending' => LeaveRequest::where('status', 'pending')->count(),
                'users'         => User::count(),
            ],
        ]);
    })->name('dashboard');

    // ── Roles — super_admin only ───────────────────────────────
    Route::middleware('role.super_admin')->group(function () {
        Route::resource('roles', RoleController::class)->except(['show']);
    });

    // ── HR Manager & above ─────────────────────────────────────
    Route::middleware('role:hr_manager,super_admin')->group(function () {

        // Nhân viên
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::resource('positions', PositionController::class)->except(['show']);
        Route::resource('employees', EmployeeController::class);

        // Tài khoản người dùng
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

        // Ca làm việc & ngày nghỉ lễ
        Route::resource('work-schedules', WorkScheduleController::class)->except(['show']);
        Route::resource('holidays', HolidayController::class)->except(['show']);

        // Loại nghỉ phép
        Route::resource('leave-types', LeaveTypeController::class)->except(['show']);

        // Bảng lương
        Route::prefix('payroll')->name('payroll.')->group(function () {
            Route::get('/',                      [PayrollController::class, 'index'])->name('index');
            Route::post('/generate',             [PayrollController::class, 'generate'])->name('generate');
            Route::get('/{payroll}',             [PayrollController::class, 'show'])->name('show');
            Route::post('/{payroll}/confirm',    [PayrollController::class, 'confirm'])->name('confirm');
            Route::post('/{payroll}/paid',       [PayrollController::class, 'markPaid'])->name('paid');
            Route::get('/{payroll}/slip',        [PayrollController::class, 'slip'])->name('slip');
        });

        // Chấm công (bảng tổng hợp + chỉnh tay)
        Route::get('attendance/manage',            [AttendanceController::class, 'manage'])->name('attendance.manage');
        Route::put('attendance/{log}/edit',        [AttendanceController::class, 'manualEdit'])->name('attendance.manual-edit');
        Route::get('attendance/summary',           [AttendanceController::class, 'summary'])->name('attendance.summary');

        // Tuyển dụng
        Route::resource('recruitment/jobs', JobPostingController::class)->except(['show'])->names([
            'index'   => 'recruitment.jobs.index',
            'create'  => 'recruitment.jobs.create',
            'store'   => 'recruitment.jobs.store',
            'edit'    => 'recruitment.jobs.edit',
            'update'  => 'recruitment.jobs.update',
            'destroy' => 'recruitment.jobs.destroy',
        ]);
        Route::get('recruitment/jobs/{job}/candidates', [CandidateController::class, 'board'])->name('recruitment.candidates.board');
        Route::resource('recruitment/candidates', CandidateController::class)->except(['show'])->names([
            'index'   => 'recruitment.candidates.index',
            'create'  => 'recruitment.candidates.create',
            'store'   => 'recruitment.candidates.store',
            'edit'    => 'recruitment.candidates.edit',
            'update'  => 'recruitment.candidates.update',
            'destroy' => 'recruitment.candidates.destroy',
        ]);
        Route::patch('recruitment/candidates/{candidate}/stage', [CandidateController::class, 'updateStage'])->name('recruitment.candidates.stage');
        Route::post('recruitment/candidates/{candidate}/hire',   [CandidateController::class, 'hire'])->name('recruitment.candidates.hire');

        // KPI templates
        Route::resource('kpi/templates', KpiController::class)->except(['show'])->names([
            'index'   => 'kpi.templates.index',
            'create'  => 'kpi.templates.create',
            'store'   => 'kpi.templates.store',
            'edit'    => 'kpi.templates.edit',
            'update'  => 'kpi.templates.update',
            'destroy' => 'kpi.templates.destroy',
        ]);
    });

    // ── All authenticated (kể cả employee) ────────────────────
    // Chấm công cá nhân
    Route::get('attendance',            [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance/check-in',  [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');

    // Nghỉ phép
    Route::get('leave-requests',                         [LeaveRequestController::class, 'index'])->name('leave-requests.index');
    Route::get('leave-requests/create',                  [LeaveRequestController::class, 'create'])->name('leave-requests.create');
    Route::post('leave-requests',                        [LeaveRequestController::class, 'store'])->name('leave-requests.store');
    Route::delete('leave-requests/{leaveRequest}',       [LeaveRequestController::class, 'destroy'])->name('leave-requests.destroy');
    Route::get('leave-requests/pending',                 [LeaveRequestController::class, 'pending'])->name('leave-requests.pending');
    Route::patch('leave-requests/{id}/approve',          [LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
    Route::patch('leave-requests/{id}/reject',           [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');
    Route::get('leave-balance',                          [LeaveRequestController::class, 'balance'])->name('leave-requests.balance');

    // KPI reviews
    Route::get('kpi/reviews',                            [KpiController::class, 'reviewIndex'])->name('kpi.reviews.index');
    Route::get('kpi/reviews/{review}',                   [KpiController::class, 'reviewShow'])->name('kpi.reviews.show');
    Route::post('kpi/reviews/{review}/self',             [KpiController::class, 'submitSelf'])->name('kpi.reviews.self');
    Route::post('kpi/reviews/{review}/manager',          [KpiController::class, 'submitManager'])->name('kpi.reviews.manager');
    Route::post('kpi/reviews/create',                    [KpiController::class, 'createReview'])->middleware('role:hr_manager,super_admin')->name('kpi.reviews.create');
});
