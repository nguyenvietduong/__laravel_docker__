<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lịch sử thay đổi lương — bất biến (immutable), chỉ INSERT không UPDATE/DELETE.
     * Đảm bảo audit trail đầy đủ cho mọi lần tăng/giảm lương.
     */
    public function up(): void
    {
        Schema::create('employee_salary_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->decimal('old_salary', 15, 2);
            $table->decimal('new_salary', 15, 2);
            $table->decimal('old_allowances', 15, 2)->default(0);
            $table->decimal('new_allowances', 15, 2)->default(0);

            $table->enum('reason', [
                'initial',          // Lương ban đầu khi onboard
                'annual_review',    // Xét lương hàng năm
                'promotion',        // Thăng chức
                'performance',      // Thưởng hiệu suất
                'market_adjust',    // Điều chỉnh theo thị trường
                'other',
            ])->default('other');

            $table->text('note')->nullable();
            $table->date('effective_date');                          // Ngày áp dụng

            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('created_at')->useCurrent();           // Chỉ cần created_at

            $table->index(['employee_id', 'effective_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_salary_histories');
    }
};
