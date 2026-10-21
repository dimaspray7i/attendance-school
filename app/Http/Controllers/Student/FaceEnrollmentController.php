<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreEnrollmentRequest;
use App\Services\FaceEnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FaceEnrollmentController extends Controller
{
    public function __construct(
        private FaceEnrollmentService $enrollmentService
    ) {}

    /**
     * Tampilkan status enrollment wajah siswa.
     */
    public function index(Request $request)
    {
        $student = $request->user()->student;

        if (!$student) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Profil siswa tidak ditemukan untuk akun ini.');
        }

        $profile = $student->faceProfile;
        $logs = $student->faceEnrollmentLogs()->with('performedByUser')->latest()->get();

        return view('student.face-enrollment.index', compact('profile', 'logs', 'student'));
    }

    /**
     * Tampilkan antarmuka capture kamera wajah untuk enrollment.
     */
    public function create(Request $request)
    {
        $student = $request->user()->student;

        if (!$student) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Profil siswa tidak ditemukan untuk akun ini.');
        }

        $profile = $student->faceProfile;

        return view('student.face-enrollment.capture', compact('student', 'profile'));
    }

    /**
     * Simpan sampel wajah yang di-capture.
     */
    public function store(StoreEnrollmentRequest $request)
    {
        $student = $request->user()->student;

        if (!$student) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Profil siswa tidak ditemukan.'], 422);
            }
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Profil siswa tidak ditemukan.');
        }

        $samplesInput = $request->validated()['samples'];
        $processedSamples = [];

        foreach ($samplesInput as $sample) {
            $file = $sample['image'];
            $tempPath = $file->getRealPath();

            $processedSamples[] = [
                'type'       => $sample['type'],
                'path'       => $tempPath,
                'descriptor' => $sample['descriptor'] ?? null,
            ];
        }

        try {
            $this->enrollmentService->submitEnrollment($student, $processedSamples);

            if ($request->wantsJson()) {
                return response()->json([
                    'success'  => true,
                    'redirect' => route('siswa.face-enrollment.index'),
                    'message'  => 'Pendaftaran wajah berhasil dikirim dan sedang menunggu peninjauan admin.',
                ]);
            }

            return redirect()->route('siswa.face-enrollment.index')
                ->with('success', 'Pendaftaran wajah berhasil dikirim dan sedang menunggu peninjauan admin.');

        } catch (\Throwable $e) {
            Log::error('FaceEnrollment store error', [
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

    /**
     * Detail enrollment (redirect ke index).
     */
    public function show(string $id)
    {
        return redirect()->route('siswa.face-enrollment.index');
    }
}
