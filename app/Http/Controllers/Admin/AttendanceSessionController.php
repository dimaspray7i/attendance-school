<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\AttendanceSession;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class AttendanceSessionController extends Controller
{
    public function index(Request $request)
    {
        $today = now('Asia/Jakarta')->format('Y-m-d');
        $currentTime = now('Asia/Jakarta')->format('H:i:s');

        $activeSession = AttendanceSession::where('date', $today)
            ->where('is_active', true)
            ->whereTime('start_time', '<=', $currentTime)
            ->whereTime('end_time', '>=', $currentTime)
            ->with(['schoolClass', 'creator'])
            ->withCount('attendances')
            ->first();

        if (!$activeSession) {
            $activeSession = AttendanceSession::where('date', $today)
                ->where('is_active', true)
                ->with(['schoolClass', 'creator'])
                ->withCount('attendances')
                ->latest('id')
                ->first();
        }

        $query = AttendanceSession::with(['schoolClass', 'creator'])
            ->withCount('attendances');

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $sessions = $query->latest('date')->latest('start_time')->paginate(10)->withQueryString();
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.attendance-sessions.index', compact('activeSession', 'sessions', 'classes', 'today'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('name')->get();
        $activeAcademicYear = AcademicYear::active()->first();
        return view('admin.attendance-sessions.create', compact('classes', 'activeAcademicYear'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'class_id' => 'nullable|exists:classes,id',
            'type' => 'required|in:masuk,pulang,kegiatan',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'late_tolerance_time' => 'required|date_format:H:i',
            'description' => 'nullable|string|max:500',
        ], [
            'title.required' => 'Judul sesi wajib diisi.',
            'date.required' => 'Tanggal sesi wajib dipilih.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'late_tolerance_time.required' => 'Batas toleransi keterlambatan wajib diisi.',
        ]);

        $activeAcademicYear = AcademicYear::active()->first();

        $session = AttendanceSession::create([
            'title' => $validated['title'],
            'date' => $validated['date'],
            'academic_year_id' => $activeAcademicYear?->id,
            'class_id' => $validated['class_id'] ?? null,
            'type' => $validated['type'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'late_tolerance_time' => $validated['late_tolerance_time'],
            'is_active' => true,
            'description' => $validated['description'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.attendance-sessions.index')
            ->with('success', "Sesi presensi '{$session->title}' berhasil dibuka dan diaktifkan.");
    }

    public function edit($attendanceSession)
    {
        $session = $attendanceSession instanceof AttendanceSession
            ? $attendanceSession
            : AttendanceSession::findOrFail($attendanceSession);

        $classes = SchoolClass::orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('start_year', 'desc')->get();

        return view('admin.attendance-sessions.edit', compact('session', 'classes', 'academicYears'));
    }

    public function update(Request $request, $attendanceSession)
    {
        $session = $attendanceSession instanceof AttendanceSession
            ? $attendanceSession
            : AttendanceSession::findOrFail($attendanceSession);

        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'date'                => 'required|date',
            'class_id'            => 'nullable|exists:classes,id',
            'type'                => 'required|in:masuk,pulang,kegiatan',
            'start_time'          => 'required|date_format:H:i',
            'end_time'            => 'required|date_format:H:i|after:start_time',
            'late_tolerance_time' => 'required|date_format:H:i',
            'description'         => 'nullable|string|max:500',
            'is_active'           => 'nullable|boolean',
        ], [
            'title.required'              => 'Judul sesi wajib diisi.',
            'date.required'               => 'Tanggal sesi wajib dipilih.',
            'start_time.required'         => 'Jam mulai wajib diisi.',
            'end_time.required'           => 'Jam selesai wajib diisi.',
            'end_time.after'              => 'Jam selesai harus lebih akhir dari jam mulai.',
            'late_tolerance_time.required'=> 'Batas toleransi normal / terlambat wajib diisi.',
        ]);

        $session->update([
            'title'               => $validated['title'],
            'date'                => $validated['date'],
            'class_id'            => $validated['class_id'] ?? null,
            'type'                => $validated['type'],
            'start_time'          => $validated['start_time'],
            'end_time'            => $validated['end_time'],
            'late_tolerance_time' => $validated['late_tolerance_time'],
            'is_active'           => $request->boolean('is_active', $session->is_active),
            'description'         => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.attendance-sessions.index')
            ->with('success', "Data sesi presensi '{$session->title}' berhasil diperbarui.");
    }

    public function toggle($attendanceSession)
    {
        $session = $attendanceSession instanceof AttendanceSession
            ? $attendanceSession
            : AttendanceSession::findOrFail($attendanceSession);

        $session->update([
            'is_active' => !$session->is_active,
        ]);

        $statusText = $session->is_active ? 'diaktifkan' : 'ditutup';
        return back()->with('success', "Sesi presensi '{$session->title}' berhasil {$statusText}.");
    }

    public function destroy($attendanceSession)
    {
        $session = $attendanceSession instanceof AttendanceSession
            ? $attendanceSession
            : AttendanceSession::findOrFail($attendanceSession);

        if ($session->attendances()->count() > 0) {
            return back()->with('error', 'Sesi ini tidak dapat dihapus karena sudah memiliki rekaman presensi.');
        }

        $session->delete();
        return redirect()->route('admin.attendance-sessions.index')
            ->with('success', 'Sesi presensi berhasil dihapus.');
    }
}
