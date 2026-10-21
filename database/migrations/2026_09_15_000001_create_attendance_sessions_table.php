<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Contoh: "Presensi Pagi", "Presensi Masuk"
            $table->date('date');
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete(); // null = semua kelas
            $table->enum('type', ['masuk', 'pulang', 'kegiatan'])->default('masuk');
            $table->time('start_time'); // Jam mulai, cth: 06:30
            $table->time('end_time');   // Jam ditutup, cth: 08:00
            $table->time('late_tolerance_time'); // Batas tepat waktu, cth: 07:15
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['date', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_sessions');
    }
};
