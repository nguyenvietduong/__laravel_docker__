<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng loại nghỉ phép và số dư phép của từng nhân viên theo năm.
     */
    public function up(): void
    {
        // ── Loại nghỉ phép ───────────────────────────────────────────────
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);                             // Phép năm, Nghỉ ốm, Thai sản...
            $table->string('code', 30)->unique();                    // ANNUAL, SICK, MATERNITY...
            $table->unsignedSmallInteger('days_per_year')->default(0);
            $table->boolean('is_paid')->default(true);               // Có lương không
            $table->boolean('requires_approval')->default(true);     // Cần duyệt không
            $table->unsignedTinyInteger('min_notice_days')->default(1); // Báo trước tối thiểu N ngày
            $table->boolean('allow_half_day')->default(true);        // Cho phép nghỉ nửa ngày
            $table->string('color', 7)->default('#3498DB');          // Màu hiển thị trên calendar
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();
        });

        // ── Số dư phép theo năm ──────────────────────────────────────────
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('leave_type_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->unsignedSmallInteger('year');
            $table->decimal('total_days', 5, 1)->default(0);        // Tổng ngày được cấp
            $table->decimal('used_days', 5, 1)->default(0);         // Đã dùng
            $table->decimal('pending_days', 5, 1)->default(0);      // Đang chờ duyệt
            $table->decimal('carried_over', 5, 1)->default(0);      // Kết dư từ năm trước
            // remaining = total_days + carried_over - used_days - pending_days (tính ở app layer)

            $table->timestamps();

            $table->unique(['employee_id', 'leave_type_id', 'year'], 'uq_emp_type_year');
            $table->index('year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
        Schema::dropIfExists('leave_types');
    }
};
