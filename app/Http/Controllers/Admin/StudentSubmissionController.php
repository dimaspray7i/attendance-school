<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\ShareableFormLink;
use App\Models\StudentSubmission;
use App\Services\ExcelExportService;
use App\Services\StudentDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentSubmissionController extends Controller
{
    public function __construct(
        protected StudentDataService $dataService,
        protected ExcelExportService $exportService
    ) {}

    /**
     * Tampilkan data antrean pengajuan siswa & wali.
     */
    public function index(Request $request)
    {
        $query = StudentSubmission::with(['schoolClass.major', 'submitter', 'reviewer', 'approvedStudent']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('parent_nik', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('submission_code', 'like', "%{$search}%");
            });
        }

        $submissions = $query->latest()->paginate(15)->withQueryString();
        $classes = SchoolClass::with('major')->orderBy('name')->get();

        $stats = [
            'total'     => StudentSubmission::count(),
            'submitted' => StudentSubmission::where('status', 'submitted')->count(),
            'approved'  => StudentSubmission::where('status', 'approved')->count(),
            'rejected'  => StudentSubmission::where('status', 'rejected')->count(),
        ];

        // Active shareable link for quick copy
        $activeLink = ShareableFormLink::where('is_active', true)->latest()->first();

        return view('admin.submissions.index', compact('submissions', 'classes', 'stats', 'activeLink'));
    }

    /**
     * Form pengisian data calon siswa oleh Admin.
     */
    public function create()
    {
        $classes = SchoolClass::with('major')->orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('start_year', 'desc')->get();
        return view('admin.submissions.create', compact('classes', 'academicYears'));
    }

    /**
     * Simpan pengisian form ke antrean pengajuan (bukan data resmi).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'                 => 'nullable|string|max:50',
            'nisn'                => 'nullable|string|max:20',
            'full_name'           => 'required|string|max:255',
            'nickname'            => 'nullable|string|max:100',
            'gender'              => 'required|in:L,P',
            'birth_place'         => 'nullable|string|max:100',
            'birth_date'          => 'nullable|date',
            'class_id'            => 'nullable|exists:classes,id',
            'academic_year_id'    => 'nullable|exists:academic_years,id',
            'address'             => 'nullable|string|max:500',
            'phone'               => 'nullable|string|max:30',
            'student_email'       => 'nullable|email|max:255',
            'student_password'    => 'nullable|string|min:6',
            'parent_nik'          => 'nullable|string|max:20',
            'parent_name'         => 'nullable|string|max:255',
            'parent_relationship' => 'nullable|string|max:50',
            'parent_phone'        => 'nullable|string|max:30',
            'parent_email'        => 'nullable|email|max:255',
            'parent_address'      => 'nullable|string|max:500',
            'parent_occupation'   => 'nullable|string|max:100',
            'parent_password'     => 'nullable|string|min:6',
        ]);

        $submission = $this->dataService->createSubmission($validated, 'form_admin', $request->user()->id);

        return redirect()->route('admin.submissions.index')
            ->with('success', "Pengajuan data untuk '{$submission->full_name}' ({$submission->submission_code}) berhasil disimpan dan masuk ke antrean verifikasi.");
    }

    /**
     * Tampilkan detail pengajuan untuk direview.
     */
    public function show(StudentSubmission $submission)
    {
        $submission->load(['schoolClass.major', 'submitter', 'reviewer', 'approvedStudent']);

        // Check if NIK already exists in official DB
        $existingParent = null;
        if ($submission->parent_nik) {
            $existingParent = $this->dataService->lookupParentByNik($submission->parent_nik);
        }

        // Check if NIS/NISN already exists
        $duplicateNis = $submission->nis ? \App\Models\Student::where('nis', $submission->nis)->first() : null;
        $duplicateNisn = $submission->nisn ? \App\Models\Student::where('nisn', $submission->nisn)->first() : null;

        return view('admin.submissions.show', compact('submission', 'existingParent', 'duplicateNis', 'duplicateNisn'));
    }

    /**
     * Edit data pengajuan sebelum disetujui.
     */
    public function edit(StudentSubmission $submission)
    {
        $classes = SchoolClass::with('major')->orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('start_year', 'desc')->get();
        return view('admin.submissions.edit', compact('submission', 'classes', 'academicYears'));
    }

    /**
     * Update data pengajuan.
     */
    public function update(Request $request, StudentSubmission $submission)
    {
        $validated = $request->validate([
            'nis'                 => 'nullable|string|max:50',
            'nisn'                => 'nullable|string|max:20',
            'full_name'           => 'required|string|max:255',
            'nickname'            => 'nullable|string|max:100',
            'gender'              => 'required|in:L,P',
            'birth_place'         => 'nullable|string|max:100',
            'birth_date'          => 'nullable|date',
            'class_id'            => 'nullable|exists:classes,id',
            'academic_year_id'    => 'nullable|exists:academic_years,id',
            'address'             => 'nullable|string|max:500',
            'phone'               => 'nullable|string|max:30',
            'student_email'       => 'nullable|email|max:255',
            'parent_nik'          => 'nullable|string|max:20',
            'parent_name'         => 'nullable|string|max:255',
            'parent_relationship' => 'nullable|string|max:50',
            'parent_phone'        => 'nullable|string|max:30',
            'parent_email'        => 'nullable|email|max:255',
            'parent_address'      => 'nullable|string|max:500',
            'parent_occupation'   => 'nullable|string|max:100',
        ]);

        $submission->update($validated);

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Data pengajuan berhasil diperbarui.');
    }

    /**
     * Setujui pengajuan -> jadikan data resmi siswa & akun.
     */
    public function approve(Request $request, StudentSubmission $submission)
    {
        if ($submission->status === 'approved') {
            return back()->with('error', 'Pengajuan ini sudah pernah disetujui sebelumnya.');
        }

        // Validate essentials before official creation
        if (empty($submission->nis)) {
            return back()->with('error', 'NIS wajib diisi sebelum menyetujui pengajuan menjadi data siswa resmi. Silakan klik Edit untuk melengkapi NIS.');
        }
        if (empty($submission->class_id)) {
            return back()->with('error', 'Kelas wajib dipilih sebelum menyetujui pengajuan. Silakan klik Edit untuk memilih kelas.');
        }

        // Check if NIS already used
        if (\App\Models\Student::where('nis', $submission->nis)->exists()) {
            return back()->with('error', "NIS '{$submission->nis}' sudah terdaftar pada siswa lain di database.");
        }

        $result = $this->dataService->approveSubmission($submission, $request->user()->id);
        $student = $result['student'];

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', "Pengajuan '{$submission->full_name}' ({$submission->submission_code}) telah disetujui! Data resmi dan akun portal telah berhasil dibuat.");
    }

    /**
     * Tolak pengajuan dengan alasan tertulis.
     */
    public function reject(Request $request, StudentSubmission $submission)
    {
        $request->validate([
            'rejection_note' => 'required|string|max:500',
        ], [
            'rejection_note.required' => 'Wajib memberikan alasan atau catatan penolakan pengajuan.',
        ]);

        $this->dataService->rejectSubmission($submission, $request->rejection_note, $request->user()->id);

        return back()->with('success', "Pengajuan '{$submission->full_name}' telah ditolak dengan catatan penolakan tersimpan.");
    }

    /**
     * Hapus pengajuan.
     */
    public function destroy(StudentSubmission $submission)
    {
        $submission->delete();
        return redirect()->route('admin.submissions.index')
            ->with('success', 'Data pengajuan berhasil dihapus.');
    }

    /**
     * Export data pengajuan ke Excel (.xlsx).
     */
    public function export(Request $request)
    {
        $query = StudentSubmission::with(['schoolClass.major', 'submitter']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('parent_nik', 'like', "%{$search}%");
            });
        }

        $submissions = $query->latest()->get();

        return $this->exportService->exportSubmissions($submissions);
    }

    /**
     * Kelola link form yang dapat dibagikan.
     */
    public function shareLinks()
    {
        $links = ShareableFormLink::with('creator')->latest()->get();
        return view('admin.submissions.share-links', compact('links'));
    }

    /**
     * Buat link form publik baru.
     */
    public function generateShareLink(Request $request)
    {
        $link = ShareableFormLink::create([
            'token'       => Str::random(32),
            'title'       => $request->input('title', 'Form Pendaftaran Data Siswa & Wali'),
            'description' => $request->input('description', 'Silakan lengkapi formulir pendataan data siswa dan wali murid.'),
            'is_active'   => true,
            'created_by'  => $request->user()->id,
        ]);

        return back()->with('success', 'Link formulir baru berhasil dibuat dan siap dibagikan.');
    }

    /**
     * Aktifkan / Nonaktifkan link form.
     */
    public function toggleShareLink(ShareableFormLink $link)
    {
        $link->update(['is_active' => !$link->is_active]);
        $status = $link->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Link formulir berhasil {$status}.");
    }
}
