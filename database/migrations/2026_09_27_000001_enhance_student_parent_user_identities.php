<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add username to users table if not exists
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username', 100)->nullable()->unique()->after('name');
            });
        }

        // 2. Add nik to parents table if not exists, and allow wider relationship values
        if (!Schema::hasColumn('parents', 'nik')) {
            Schema::table('parents', function (Blueprint $table) {
                $table->string('nik', 50)->nullable()->unique()->after('user_id');
            });
        }

        // Expand relationship column in parents to VARCHAR(50)
        try {
            DB::statement("ALTER TABLE `parents` MODIFY COLUMN `relationship` VARCHAR(50) NOT NULL DEFAULT 'wali'");
        } catch (\Throwable $e) {
            // Log or ignore if already string
        }

        // 3. Add birth_place and parent_nik to students table if not exists
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'birth_place')) {
                $table->string('birth_place', 100)->nullable()->after('gender');
            }
            if (!Schema::hasColumn('students', 'parent_nik')) {
                $table->string('parent_nik', 50)->nullable()->index()->after('address');
            }
        });

        // 4. Backfill existing data
        // Backfill admin username
        DB::table('users')->where('role', 'admin')->whereNull('username')->update([
            'username' => 'admin'
        ]);

        // Backfill existing student usernames using nisn or nis
        $existingStudents = DB::table('students')->select('id', 'user_id', 'nis', 'nisn')->get();
        foreach ($existingStudents as $st) {
            $uname = !empty($st->nisn) ? $st->nisn : $st->nis;
            DB::table('users')->where('id', $st->user_id)->whereNull('username')->update([
                'username' => $uname
            ]);
        }

        // Backfill existing parents NIK and username
        $existingParents = DB::table('parents')->select('id', 'user_id', 'phone')->get();
        foreach ($existingParents as $idx => $p) {
            $defaultNik = '320101' . str_pad((string)($idx + 1), 10, '0', STR_PAD_LEFT);
            DB::table('parents')->where('id', $p->id)->whereNull('nik')->update([
                'nik' => $defaultNik
            ]);
            DB::table('users')->where('id', $p->user_id)->whereNull('username')->update([
                'username' => $defaultNik
            ]);

            // Link students of this parent to parent_nik
            $childStudentIds = DB::table('parent_student')->where('parent_id', $p->id)->pluck('student_id');
            if ($childStudentIds->isNotEmpty()) {
                DB::table('students')->whereIn('id', $childStudentIds)->whereNull('parent_nik')->update([
                    'parent_nik' => $defaultNik
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'parent_nik')) {
                $table->dropIndex(['parent_nik']);
                $table->dropColumn('parent_nik');
            }
            if (Schema::hasColumn('students', 'birth_place')) {
                $table->dropColumn('birth_place');
            }
        });

        Schema::table('parents', function (Blueprint $table) {
            if (Schema::hasColumn('parents', 'nik')) {
                $table->dropColumn('nik');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
        });
    }
};
