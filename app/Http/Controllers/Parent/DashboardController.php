<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $parent = $request->user()->parent;

        if (!$parent) {
            return view('parent.dashboard', [
                'parent' => null,
                'children' => collect(),
            ]);
        }

        $today = now()->format('Y-m-d');
        $children = $parent->students()
            ->with([
                'schoolClass.major',
                'schoolClass.homeroomTeacher',
                'attendanceToday',
                'attendances' => function ($q) {
                    $q->latest('date')->take(5);
                }
            ])
            ->get()
            ->map(function ($child) {
                $total = $child->attendances()->count();
                $hadir = $child->attendances()->whereIn('status', ['hadir', 'terlambat'])->count();
                $child->attendance_rate = $total > 0 ? round(($hadir / $total) * 100, 1) : 100;
                return $child;
            });

        return view('parent.dashboard', compact('parent', 'children', 'today'));
    }
}
