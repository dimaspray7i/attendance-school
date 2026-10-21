<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceRequest;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttendanceRequestController extends Controller
{
    /**
     * Menampilkan daftar permohonan izin/sakit siswa yang diajukan orang tua.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $search = $request->query('search');

        $query = AttendanceRequest::with(['student.schoolClass', 'parentProfile.user', 'approvedByUser']);

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(15)->withQueryString();

        // Statistik
        $counts = [
            'pending' => AttendanceRequest::where('status', 'pending')->count(),
            'approved' => AttendanceRequest::where('status', 'approved')->count(),
            'rejected' => AttendanceRequest::where('status', 'rejected')->count(),
            'all' => AttendanceRequest::count(),
        ];

        return view('admin.attendance-requests.index', compact('requests', 'counts', 'status', 'search'));
    }

    /**
     * Menampilkan detail permohonan izin/sakit.
     */
    public function show(AttendanceRequest $attendanceRequest)
    {
        $attendanceRequest->load(['student.schoolClass', 'parentProfile.user', 'approvedByUser']);

        return view('admin.attendance-requests.show', compact('attendanceRequest'));
    }

    /**
     * Menyetujui permohonan izin/sakit & otomatis membuat catatan di tabel presensi.
     */
    public function approve(Request $request, AttendanceRequest $attendanceRequest)
    {
        if ($attendanceRequest->status !== 'pending') {
            return back()->with('error', 'Permohonan ini sudah diproses sebelumnya.');
        }

        $attendanceRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Loop rentang tanggal dan input ke tabel presensi dengan status izin/sakit/dispensasi
        $period = CarbonPeriod::create($attendanceRequest->start_date, $attendanceRequest->end_date);

        $statusType = in_array($attendanceRequest->type, ['izin', 'sakit', 'dispensasi']) 
            ? $attendanceRequest->type 
            : 'izin';

        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');

            Attendance::updateOrCreate(
                [
                    'student_id' => $attendanceRequest->student_id,
                    'date' => $dateStr,
                ],
                [
                    'status' => $statusType,
                    'time' => '07:00:00',
                    'source' => 'MANUAL',
                    'notes' => 'Pengajuan Orang Tua (' . ucfirst($statusType) . '): ' . Str::limit($attendanceRequest->reason, 150),
                ]
            );
        }

        return redirect()->route('admin.attendance-requests.show', $attendanceRequest)
            ->with('success', 'Permohonan berhasil disetujui. Data presensi siswa untuk rentang tanggal tersebut telah dicatat.');
    }

    /**
     * Menolak permohonan izin/sakit.
     */
    public function reject(Request $request, AttendanceRequest $attendanceRequest)
    {
        if ($attendanceRequest->status !== 'pending') {
            return back()->with('error', 'Permohonan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi untuk diinformasikan ke orang tua.',
        ]);

        $attendanceRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->route('admin.attendance-requests.show', $attendanceRequest)
            ->with('info', 'Permohonan telah ditolak.');
    }
}
