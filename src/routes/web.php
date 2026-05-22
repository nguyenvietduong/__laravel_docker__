<?php
// routes/web.php

use App\Http\Controllers\Auth\AuthController;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\Route;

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
    // Đổi MK nằm ngoài group must.change.password để tránh redirect loop
    Route::get('/change-password',  [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.change.post');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});