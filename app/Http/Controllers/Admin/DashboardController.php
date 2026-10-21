<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\FaceProfile;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\AttendanceAnalyticsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected AttendanceAnalyticsService $analyticsService
    ) {}

    public function index()
    {
        $today = now('Asia/Jakarta')->format('Y-m-d');
        $currentTime = now('Asia/Jakarta')->format('H:i:s');

        // Master stats
        $totalStudents = Student::active()->count();
        $totalTeachers = Teacher::active()->count();
        $totalClasses = SchoolClass::count();
        $totalMajors = Major::count();
        $activeAcademicYear = AcademicYear::active()->first();
        $totalApprovedFaces = FaceProfile::where('status', 'approved')->count();

        // Today's attendance stats
        $todayAttendances = Attendance::where('date', $today)->get();
        $countHadir = $todayAttendances->where('status', 'hadir')->count();
        $countTerlambat = $todayAttendances->where('status', 'terlambat')->count();
        $countIzin = $todayAttendances->where('status', 'izin')->count();
        $countSakit = $todayAttendances->where('status', 'sakit')->count();
        $countDispensasi = $todayAttendances->where('status', 'dispensasi')->count();
        $countAlpa = $todayAttendances->where('status', 'alpa')->count();
        $totalRecorded = $todayAttendances->count();
        $countBelumAbsen = max(0, $totalStudents - $totalRecorded);
        $present = $countHadir + $countTerlambat;

        $attendanceRate = $totalStudents > 0 
            ? round(($present / $totalStudents) * 100, 1)
            : 0;

        $todayAttendance = [
            'rate'           => $attendanceRate,
            'present'        => $present,
            'total_students' => $totalStudents,
            'hadir'          => $countHadir,
            'terlambat'      => $countTerlambat,
            'izin'           => $countIzin,
            'sakit'          => $countSakit,
            'dispensasi'     => $countDispensasi,
            'alpa'           => $countAlpa,
            'belum_absen'    => $countBelumAbsen,
        ];

        // Active session today
        $activeSession = \App\Models\AttendanceSession::where('date', $today)
            ->where('is_active', true)
            ->whereTime('start_time', '<=', $currentTime)
            ->whereTime('end_time', '>=', $currentTime)
            ->with('schoolClass')
            ->first();

        if (!$activeSession) {
            $activeSession = \App\Models\AttendanceSession::where('date', $today)
                ->where('is_active', true)
                ->with('schoolClass')
                ->latest('id')
                ->first();
        }

        $isSessionOpen = $activeSession ? $activeSession->isOpenAt($currentTime) : false;

        // Recent activity: 6 latest attendances today
        $recentAttendances = Attendance::with(['student.schoolClass.major'])
            ->where('date', $today)
            ->latest('time')
            ->take(6)
            ->get();

        // Class breakdown summary (top 6 classes)
        $classAttendanceRate = SchoolClass::withCount('students')
            ->with(['students.attendances' => function ($q) use ($today) {
                $q->where('date', $today);
            }])
            ->take(6)
            ->get()
            ->map(function ($cls) {
                $presentCount = 0;
                foreach ($cls->students as $st) {
                    if ($st->attendances->isNotEmpty() && in_array($st->attendances->first()->status, ['hadir', 'terlambat'])) {
                        $presentCount++;
                    }
                }
                $cls->present_count = $presentCount;
                $cls->rate = $cls->students_count > 0 ? round(($presentCount / $cls->students_count) * 100) : 0;
                return $cls;
            });

        $classesSummary = $classAttendanceRate;

        // Face profile pending reviews count
        $pendingFaceReviews = FaceProfile::pending()->count();

        // AI-Assisted Smart Insights & Attendance Anomaly Analytics
        $aiInsights = $this->analyticsService->getSmartActionableInsights($today);

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalMajors',
            'activeAcademicYear',
            'totalApprovedFaces',
            'todayAttendance',
            'activeSession',
            'isSessionOpen',
            'countHadir',
            'countTerlambat',
            'countIzin',
            'countSakit',
            'countDispensasi',
            'countAlpa',
            'countBelumAbsen',
            'attendanceRate',
            'recentAttendances',
            'classAttendanceRate',
            'classesSummary',
            'pendingFaceReviews',
            'aiInsights',
            'today'
        ));
    }
}
