<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\FaceMatchingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function __construct(
        private FaceMatchingService $faceMatchingService
    ) {}

    public function index(Request $request)
    {
        $selectedDate = $request->input('date', now()->format('Y-m-d'));

        $query = Attendance::with(['student.schoolClass.major', 'student.user', 'attendanceSession'])
            ->where('date', $selectedDate);

        if ($request->filled('class_id')) {
            $classId = $request->class_id;
            $query->whereHas('student', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('session_id')) {
            $query->where('session_id', $request->session_id);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $attendances = $query->latest('time')->paginate(15)->withQueryString();

        $classes = SchoolClass::with('major')->orderBy('name')->get();
        $sessions = AttendanceSession::where('date', $selectedDate)->get();

        // Statistik tanggal terpilih
        $statsQuery = Attendance::where('date', $selectedDate);
        if ($request->filled('class_id')) {
            $classId = $request->class_id;
            $statsQuery->whereHas('student', fn ($q) => $q->where('class_id', $classId));
        }

        $totalStudents = $request->filled('class_id')
            ? Student::active()->where('class_id', $request->class_id)->count()
            : Student::active()->count();

        $recorded = (clone $statsQuery)->count();

        $stats = [
            'total_students' => $totalStudents,
            'recorded'       => $recorded,
            'hadir'          => (clone $statsQuery)->where('status', 'hadir')->count(),
            'terlambat'      => (clone $statsQuery)->where('status', 'terlambat')->count(),
            'izin'           => (clone $statsQuery)->where('status', 'izin')->count(),
            'sakit'          => (clone $statsQuery)->where('status', 'sakit')->count(),
            'dispensasi'     => (clone $statsQuery)->where('status', 'dispensasi')->count(),
            'alpa'           => (clone $statsQuery)->where('status', 'alpa')->count(),
            'belum_absen'    => max(0, $totalStudents - $recorded),
        ];

        return view('admin.attendances.index', compact(
            'attendances',
            'classes',
            'sessions',
            'selectedDate',
            'stats'
        ));
    }

    /**
     * Tampilan Kamera Presensi Cerdas Otomatis Admin.
     */
    public function camera(Request $request)
    {
        $today = now('Asia/Jakarta')->format('Y-m-d');
        $currentTime = now('Asia/Jakarta')->format('H:i:s');

        // Cari sesi aktif hari ini: prioritaskan sesi yang sedang berjalan di dalam jam operasional
        $activeSession = AttendanceSession::where('date', $today)
            ->where('is_active', true)
            ->whereTime('start_time', '<=', $currentTime)
            ->whereTime('end_time', '>=', $currentTime)
            ->with('schoolClass')
            ->first();

        // Jika tidak ada yang sedang dalam rentang jam, ambil sesi aktif terbaru hari ini
        if (!$activeSession) {
            $activeSession = AttendanceSession::where('date', $today)
                ->where('is_active', true)
                ->with('schoolClass')
                ->latest('id')
                ->first();
        }

        // Daftar presensi terbaru pada sesi aktif
        $recentScans = collect();
        if ($activeSession) {
            $recentScans = Attendance::with(['student.schoolClass'])
                ->where('session_id', $activeSession->id)
                ->latest('time')
                ->take(10)
                ->get();
        }

        $isSessionOpen = $activeSession ? $activeSession->isOpenAt($currentTime) : false;
        $serverTimestamp = round(microtime(true) * 1000);

        return view('admin.attendances.camera', compact(
            'activeSession',
            'isSessionOpen',
            'recentScans',
            'today',
            'currentTime',
            'serverTimestamp'
        ));
    }

    /**
     * Endpoint API Pengenalan Wajah & Presensi Otomatis dari Kamera.
     */
    public function recognize(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
            'session_id' => 'nullable|exists:attendance_sessions,id',
        ]);

        $today = now('Asia/Jakarta')->format('Y-m-d');
        $currentTime = now('Asia/Jakarta')->format('H:i:s');

        // 1. Validasi Sesi Presensi
        $session = null;
        if ($request->filled('session_id')) {
            $session = AttendanceSession::find($request->session_id);
        } else {
            $session = AttendanceSession::where('date', $today)
                ->where('is_active', true)
                ->whereTime('start_time', '<=', $currentTime)
                ->whereTime('end_time', '>=', $currentTime)
                ->first();

            if (!$session) {
                $session = AttendanceSession::where('date', $today)
                    ->where('is_active', true)
                    ->latest('id')
                    ->first();
            }
        }

        if (!$session || !$session->is_active) {
            return response()->json([
                'success' => false,
                'code' => 'SESSION_CLOSED',
                'message' => 'Sesi presensi saat ini tidak aktif atau telah ditutup.',
            ], 422);
        }

        if (!$session->isOpenAt($currentTime)) {
            $msg = $currentTime < $session->start_time
                ? 'Sesi presensi belum dibuka (dimulai pukul ' . substr($session->start_time, 0, 5) . ' WIB).'
                : 'Sesi presensi telah berakhir (ditutup pukul ' . substr($session->end_time, 0, 5) . ' WIB).';

            return response()->json([
                'success' => false,
                'code' => 'SESSION_CLOSED',
                'message' => $msg,
            ], 422);
        }

        // 2. Decode Frame Base64
        $imageData = $request->input('image');
        if (!preg_match('/^data:image\/(jpeg|png|webp);base64,/', $imageData, $matches)) {
            return response()->json([
                'success' => false,
                'code' => 'INVALID_IMAGE',
                'message' => 'Format gambar tidak valid.',
            ], 422);
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $binary = base64_decode(substr($imageData, strpos($imageData, ',') + 1));

        if ($binary === false || strlen($binary) < 500) {
            return response()->json([
                'success' => false,
                'code' => 'CORRUPTED_IMAGE',
                'message' => 'Gambar kamera rusak atau kosong.',
            ], 422);
        }

        // Simpan sementara ke temporary path untuk pemrosesan
        $tempPath = tempnam(sys_get_temp_dir(), 'face_scan_') . '.' . $extension;
        file_put_contents($tempPath, $binary);

        try {
            // 3. Panggil FaceMatchingService untuk mengenali siswa (prioritaskan descriptor vektor biometrik riil dari face-api)
            $inputDescriptor = $request->input('descriptor');
            if (is_array($inputDescriptor) && count($inputDescriptor) === 128) {
                $targetInput = array_map('floatval', $inputDescriptor);
            } elseif (is_string($inputDescriptor)) {
                $decoded = json_decode($inputDescriptor, true);
                $targetInput = (is_array($decoded) && count($decoded) === 128)
                    ? array_map('floatval', $decoded)
                    : $tempPath;
            } else {
                $targetInput = $tempPath;
            }

            $matchResult = $this->faceMatchingService->match($targetInput, $session->class_id);

            if (!$matchResult['matched'] || !$matchResult['student']) {
                @unlink($tempPath);
                return response()->json([
                    'success' => false,
                    'code' => 'NOT_RECOGNIZED',
                    'message' => $matchResult['message'],
                ]);
            }

            $student = $matchResult['student'];

            // 4. Pengecekan Duplikasi Presensi pada Sesi Ini
            $existingAttendance = Attendance::where('student_id', $student->id)
                ->where('date', $today)
                ->where(function ($q) use ($session) {
                    $q->where('session_id', $session->id)
                      ->orWhereNull('session_id');
                })
                ->first();

            if ($existingAttendance) {
                @unlink($tempPath);
                return response()->json([
                    'success' => true,
                    'already_attended' => true,
                    'student' => [
                        'id' => $student->id,
                        'name' => $student->full_name,
                        'nis' => $student->nis,
                        'class' => $student->schoolClass?->name ?? '-',
                    ],
                    'status' => 'sudah_absen',
                    'status_label' => $existingAttendance->status_label,
                    'time' => substr($existingAttendance->time, 0, 5),
                    'message' => "{$student->full_name} sudah melakukan presensi hari ini.",
                    'voice_text' => "{$student->full_name} sudah melakukan presensi hari ini.",
                ]);
            }

            // 5. Tentukan Status Berdasarkan Waktu & Toleransi Sesi
            if ($session->isLateAt($currentTime)) {
                $status = 'terlambat';
                $voiceText = "Presensi berhasil. {$student->full_name}, Anda terlambat.";
                $notes = 'Presensi Kamera (Terlambat)';
            } else {
                $status = 'hadir';
                $voiceText = "Presensi berhasil. Selamat pagi, {$student->full_name}.";
                $notes = 'Presensi Kamera (Tepat Waktu)';
            }

            // 6. Simpan Foto Bukti ke Storage Privat
            $filename = 'attendances/' . $today . '/' . $student->id . '_' . time() . '_' . Str::random(8) . '.' . $extension;
            Storage::disk('local')->put($filename, $binary);
            @unlink($tempPath);

            // 7. Simpan Record Presensi Baru
            $attendance = Attendance::create([
                'student_id' => $student->id,
                'session_id' => $session->id,
                'date' => $today,
                'time' => $currentTime,
                'status' => $status,
                'source' => 'FACE_RECOGNITION',
                'photo_path' => $filename,
                'notes' => $notes,
                'ip_address' => $request->ip(),
                'device_info' => 'Kamera Presensi Admin Kiosk',
            ]);

            return response()->json([
                'success' => true,
                'already_attended' => false,
                'student' => [
                    'id' => $student->id,
                    'name' => $student->full_name,
                    'nis' => $student->nis,
                    'class' => $student->schoolClass?->name ?? '-',
                ],
                'status' => $status,
                'status_label' => $attendance->status_label,
                'time' => substr($currentTime, 0, 5),
                'confidence' => $matchResult['confidence'],
                'message' => 'Presensi berhasil dicatat!',
                'voice_text' => $voiceText,
            ]);

        } catch (\Throwable $e) {
            @unlink($tempPath);
            return response()->json([
                'success' => false,
                'code' => 'SERVER_ERROR',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Form Input Presensi Manual Khusus Admin.
     */
    public function create()
    {
        $classes = SchoolClass::with('major')->orderBy('name')->get();
        $students = Student::active()->with('schoolClass')->orderBy('full_name')->get();
        $sessions = AttendanceSession::where('date', now()->format('Y-m-d'))->get();

        return view('admin.attendances.create', compact('classes', 'students', 'sessions'));
    }

    /**
     * Simpan Presensi Manual.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'session_id' => 'nullable|exists:attendance_sessions,id',
            'date' => 'required|date',
            'time' => 'required',
            'status' => 'required|in:hadir,terlambat,izin,sakit,dispensasi,alpa',
            'notes' => 'nullable|string|max:500',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ], [
            'student_id.required' => 'Siswa wajib dipilih.',
            'date.required' => 'Tanggal absensi wajib diisi.',
            'time.required' => 'Waktu absensi wajib diisi.',
            'status.required' => 'Status kehadiran wajib dipilih.',
            'attachment.max' => 'Ukuran berkas lampiran maksimal 4MB.',
        ]);

        // Cek duplikasi absensi siswa pada hari dan sesi tersebut
        $exists = Attendance::where('student_id', $validated['student_id'])
            ->where('date', $validated['date'])
            ->where(function ($q) use ($validated) {
                if (!empty($validated['session_id'])) {
                    $q->where('session_id', $validated['session_id']);
                }
            })
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'student_id' => 'Siswa ini sudah memiliki catatan absensi pada tanggal/sesi tersebut.',
            ]);
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments/' . $validated['date'], 'local');
        }

        Attendance::create([
            'student_id' => $validated['student_id'],
            'session_id' => $validated['session_id'] ?? null,
            'date' => $validated['date'],
            'time' => $validated['time'],
            'status' => $validated['status'],
            'source' => 'MANUAL',
            'notes' => $validated['notes'] ? '[Input Manual Admin] ' . $validated['notes'] : '[Input Manual Admin]',
            'attachment_path' => $attachmentPath,
            'ip_address' => $request->ip(),
            'device_info' => 'Input Manual oleh Administrator',
        ]);

        return redirect()->route('admin.attendances.index', ['date' => $validated['date']])
            ->with('success', 'Catatan absensi manual berhasil disimpan.');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['student.schoolClass.major', 'student.user', 'student.parents', 'attendanceSession']);
        return view('admin.attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $attendance->load(['student.schoolClass', 'attendanceSession']);
        $sessions = AttendanceSession::where('date', $attendance->date->format('Y-m-d'))->get();

        return view('admin.attendances.edit', compact('attendance', 'sessions'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'time' => 'required',
            'status' => 'required|in:hadir,terlambat,izin,sakit,dispensasi,alpa',
            'notes' => 'nullable|string|max:500',
        ], [
            'time.required' => 'Waktu absensi wajib diisi.',
            'status.required' => 'Status kehadiran wajib dipilih.',
        ]);

        $attendance->update($validated);

        return redirect()->route('admin.attendances.index', ['date' => $attendance->date->format('Y-m-d')])
            ->with('success', 'Catatan absensi berhasil diperbarui.');
    }

    public function destroy(Attendance $attendance)
    {
        $date = $attendance->date->format('Y-m-d');
        if ($attendance->photo_path && Storage::disk('local')->exists($attendance->photo_path)) {
            Storage::disk('local')->delete($attendance->photo_path);
        }
        $attendance->delete();

        return redirect()->route('admin.attendances.index', ['date' => $date])
            ->with('success', 'Catatan absensi berhasil dihapus.');
    }

    public function export(Request $request): StreamedResponse
    {
        $startDate = $request->input('start_date', now()->format('Y-m-01'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $classId = $request->input('class_id');

        $query = Attendance::with(['student.schoolClass.major', 'attendanceSession'])
            ->whereBetween('date', [$startDate, $endDate]);

        if ($classId) {
            $query->whereHas('student', fn ($q) => $q->where('class_id', $classId));
        }

        $records = $query->orderBy('date')->orderBy('time')->get();

        $filename = "rekap_absensi_{$startDate}_sampai_{$endDate}.csv";

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM
            fputcsv($handle, ['Tanggal', 'Sesi', 'Jam', 'NIS', 'Nama Siswa', 'Kelas', 'Jurusan', 'Status Kehadiran', 'Sumber', 'Keterangan']);

            foreach ($records as $row) {
                fputcsv($handle, [
                    $row->date->format('d/m/Y'),
                    $row->attendanceSession?->title ?? 'Umum',
                    substr($row->time, 0, 5),
                    $row->student->nis ?? '-',
                    $row->student->full_name ?? '-',
                    $row->student->schoolClass->name ?? '-',
                    $row->student->schoolClass->major->name ?? '-',
                    $row->status_label,
                    $row->source_label,
                    $row->notes ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
