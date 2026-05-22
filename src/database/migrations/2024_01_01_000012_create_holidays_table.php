<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng ngày nghỉ lễ, tết theo quy định nhà nước và công ty.
     * Dùng để tính ngày công, bỏ qua khi tính OT cuối tuần vs lễ.
     */
    public function up(): void
    {
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();

            $table->string('name');                                  // Tết Nguyên Đán, 30/4...
            $table->date('date')->unique();
            $table->boolean('is_recurring')->default(false);         // Lặp lại hàng năm (theo âm/dương lịch)
            $table->enum('type', ['national', 'company'])->default('national');
            $table->text('note')->nullable();

            $table->timestamps();

            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
};
