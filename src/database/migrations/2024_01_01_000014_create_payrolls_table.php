<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng lương tháng — 1 record / nhân viên / tháng.
     * Workflow: draft → confirmed → paid
     *
     * Lưu snapshot tất cả các khoản tại thời điểm tính lương
     * để không bị ảnh hưởng khi thay đổi mức lương sau này.
     */
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->unsignedTinyInteger('month');                    // 1–12
            $table->unsignedSmallInteger('year');

            // ── Ngày công ───────────────────────────────────────────────
            $table->decimal('standard_work_days', 4, 1)->default(26); // Ngày chuẩn tháng
            $table->decimal('actual_work_days', 4, 1)->default(0);   // Thực tế đi làm
            $table->decimal('leave_days', 4, 1)->default(0);         // Ngày nghỉ phép (có lương)
            $table->decimal('unpaid_leave_days', 4, 1)->default(0);  // Ngày nghỉ không lương
            $table->decimal('overtime_hours', 5, 2)->default(0);     // Tổng giờ OT

            // ── Thu nhập ────────────────────────────────────────────────
            $table->decimal('base_salary', 15, 2);                   // Snapshot lương CB lúc tính
            $table->decimal('actual_base', 15, 2);                   // Lương CB * (actual_days / standard_days)
            $table->decimal('allowances', 15, 2)->default(0);        // Tổng phụ cấp
            $table->decimal('overtime_pay', 15, 2)->default(0);      // Lương OT
            $table->decimal('bonus', 15, 2)->default(0);             // Thưởng tháng / KPI
            $table->decimal('other_income', 15, 2)->default(0);      // Thu nhập khác
            $table->decimal('gross_salary', 15, 2);                  // Tổng thu nhập

            // ── Khấu trừ bắt buộc ───────────────────────────────────────
            $table->decimal('bhxh_employee', 15, 2)->default(0);     // NLĐ: 8% lương CB
            $table->decimal('bhyt_employee', 15, 2)->default(0);     // NLĐ: 1.5%
            $table->decimal('bhtn_employee', 15, 2)->default(0);     // NLĐ: 1%
            $table->decimal('pit', 15, 2)->default(0);               // Thuế TNCN
            $table->decimal('other_deductions', 15, 2)->default(0);  // Khấu trừ khác (ứng lương, phạt...)

            // ── Đóng góp phía công ty (để báo cáo chi phí) ──────────────
            $table->decimal('bhxh_employer', 15, 2)->default(0);     // Công ty: 17.5%
            $table->decimal('bhyt_employer', 15, 2)->default(0);     // Công ty: 3%
            $table->decimal('bhtn_employer', 15, 2)->default(0);     // Công ty: 1%
            $table->decimal('total_employer_cost', 15, 2)->default(0); // Tổng chi phí sử dụng LĐ

            // ── Kết quả ─────────────────────────────────────────────────
            $table->decimal('net_salary', 15, 2);                    // Thực nhận

            // ── Trạng thái ──────────────────────────────────────────────
            $table->enum('status', ['draft', 'confirmed', 'paid'])->default('draft')->index();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_method', 50)->nullable();        // bank_transfer, cash

            // ── Meta ─────────────────────────────────────────────────────
            $table->foreignId('generated_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('confirmed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'month', 'year'], 'uq_emp_month_year');
            $table->index(['month', 'year', 'status']);
        });

        // Chi tiết từng khoản phụ cấp trong phiếu lương
        Schema::create('payroll_allowance_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payroll_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('allowance_type_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('name');                                  // Snapshot tên
            $table->decimal('amount', 15, 2);
            $table->boolean('is_taxable')->default(false);

            $table->index('payroll_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_allowance_details');
        Schema::dropIfExists('payrolls');
    }
};
