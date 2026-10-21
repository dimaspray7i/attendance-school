<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\ShareableFormLink;
use App\Models\StudentSubmission;
use App\Services\StudentDataService;
use Illuminate\Http\Request;

class PublicStudentFormController extends Controller
{
    public function __construct(
        protected StudentDataService $dataService
    ) {}

    /**
     * Tampilkan formulir publik untuk siswa / orang tua mengisi data mandiri.
     */
    public function show(Request $request, ?string $token = null)
    {
        // Jika form diakses lewat link publik, periksa token
        $formLink = null;
        if ($token) {
            $formLink = ShareableFormLink::where('token', $token)->first();
            if (!$formLink || !$formLink->isValid()) {
                return view('public.student-form-closed');
            }
        }

        $classes = SchoolClass::with('major')->orderBy('name')->get();
        $academicYears = AcademicYear::orderBy('start_year', 'desc')->get();

        return view('public.student-form', compact('formLink', 'classes', 'academicYears', 'token'));
    }

    /**
     * Simpan pengisian formulir dari publik/mandiri.
     */
    public function submit(Request $request)
    {
        $token = $request->input('form_token');
        $source = 'form_public';

        if ($token) {
            $formLink = ShareableFormLink::where('token', $token)->first();
            if (!$formLink || !$formLink->isValid()) {
                return back()->with('error', 'Formulir ini sudah tidak aktif atau tautan tidak valid.');
            }
        }

        if (auth()->check()) {
            if (auth()->user()->isSiswa()) {
                $source = 'form_student';
            } elseif (auth()->user()->isOrangTua()) {
                $source = 'form_parent';
            }
        }

        $validated = $request->validate([
            'nis'                 => 'nullable|string|max:50',
            'nisn'                => 'required|string|max:20',
            'full_name'           => 'required|string|max:255',
            'nickname'            => 'nullable|string|max:100',
            'gender'              => 'required|in:L,P',
            'birth_place'         => 'required|string|max:100',
            'birth_date'          => 'required|date',
            'class_id'            => 'required|exists:classes,id',
            'academic_year_id'    => 'nullable|exists:academic_years,id',
            'address'             => 'required|string|max:500',
            'phone'               => 'required|string|max:30',
            'student_email'       => 'nullable|email|max:255',
            'parent_nik'          => 'required|string|min:16|max:20',
            'parent_name'         => 'required|string|max:255',
            'parent_relationship' => 'required|string|max:50',
            'parent_phone'        => 'required|string|max:30',
            'parent_email'        => 'nullable|email|max:255',
            'parent_address'      => 'nullable|string|max:500',
            'parent_occupation'   => 'nullable|string|max:100',
        ], [
            'nisn.required'       => 'NISN wajib diisi.',
            'full_name.required'  => 'Nama lengkap siswa wajib diisi.',
            'gender.required'     => 'Pilih jenis kelamin.',
            'birth_place.required'=> 'Tempat lahir wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'class_id.required'   => 'Pilih rombongan kelas.',
            'address.required'    => 'Alamat tempat tinggal wajib diisi.',
            'phone.required'      => 'Nomor telepon / WhatsApp siswa wajib diisi.',
            'parent_nik.required' => 'NIK orang tua / wali (KTP) wajib diisi (16 digit).',
            'parent_name.required'=> 'Nama lengkap orang tua / wali wajib diisi.',
            'parent_relationship.required' => 'Pilih hubungan orang tua / wali.',
            'parent_phone.required'=> 'Nomor telepon / WhatsApp orang tua wajib diisi.',
        ]);

        $submission = $this->dataService->createSubmission($validated, $source, auth()->id());

        return view('public.student-form-success', compact('submission'));
    }
}
