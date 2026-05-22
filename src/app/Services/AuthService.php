<?php
// app/Services/AuthService.php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthService
{
    public function __construct(
        protected UserRepositoryInterface $userRepo
    ) {}

    // -------------------------------------------------------
    // LOGIN
    // -------------------------------------------------------

    /**
     * Xử lý đăng nhập.
     *
     * @return array{success: bool, reason?: string}
     */
    public function login(array $credentials, bool $remember, string $ip): array
    {
        // B1: Kiểm tra email tồn tại
        $user = $this->userRepo->findByEmail($credentials['email']);

        if (!$user) {
            return ['success' => false, 'reason' => 'credentials'];
        }

        // B2: Kiểm tra tài khoản có bị khóa không
        if (!$user->isActive()) {
            return ['success' => false, 'reason' => 'inactive'];
        }

        // B3: Thử xác thực
        if (!Auth::attempt($credentials, $remember)) {
            return ['success' => false, 'reason' => 'credentials'];
        }

        // B4: Ghi nhận thông tin đăng nhập
        $this->userRepo->updateLoginInfo($user, $ip);

        // B5: Kiểm tra có phải đổi mật khẩu lần đầu không
        if ($user->must_change_password) {
            return ['success' => true, 'must_change_password' => true];
        }

        return ['success' => true, 'must_change_password' => false];
    }

    // -------------------------------------------------------
    // LOGOUT
    // -------------------------------------------------------

    /**
     * Đăng xuất và hủy session.
     */
    public function logout(): void
    {
        Auth::logout();
    }

    // -------------------------------------------------------
    // ĐỔI MẬT KHẨU
    // -------------------------------------------------------

    /**
     * Đổi mật khẩu cho user đang đăng nhập.
     * Trả về true nếu thành công, false nếu mật khẩu cũ sai.
     */
    public function changePassword(User $user, string $currentPassword, string $newPassword): bool
    {
        // Kiểm tra mật khẩu hiện tại có đúng không
        if (!Hash::check($currentPassword, $user->password)) {
            return false;
        }

        $this->userRepo->update($user, [
            'password'             => $newPassword,  // Model tự hash qua cast
            'must_change_password' => false,          // Tắt cờ bắt đổi MK
        ]);

        return true;
    }

    // -------------------------------------------------------
    // QUÊN MẬT KHẨU — Gửi email reset
    // -------------------------------------------------------

    /**
     * Gửi link reset mật khẩu về email.
     * Trả về status string từ Laravel Password broker.
     *
     * @return string — Password::RESET_LINK_SENT hoặc mã lỗi
     */
    public function sendResetLink(string $email): string
    {
        return Password::sendResetLink(['email' => $email]);
    }

    // -------------------------------------------------------
    // ĐĂNG KÝ
    // -------------------------------------------------------

    /**
     * Tạo tài khoản mới và tự đăng nhập.
     */
    public function register(array $data): User
    {
        return $this->userRepo->create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'role'     => User::ROLE_EMPLOYEE,
            'is_active' => true,
        ]);
    }

    // -------------------------------------------------------
    // RESET MẬT KHẨU — Từ link trong email
    // -------------------------------------------------------

    /**
     * Xử lý reset mật khẩu qua token từ email.
     * Trả về status string từ Laravel Password broker.
     *
     * @return string — Password::PASSWORD_RESET hoặc mã lỗi
     */
    public function resetPassword(array $data): string
    {
        return Password::reset(
            $data,
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => $password,   // Model tự hash
                    'remember_token' => Str::random(60),
                ])->save();

                // Dispatch event để Laravel xóa token cũ
                event(new PasswordReset($user));
            }
        );
    }
}