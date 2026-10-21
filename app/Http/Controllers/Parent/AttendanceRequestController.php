<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRequest;
use Illuminate\Http\Request;

class AttendanceRequestController extends Controller
{
    public function index(Request $request)
    {
        $parent = $request->user()->parent;

        if (!$parent) {
            return redirect()->route('orangtua.dashboard')
                ->with('error', 'Profil orang tua tidak ditemukan.');
        }

        // Ambil hanya ID anak-anak yang terhubung ke orang tua ini
        $childIds = $parent->students()->pluck('students.id')->toArray();

        $requests = AttendanceRequest::with(['student.schoolClass'])
            ->whereIn('student_id', $childIds)
            ->latest()
            ->paginate(10);

        return view('parent.requests.index', compact('parent', 'requests'));
    }

    public function create(Request $request)
    {
        $parent = $request->user()->parent;

        if (!$parent) {
            return redirect()->route('orangtua.dashboard')
                ->with('error', 'Profil orang tua tidak ditemukan.');
        }

        $children = $parent->students()->with('schoolClass')->get();

        return view('parent.requests.create', compact('parent', 'children'));
    }

    public function store(Request $request)
    {
        $parent = $request->user()->parent;

        if (!$parent) {
            return redirect()->route('orangtua.dashboard')
                ->with('error', 'Profil orang tua tidak ditemukan.');
        }

        // Security / Anti-IDOR: Pastikan student_id yang dikirim benar-benar anak yang dinaungi orang tua ini!
        $childIds = $parent->students()->pluck('students.id')->toArray();

        $validated = $request->validate([
            'student_id' => 'required|in:' . implode(',', $childIds),
            'type' => 'required|in:izin,sakit,dispensasi',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ], [
            'student_id.required' => 'Pilih anak yang akan diajukan izin.',
            'student_id.in' => 'Anda tidak memiliki hak akses untuk mengajukan izin atas siswa ini.',
            'type.required' => 'Jenis permohonan wajib dipilih.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'reason.required' => 'Alasan permohonan wajib dijelaskan.',
            'attachment.max' => 'Ukuran berkas lampiran maksimal 4MB.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_proofs/' . date('Y-m'), 'local');
        }

        AttendanceRequest::create([
            'student_id' => $validated['student_id'],
            'parent_profile_id' => $parent->id,
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'attachment_path' => $attachmentPath,
            'status' => 'pending', // Menunggu persetujuan admin
        ]);

        return redirect()->route('orangtua.requests.index')
            ->with('success', 'Permohonan berhasil dikirim dan saat ini berstatus Menunggu Persetujuan Admin.');
    }
}
