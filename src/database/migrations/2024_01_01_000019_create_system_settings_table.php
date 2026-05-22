<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng cài đặt hệ thống — key/value store cho cấu hình toàn cục.
     * VD: tên công ty, logo, múi giờ, ngày công chuẩn/tháng, mức lương tối thiểu vùng...
     * Dùng thay vì hardcode config trong code.
     */
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            $table->string('group', 50)->default('general');         // general, payroll, attendance...
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string');           // string, integer, boolean, json
            $table->string('label')->nullable();                     // Nhãn hiển thị trên UI
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false);            // Có hiển thị ra frontend không

            $table->timestamps();

            $table->index('group');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
