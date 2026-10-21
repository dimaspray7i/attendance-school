<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Major;
use App\Models\AcademicYear;
use App\Models\User;
use App\Models\ParentProfile;
use App\Services\StudentDataService;
use App\Services\ExcelExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function __construct(
        protected StudentDataService $dataService,
        protected ExcelExportService $exportService
    ) {}

    /**
     * Build base query with all filters applied.
     */
    protected function buildFilteredQuery(Request $request)
    {
        $query = Student::with(['user', 'schoolClass.major', 'academicYear', 'faceProfile', 'primaryParent', 'parents.user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('parent_nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('major_id')) {
            $majorId = $request->major_id;
            $query->whereHas('schoolClass', function ($q) use ($majorId) {
                $q->where('major_id', $majorId);
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('has_account')) {
            if ($request->has_account === 'yes') {
                $query->whereNotNull('user_id');
            } else {
                $query->whereNull('user_id');
            }
        }

        if ($request->filled('has_parent')) {
            if ($request->has_parent === 'yes') {
                $query->where(function ($q) {
                    $q->whereNotNull('parent_nik')->orWhereHas('parents');
                });
            } else {
                $query->whereNull('parent_nik')->whereDoesntHave('parents');
            }
        }

        return $query;
    }

    // =========================================================================
    // INDEX — Daftar Siswa Resmi dengan Statistik & Filter Komprehensif
    // =========================================================================
    public function index(Request $request)
    {
        $query = $this->buildFilteredQuery($request);

        $students = $query->latest()->paginate(15)->withQueryString();
        $classes  = SchoolClass::with('major')->orderBy('name')->get();
        $majors   = Major::orderBy('name')->get();

        // Statistik
        $stats = [
            'total'          => Student::count(),
            'aktif'          => Student::where('status', 'active')->count(),
            'tanpa_akun'     => Student::whereNull('user_id')->count(),
            'terhubung_wali' => Student::whereNotNull('parent_nik')->orWhereHas('parents')->count(),
            'total_wali'     => ParentProfile::count(),
        ];

        return view('admin.students.index', compact('students', 'classes', 'majors', 'stats'));
    }

    // =========================================================================
    // CREATE — Form Pendaftaran Siswa Baru
    // =========================================================================
    public function create()
    {
        $classes       = SchoolClass::with('major')->orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('start_year', 'desc')->get();
        return view('admin.students.create', compact('classes', 'academicYears'));
    }

    // =========================================================================
    // STORE — Simpan Siswa Baru Resmi (dengan Transaksi & Auto-Credential)
    // =========================================================================
    public function store(Request $request)
    {
        $request->validate([
            // Data siswa
            'nis'              => 'required|string|max:50|unique:students,nis',
            'nisn'             => 'nullable|string|max:20|unique:students,nisn',
            'full_name'        => 'required|string|max:255',
            'nickname'         => 'nullable|string|max:100',
            'gender'           => 'required|in:L,P',
            'birth_date'       => 'required|date',
            'birth_place'      => 'nullable|string|max:100',
            'class_id'         => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'address'          => 'nullable|string|max:500',
            'phone'            => 'nullable|string|max:20',
            'status'           => 'required|in:active,inactive,alumni,transferred',
            // Akun siswa
            'student_email'    => 'nullable|email|unique:users,email',
            'student_password' => 'nullable|string|min:6',
            // Data wali (opsional)
            'parent_nik'       => 'nullable|string|max:20',
            'parent_name'      => 'required_with:parent_nik|nullable|string|max:255',
            'parent_phone'     => 'nullable|string|max:20',
            'parent_address'   => 'nullable|string|max:500',
            'relationship'     => 'nullable|string|max:50',
            // Akun wali
            'parent_email'     => 'nullable|email|unique:users,email',
            'parent_password'  => 'nullable|string|min:6',
            'create_parent_account' => 'boolean',
        ]);

        $result = $this->dataService->storeStudentWithParent(array_merge(
            $request->all(),
            ['create_parent_account' => $request->boolean('create_parent_account', true)]
        ));

        $student              = $result['student'];
        $studentPlainPassword = $result['studentPlainPassword'];
        $parentPlainPassword  = $result['parentPlainPassword'];
        $isNewParent          = $result['isNewParent'];
        $studentEmail         = $result['studentEmail'];

        // Flash info akun ke session untuk ditampilkan
        session()->flash('account_info', [
            'student_name'     => $student->full_name,
            'student_nisn'     => $student->nisn ?? $student->nis,
            'student_email'    => $studentEmail,
            'student_password' => $studentPlainPassword,
            'parent_name'      => $result['parentProfile']?->full_name,
            'parent_nik'       => $result['parentProfile']?->nik,
            'parent_password'  => $parentPlainPassword,
            'is_new_parent'    => $isNewParent,
        ]);

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', 'Data siswa berhasil ditambahkan secara resmi.');
    }

    // =========================================================================
    // SHOW — Profil Lengkap Siswa
    // =========================================================================
    public function show(Student $student)
    {
        $student->load([
            'user',
            'schoolClass.major',
            'schoolClass.homeroomTeacher',
            'academicYear',
            'parents',
            'faceProfile',
            'attendances' => function ($q) {
                $q->latest('date')->latest('time')->take(30);
            }
        ]);

        // Muat info wali utama via parent_nik
        $primaryParent = null;
        if ($student->parent_nik) {
            $primaryParent = ParentProfile::with(['user', 'students.schoolClass'])
                ->where('nik', $student->parent_nik)
                ->first();
        }

        $attendanceStats = [
            'hadir'    => $student->attendances()->where('status', 'hadir')->count(),
            'terlambat'=> $student->attendances()->where('status', 'terlambat')->count(),
            'izin'     => $student->attendances()->where('status', 'izin')->count(),
            'sakit'    => $student->attendances()->where('status', 'sakit')->count(),
            'alpa'     => $student->attendances()->where('status', 'alpa')->count(),
        ];

        return view('admin.students.show', compact('student', 'attendanceStats', 'primaryParent'));
    }

    // =========================================================================
    // EDIT / UPDATE
    // =========================================================================
    public function edit(Student $student)
    {
        $classes       = SchoolClass::with('major')->orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('start_year', 'desc')->get();
        return view('admin.students.edit', compact('student', 'classes', 'academicYears'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis'              => 'required|string|max:50|unique:students,nis,' . $student->id,
            'nisn'             => 'nullable|string|max:20',
            'full_name'        => 'required|string|max:255',
            'nickname'         => 'nullable|string|max:100',
            'gender'           => 'required|in:L,P',
            'birth_date'       => 'required|date',
            'birth_place'      => 'nullable|string|max:100',
            'class_id'         => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'address'          => 'nullable|string',
            'phone'            => 'nullable|string|max:20',
            'status'           => 'required|in:active,inactive,alumni,transferred',
        ]);

        $student->update($validated);

        // Sinkronisasi nama di user terkait
        if ($student->user && $student->user->name !== $validated['full_name']) {
            $student->user->update(['name' => $validated['full_name']]);
        }

        // Sinkronisasi username (NISN) di user terkait
        if ($student->user && !empty($validated['nisn'])) {
            $student->user->update(['username' => $validated['nisn']]);
        }

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // =========================================================================
    // DESTROY
    // =========================================================================
    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->parents()->detach();
            $student->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil dihapus.');
    }

    // =========================================================================
    // AJAX — Lookup Wali berdasarkan NIK
    // =========================================================================
    public function lookupParentNik(Request $request)
    {
        $nik = trim($request->get('nik', ''));

        if (strlen($nik) < 6) {
            return response()->json(['found' => false, 'message' => 'NIK terlalu pendek.']);
        }

        $parent = $this->dataService->lookupParentByNik($nik);

        if (!$parent) {
            return response()->json([
                'found'   => false,
                'message' => 'Wali dengan NIK ini belum terdaftar. Data wali baru akan dibuat.',
            ]);
        }

        return response()->json([
            'found'        => true,
            'id'           => $parent->id,
            'full_name'    => $parent->full_name,
            'phone'        => $parent->phone,
            'relationship' => $parent->relationship,
            'has_account'  => (bool) $parent->user_id,
            'children'     => $parent->students->map(fn($s) => [
                'id'        => $s->id,
                'full_name' => $s->full_name,
                'nis'       => $s->nis,
                'nisn'      => $s->nisn,
            ]),
        ]);
    }

    // =========================================================================
    // EXPORT DATA SISWA (Excel .xlsx berdasarkan filter aktif)
    // =========================================================================
    public function exportData(Request $request)
    {
        $query = $this->buildFilteredQuery($request);
        $students = $query->latest()->get();

        return $this->exportService->exportStudents($students);
    }

    // =========================================================================
    // EXPORT AKUN SISWA & WALI (Excel .xlsx dengan Sheet terpisah)
    // =========================================================================
    public function exportAccounts(Request $request)
    {
        $query = $this->buildFilteredQuery($request);
        $students = $query->latest()->get();

        return $this->exportService->exportAccounts($students);
    }

    // =========================================================================
    // BULK EXPORT (Export Data Terpilih dari Checkbox Tabel)
    // =========================================================================
    public function bulkExport(Request $request)
    {
        $request->validate([
            'student_ids'   => 'required|array|min:1',
            'student_ids.*' => 'exists:students,id',
            'export_type'   => 'required|in:data,accounts,both',
        ]);

        $students = Student::with(['user', 'schoolClass.major', 'academicYear', 'primaryParent', 'parents.user'])
            ->whereIn('id', $request->student_ids)
            ->latest()
            ->get();

        if ($request->export_type === 'data') {
            return $this->exportService->exportStudents($students, 'Export Siswa Terpilih');
        }

        // 'accounts' or 'both'
        return $this->exportService->exportAccounts($students);
    }

    // =========================================================================
    // Download Kartu Akun Siswa Tunggal (.txt)
    // =========================================================================
    public function downloadAccount(Student $student)
    {
        $student->load(['user', 'schoolClass.major']);

        $user = $student->user;
        $lines = [
            '============================================',
            '     KARTU AKUN SISWA - PORTAL SEKOLAH     ',
            '============================================',
            '',
            'Nama         : ' . $student->full_name,
            'NIS          : ' . $student->nis,
            'NISN         : ' . ($student->nisn ?? '-'),
            'Kelas        : ' . ($student->schoolClass->name ?? '-'),
            '',
            '--- AKUN LOGIN ---',
            'Username     : ' . ($user->username ?? $student->nisn ?? $student->nis),
            'Email        : ' . ($user->email ?? '-'),
            'Role         : Siswa',
            '',
            '* Kata sandi tersimpan aman secara terenkripsi (hashing bcrypt).',
            '* Hubungi admin sekolah jika memerlukan reset kata sandi.',
            '',
            '============================================',
            'Dicetak: ' . now()->format('d/m/Y H:i'),
        ];

        $content  = implode("\n", $lines);
        $filename = 'akun-siswa-' . $student->nis . '.txt';

        return response($content)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}