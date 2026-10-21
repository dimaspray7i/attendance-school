@extends('layouts.app')

@section('title', 'Status Profil Wajah Biometrik')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Banner -->
    <div class="p-6 sm:p-8 rounded-3xl bg-brand-dark text-white shadow-xl relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-2 z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-primary/30 border border-brand-primary/50 text-brand-lime text-xs font-black uppercase tracking-wider">
                Biometrik Siswa
            </span>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Status Pendaftaran Wajah</h1>
            <p class="text-xs text-gray-300 font-medium">Informasi status pendaftaran biometrik wajah Anda untuk presensi sekolah otomatis.</p>
        </div>

        <div class="z-10 shrink-0">
            <a href="{{ route('siswa.face-enrollment.capture') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-lg shadow-brand-primary/30 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                <span>{{ $profile ? 'Perbarui Wajah' : 'Daftarkan Wajah Sekarang' }}</span>
            </a>
        </div>
        <div class="absolute -right-10 -bottom-10 w-40 h-40 rounded-full bg-brand-primary/20 blur-2xl pointer-events-none"></div>
    </div>

    <!-- Status Card -->
    <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-black text-brand-dark uppercase tracking-wider">Status Biometrik Saat Ini</h2>
            @if($profile)
                @php
                    $badgeClasses = match($profile->status) {
                        'approved' => 'bg-emerald-100 text-emerald-800',
                        'pending' => 'bg-amber-100 text-amber-800',
                        'rejected' => 'bg-rose-100 text-rose-800',
                        're_enroll' => 'bg-purple-100 text-purple-800',
                        default => 'bg-gray-100 text-gray-800',
                    };
                    $statusLabel = match($profile->status) {
                        'approved' => 'Disetujui',
                        'pending' => 'Menunggu Peninjauan Admin',
                        'rejected' => 'Ditolak',
                        're_enroll' => 'Perlu Pendaftaran Ulang',
                        default => $profile->status,
                    };
                @endphp
                <span class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $badgeClasses }}">
                    {{ $statusLabel }}
                </span>
            @endif
        </div>

        @if($profile)
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 text-xs">
                <div class="p-4 rounded-2xl bg-brand-bg border border-brand-border">
                    <span class="text-brand-muted font-bold block text-[10px] uppercase">Jumlah Sampel</span>
                    <span class="text-lg font-black text-brand-dark mt-0.5 block">{{ $profile->sample_count }} Foto</span>
                </div>
                <div class="p-4 rounded-2xl bg-brand-bg border border-brand-border">
                    <span class="text-brand-muted font-bold block text-[10px] uppercase">Skor Kualitas</span>
                    <span class="text-lg font-mono font-black text-brand-primary mt-0.5 block">
                        {{ $profile->overall_quality_score ? number_format($profile->overall_quality_score * 100, 1) . '%' : '-' }}
                    </span>
                </div>
                <div class="p-4 rounded-2xl bg-brand-bg border border-brand-border">
                    <span class="text-brand-muted font-bold block text-[10px] uppercase">Terakhir Diajukan</span>
                    <span class="text-xs font-bold text-brand-dark mt-1 block">
                        {{ $profile->created_at ? $profile->created_at->format('d M Y H:i') : '-' }}
                    </span>
                </div>
                <div class="p-4 rounded-2xl bg-brand-bg border border-brand-border">
                    <span class="text-brand-muted font-bold block text-[10px] uppercase">Status Presensi</span>
                    <span class="text-xs font-black mt-1 block {{ $profile->isApproved() ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $profile->isApproved() ? 'Siap Digunakan' : 'Belum Aktif' }}
                    </span>
                </div>
            </div>

            @if($profile->rejection_reason)
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-1">
                    <span class="font-black block">Alasan Penolakan / Permintaan Ulang:</span>
                    <p>{{ $profile->rejection_reason }}</p>
                </div>
            @endif

            <div class="pt-2 flex items-center justify-between border-t border-gray-100">
                <p class="text-xs text-brand-muted">Ingin memperbarui sampel foto wajah Anda?</p>
                <a href="{{ route('siswa.face-enrollment.capture') }}"
                   class="px-4 py-2 rounded-xl bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs transition-colors border border-brand-border">
                    Perbarui Wajah &rarr;
                </a>
            </div>
        @else
            <div class="py-10 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-brand-primary/10 text-brand-primary flex items-center justify-center mx-auto text-2xl">
                    📷
                </div>
                <div>
                    <h3 class="text-base font-black text-brand-dark">Wajah Anda Belum Terdaftar</h3>
                    <p class="text-xs text-brand-muted max-w-sm mx-auto mt-1">Daftarkan wajah Anda sekali agar sistem dapat mengenali presensi Anda secara otomatis di kamera gerbang sekolah.</p>
                </div>
                <a href="{{ route('siswa.face-enrollment.capture') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-lg shadow-brand-primary/30 transition-all">
                    Mulai Pendaftaran Wajah Sekarang
                </a>
            </div>
        @endif
    </div>

    <!-- Riwayat Aktivitas Log -->
    @if($logs->count() > 0)
        <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-4">
            <h3 class="text-xs font-black uppercase tracking-wider text-brand-primary">Riwayat Aktivitas Enrollment</h3>
            <div class="divide-y divide-brand-border/60">
                @foreach($logs as $log)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-brand-dark">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                            @if($log->performedByUser)
                                <span class="text-brand-muted">oleh {{ $log->performedByUser->name }}</span>
                            @endif
                        </div>
                        <span class="text-brand-muted font-mono text-[11px]">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection