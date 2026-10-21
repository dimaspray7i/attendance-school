@extends('layouts.app')

@section('title', $major->name)

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.majors.index') }}"
               class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
                <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Detail Jurusan</p>
                <h1 class="text-2xl font-black text-brand-dark">{{ $major->name }}</h1>
            </div>
        </div>
        <a href="{{ route('admin.majors.edit', $major) }}"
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
                <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-4">Informasi Jurusan</p>
                <div class="space-y-3">
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Kode Jurusan</p>
                        <p class="text-xs font-mono font-bold text-brand-dark mt-0.5">{{ $major->code }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Nama Lengkap</p>
                        <p class="text-xs font-bold text-brand-dark mt-0.5">{{ $major->name }}</p>
                    </div>
                    @if($major->description)
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Deskripsi</p>
                        <p class="text-xs text-brand-dark mt-0.5 leading-relaxed">{{ $major->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Classes under this major --}}
        <div class="lg:col-span-2">
            <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Kelas Terkait</p>
                    <span class="text-xs font-bold text-brand-muted">{{ $major->classes->count() }} kelas</span>
                </div>

                @if($major->classes->count() > 0)
                    <div class="space-y-3">
                        @foreach($major->classes as $class)
                            <div class="flex items-center justify-between p-4 rounded-2xl bg-brand-bg border border-brand-border">
                                <div>
                                    <p class="text-sm font-black text-brand-dark">{{ $class->name }}</p>
                                    <p class="text-xs text-brand-muted mt-0.5">
                                        Tingkat {{ $class->grade }} · Kode: {{ $class->code }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-bold text-brand-muted">{{ $class->students()->count() }} siswa</span>
                                    <a href="{{ route('admin.classes.show', $class) }}"
                                       class="text-xs font-black text-brand-purple hover:underline">
                                        Lihat →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10">
                        <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-brand-muted">Belum ada kelas untuk jurusan ini</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
