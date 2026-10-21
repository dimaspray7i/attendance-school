@extends('layouts.app')

@section('title', 'Manajemen Orang Tua / Wali')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1">
            <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Master Data</span>
            <h1 class="text-2xl sm:text-3xl font-black text-brand-dark tracking-tight">Orang Tua / Wali Murid</h1>
            <p class="text-xs sm:text-sm text-brand-muted">Kelola data wali, NIK de-duplikasi, akun portal wali, dan keterkaitan siswa.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white hover:bg-gray-100 text-brand-dark font-black text-xs sm:text-sm border border-brand-border transition-all">
                <span>Daftar Siswa + Wali</span>
            </a>
            <a href="{{ route('admin.parents.create') }}"
               class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs sm:text-sm rounded-2xl px-5 py-3 shadow-md shadow-brand-primary/20 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Wali Baru</span>
            </a>
        </div>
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

    {{-- Filter / Search Bar --}}
    <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
        <form method="GET" action="{{ route('admin.parents.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <label for="search" class="block text-[11px] font-bold text-brand-muted mb-1">Cari NIK / Nama Wali / No. HP / Email</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       placeholder="Ketik NIK, nama wali, atau nomor kontak..."
                       class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
            </div>
            <div class="flex items-end gap-2 shrink-0">
                <button type="submit" class="py-2.5 px-5 rounded-xl bg-brand-dark hover:bg-black text-white font-extrabold text-xs transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.parents.index') }}" class="py-2.5 px-3.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-bold text-xs transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="rounded-3xl bg-white border border-brand-border shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-brand-border flex items-center justify-between">
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Daftar Orang Tua / Wali Terdaftar</p>
            <span class="text-xs text-brand-muted font-bold">Total: {{ $parents->total() }} akun</span>
        </div>

        @if($parents->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-brand-bg text-brand-muted font-black uppercase text-[10px] tracking-wider border-b border-brand-border">
                        <tr>
                            <th class="px-6 py-4">NIK & Akun Login</th>
                            <th class="px-6 py-4">Nama & Kontak</th>
                            <th class="px-6 py-4">Hubungan</th>
                            <th class="px-6 py-4">Pekerjaan</th>
                            <th class="px-6 py-4">Siswa / Anak Terhubung</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @foreach($parents as $parent)
                            <tr class="hover:bg-brand-bg/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-mono font-bold text-brand-dark text-xs">{{ $parent->nik ?? '-' }}</div>
                                    <div class="text-[10px] text-brand-muted mt-0.5">
                                        @if($parent->user)
                                            <span class="text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded font-bold">
                                                User: {{ $parent->user->username ?? $parent->nik ?? $parent->user->email }}
                                            </span>
                                        @else
                                            <span class="text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded font-bold">Tanpa akun portal</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.parents.show', $parent) }}"
                                       class="text-xs font-black text-brand-dark hover:text-brand-primary transition-colors">
                                        {{ $parent->full_name }}
                                    </a>
                                    <div class="text-[11px] text-brand-muted space-y-0.5 mt-0.5">
                                        <div>{{ $parent->phone ?? '-' }}</div>
                                        <div class="text-gray-400 text-[10px]">{{ $parent->user->email ?? $parent->email ?? '-' }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-brand-lime/30 text-lime-900 border border-brand-lime text-[10px] font-black uppercase tracking-wider px-2.5 py-1">
                                        {{ ucfirst($parent->relationship) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-brand-dark">
                                    {{ $parent->occupation ?: '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse($parent->students as $student)
                                            <a href="{{ route('admin.students.show', $student) }}"
                                               class="inline-flex items-center gap-1 bg-brand-bg hover:bg-brand-border border border-brand-border text-brand-dark text-[10px] font-bold rounded-lg px-2 py-0.5 transition-colors"
                                               title="NIS: {{ $student->nis }} &bull; {{ $student->schoolClass->name ?? '' }}">
                                                <span>{{ $student->full_name }}</span>
                                                <span class="text-gray-400 font-normal">({{ $student->nis }})</span>
                                            </a>
                                        @empty
                                            <span class="text-[10px] text-brand-muted italic">Belum ada siswa terhubung</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.parents.show', $parent) }}"
                                           class="p-1.5 text-gray-500 hover:text-brand-dark hover:bg-gray-100 rounded-lg transition-colors" title="Lihat Profil">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a href="{{ route('admin.parents.edit', $parent) }}"
                                           class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.parents.destroy', $parent) }}" method="POST"
                                              onsubmit="return confirm('Hapus orang tua {{ $parent->full_name }}? Akun login juga akan dihapus.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($parents->hasPages())
                <div class="px-6 py-4 border-t border-brand-border">
                    {{ $parents->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-16">
                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-brand-muted">Belum ada akun orang tua / wali ditemukan</p>
                <a href="{{ route('admin.parents.create') }}"
                   class="mt-4 inline-block bg-brand-primary text-white font-black text-xs rounded-2xl px-6 py-2.5">
                    Tambah Orang Tua Pertama
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
