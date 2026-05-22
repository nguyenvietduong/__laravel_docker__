<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bảng tài liệu đính kèm nhân viên.
     * Tách riêng khỏi employees để dễ mở rộng loại tài liệu.
     * VD: hợp đồng, bằng cấp, ảnh CCCD, chứng chỉ...
     */
    public function up(): void
    {
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('type', 50);                              // contract, degree, id_card, certificate...
            $table->string('title');                                 // Tên hiển thị
            $table->string('file_path');                             // Path trong storage
            $table->string('file_name');                             // Tên file gốc
            $table->string('mime_type', 100)->nullable();
            $table->unsignedInteger('file_size')->nullable();        // Bytes
            $table->date('issued_date')->nullable();
            $table->date('expired_date')->nullable();                // Ngày hết hạn (nếu có)
            $table->text('note')->nullable();

            $table->foreignId('uploaded_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            $table->index(['employee_id', 'type']);
            $table->index('expired_date');                           // Để cảnh báo sắp hết hạn
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_documents');
    }
};
