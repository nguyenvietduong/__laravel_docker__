<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Module tuyển dụng: Job Postings → Candidates → (hire) → Employees.
     * Candidates đi qua pipeline: applied → screening → interview → offer → hired/rejected.
     */
    public function up(): void
    {
        // ── Tin tuyển dụng ───────────────────────────────────────────────
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            $table->string('title');                                 // Tuyển Lập Trình Viên PHP
            $table->string('code', 30)->unique();                    // JOB-2026-001
            $table->longText('description')->nullable();
            $table->text('requirements')->nullable();
            $table->text('benefits')->nullable();

            $table->enum('employment_type', [
                'full_time', 'part_time', 'contract', 'intern',
            ])->default('full_time');

            $table->unsignedSmallInteger('vacancies')->default(1);   // Số lượng cần tuyển
            $table->decimal('salary_min', 15, 2)->nullable();
            $table->decimal('salary_max', 15, 2)->nullable();
            $table->boolean('salary_negotiable')->default(true);

            $table->date('open_date')->nullable();
            $table->date('deadline')->nullable();

            $table->enum('status', ['draft', 'open', 'paused', 'closed'])->default('draft')->index();

            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'deadline']);
        });

        // ── Ứng viên ────────────────────────────────────────────────────
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_posting_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('current_position')->nullable();          // Vị trí hiện tại
            $table->string('current_company')->nullable();           // Công ty hiện tại
            $table->unsignedSmallInteger('years_of_experience')->nullable();

            $table->string('cv_path')->nullable();                   // Path file CV
            $table->string('cv_filename')->nullable();

            $table->decimal('expected_salary', 15, 2)->nullable();

            $table->enum('stage', [
                'applied',          // Đã nộp hồ sơ
                'screening',        // Đang sàng lọc CV
                'interview',        // Đang phỏng vấn
                'offer',            // Đang thương lượng offer
                'hired',            // Đã nhận vào
                'rejected',         // Từ chối
            ])->default('applied')->index();

            $table->string('rejection_reason')->nullable();
            $table->decimal('offer_salary', 15, 2)->nullable();
            $table->date('expected_join_date')->nullable();

            // Nếu hired, liên kết employee được tạo
            $table->foreignId('converted_employee_id')
                  ->nullable()
                  ->constrained('employees')
                  ->nullOnDelete();

            $table->text('note')->nullable();

            $table->foreignId('assigned_to')                        // HR phụ trách
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            $table->index(['job_posting_id', 'stage']);
        });

        // ── Lịch phỏng vấn ───────────────────────────────────────────────
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('candidate_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->unsignedTinyInteger('round')->default(1);        // Vòng 1, 2, 3...
            $table->string('title');                                 // Phỏng vấn vòng 1, Test kỹ thuật

            $table->enum('type', [
                'phone', 'video', 'in_person', 'test',
            ])->default('in_person');

            $table->dateTime('scheduled_at');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->string('location')->nullable();                  // Phòng họp / link Meet
            $table->string('meeting_url')->nullable();

            $table->enum('result', [
                'pending', 'passed', 'failed', 'no_show', 'rescheduled',
            ])->default('pending')->index();

            $table->text('feedback')->nullable();
            $table->decimal('score', 5, 2)->nullable();              // Điểm nếu có

            $table->foreignId('interviewer_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            $table->index(['candidate_id', 'round']);
        });

        // ── Onboarding checklist ─────────────────────────────────────────
        Schema::create('onboarding_tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('title');                                 // Cấp email công ty
            $table->text('description')->nullable();

            $table->enum('category', [
                'it',           // IT: cấp máy tính, tài khoản
                'hr',           // HR: ký HĐ, đăng ký BHXH
                'manager',      // Manager: giới thiệu team
                'finance',      // Tài chính: tài khoản lương
                'general',      // Chung: nội quy, đào tạo
            ])->default('general');

            $table->foreignId('assigned_to')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->date('due_date')->nullable();
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();

            $table->foreignId('completed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['employee_id', 'is_completed']);
            $table->index('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('onboarding_tasks');
        Schema::dropIfExists('interviews');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('job_postings');
    }
};
