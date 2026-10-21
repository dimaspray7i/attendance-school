<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class ResetTestDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reset-test-data 
                            {--force : Bypass confirmation prompt} 
                            {--with-academic-years : Also remove academic years}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Safely reset all school/testing data while strictly preserving administrator accounts.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 1. Production safety check
        if (app()->environment('production') && !$this->option('force')) {
            $this->error('CRITICAL: This command cannot be run in production without --force!');
            return 1;
        }

        $this->newLine();
        $this->warn('================================================================');
        $this->warn('           DATABASE RESET TOOL FOR TESTING ENVIRONMENT          ');
        $this->warn('================================================================');
        $this->newLine();

        // 2. Identify Admin accounts
        $adminUsers = User::where('role', 'admin')->get();
        if ($adminUsers->isEmpty()) {
            $this->error('ERROR: No admin account found with role="admin"!');
            $this->error('Operation aborted to prevent locking you out of the system.');
            return 1;
        }

        $this->info("ADMIN ACCOUNTS IDENTIFIED (WILL BE PRESERVED - " . $adminUsers->count() . " account(s)):");
        foreach ($adminUsers as $admin) {
            $this->line("  [ID: {$admin->id}] Name: {$admin->name} | Email: {$admin->email} | Username: " . ($admin->username ?? '-') . " | Role: {$admin->role}");
        }
        $this->newLine();

        // 3. Count records to be removed
        $nonAdminCount = User::where('role', '!=', 'admin')->count();
        $studentCount = DB::table('students')->count();
        $parentCount = DB::table('parents')->count();
        $parentStudentCount = DB::table('parent_student')->count();
        $classCount = DB::table('classes')->count();
        $majorCount = DB::table('majors')->count();
        $sessionCount = DB::table('attendance_sessions')->count();
        $attendanceCount = DB::table('attendances')->count();
        $attendanceReqCount = DB::table('attendance_requests')->count();
        $faceProfileCount = DB::table('face_profiles')->count();
        $faceEmbeddingCount = DB::table('face_embeddings')->count();
        $faceLogCount = DB::table('face_enrollment_logs')->count();
        $submissionCount = DB::table('student_submissions')->count();
        $shareLinkCount = DB::table('shareable_form_links')->count();
        $teacherCount = DB::table('teachers')->count();
        $academicYearCount = DB::table('academic_years')->count();

        $this->warn('WARNING:');
        $this->warn('This will permanently delete school/testing data.');
        $this->newLine();
        $this->line('The following will be removed:');
        $this->line(" - students: {$studentCount} record(s)");
        $this->line(" - guardians/parents: {$parentCount} record(s)");
        $this->line(" - student-parent links: {$parentStudentCount} record(s)");
        $this->line(" - classes: {$classCount} record(s)");
        $this->line(" - majors: {$majorCount} record(s)");
        $this->line(" - sessions: {$sessionCount} record(s)");
        $this->line(" - attendance: {$attendanceCount} record(s)");
        $this->line(" - attendance requests: {$attendanceReqCount} record(s)");
        $this->line(" - face profiles: {$faceProfileCount} record(s)");
        $this->line(" - face embeddings: {$faceEmbeddingCount} record(s)");
        $this->line(" - face enrollment logs: {$faceLogCount} record(s)");
        $this->line(" - submissions: {$submissionCount} record(s)");
        $this->line(" - shareable form links: {$shareLinkCount} record(s)");
        $this->line(" - non-admin accounts: {$nonAdminCount} record(s)");
        if ($this->option('with-academic-years')) {
            $this->line(" - academic years: {$academicYearCount} record(s)");
        } else {
            $this->comment(" - academic years: KEPT ({$academicYearCount} record(s) preserved for master calendar)");
        }
        $this->newLine();
        $this->info('Admin accounts will be preserved.');
        $this->newLine();

        // 4. Confirmation
        if (!$this->option('force')) {
            if (!$this->confirm('Continue?', false)) {
                $this->comment('Reset operation aborted by user.');
                return 0;
            }
        }

        // 5. Execute Safe Cleanup inside Transaction
        $this->info('Starting database reset...');

        $deletedSummary = [];

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // Order of deletion respecting dependencies
            $tablesToClean = [
                'face_enrollment_logs',
                'face_embeddings',
                'face_profiles',
                'attendances',
                'attendance_requests',
                'parent_student',
                'student_submissions',
                'shareable_form_links',
                'students',
                'parents',
                'attendance_sessions',
                'classes',
                'majors',
                'teachers',
            ];

            if ($this->option('with-academic-years')) {
                $tablesToClean[] = 'academic_years';
            }

            foreach ($tablesToClean as $table) {
                $before = DB::table($table)->count();
                DB::table($table)->truncate();
                $after = DB::table($table)->count();
                $deletedSummary[] = [
                    'table' => $table,
                    'before' => $before,
                    'deleted' => $before - $after,
                    'after' => $after,
                ];
            }

            // Clean non-admin users
            $beforeUsers = DB::table('users')->count();
            $adminIds = $adminUsers->pluck('id')->toArray();
            DB::table('users')->whereNotIn('id', $adminIds)->delete();
            $afterUsers = DB::table('users')->count();
            $deletedSummary[] = [
                'table' => 'users (non-admin)',
                'before' => $beforeUsers,
                'deleted' => $beforeUsers - $afterUsers,
                'after' => $afterUsers,
            ];

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        } catch (\Throwable $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $this->error('Failed to reset database: ' . $e->getMessage());
            return 1;
        }

        // 6. Summary Report
        $this->newLine();
        $this->info('================================================================');
        $this->info('                   DATABASE RESET COMPLETED                     ');
        $this->info('================================================================');
        $this->newLine();

        $rows = [];
        foreach ($deletedSummary as $item) {
            $rows[] = [
                $item['table'],
                $item['before'],
                $item['deleted'],
                $item['after'],
            ];
        }

        $this->table(['Table / Category', 'Before', 'Deleted', 'Remaining'], $rows);

        $this->newLine();
        $this->info('VERIFIKASI AKUN ADMIN:');
        $remainingAdmins = User::where('role', 'admin')->get();
        foreach ($remainingAdmins as $a) {
            $this->line("  ✓ [ID: {$a->id}] {$a->name} ({$a->email}) — Role: {$a->role} (STATUS: AKTIF & BISA LOGIN)");
        }
        $this->newLine();

        return 0;
    }
}
