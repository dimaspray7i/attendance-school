@extends('layouts.app')

@section('title', $academicYear->name)

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.academic-years.index') }}"
               class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
                <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Detail Tahun Ajaran</p>
                <h1 class="text-2xl font-black text-brand-dark">{{ $academicYear->name }}</h1>
            </div>
        </div>
        <a href="{{ route('admin.academic-years.edit', $academicYear) }}"
           class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-5 py-2.5 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
            Edit
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Info Card --}}
        <div class="space-y-4">
            <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-4">Informasi Periode</p>
                <div class="space-y-3">
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Status</p>
                        <div class="mt-1">
                            @if($academicYear->is_active)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-wider px-3 py-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Aktif Saat Ini
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-gray-100 text-gray-500 text-[10px] font-black uppercase tracking-wider px-3 py-1">
                                    Tidak Aktif
                                </span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Tahun</p>
                        <p class="text-xs font-bold text-brand-dark mt-0.5">{{ $academicYear->start_year }} - {{ $academicYear->end_year }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Rentang Tanggal</p>
                        <p class="text-xs font-bold text-brand-dark mt-0.5">
                            {{ $academicYear->start_date ? $academicYear->start_date->format('d M Y') : '-' }} s/d {{ $academicYear->end_date ? $academicYear->end_date->format('d M Y') : '-' }}
                        </p>
                    </div>
                    @if($academicYear->description)
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Keterangan</p>
                        <p class="text-xs text-brand-dark mt-0.5 leading-relaxed">{{ $academicYear->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Students enrolled --}}
        <div class="lg:col-span-2">
            <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Siswa Terdaftar</p>
                    <span class="text-xs font-bold text-brand-muted">{{ $academicYear->students()->count() }} siswa</span>
                </div>

                @if($academicYear->students()->count() > 0)
                    <div class="divide-y divide-brand-border">
                        @foreach($academicYear->students()->with('schoolClass')->take(10)->get() as $student)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-black text-brand-dark">{{ $student->full_name }}</p>
                                    <p class="text-[10px] text-brand-muted">NIS: {{ $student->nis }} · {{ $student->schoolClass->name ?? '-' }}</p>
                                </div>
                                <a href="{{ route('admin.students.show', $student) }}"
                                   class="text-xs font-black text-brand-purple hover:underline">
                                    Detail →
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @if($academicYear->students()->count() > 10)
                        <p class="text-[10px] text-brand-muted mt-3 text-center">Menampilkan 10 dari {{ $academicYear->students()->count() }} siswa</p>
                    @endif
                @else
                    <div class="text-center py-10">
                        <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-brand-muted">Belum ada siswa yang terhubung dengan tahun ajaran ini</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
