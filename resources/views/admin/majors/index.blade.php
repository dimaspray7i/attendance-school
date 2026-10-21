@extends('layouts.app')

@section('title', 'Manajemen Jurusan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Manajemen</p>
            <h1 class="text-2xl font-black text-brand-dark">Jurusan</h1>
        </div>
        <a href="{{ route('admin.majors.create') }}"
           class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-5 py-2.5 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Jurusan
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

    {{-- Table --}}
    <div class="rounded-3xl bg-white border border-brand-border shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-brand-border flex items-center justify-between">
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Daftar Jurusan</p>
            <span class="text-xs text-brand-muted font-bold">{{ $majors->total() }} jurusan</span>
        </div>

        @if($majors->count() > 0)
            <table class="w-full">
                <thead class="bg-brand-bg">
                    <tr>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Nama Jurusan</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Kode</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Deskripsi</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-wider text-brand-muted">Total Kelas</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @foreach($majors as $major)
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.majors.show', $major) }}"
                                   class="text-xs font-black text-brand-dark hover:text-brand-primary transition-colors">
                                    {{ $major->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-brand-muted font-mono bg-brand-bg px-2.5 py-1 rounded-lg border border-brand-border">{{ $major->code }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-dark max-w-xs truncate">
                                {{ $major->description ?: '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-xs font-black text-brand-purple bg-brand-purple/10 px-2.5 py-1 rounded-full">{{ $major->classes()->count() }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.majors.show', $major) }}"
                                       class="text-[10px] font-black text-brand-purple hover:underline">Detail</a>
                                    <a href="{{ route('admin.majors.edit', $major) }}"
                                       class="text-[10px] font-black text-brand-primary hover:underline">Edit</a>
                                    <form action="{{ route('admin.majors.destroy', $major) }}" method="POST"
                                          onsubmit="return confirm('Hapus jurusan {{ $major->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-[10px] font-black text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($majors->hasPages())
                <div class="px-6 py-4 border-t border-brand-border">
                    {{ $majors->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-16">
                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-brand-muted">Tidak ada data jurusan</p>
                <a href="{{ route('admin.majors.create') }}"
                   class="mt-4 inline-block bg-brand-primary text-white font-black text-xs rounded-2xl px-6 py-2.5">
                    Tambah Jurusan Pertama
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
