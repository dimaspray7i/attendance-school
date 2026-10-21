@extends('layouts.app')

@section('title', $parent->full_name)

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.parents.index') }}"
               class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
                <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Detail Orang Tua / Wali</p>
                <h1 class="text-2xl font-black text-brand-dark">{{ $parent->full_name }}</h1>
            </div>
        </div>
        <a href="{{ route('admin.parents.edit', $parent) }}"
           class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-5 py-2.5 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
            Edit
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Profil Card --}}
        <div class="space-y-4">
            <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6 text-center">
                <div class="w-20 h-20 rounded-full bg-brand-lime/20 flex items-center justify-center mx-auto mb-4 border border-brand-lime">
                    <span class="text-2xl font-black text-brand-dark">{{ strtoupper(substr($parent->full_name, 0, 1)) }}</span>
                </div>
                <h2 class="text-base font-black text-brand-dark">{{ $parent->full_name }}</h2>
                <span class="inline-block mt-1 rounded-full bg-brand-lime/30 text-lime-900 border border-brand-lime text-[10px] font-black uppercase tracking-wider px-3 py-1">
                    {{ ucfirst($parent->relationship) }}
                </span>

                <div class="mt-6 text-left border-t border-brand-border pt-4 space-y-3">
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Email Akun</p>
                        <p class="text-xs font-bold text-brand-dark mt-0.5">{{ $parent->email }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Telepon / WhatsApp</p>
                        <p class="text-xs font-bold text-brand-dark mt-0.5">{{ $parent->phone }}</p>
                    </div>
                    @if($parent->occupation)
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Pekerjaan</p>
                        <p class="text-xs font-bold text-brand-dark mt-0.5">{{ $parent->occupation }}</p>
                    </div>
                    @endif
                    @if($parent->address)
                    <div>
                        <p class="text-[10px] font-bold text-brand-muted uppercase tracking-wider">Alamat</p>
                        <p class="text-xs text-brand-dark mt-0.5 leading-relaxed">{{ $parent->address }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Siswa / Anak yang Dinaungi --}}
        <div class="lg:col-span-2">
            <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Anak / Siswa yang Dinaungi</p>
                    <span class="text-xs font-bold text-brand-muted">{{ $parent->students->count() }} siswa</span>
                </div>

                @if($parent->students->count() > 0)
                    <div class="space-y-3">
                        @foreach($parent->students as $student)
                            <div class="flex items-center justify-between p-4 rounded-2xl bg-brand-bg border border-brand-border">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-brand-purple/10 flex items-center justify-center">
                                        <span class="text-xs font-black text-brand-purple">{{ strtoupper(substr($student->full_name, 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-brand-dark">{{ $student->full_name }}</p>
                                        <p class="text-[10px] text-brand-muted mt-0.5">NIS: {{ $student->nis }} · {{ $student->schoolClass->name ?? '-' }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.students.show', $student) }}"
                                   class="text-xs font-black text-brand-purple hover:underline">
                                    Detail Siswa →
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10">
                        <p class="text-xs font-bold text-brand-muted">Belum ada siswa yang ditautkan ke orang tua ini</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
