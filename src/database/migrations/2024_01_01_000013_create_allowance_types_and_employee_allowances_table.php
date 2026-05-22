<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phụ cấp linh hoạt theo từng loại và từng nhân viên.
     * Tách khỏi employees.allowances (là tổng cố định) để quản lý chi tiết từng khoản.
     * VD: Phụ cấp ăn trưa, đi lại, điện thoại, nhà ở, chức vụ...
     */
    public function up(): void
    {
        // Danh mục loại phụ cấp
        Schema::create('allowance_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                  // Phụ cấp ăn trưa
            $table->string('code', 30)->unique();                    // LUNCH, TRAVEL, PHONE...
            $table->boolean('is_taxable')->default(false);           // Có tính thuế không
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Phụ cấp gán cho từng nhân viên
        Schema::create('employee_allowances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('allowance_type_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->decimal('amount', 15, 2);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();                // Null = còn hiệu lực
            $table->boolean('is_active')->default(true);
            $table->text('note')->nullable();

            $table->timestamps();

            $table->index(['employee_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_allowances');
        Schema::dropIfExists('allowance_types');
    }
};
