<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng phòng ban — hỗ trợ cây phòng ban nhiều cấp (parent_id tự tham chiếu).
     * manager_id liên kết sau khi bảng employees đã tồn tại (thêm ở migration riêng).
     */
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            $table->string('name');                                  // Tên phòng ban
            $table->string('code', 50)->unique();                    // VD: IT, HR, SALES
            $table->string('description')->nullable();

            // Cây phòng ban (self-join)
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('departments')
                  ->nullOnDelete();

            // manager_id sẽ được thêm sau khi tạo bảng employees
            // (xem migration add_manager_to_departments)

            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);  // Thứ tự hiển thị

            $table->timestamps();

            $table->index(['parent_id', 'is_active']);
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
