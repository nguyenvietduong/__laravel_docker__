<?php
// app/Repositories/UserRepository.php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        protected User $model
    ) {}

    /**
     * Tìm user theo email — dùng khi login / forgot password.
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model
            ->where('email', $email)
            ->first();
    }

    /**
     * Tìm user theo ID — dùng khi reset password qua token.
     */
    public function findById(int $id): ?User
    {
        return $this->model->find($id);
    }

    /**
     * Cập nhật các field của user.
     */
    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    /**
     * Ghi lại IP và thời gian đăng nhập gần nhất.
     * Tách riêng để tái sử dụng sau mỗi lần login thành công.
     */
    public function updateLoginInfo(User $user, string $ip): void
    {
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ]);
    }

    /**
     * Tạo user mới với role mặc định là employee.
     */
    public function create(array $data): User
    {
        return $this->model->create($data);
    }
}