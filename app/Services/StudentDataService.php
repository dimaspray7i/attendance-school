<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentDataService
{
    // -------------------------------------------------------------------------
    // SUBMISSION WORKFLOW
    // -------------------------------------------------------------------------

    /**
     * Buat data pengajuan (submission) baru dari form pengisian atau import.
     */
    public function createSubmission(array $data, string $source = 'form_admin', ?int $userId = null): StudentSubmission
    {
        return StudentSubmission::create([
            'source'                   => $source,
            'submitter_user_id'        => $userId,
            'status'                   => 'submitted',
            'nis'                      => $data['nis'] ?? null,
            'nisn'                     => $data['nisn'] ?? null,
            'full_name'                => $data['full_name'],
            'nickname'                 => $data['nickname'] ?? null,
            'gender'                   => $data['gender'] ?? 'L',
            'birth_place'              => $data['birth_place'] ?? null,
            'birth_date'               => $data['birth_date'] ?? null,
            'class_id'                 => $data['class_id'] ?? null,
            'academic_year_id'         => $data['academic_year_id'] ?? null,
            'address'                  => $data['address'] ?? null,
            'phone'                    => $data['phone'] ?? null,
            'student_email'            => $data['student_email'] ?? null,
            'initial_student_password' => $data['student_password'] ?? null,
            'parent_nik'               => $data['parent_nik'] ?? null,
            'parent_name'              => $data['parent_name'] ?? null,
            'parent_relationship'      => $data['parent_relationship'] ?? ($data['relationship'] ?? 'wali'),
            'parent_phone'             => $data['parent_phone'] ?? null,
            'parent_email'             => $data['parent_email'] ?? null,
            'parent_address'           => $data['parent_address'] ?? null,
            'parent_occupation'        => $data['parent_occupation'] ?? null,
            'initial_parent_password'  => $data['parent_password'] ?? null,
        ]);
    }

    /**
     * Setujui data pengajuan -> simpan sebagai data resmi siswa & akun.
     */
    public function approveSubmission(StudentSubmission $submission, ?int $reviewerId = null): array
    {
        return DB::transaction(function () use ($submission, $reviewerId) {
            // Persiapkan data untuk pembuatan data siswa & wali resmi
            $data = [
                'nis'                   => $submission->nis,
                'nisn'                  => $submission->nisn,
                'full_name'             => $submission->full_name,
                'nickname'              => $submission->nickname,
                'gender'                => $submission->gender,
                'birth_date'            => $submission->birth_date?->format('Y-m-d') ?? now()->subYears(16)->format('Y-m-d'),
                'birth_place'           => $submission->birth_place,
                'class_id'              => $submission->class_id,
                'academic_year_id'      => $submission->academic_year_id,
                'address'               => $submission->address,
                'phone'                 => $submission->phone,
                'status'                => 'active',
                'student_email'         => $submission->student_email,
                'student_password'      => $submission->initial_student_password,
                'parent_nik'            => $submission->parent_nik,
                'parent_name'           => $submission->parent_name,
                'parent_phone'          => $submission->parent_phone,
                'parent_address'        => $submission->parent_address,
                'relationship'          => $submission->parent_relationship,
                'parent_email'          => $submission->parent_email,
                'parent_password'       => $submission->initial_parent_password,
                'create_parent_account' => true,
            ];

            $result = $this->storeStudentWithParent($data);

            // Perbarui status submission
            $submission->update([
                'status'              => 'approved',
                'approved_student_id' => $result['student']->id,
                'reviewed_by'         => $reviewerId ?? auth()->id(),
                'reviewed_at'         => now(),
                'rejection_note'      => null,
            ]);

            return array_merge($result, ['submission' => $submission]);
        });
    }

    /**
     * Tolak data pengajuan dengan alasan / catatan penolakan.
     */
    public function rejectSubmission(StudentSubmission $submission, string $reason, ?int $reviewerId = null): bool
    {
        return $submission->update([
            'status'         => 'rejected',
            'rejection_note' => $reason,
            'reviewed_by'    => $reviewerId ?? auth()->id(),
            'reviewed_at'    => now(),
        ]);
    }

    // -------------------------------------------------------------------------
    // LOOKUP
    // -------------------------------------------------------------------------

    /**
     * Cari orang tua/wali berdasarkan NIK.
     * Return null jika tidak ditemukan.
     */
    public function lookupParentByNik(string $nik): ?ParentProfile
    {
        return ParentProfile::with(['user', 'students'])
            ->where('nik', $nik)
            ->first();
    }

    // -------------------------------------------------------------------------
    // STORE
    // -------------------------------------------------------------------------

    /**
     * Simpan data siswa + akun siswa + data wali + akun wali dalam satu transaksi DB.
     *
     * @param array $data {
     *   // Siswa
     *   nis, nisn, full_name, nickname, gender, birth_date, birth_place,
     *   class_id, academic_year_id, address, phone, status,
     *   // Akun siswa
     *   student_email (opsional), student_password (opsional — di-generate jika kosong),
     *   // Wali
     *   parent_nik, parent_name, parent_phone, parent_address, relationship,
     *   // Akun wali
     *   parent_email (opsional), parent_password (opsional — di-generate jika kosong),
     *   create_parent_account (bool),
     * }
     * @return array { student, parentProfile, studentPlainPassword, parentPlainPassword, isNewParent }
     */
    public function storeStudentWithParent(array $data): array
    {
        return DB::transaction(function () use ($data) {
            // ------------------------------------------------------------------
            // 1. AKUN SISWA
            // ------------------------------------------------------------------
            $studentPlainPassword = null;
            $nisn = $data['nisn'] ?? null;

            // Tentukan email siswa
            $studentEmail = !empty($data['student_email'])
                ? $data['student_email']
                : $this->generateStudentEmail($data['nis']);

            // Tentukan password siswa
            if (!empty($data['student_password'])) {
                $studentPlainPassword = $data['student_password'];
            } else {
                $studentPlainPassword = $this->generatePassword();
            }

            $studentUser = User::create([
                'name'     => $data['full_name'],
                'email'    => $studentEmail,
                'username' => $nisn ?: $data['nis'],   // NISN jika ada, fallback ke NIS
                'password' => Hash::make($studentPlainPassword),
                'role'     => 'siswa',
            ]);

            // ------------------------------------------------------------------
            // 2. DATA SISWA
            // ------------------------------------------------------------------
            $parentNik = !empty($data['parent_nik']) ? trim($data['parent_nik']) : null;

            $student = Student::create([
                'user_id'          => $studentUser->id,
                'nis'              => $data['nis'],
                'nisn'             => $nisn,
                'full_name'        => $data['full_name'],
                'nickname'         => $data['nickname'] ?? null,
                'gender'           => $data['gender'],
                'birth_date'       => $data['birth_date'],
                'birth_place'      => $data['birth_place'] ?? null,
                'class_id'         => $data['class_id'],
                'academic_year_id' => $data['academic_year_id']
                    ?? AcademicYear::where('is_active', true)->value('id')
                    ?? AcademicYear::latest('start_year')->value('id'),
                'address'          => $data['address'] ?? null,
                'phone'            => $data['phone'] ?? null,
                'status'           => $data['status'] ?? 'active',
                'parent_nik'       => $parentNik,
            ]);

            // ------------------------------------------------------------------
            // 3. DATA WALI (jika NIK wali diisi)
            // ------------------------------------------------------------------
            $parentProfile    = null;
            $parentPlainPassword = null;
            $isNewParent      = false;

            if ($parentNik) {
                // Cek apakah wali sudah ada di DB berdasarkan NIK
                $parentProfile = ParentProfile::where('nik', $parentNik)->first();

                if ($parentProfile) {
                    // Wali sudah ada — update data jika ada perubahan, tapi jangan timpa NIK
                    $isNewParent = false;
                } else {
                    // Wali baru — buat akun user wali
                    $isNewParent = true;

                    $createAccount = $data['create_parent_account'] ?? true;

                    $parentUser = null;
                    if ($createAccount) {
                        $parentEmail = !empty($data['parent_email'])
                            ? $data['parent_email']
                            : $this->generateParentEmail($parentNik);

                        if (!empty($data['parent_password'])) {
                            $parentPlainPassword = $data['parent_password'];
                        } else {
                            $parentPlainPassword = $this->generatePassword();
                        }

                        $parentUser = User::create([
                            'name'     => $data['parent_name'] ?? 'Wali Siswa',
                            'email'    => $parentEmail,
                            'username' => $parentNik,   // NIK sebagai username wali
                            'password' => Hash::make($parentPlainPassword),
                            'role'     => 'orang_tua',
                        ]);
                    }

                    $parentProfile = ParentProfile::create([
                        'user_id'      => $parentUser?->id,
                        'nik'          => $parentNik,
                        'full_name'    => $data['parent_name'] ?? null,
                        'phone'        => $data['parent_phone'] ?? null,
                        'address'      => $data['parent_address'] ?? null,
                        'relationship' => $data['relationship'] ?? 'wali',
                    ]);
                }

                // Hubungkan ke pivot parent_student (jika belum terhubung)
                if ($parentProfile && !$parentProfile->students()->where('students.id', $student->id)->exists()) {
                    $parentProfile->students()->attach($student->id);
                }
            }

            return [
                'student'              => $student,
                'parentProfile'        => $parentProfile,
                'studentPlainPassword' => $studentPlainPassword,
                'parentPlainPassword'  => $parentPlainPassword,
                'isNewParent'          => $isNewParent,
                'studentEmail'         => $studentEmail,
            ];
        });
    }

    // -------------------------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------------------------

    /**
     * Generate password acak 10 karakter (huruf + angka).
     */
    public function generatePassword(): string
    {
        return Str::random(8) . rand(10, 99);
    }

    /**
     * Auto-generate email siswa dari NIS jika tidak diisi.
     */
    public function generateStudentEmail(string $nis): string
    {
        $domain = config('app.school_domain', 'siswa.sch.id');
        $base   = 'siswa.' . preg_replace('/[^a-z0-9]/', '', strtolower($nis));
        $email  = $base . '@' . $domain;

        // Pastikan unik
        $i = 1;
        while (User::where('email', $email)->exists()) {
            $email = $base . $i . '@' . $domain;
            $i++;
        }

        return $email;
    }

    /**
     * Auto-generate email wali dari NIK jika tidak diisi.
     */
    public function generateParentEmail(string $nik): string
    {
        $domain = config('app.school_domain', 'siswa.sch.id');
        $base   = 'wali.' . preg_replace('/[^a-z0-9]/', '', strtolower($nik));
        $email  = $base . '@' . $domain;

        // Pastikan unik
        $i = 1;
        while (User::where('email', $email)->exists()) {
            $email = $base . $i . '@' . $domain;
            $i++;
        }

        return $email;
    }
}
