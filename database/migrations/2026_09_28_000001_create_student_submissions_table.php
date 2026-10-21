<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Pengajuan Data Siswa & Wali (Staging / Verification)
        Schema::create('student_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('submission_code', 50)->unique();
            $table->uuid('uuid')->unique();
            $table->string('source', 30)->default('form_admin'); // form_admin, form_public, form_student, form_parent, excel_import
            $table->foreignId('submitter_user_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Status workflow: draft, submitted (menunggu), reviewing, approved (disetujui), rejected (ditolak)
            $table->enum('status', ['draft', 'submitted', 'reviewing', 'approved', 'rejected'])->default('submitted');
            $table->text('rejection_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('approved_student_id')->nullable()->constrained('students')->nullOnDelete();

            // Data Pribadi Siswa
            $table->string('nis', 50)->nullable();
            $table->string('nisn', 50)->nullable();
            $table->string('full_name');
            $table->string('nickname', 100)->nullable();
            $table->enum('gender', ['L', 'P'])->default('L');
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->text('address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('student_email')->nullable();
            $table->string('initial_student_password')->nullable();

            // Data Orang Tua / Wali Murid
            $table->string('parent_nik', 50)->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_relationship', 50)->nullable()->default('wali');
            $table->string('parent_phone', 50)->nullable();
            $table->string('parent_email')->nullable();
            $table->text('parent_address')->nullable();
            $table->string('parent_occupation', 100)->nullable();
            $table->string('initial_parent_password')->nullable();

            $table->timestamps();
        });

        // 2. Tabel Pengaturan Link Form Publik / Bagikan Form
        Schema::create('shareable_form_links', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->string('title')->default('Form Pendaftaran & Pemutakhiran Data Siswa');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shareable_form_links');
        Schema::dropIfExists('student_submissions');
    }
};
