<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng audit log — bất biến, chỉ ghi thêm (append-only).
     * Ghi nhận mọi thao tác nhạy cảm: CRUD nhân viên, thay đổi lương,
     * duyệt phép, generate payroll, login/logout, đổi mật khẩu...
     *
     * Không có updated_at — record không bao giờ bị sửa.
     * Sử dụng Model Observer trong Laravel để tự động ghi log.
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('user_name')->nullable();                 // Snapshot tên user lúc thao tác
            $table->string('user_role', 30)->nullable();             // Snapshot role

            $table->string('action', 50);                           // created, updated, deleted, login, logout, approved...
            $table->string('model_type', 100)->nullable();           // App\Models\Employee
            $table->unsignedBigInteger('model_id')->nullable();

            $table->json('old_values')->nullable();                  // Giá trị trước khi thay đổi
            $table->json('new_values')->nullable();                  // Giá trị sau khi thay đổi

            $table->string('description')->nullable();               // Mô tả ngắn dễ đọc
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url')->nullable();                       // Request URL
            $table->string('method', 10)->nullable();                // GET, POST, PUT...

            $table->timestamp('created_at')->useCurrent();           // Chỉ created_at, không updated_at

            // ── Indexes ─────────────────────────────────────────────────
            $table->index(['model_type', 'model_id']);
            $table->index(['user_id', 'action']);
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
