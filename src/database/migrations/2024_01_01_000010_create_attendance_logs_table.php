<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng chấm công hàng ngày.
     * UNIQUE (employee_id, date) — mỗi nhân viên chỉ có 1 record/ngày.
     * work_hours và overtime_hours được tính khi check-out, lưu vào DB để dễ báo cáo.
     */
    public function up(): void
    {
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->date('date')->index();

            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();

            $table->decimal('work_hours', 4, 2)->nullable();         // Tổng giờ làm
            $table->decimal('overtime_hours', 4, 2)->default(0);     // Giờ OT (> 8h/ngày)

            $table->enum('status', [
                'present',       // Đi làm
                'absent',        // Vắng không phép
                'late',          // Đi muộn
                'half_day',      // Nửa ngày
                'holiday',       // Nghỉ lễ
                'remote',        // Làm từ xa
                'on_leave',      // Nghỉ phép (liên kết leave_request)
            ])->default('present')->index();

            $table->foreignId('leave_request_id')                    // Nếu status = on_leave
                  ->nullable()
                  ->constrained('leave_requests')
                  ->nullOnDelete();

            $table->string('check_in_ip', 45)->nullable();
            $table->string('check_out_ip', 45)->nullable();
            $table->text('note')->nullable();

            // Cho phép HR chỉnh sửa thủ công (VD: quên chấm công)
            $table->boolean('is_manual')->default(false);

            $table->foreignId('edited_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            $table->unique(['employee_id', 'date'], 'uq_emp_date');
            $table->index(['date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
    }
};
