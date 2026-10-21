@extends('layouts.app')

@section('title', 'Manajemen Kelas')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Manajemen</p>
            <h1 class="text-2xl font-black text-brand-dark">Kelas</h1>
        </div>
        <a href="{{ route('admin.classes.create') }}"
           class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-5 py-2.5 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kelas
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-xs font-bold text-emerald-700">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-3.5 text-xs font-bold text-red-700">
            ✗ {{ session('error') }}
        </div>
    @endif

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.classes.index') }}" class="rounded-3xl bg-white border border-brand-border shadow-sm p-5">
        <div class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama / kode kelas..."
                   class="flex-1 min-w-[180px] text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">

            <select name="grade"
                    class="text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                <option value="">Semua Tingkat</option>
                <option value="10" {{ request('grade') == '10' ? 'selected' : '' }}>Kelas 10</option>
                <option value="11" {{ request('grade') == '11' ? 'selected' : '' }}>Kelas 11</option>
                <option value="12" {{ request('grade') == '12' ? 'selected' : '' }}>Kelas 12</option>
            </select>

            <select name="major_id"
                    class="text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                <option value="">Semua Jurusan</option>
                @foreach($majors as $major)
                    <option value="{{ $major->id }}" {{ request('major_id') == $major->id ? 'selected' : '' }}>
                        {{ $major->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="bg-brand-dark text-white font-black text-xs rounded-xl px-5 py-2.5 hover:opacity-80 transition-opacity">
                Filter
            </button>
            @if(request()->hasAny(['search','grade','major_id']))
                <a href="{{ route('admin.classes.index') }}"
                   class="bg-brand-bg text-brand-muted font-black text-xs rounded-xl px-5 py-2.5 hover:bg-brand-border transition-colors">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Table --}}
    <div class="rounded-3xl bg-white border border-brand-border shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-brand-border flex items-center justify-between">
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Daftar Kelas</p>
            <span class="text-xs text-brand-muted font-bold">{{ $classes->total() }} kelas ditemukan</span>
        </div>

        @if($classes->count() > 0)
            <table class="w-full">
                <thead class="bg-brand-bg">
                    <tr>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Nama Kelas</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Kode</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Tingkat</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Jurusan</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Wali Kelas</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-wider text-brand-muted">Siswa</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @foreach($classes as $class)
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.classes.show', $class) }}"
                                   class="text-xs font-black text-brand-dark hover:text-brand-primary transition-colors">
                                    {{ $class->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-brand-muted font-mono">{{ $class->code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="rounded-full bg-brand-purple/10 text-brand-purple text-[10px] font-black uppercase tracking-wider px-2.5 py-1">
                                    Kelas {{ $class->grade }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-dark">
                                {{ $class->major->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-dark">
                                @if($class->homeroomTeacher)
                                    {{ $class->homeroomTeacher->name }}
                                @else
                                    <span class="text-brand-muted">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-xs font-black text-brand-dark">{{ $class->students_count }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.classes.show', $class) }}"
                                       class="text-[10px] font-black text-brand-purple hover:underline">Detail</a>
                                    <a href="{{ route('admin.classes.edit', $class) }}"
                                       class="text-[10px] font-black text-brand-primary hover:underline">Edit</a>
                                    <form action="{{ route('admin.classes.destroy', $class) }}" method="POST"
                                          onsubmit="return confirm('Hapus kelas {{ $class->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-[10px] font-black text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($classes->hasPages())
                <div class="px-6 py-4 border-t border-brand-border">
                    {{ $classes->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-16">
                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-brand-muted">Tidak ada kelas ditemukan</p>
                <a href="{{ route('admin.classes.create') }}"
                   class="mt-4 inline-block bg-brand-primary text-white font-black text-xs rounded-2xl px-6 py-2.5">
                    Tambah Kelas Pertama
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
