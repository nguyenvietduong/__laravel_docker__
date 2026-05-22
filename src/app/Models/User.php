<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // -------------------------------------------------------
    // CONSTANTS — Định nghĩa các giá trị role hợp lệ
    // Dùng constant thay vì hard-code string để tránh typo
    // -------------------------------------------------------
    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_HR_MANAGER  = 'hr_manager';
    const ROLE_MANAGER     = 'manager';
    const ROLE_EMPLOYEE    = 'employee';

    /**
     * Các trường được phép gán hàng loạt.
     * Bổ sung đủ các cột có trong migration.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'must_change_password',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * Các trường bị ẩn khi serialize ra JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast kiểu dữ liệu cho từng cột.
     * Giúp truy cập đúng kiểu mà không cần convert thủ công.
     */
    protected function casts(): array
    {
        return [
            'password'             => 'hashed',       // Tự hash khi set
            'is_active'            => 'boolean',       // Cast → true/false
            'must_change_password' => 'boolean',       // Cast → true/false
            'last_login_at'        => 'datetime',      // Cast → Carbon instance
        ];
    }

    // -------------------------------------------------------
    // HELPER METHODS — Kiểm tra role, tránh hard-code ở nơi khác
    // -------------------------------------------------------

    /**
     * Kiểm tra user có phải Super Admin không.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * Kiểm tra user có phải HR Manager không.
     */
    public function isHrManager(): bool
    {
        return $this->role === self::ROLE_HR_MANAGER;
    }

    /**
     * Kiểm tra user có phải Manager (hoặc cao hơn) không.
     * Dùng để kiểm tra quyền theo cấp bậc.
     */
    public function isManagerOrAbove(): bool
    {
        return in_array($this->role, [
            self::ROLE_SUPER_ADMIN,
            self::ROLE_HR_MANAGER,
            self::ROLE_MANAGER,
        ]);
    }

    /**
     * Kiểm tra tài khoản có đang active không.
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    // -------------------------------------------------------
    // SCOPES — Query builder tái sử dụng
    // -------------------------------------------------------

    /**
     * Chỉ lấy các user đang active.
     * Dùng: User::active()->get()
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Lọc user theo role.
     * Dùng: User::role('manager')->get()
     */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    // -------------------------------------------------------
    // METHODS — Cập nhật thông tin đăng nhập
    // -------------------------------------------------------

    /**
     * Ghi nhận thời điểm và IP đăng nhập gần nhất.
     * Gọi method này sau khi Auth::attempt() thành công.
     */
    public function updateLoginInfo(string $ipAddress): void
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_ip' => $ipAddress,
        ]);
    }

    /**
     * Liên kết đến hồ sơ nhân viên của user này (nếu có).
     */
    public function employee()
    {
        return $this->hasOne(Employee::class, 'user_id');
    }
}