<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendancePhotoController extends Controller
{
    /**
     * Tampilkan foto bukti absensi secara aman dengan otorisasi.
     */
    public function show(Request $request, Attendance $attendance)
    {
        $user = $request->user();

        // 1. Otorisasi
        $isAuthorized = false;

        if ($user->isAdmin()) {
            $isAuthorized = true;
        } elseif ($user->isSiswa() && $user->student && $user->student->id === $attendance->student_id) {
            $isAuthorized = true;
        } elseif ($user->isOrangTua() && $user->parent) {
            // Cek apakah siswa ini anak dari orang tua yang login
            $isChild = $user->parent->students()->where('students.id', $attendance->student_id)->exists();
            if ($isChild) {
                $isAuthorized = true;
            }
        }

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat foto absensi ini.');
        }

        if (!$attendance->photo_path || !Storage::disk('local')->exists($attendance->photo_path)) {
            abort(404, 'Foto absensi tidak ditemukan.');
        }

        return Storage::disk('local')->response($attendance->photo_path);
    }
}
