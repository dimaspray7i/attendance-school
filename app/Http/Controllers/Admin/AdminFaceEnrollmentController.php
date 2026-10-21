<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\FaceEnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminFaceEnrollmentController extends Controller
{
    public function __construct(
        private FaceEnrollmentService $enrollmentService
    ) {}

    /**
     * Tampilkan form/kamera pendaftaran wajah siswa oleh admin.
     */
    public function create(Student $student)
    {
        $student->load(['schoolClass', 'faceProfile']);
        $profile = $student->faceProfile;

        return view('admin.students.face-enrollment', compact('student', 'profile'));
    }

    /**
     * Simpan sampel wajah siswa yang didaftarkan langsung oleh admin.
     */
    public function store(Request $request, Student $student)
    {
        $validated = $request->validate([
            'samples'               => 'required|array|min:1|max:6',
            'samples.*.type'        => 'required|string|max:50',
            'samples.*.image'       => 'required|image|mimes:jpeg,png,webp|max:5120',
            'samples.*.descriptor'  => 'nullable',
        ], [
            'samples.required'      => 'Sampel wajah wajib diambil.',
            'samples.min'           => 'Minimal 1 sampel wajah biometrik diperlukan.',
            'samples.max'           => 'Maksimal 6 sampel wajah.',
            'samples.*.image.image' => 'Setiap sampel harus berupa gambar yang valid.',
            'samples.*.image.max'   => 'Ukuran gambar sampel maksimal 5MB.',
        ]);

        $processedSamples = [];
        foreach ($validated['samples'] as $sample) {
            $processedSamples[] = [
                'type'       => $sample['type'],
                'path'       => $sample['image']->getRealPath(),
                'descriptor' => $sample['descriptor'] ?? null,
            ];
        }

        try {
            // 1. Submit pendaftaran biometrik
            $profile = $this->enrollmentService->submitEnrollment($student, $processedSamples);

            // 2. Karena didaftarkan langsung oleh Admin yang berwenang, otomatis approve profil biometrik
            $this->enrollmentService->approve(
                $profile,
                $request->user(),
                'Didaftarkan dan disetujui langsung oleh Administrator'
            );

            if ($request->wantsJson()) {
                return response()->json([
                    'success'  => true,
                    'redirect' => route('admin.students.show', $student->id),
                    'message'  => 'Pendaftaran wajah biometrik siswa berhasil disimpan dan langsung disetujui.',
                ]);
            }

            return redirect()->route('admin.students.show', $student->id)
                ->with('success', 'Pendaftaran wajah biometrik siswa berhasil disimpan dan disetujui.');

        } catch (\Throwable $e) {
            Log::error('AdminFaceEnrollment store error', [
                'student_id' => $student->id,
                'error'      => $e->getMessage(),
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses pendaftaran wajah: ' . $e->getMessage(),
                ], 422);
            }

            return back()->withErrors(['error' => 'Gagal memproses pendaftaran wajah: ' . $e->getMessage()]);
        }
    }
}
