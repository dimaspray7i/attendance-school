<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('session_id')->nullable()->after('student_id')->constrained('attendance_sessions')->nullOnDelete();
            $table->enum('source', ['FACE_RECOGNITION', 'MANUAL'])->default('FACE_RECOGNITION')->after('status');
        });

        // Perbarui enum status untuk mendukung dispensasi jika di MySQL
        DB::statement("ALTER TABLE attendances MODIFY COLUMN status ENUM('hadir', 'terlambat', 'izin', 'sakit', 'dispensasi', 'alpa') DEFAULT 'hadir'");
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['session_id']);
            $table->dropColumn(['session_id', 'source']);
        });

        DB::statement("ALTER TABLE attendances MODIFY COLUMN status ENUM('hadir', 'terlambat', 'izin', 'sakit', 'alpa') DEFAULT 'hadir'");
    }
};
