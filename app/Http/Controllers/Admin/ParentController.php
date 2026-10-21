<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ParentController extends Controller
{
    public function index(Request $request)
    {
        $query = ParentProfile::with(['user', 'students.schoolClass']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('email', 'like', "%{$search}%")
                         ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }

        $parents = $query->latest()->paginate(15)->withQueryString();
        return view('admin.parents.index', compact('parents'));
    }

    public function create()
    {
        $students = Student::with('schoolClass')->active()->get();
        return view('admin.parents.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'          => 'nullable|string|max:50|unique:parents,nik',
            'full_name'    => 'required|string|max:255',
            'relationship' => 'required|in:ayah,ibu,wali,kakek,nenek,lainnya',
            'phone'        => 'required|string|max:20',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|string|min:8',
            'address'      => 'nullable|string',
            'occupation'   => 'nullable|string|max:100',
            'student_ids'  => 'required|array|min:1',
            'student_ids.*'=> 'exists:students,id',
        ]);

        DB::transaction(function () use ($validated) {
            // Create user account
            $user = User::create([
                'name'     => $validated['full_name'],
                'email'    => $validated['email'],
                'username' => !empty($validated['nik']) ? $validated['nik'] : null,
                'password' => Hash::make($validated['password']),
                'role'     => 'orang_tua',
            ]);

            // Create parent record
            $parent = ParentProfile::create([
                'user_id'      => $user->id,
                'nik'          => $validated['nik'] ?? null,
                'full_name'    => $validated['full_name'],
                'relationship' => $validated['relationship'],
                'phone'        => $validated['phone'],
                'email'        => $validated['email'],
                'address'      => $validated['address'] ?? null,
                'occupation'   => $validated['occupation'] ?? null,
            ]);

            // Attach students & update students parent_nik if available
            $parent->students()->attach($validated['student_ids']);
            if (!empty($validated['nik'])) {
                Student::whereIn('id', $validated['student_ids'])
                    ->whereNull('parent_nik')
                    ->update(['parent_nik' => $validated['nik']]);
            }
        });

        return redirect()->route('admin.parents.index')
            ->with('success', 'Orang tua / wali berhasil ditambahkan.');
    }

    public function show(ParentProfile $parent)
    {
        $parent->load(['user', 'students.schoolClass']);
        return view('admin.parents.show', compact('parent'));
    }

    public function edit(ParentProfile $parent)
    {
        $students = Student::with('schoolClass')->active()->get();
        return view('admin.parents.edit', compact('parent', 'students'));
    }

    public function update(Request $request, ParentProfile $parent)
    {
        $validated = $request->validate([
            'nik'          => 'nullable|string|max:50|unique:parents,nik,' . $parent->id,
            'full_name'    => 'required|string|max:255',
            'relationship' => 'required|in:ayah,ibu,wali,kakek,nenek,lainnya',
            'phone'        => 'required|string|max:20',
            'address'      => 'nullable|string',
            'occupation'   => 'nullable|string|max:100',
            'student_ids'  => 'required|array|min:1',
            'student_ids.*'=> 'exists:students,id',
        ]);

        DB::transaction(function () use ($validated, $parent) {
            $parent->update([
                'nik'          => $validated['nik'] ?? null,
                'full_name'    => $validated['full_name'],
                'relationship' => $validated['relationship'],
                'phone'        => $validated['phone'],
                'address'      => $validated['address'] ?? null,
                'occupation'   => $validated['occupation'] ?? null,
            ]);

            // Sync students
            $parent->students()->sync($validated['student_ids']);

            // Update user name and username if NIK provided
            if ($parent->user) {
                $userUpdates = ['name' => $validated['full_name']];
                if (!empty($validated['nik'])) {
                    $userUpdates['username'] = $validated['nik'];
                }
                $parent->user->update($userUpdates);
            }

            // Sync students parent_nik
            if (!empty($validated['nik'])) {
                Student::whereIn('id', $validated['student_ids'])
                    ->update(['parent_nik' => $validated['nik']]);
            }
        });

        return redirect()->route('admin.parents.index')
            ->with('success', 'Data orang tua / wali berhasil diperbarui.');
    }

    public function destroy(ParentProfile $parent)
    {
        DB::transaction(function () use ($parent) {
            $parent->students()->detach();
            if ($parent->user) {
                $parent->user->delete();
            }
            $parent->delete();
        });

        return redirect()->route('admin.parents.index')
            ->with('success', 'Orang tua / wali berhasil dihapus.');
    }
}