<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng nhân viên — trung tâm của toàn hệ thống.
     *
     * Lưu ý bảo mật:
     *   - id_card, bank_account, tax_code được lưu dưới dạng TEXT
     *     để chứa giá trị đã mã hoá bằng Laravel encrypt() (ciphertext dài hơn plaintext).
     *   - Không lưu plaintext các trường nhạy cảm này vào DB.
     *
     * Soft Delete: dùng deleted_at thay vì xoá thật để bảo toàn lịch sử.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // ── Liên kết tài khoản ──────────────────────────────────────
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // ── Định danh ───────────────────────────────────────────────
            $table->string('code', 20)->unique();                    // NV001, NV002...
            $table->string('full_name');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('id_card')->nullable();                     // Mã hoá: CCCD/CMND

            // ── Liên lạc ────────────────────────────────────────────────
            $table->string('phone', 20)->nullable();
            $table->string('personal_email')->nullable();
            $table->string('company_email')->nullable()->unique();
            $table->text('address')->nullable();                     // Địa chỉ thường trú
            $table->text('temporary_address')->nullable();           // Địa chỉ tạm trú

            // ── Tổ chức ─────────────────────────────────────────────────
            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained('departments')
                  ->nullOnDelete();

            $table->foreignId('position_id')
                  ->nullable()
                  ->constrained('positions')
                  ->nullOnDelete();

            $table->foreignId('manager_id')                         // Quản lý trực tiếp
                  ->nullable()
                  ->constrained('employees')
                  ->nullOnDelete();

            // ── Hợp đồng ────────────────────────────────────────────────
            $table->date('join_date');
            $table->date('probation_end_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->enum('contract_type', [
                'full_time',
                'part_time',
                'probation',
                'contract',
                'intern',
            ])->default('full_time');

            $table->enum('status', [
                'active',
                'probation',
                'on_leave',
                'resigned',
                'terminated',
            ])->default('active')->index();

            // ── Tài chính ───────────────────────────────────────────────
            $table->decimal('base_salary', 15, 2)->default(0);
            $table->decimal('allowances', 15, 2)->default(0);       // Tổng phụ cấp cố định

            $table->text('bank_account')->nullable();                // Mã hoá
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_branch', 150)->nullable();

            $table->text('tax_code')->nullable();                    // Mã hoá: MST cá nhân
            $table->string('social_insurance_code', 20)->nullable(); // Mã BHXH
            $table->unsignedTinyInteger('dependants')->default(0);   // Số người phụ thuộc (giảm trừ thuế)

            // ── Hồ sơ ───────────────────────────────────────────────────
            $table->string('avatar')->nullable();                    // Path trong storage
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->string('emergency_contact_relation', 50)->nullable();
            $table->text('note')->nullable();

            // ── Timestamps & Soft Delete ─────────────────────────────────
            $table->timestamps();
            $table->softDeletes();

            // ── Indexes ─────────────────────────────────────────────────
            $table->index(['department_id', 'status']);
            $table->index(['manager_id']);
            $table->index(['status', 'contract_type']);
            $table->index('join_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
