<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Major;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolClass::with(['major', 'homeroomTeacher'])->withCount('students');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        if ($request->filled('major_id')) {
            $query->where('major_id', $request->major_id);
        }

        $classes = $query->latest()->paginate(10)->withQueryString();
        $majors = Major::orderBy('name')->get();

        return view('admin.classes.index', compact('classes', 'majors'));
    }

    public function create()
    {
        $majors = Major::orderBy('name')->get();
        $teachers = Teacher::active()->orderBy('name')->get();
        return view('admin.classes.create', compact('majors', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:classes,code',
            'major_id' => 'required|exists:majors,id',
            'grade' => 'required|integer|in:10,11,12',
            'teacher_id' => 'nullable|exists:teachers,id',
            'description' => 'nullable|string',
        ]);

        SchoolClass::create($validated);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(SchoolClass $class)
    {
        $class->load([
            'major',
            'homeroomTeacher',
            'students.attendances' => function ($q) {
                $q->where('date', now('Asia/Jakarta')->format('Y-m-d'));
            }
        ]);
        return view('admin.classes.show', compact('class'));
    }

    public function edit(SchoolClass $class)
    {
        $majors = Major::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();
        return view('admin.classes.edit', compact('class', 'majors', 'teachers'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:classes,code,' . $class->id,
            'major_id' => 'required|exists:majors,id',
            'grade' => 'required|integer|in:10,11,12',
            'teacher_id' => 'nullable|exists:teachers,id',
            'description' => 'nullable|string',
        ]);

        $class->update($validated);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}