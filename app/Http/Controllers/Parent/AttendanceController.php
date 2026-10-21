<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $parent = $request->user()->parent;

        if (!$parent) {
            return redirect()->route('orangtua.dashboard')
                ->with('error', 'Profil orang tua tidak ditemukan.');
        }

        $children = $parent->students()->with('schoolClass')->get();
        $selectedStudentId = $request->input('student_id', $children->first()?->id);

        $selectedStudent = $children->firstWhere('id', $selectedStudentId);

        $attendances = collect();
        $stats = [
            'total' => 0, 'hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0
        ];

        if ($selectedStudent) {
            $query = Attendance::where('student_id', $selectedStudent->id);

            if ($request->filled('month')) {
                $query->where('date', 'like', "{$request->month}%");
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $attendances = $query->latest('date')->latest('time')->paginate(15)->withQueryString();

            $stats = [
                'total' => Attendance::where('student_id', $selectedStudent->id)->count(),
                'hadir' => Attendance::where('student_id', $selectedStudent->id)->where('status', 'hadir')->count(),
                'terlambat' => Attendance::where('student_id', $selectedStudent->id)->where('status', 'terlambat')->count(),
                'izin' => Attendance::where('student_id', $selectedStudent->id)->where('status', 'izin')->count(),
                'sakit' => Attendance::where('student_id', $selectedStudent->id)->where('status', 'sakit')->count(),
                'alpa' => Attendance::where('student_id', $selectedStudent->id)->where('status', 'alpa')->count(),
            ];
        }

        return view('parent.attendance.index', compact(
            'children',
            'selectedStudent',
            'attendances',
            'stats'
        ));
    }
}
