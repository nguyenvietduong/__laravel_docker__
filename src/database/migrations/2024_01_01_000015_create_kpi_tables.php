<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * KPI Templates và Reviews.
     * Template cho phép HR tùy chỉnh tiêu chí, trọng số theo từng phòng ban.
     * Reviews ghi nhận đánh giá theo chu kỳ (tháng/quý/năm).
     */
    public function up(): void
    {
        // Template đánh giá
        Schema::create('kpi_templates', function (Blueprint $table) {
            $table->id();

            $table->string('name');                                  // Mẫu đánh giá chung, Mẫu IT...
            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();                                  // Null = áp dụng tất cả

            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Tiêu chí trong template
        Schema::create('kpi_criteria', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kpi_template_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('name');                                  // Hoàn thành công việc
            $table->decimal('weight', 5, 2);                        // Trọng số: 40.00
            $table->text('description')->nullable();
            $table->text('scoring_guide')->nullable();               // Hướng dẫn chấm điểm
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->index('kpi_template_id');
        });

        // Kết quả đánh giá
        Schema::create('kpi_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('kpi_template_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            $table->foreignId('reviewer_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->enum('period', ['monthly', 'quarterly', 'yearly'])->default('quarterly');
            $table->string('period_value', 10);                     // '2026-Q1', '2026-05', '2026'

            // Điểm từng tiêu chí (JSON để linh hoạt với template)
            // Format: {"criteria_id": {"name":"...", "weight":40, "self_score":85, "manager_score":80}}
            $table->json('criteria_scores')->nullable();

            $table->decimal('self_total_score', 5, 2)->nullable();  // Tự đánh giá
            $table->decimal('manager_total_score', 5, 2)->nullable(); // Manager đánh giá
            $table->decimal('final_score', 5, 2)->nullable();       // Điểm cuối cùng
            $table->enum('grade', ['A', 'B', 'C', 'D'])->nullable()->index();

            $table->text('self_review')->nullable();                 // Nhân viên tự nhận xét
            $table->text('manager_comment')->nullable();             // Nhận xét của manager
            $table->text('development_plan')->nullable();            // Kế hoạch phát triển

            $table->enum('status', [
                'pending',         // Chưa đến kỳ / Chưa tạo
                'self_reviewing',  // NV đang tự đánh giá
                'manager_reviewing', // Manager đang đánh giá
                'completed',       // Hoàn tất
            ])->default('pending')->index();

            $table->timestamp('self_submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->unique(['employee_id', 'period_value'], 'uq_emp_period');
            $table->index(['reviewer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_reviews');
        Schema::dropIfExists('kpi_criteria');
        Schema::dropIfExists('kpi_templates');
    }
};
