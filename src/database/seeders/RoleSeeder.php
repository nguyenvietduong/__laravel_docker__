<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'         => 'super_admin',
                'display_name' => 'Quản trị viên cao cấp',
                'description'  => 'Toàn quyền hệ thống. Quản lý người dùng, phân quyền, cấu hình hệ thống.',
                'color'        => 'danger',
                'level'        => 1,
                'is_system'    => true,
            ],
            [
                'name'         => 'hr_manager',
                'display_name' => 'Quản lý nhân sự',
                'description'  => 'Quản lý nhân viên, phòng ban, chấm công, nghỉ phép và bảng lương.',
                'color'        => 'primary',
                'level'        => 2,
                'is_system'    => true,
            ],
            [
                'name'         => 'manager',
                'display_name' => 'Quản lý',
                'description'  => 'Quản lý nhân viên trong phòng ban, duyệt đơn nghỉ phép cấp phòng.',
                'color'        => 'info',
                'level'        => 3,
                'is_system'    => true,
            ],
            [
                'name'         => 'employee',
                'display_name' => 'Nhân viên',
                'description'  => 'Nhân viên thông thường. Xem thông tin cá nhân, đăng ký nghỉ phép.',
                'color'        => 'success',
                'level'        => 4,
                'is_system'    => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}
