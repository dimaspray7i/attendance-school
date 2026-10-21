<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    /**
     * Tampilkan antarmuka absensi kamera langsung.
     */
    public function create(Request $request)
    {
        $student = $request->user()->student;

        if (!$student) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Akun Anda tidak tertaut dengan data siswa aktif.');
        }

        $today = now()->format('Y-m-d');
        $attendanceToday = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        $currentTime = now()->format('H:i');
        $isOnTime = now()->format('H:i:s') <= '07:15:00';

        return view('student.attendance.create', compact(
            'student',
            'attendanceToday',
            'currentTime',
            'isOnTime'
        ));
    }

    /**
     * Rekam absensi kamera ke database.
     */
    public function store(Request $request)
    {
        $student = $request->user()->student;

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda tidak tertaut dengan data siswa.',
            ], 403);
        }

        $today = now()->format('Y-m-d');
        $currentTime = now()->format('H:i:s');

        // 1. Pengecekan duplikasi absensi hari ini (Server-side validation)
        $existing = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi hari ini (' . $existing->status_label . ' pada jam ' . substr($existing->time, 0, 5) . ' WIB). Duplikasi tidak diizinkan.',
            ], 422);
        }

        // 2. Validasi input foto (bisa berupa base64 image data-url atau file upload)
        $request->validate([
            'image' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ], [
            'image.required' => 'Foto bukti absensi dari kamera wajib diambil.',
        ]);

        $imageData = $request->input('image');

        // Validasi format data URL image/jpeg atau image/png
        if (!preg_match('/^data:image\/(jpeg|png|webp);base64,/', $imageData, $matches)) {
            return response()->json([
                'success' => false,
                'message' => 'Format foto kamera tidak valid. Gunakan format JPEG, PNG, atau WebP.',
            ], 422);
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $decodedImage = base64_decode(substr($imageData, strpos($imageData, ',') + 1));

        if ($decodedImage === false || strlen($decodedImage) < 1000) {
            return response()->json([
                'success' => false,
                'message' => 'Gambar kamera rusak atau kosong. Silakan ambil foto ulang.',
            ], 422);
        }

        // Batasi ukuran maksimal foto (5MB)
        if (strlen($decodedImage) > 5 * 1024 * 1024) {
            return response()->json([
                'success' => false,
                'message' => 'Ukuran foto melebihi batas 5MB.',
            ], 422);
        }

        // 3. Tentukan status absensi berdasarkan waktu server
        // Toleransi masuk normal s/d 07:15 WIB
        if ($currentTime <= '07:15:00') {
            $status = 'hadir';
            $autoNotes = 'Tepat waktu';
        } else {
            $status = 'terlambat';
            $autoNotes = 'Terlambat (masuk pukul ' . substr($currentTime, 0, 5) . ' WIB)';
        }

        if ($request->filled('notes')) {
            $autoNotes .= ' - ' . $request->input('notes');
        }

        // 4. Simpan foto ke private storage disk
        $filename = 'attendances/' . $today . '/' . $student->id . '_' . time() . '_' . Str::random(8) . '.' . $extension;
        Storage::disk('local')->put($filename, $decodedImage);

        // 5. Simpan record absensi
        try {
            $attendance = Attendance::create([
                'student_id' => $student->id,
                'date' => $today,
                'time' => $currentTime,
                'status' => $status,
                'photo_path' => $filename,
                'notes' => $autoNotes,
                'ip_address' => $request->ip(),
                'device_info' => substr($request->userAgent() ?? '', 0, 250),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil dicatat!',
                'data' => [
                    'id' => $attendance->id,
                    'date' => $today,
                    'time' => substr($currentTime, 0, 5),
                    'status' => $attendance->status,
                    'status_label' => $attendance->status_label,
                    'student_name' => $student->full_name,
                ],
            ]);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // Tangani race condition jika ada request bersamaan
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi hari ini.',
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan absensi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Riwayat absensi siswa yang sedang login.
     */
    public function history(Request $request)
    {
        $student = $request->user()->student;

        if (!$student) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Akun Anda tidak tertaut dengan data siswa.');
        }

        $query = Attendance::where('student_id', $student->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('month')) {
            $month = $request->month; // format: YYYY-MM
            $query->where('date', 'like', "{$month}%");
        }

        $attendances = $query->latest('date')->latest('time')->paginate(15)->withQueryString();

        $stats = [
            'total' => Attendance::where('student_id', $student->id)->count(),
            'hadir' => Attendance::where('student_id', $student->id)->where('status', 'hadir')->count(),
            'terlambat' => Attendance::where('student_id', $student->id)->where('status', 'terlambat')->count(),
            'izin' => Attendance::where('student_id', $student->id)->where('status', 'izin')->count(),
            'sakit' => Attendance::where('student_id', $student->id)->where('status', 'sakit')->count(),
            'alpa' => Attendance::where('student_id', $student->id)->where('status', 'alpa')->count(),
        ];

        return view('student.attendance.history', compact('student', 'attendances', 'stats'));
    }
}
