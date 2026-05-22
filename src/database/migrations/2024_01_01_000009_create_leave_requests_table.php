<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng đơn xin nghỉ phép.
     * Workflow: pending → approved | rejected | cancelled
     */
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('leave_type_id')
                  ->constrained();

            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('total_days', 5, 1);                    // Tổng ngày nghỉ (có thể là 0.5)

            $table->enum('half_day_type', ['morning', 'afternoon'])->nullable(); // Nếu nghỉ nửa ngày

            $table->text('reason')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled',
            ])->default('pending')->index();

            // ── Approval ─────────────────────────────────────────────────
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();
            $table->text('reject_reason')->nullable();

            // Attachment (giấy tờ đính kèm, VD: giấy khám bệnh)
            $table->string('attachment')->nullable();

            $table->timestamps();

            $table->index(['employee_id', 'status']);
            $table->index(['start_date', 'end_date']);
            $table->index('approved_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
