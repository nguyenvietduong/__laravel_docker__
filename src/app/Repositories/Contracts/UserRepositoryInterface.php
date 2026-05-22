<?php
// app/Repositories/Contracts/UserRepositoryInterface.php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * Tìm user theo email.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Tìm user theo ID.
     */
    public function findById(int $id): ?User;

    /**
     * Cập nhật thông tin user.
     */
    public function update(User $user, array $data): bool;

    /**
     * Cập nhật thông tin đăng nhập (IP + thời gian).
     */
    public function updateLoginInfo(User $user, string $ip): void;

    /**
     * Tạo user mới.
     */
    public function create(array $data): User;
}