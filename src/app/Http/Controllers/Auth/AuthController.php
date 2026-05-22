<?php
// app/Http/Controllers/Auth/AuthController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    // -------------------------------------------------------
    // LOGIN
    // -------------------------------------------------------

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->homeRoute());
        }
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $result = $this->authService->login(
            credentials: $request->only('email', 'password'),
            remember:    $request->boolean('remember'),
            ip:          $request->ip()
        );

        // Xác thực thất bại
        if (!$result['success']) {
            $message = match($result['reason']) {
                'inactive'    => 'Tài khoản đã bị vô hiệu hóa.',
                default       => 'Email hoặc mật khẩu không đúng.',
            };

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $message]);
        }

        // Regenerate session sau khi login thành công
        $request->session()->regenerate();

        // Bắt đổi mật khẩu lần đầu
        if ($result['must_change_password']) {
            return redirect()
                ->route('password.change')
                ->with('warning', 'Vui lòng đổi mật khẩu trước khi sử dụng hệ thống.');
        }

        return redirect()
            ->intended($this->homeRoute())
            ->with('success', 'Đăng nhập thành công!');
    }

    // -------------------------------------------------------
    // REGISTER
    // -------------------------------------------------------

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->homeRoute());
        }
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = $this->authService->register($request->only('name', 'email', 'password'));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Chào mừng bạn đến với Won Media!');
    }

    // -------------------------------------------------------
    // LOGOUT
    // -------------------------------------------------------

    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Đã đăng xuất thành công.');
    }

    // -------------------------------------------------------
    // ĐỔI MẬT KHẨU
    // -------------------------------------------------------

    public function showChangePassword(): View
    {
        return view('auth.change-password');
    }

    public function changePassword(ChangePasswordRequest $request): RedirectResponse
    {
        $success = $this->authService->changePassword(
            user:            Auth::user(),
            currentPassword: $request->input('current_password'),
            newPassword:     $request->input('password')
        );

        if (!$success) {
            return back()->withErrors([
                'current_password' => 'Mật khẩu hiện tại không đúng.',
            ]);
        }

        return redirect($this->homeRoute())
            ->with('success', 'Đổi mật khẩu thành công!');
    }

    // -------------------------------------------------------
    // QUÊN MẬT KHẨU
    // -------------------------------------------------------

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = $this->authService->sendResetLink($request->input('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Link đặt lại mật khẩu đã được gửi về email!')
            : back()->withErrors(['email' => 'Không thể gửi email, thử lại sau.']);
    }

    // -------------------------------------------------------
    // HELPER
    // -------------------------------------------------------

    private function homeRoute(): string
    {
        $role = Auth::user()?->role ?? 'employee';
        return in_array($role, ['super_admin', 'hr_manager', 'manager'])
            ? route('admin.dashboard')
            : route('dashboard');
    }

    // -------------------------------------------------------
    // RESET MẬT KHẨU
    // -------------------------------------------------------

    public function showResetPassword(string $token): View
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $status = $this->authService->resetPassword($request->only(
            'token', 'email', 'password', 'password_confirmation'
        ));

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Đặt lại mật khẩu thành công, vui lòng đăng nhập!')
            : back()->withErrors(['email' => __($status)]);
    }
}