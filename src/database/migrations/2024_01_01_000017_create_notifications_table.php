<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Laravel built-in notifications table — dùng với database driver.
     * Tự động được tạo bởi: php artisan notifications:table
     * Để lại ở đây để quản lý migration tập trung.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');                                  // App\Notifications\LeaveApproved
            $table->morphs('notifiable');                            // notifiable_type, notifiable_id
            $table->text('data');                                    // JSON payload
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['notifiable_type', 'notifiable_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
