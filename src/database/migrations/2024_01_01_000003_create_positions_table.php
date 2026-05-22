<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng chức danh (vị trí công việc) — thuộc về một phòng ban.
     * level: 1=Nhân viên, 2=Senior, 3=Lead, 4=Manager, 5=Director.
     */
    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('department_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('name');                                   // VD: Lập trình viên, Kế toán
            $table->string('code', 50)->nullable()->unique();         // VD: DEV-SR, ACC-JR
            $table->unsignedTinyInteger('level')->default(1);         // Cấp bậc
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['department_id', 'is_active']);
            $table->index('level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
