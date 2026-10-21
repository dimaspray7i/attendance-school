<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendancePhotoController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Redirect dashboard utama berdasarkan role user
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } 
    
    if ($user->isSiswa()) {
        return redirect()->route('siswa.dashboard');
    } 
    
    if ($user->isOrangTua()) {
        return redirect()->route('orangtua.dashboard');
    }
    
    abort(403, 'Peran pengguna tidak dikenali.');
})->middleware(['auth', 'verified'])->name('dashboard');

// Akses aman foto absensi (dengan otorisasi di controller)
Route::middleware('auth')->get('attendance-photo/{attendance}', [AttendancePhotoController::class, 'show'])
    ->name('attendance.photo');

// =========================================================================
// ROUTE GROUP: ADMIN
// =========================================================================
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    // Master Data
    Route::resource('majors', \App\Http\Controllers\Admin\MajorController::class);
    Route::resource('classes', \App\Http\Controllers\Admin\SchoolClassController::class);
    Route::resource('teachers', \App\Http\Controllers\Admin\TeacherController::class);
    Route::resource('academic-years', \App\Http\Controllers\Admin\AcademicYearController::class);

    // Export Data & Akun Siswa
    Route::get('students/export-data', [\App\Http\Controllers\Admin\StudentController::class, 'exportData'])
        ->name('students.export-data');
    Route::get('students/export-accounts', [\App\Http\Controllers\Admin\StudentController::class, 'exportAccounts'])
        ->name('students.export-accounts');
    Route::post('students/bulk-export', [\App\Http\Controllers\Admin\StudentController::class, 'bulkExport'])
        ->name('students.bulk-export');

    Route::get('students/lookup-parent-nik', [\App\Http\Controllers\Admin\StudentController::class, 'lookupParentNik'])
        ->name('students.lookup-parent-nik');
    Route::get('students/{student}/download-account', [\App\Http\Controllers\Admin\StudentController::class, 'downloadAccount'])
        ->name('students.download-account');
    Route::resource('students', \App\Http\Controllers\Admin\StudentController::class);
    Route::get('students/{student}/face-enrollment', [\App\Http\Controllers\Admin\AdminFaceEnrollmentController::class, 'create'])
        ->name('students.face-enrollment');
    Route::post('students/{student}/face-enrollment', [\App\Http\Controllers\Admin\AdminFaceEnrollmentController::class, 'store'])
        ->name('students.face-enrollment.store');
    Route::resource('parents', \App\Http\Controllers\Admin\ParentController::class);

    // Pengumpulan Data Siswa & Wali (Pengajuan / Submissions)
    Route::get('submissions/export', [\App\Http\Controllers\Admin\StudentSubmissionController::class, 'export'])
        ->name('submissions.export');
    Route::get('submissions/share-links', [\App\Http\Controllers\Admin\StudentSubmissionController::class, 'shareLinks'])
        ->name('submissions.share-links');
    Route::post('submissions/share-links/generate', [\App\Http\Controllers\Admin\StudentSubmissionController::class, 'generateShareLink'])
        ->name('submissions.share-links.generate');
    Route::post('submissions/share-links/{link}/toggle', [\App\Http\Controllers\Admin\StudentSubmissionController::class, 'toggleShareLink'])
        ->name('submissions.share-links.toggle');
    Route::post('submissions/{submission}/approve', [\App\Http\Controllers\Admin\StudentSubmissionController::class, 'approve'])
        ->name('submissions.approve');
    Route::post('submissions/{submission}/reject', [\App\Http\Controllers\Admin\StudentSubmissionController::class, 'reject'])
        ->name('submissions.reject');
    Route::resource('submissions', \App\Http\Controllers\Admin\StudentSubmissionController::class);

    // Impor Data Massal Siswa & Orang Tua
    Route::get('import', [\App\Http\Controllers\Admin\ImportController::class, 'index'])
        ->name('import.index');
    Route::get('import/template', [\App\Http\Controllers\Admin\ImportController::class, 'template'])
        ->name('import.template');
    Route::post('import/preview', [\App\Http\Controllers\Admin\ImportController::class, 'preview'])
        ->name('import.preview');
    Route::post('import/execute', [\App\Http\Controllers\Admin\ImportController::class, 'execute'])
        ->name('import.execute');

    // Sesi Presensi (Buka / Tutup Presensi)
    Route::post('attendance-sessions/{attendanceSession}/toggle', [\App\Http\Controllers\Admin\AttendanceSessionController::class, 'toggle'])
        ->name('attendance-sessions.toggle');
    Route::resource('attendance-sessions', \App\Http\Controllers\Admin\AttendanceSessionController::class);

    // Kiosk Kamera Presensi Wajah
    Route::get('attendance/camera', [\App\Http\Controllers\Admin\AttendanceController::class, 'camera'])
        ->name('attendance.camera');
    Route::post('attendance/scan-face', [\App\Http\Controllers\Admin\AttendanceController::class, 'recognize'])
        ->name('attendance.recognize');

    // Manajemen Absensi
    Route::get('attendances/export', [\App\Http\Controllers\Admin\AttendanceController::class, 'export'])
        ->name('attendances.export');
    Route::resource('attendances', \App\Http\Controllers\Admin\AttendanceController::class);

    // Persetujuan Izin & Sakit Siswa
    Route::get('attendance-requests', [\App\Http\Controllers\Admin\AttendanceRequestController::class, 'index'])
        ->name('attendance-requests.index');
    Route::get('attendance-requests/{attendanceRequest}', [\App\Http\Controllers\Admin\AttendanceRequestController::class, 'show'])
        ->name('attendance-requests.show');
    Route::post('attendance-requests/{attendanceRequest}/approve', [\App\Http\Controllers\Admin\AttendanceRequestController::class, 'approve'])
        ->name('attendance-requests.approve');
    Route::post('attendance-requests/{attendanceRequest}/reject', [\App\Http\Controllers\Admin\AttendanceRequestController::class, 'reject'])
        ->name('attendance-requests.reject');

    // Face Management
    Route::get('face-profiles', [\App\Http\Controllers\Admin\FaceProfileController::class, 'index'])
        ->name('face-profiles.index');
    Route::get('face-profiles/{faceProfile}', [\App\Http\Controllers\Admin\FaceProfileController::class, 'show'])
        ->name('face-profiles.show');
    Route::post('face-profiles/{faceProfile}/review', [\App\Http\Controllers\Admin\FaceProfileController::class, 'review'])
        ->name('face-profiles.review');
    Route::get('face-embeddings/{embedding}/image', [\App\Http\Controllers\Admin\FaceProfileController::class, 'image'])
        ->name('face-profiles.image');
});

// =========================================================================
// ROUTE GROUP: SISWA
// =========================================================================
Route::middleware(['auth', 'verified', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])
        ->name('dashboard');

    // Riwayat Presensi
    Route::get('attendance/history', [\App\Http\Controllers\Student\AttendanceController::class, 'history'])
        ->name('attendance.history');

    // Face Enrollment
    Route::get('face-enrollment', [\App\Http\Controllers\Student\FaceEnrollmentController::class, 'index'])
        ->name('face-enrollment.index');
    Route::get('face-enrollment/capture', [\App\Http\Controllers\Student\FaceEnrollmentController::class, 'create'])
        ->name('face-enrollment.capture');
    Route::post('face-enrollment', [\App\Http\Controllers\Student\FaceEnrollmentController::class, 'store'])
        ->name('face-enrollment.store');
    Route::get('face-enrollment/{id}', [\App\Http\Controllers\Student\FaceEnrollmentController::class, 'show'])
        ->name('face-enrollment.show');
});

// =========================================================================
// ROUTE GROUP: ORANG TUA
// =========================================================================
Route::middleware(['auth', 'verified', 'role:orang_tua'])->prefix('orangtua')->name('orangtua.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Parent\DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/attendance', [\App\Http\Controllers\Parent\AttendanceController::class, 'index'])
        ->name('attendance.index');

    // Pengajuan Izin / Sakit / Dispensasi
    Route::get('/requests', [\App\Http\Controllers\Parent\AttendanceRequestController::class, 'index'])
        ->name('requests.index');
    Route::get('/requests/create', [\App\Http\Controllers\Parent\AttendanceRequestController::class, 'create'])
        ->name('requests.create');
    Route::post('/requests', [\App\Http\Controllers\Parent\AttendanceRequestController::class, 'store'])
        ->name('requests.store');
});

// =========================================================================
// FORMULIR PENGISIAN SISWA & WALI (MANDIRI / PUBLIK / DIBAGIKAN)
// =========================================================================
Route::get('/form-siswa/{token?}', [\App\Http\Controllers\PublicStudentFormController::class, 'show'])
    ->name('public.student-form');
Route::post('/form-siswa', [\App\Http\Controllers\PublicStudentFormController::class, 'submit'])
    ->name('public.student-form.submit');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';