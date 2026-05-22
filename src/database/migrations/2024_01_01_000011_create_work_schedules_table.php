<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lịch làm việc — định nghĩa giờ vào/ra chuẩn, ngày làm việc trong tuần.
     * Hỗ trợ nhiều ca (ca sáng, ca chiều, ca hành chính...).
     * Mỗi nhân viên có thể được gán 1 lịch làm việc riêng.
     */
    public function up(): void
    {
        Schema::create('work_schedules', function (Blueprint $table) {
            $table->id();

            $table->string('name');                                  // Ca hành chính, Ca sáng...
            $table->string('code', 30)->unique();

            $table->time('check_in_time');                          // Giờ vào chuẩn: 08:30
            $table->time('check_out_time');                         // Giờ ra chuẩn: 17:30
            $table->unsignedTinyInteger('late_threshold_minutes')->default(15); // Sau N phút là muộn

            // Ngày làm việc trong tuần (JSON array: [1,2,3,4,5] = T2-T6)
            $table->json('work_days')->default('[1,2,3,4,5]');

            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();

            $table->timestamps();
        });

        // Gán lịch làm việc cho nhân viên
        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('work_schedule_id')
                  ->nullable()
                  ->after('status')
                  ->constrained('work_schedules')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['work_schedule_id']);
            $table->dropColumn('work_schedule_id');
        });
        Schema::dropIfExists('work_schedules');
    }
};
