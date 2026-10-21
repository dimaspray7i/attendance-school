<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $student = $user->student;

        if (!$student) {
            return view('student.dashboard', [
                'student' => null,
                'attendanceToday' => null,
                'stats' => null,
                'recentAttendances' => collect(),
                'faceProfile' => null,
            ]);
        }

        $student->load(['schoolClass.major', 'schoolClass.homeroomTeacher', 'academicYear', 'faceProfile']);

        $today = now()->format('Y-m-d');
        $attendanceToday = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        // Statistik kehadiran pribadi
        $totalDays = Attendance::where('student_id', $student->id)->count();
        $countHadir = Attendance::where('student_id', $student->id)->where('status', 'hadir')->count();
        $countTerlambat = Attendance::where('student_id', $student->id)->where('status', 'terlambat')->count();
        $countIzin = Attendance::where('student_id', $student->id)->where('status', 'izin')->count();
        $countSakit = Attendance::where('student_id', $student->id)->where('status', 'sakit')->count();
        $countAlpa = Attendance::where('student_id', $student->id)->where('status', 'alpa')->count();

        $percentage = $totalDays > 0 
            ? round((($countHadir + $countTerlambat) / $totalDays) * 100, 1)
            : 100;

        $stats = [
            'total' => $totalDays,
            'hadir' => $countHadir,
            'terlambat' => $countTerlambat,
            'izin' => $countIzin,
            'sakit' => $countSakit,
            'alpa' => $countAlpa,
            'rate' => $percentage,
        ];

        $recentAttendances = Attendance::where('student_id', $student->id)
            ->latest('date')
            ->latest('time')
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'student',
            'attendanceToday',
            'stats',
            'recentAttendances'
        ));
    }
}
