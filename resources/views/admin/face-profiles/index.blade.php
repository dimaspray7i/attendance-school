@extends('layouts.app')

@section('title', 'Manajemen Face Profile Siswa')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Biometrik Wajah</span>
            <h1 class="text-2xl sm:text-3xl font-black text-brand-dark tracking-tight">Review Face Profile Siswa</h1>
            <p class="text-xs sm:text-sm text-brand-muted mt-1">Verifikasi dan kelola profil biometrik wajah siswa untuk presensi otomatis.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.attendance.camera') }}" class="px-4 py-2.5 rounded-2xl bg-brand-lime text-brand-dark font-black text-xs shadow-sm hover:opacity-90 transition-opacity">
                Buka Kamera Presensi &rarr;
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-brand-border shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-brand-muted">Total Profil</span>
            <div class="text-2xl font-black text-brand-dark mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-amber-50 p-4 rounded-2xl border border-amber-200 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-amber-700">Pending Review</span>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-emerald-50 p-4 rounded-2xl border border-emerald-200 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Disetujui</span>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['approved'] }}</div>
        </div>
        <div class="bg-rose-50 p-4 rounded-2xl border border-rose-200 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-rose-700">Ditolak</span>
            <div class="text-2xl font-black text-rose-700 mt-1">{{ $stats['rejected'] }}</div>
        </div>
        <div class="bg-purple-50 p-4 rounded-2xl border border-purple-200 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-purple-700">Perlu Re-Enroll</span>
            <div class="text-2xl font-black text-purple-700 mt-1">{{ $stats['re_enroll'] }}</div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
        <div class="p-5 border-b border-brand-border flex items-center justify-between">
            <h3 class="text-sm font-black text-brand-dark">Daftar Pendaftaran Wajah</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-brand-border bg-brand-bg text-brand-muted uppercase tracking-wider font-extrabold text-[10px]">
                        <th class="py-3.5 px-4">Siswa</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4 text-center">Sampel</th>
                        <th class="py-3.5 px-4 text-center">Skor Kualitas</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4">Tanggal Daftar</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/60">
                    @forelse($profiles as $profile)
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="font-bold text-brand-dark">{{ $profile->student->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-brand-muted">NIS: {{ $profile->student->nis ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4 text-brand-muted">
                                {{ $profile->student->schoolClass->name ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-center font-bold">
                                {{ $profile->sample_count }} foto
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($profile->overall_quality_score)
                                    <span class="font-mono font-bold {{ $profile->overall_quality_score >= 0.7 ? 'text-emerald-600' : 'text-amber-600' }}">
                                        {{ number_format($profile->overall_quality_score * 100, 1) }}%
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $badgeClasses = match($profile->status) {
                                        'approved' => 'bg-emerald-100 text-emerald-800',
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'rejected' => 'bg-rose-100 text-rose-800',
                                        're_enroll' => 'bg-purple-100 text-purple-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                    $label = match($profile->status) {
                                        'approved' => 'Disetujui',
                                        'pending' => 'Pending',
                                        'rejected' => 'Ditolak',
                                        're_enroll' => 'Re-enroll',
                                        default => $profile->status,
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $badgeClasses }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-brand-muted">
                                {{ $profile->created_at ? $profile->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.face-profiles.show', $profile) }}"
                                   class="px-3 py-1.5 rounded-xl bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs transition-colors border border-brand-border">
                                    Review &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-brand-muted font-medium">
                                Belum ada data face profile siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($profiles->hasPages())
            <div class="p-4 border-t border-brand-border">
                {{ $profiles->links() }}
            </div>
        @endif
    </div>

</div>
@endsection