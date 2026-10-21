@extends('layouts.app')

@section('title', 'Tahun Ajaran')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Pengaturan</p>
            <h1 class="text-2xl font-black text-brand-dark">Tahun Ajaran</h1>
        </div>
        <a href="{{ route('admin.academic-years.create') }}"
           class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-5 py-2.5 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Tahun Ajaran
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
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Daftar Tahun Ajaran</p>
            <span class="text-xs text-brand-muted font-bold">{{ $years->total() }} data</span>
        </div>

        @if($years->count() > 0)
            <table class="w-full">
                <thead class="bg-brand-bg">
                    <tr>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Nama / Periode</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Rentang Tanggal</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-wider text-brand-muted">Status</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-wider text-brand-muted">Jumlah Siswa</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @foreach($years as $year)
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.academic-years.show', $year) }}"
                                   class="text-xs font-black text-brand-dark hover:text-brand-primary transition-colors">
                                    {{ $year->name }}
                                </a>
                                <p class="text-[10px] text-brand-muted mt-0.5">Tahun: {{ $year->start_year }}/{{ $year->end_year }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-dark">
                                {{ $year->start_date ? $year->start_date->format('d M Y') : '-' }} s/d {{ $year->end_date ? $year->end_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($year->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-wider px-3 py-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-gray-100 text-gray-500 text-[10px] font-black uppercase tracking-wider px-3 py-1">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-xs font-black text-brand-dark">{{ $year->students()->count() }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.academic-years.show', $year) }}"
                                       class="text-[10px] font-black text-brand-purple hover:underline">Detail</a>
                                    <a href="{{ route('admin.academic-years.edit', $year) }}"
                                       class="text-[10px] font-black text-brand-primary hover:underline">Edit</a>
                                    <form action="{{ route('admin.academic-years.destroy', $year) }}" method="POST"
                                          onsubmit="return confirm('Hapus tahun ajaran {{ $year->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-[10px] font-black text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($years->hasPages())
                <div class="px-6 py-4 border-t border-brand-border">
                    {{ $years->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-16">
                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-brand-muted">Belum ada tahun ajaran</p>
                <a href="{{ route('admin.academic-years.create') }}"
                   class="mt-4 inline-block bg-brand-primary text-white font-black text-xs rounded-2xl px-6 py-2.5">
                    Tambah Tahun Ajaran Baru
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
