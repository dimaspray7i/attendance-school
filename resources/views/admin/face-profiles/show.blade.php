@extends('layouts.app')

@section('title', 'Review Face Profile Siswa')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.face-profiles.index') }}"
               class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors shadow-sm">
                <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Verifikasi Biometrik</span>
                <h1 class="text-2xl font-black text-brand-dark">Review Face Profile: {{ $faceProfile->student->full_name }}</h1>
            </div>
        </div>
        <div class="shrink-0">
            @php
                $badgeClasses = match($faceProfile->status) {
                    'approved' => 'bg-emerald-100 text-emerald-800',
                    'pending' => 'bg-amber-100 text-amber-800',
                    'rejected' => 'bg-rose-100 text-rose-800',
                    're_enroll' => 'bg-purple-100 text-purple-800',
                    default => 'bg-gray-100 text-gray-800',
                };
                $statusLabel = match($faceProfile->status) {
                    'approved' => 'Disetujui',
                    'pending' => 'Menunggu Review',
                    'rejected' => 'Ditolak',
                    're_enroll' => 'Minta Re-Enroll',
                    default => $faceProfile->status,
                };
            @endphp
            <span class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $badgeClasses }}">
                {{ $statusLabel }}
            </span>
        </div>
    </div>

    <!-- Info Siswa & Status -->
    <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-sm">
        <h3 class="text-xs font-black uppercase tracking-wider text-brand-primary mb-4">Informasi Siswa</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-brand-muted font-bold block">Nama Lengkap</span>
                <span class="text-sm font-black text-brand-dark">{{ $faceProfile->student->full_name }}</span>
            </div>
            <div>
                <span class="text-brand-muted font-bold block">NIS / NISN</span>
                <span class="text-sm font-black text-brand-dark">{{ $faceProfile->student->nis }} / {{ $faceProfile->student->nisn ?? '-' }}</span>
            </div>
            <div>
                <span class="text-brand-muted font-bold block">Kelas</span>
                <span class="text-sm font-black text-brand-dark">{{ $faceProfile->student->schoolClass->name ?? '-' }}</span>
            </div>
            <div>
                <span class="text-brand-muted font-bold block">Skor Kualitas</span>
                <span class="text-sm font-mono font-black {{ $faceProfile->overall_quality_score >= 0.7 ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $faceProfile->overall_quality_score ? number_format($faceProfile->overall_quality_score * 100, 1) . '%' : '-' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Sampel Wajah -->
    <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-4">
        <div>
            <h3 class="text-sm font-black text-brand-dark">Sampel Foto Wajah ({{ $faceProfile->embeddings->count() }})</h3>
            <p class="text-xs text-brand-muted">Foto yang di-capture saat siswa melakukan pendaftaran wajah.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            @forelse($faceProfile->embeddings as $embedding)
                <div class="rounded-2xl border border-brand-border overflow-hidden bg-brand-bg shadow-sm">
                    <div class="aspect-square bg-gray-200 flex items-center justify-center overflow-hidden">
                        <img src="{{ route('admin.face-profiles.image', $embedding) }}"
                             alt="Sampel {{ $embedding->sample_type }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-2.5 text-center text-[11px]">
                        <span class="font-black text-brand-dark uppercase tracking-wider block">{{ $embedding->sample_type }}</span>
                        <span class="text-brand-muted font-mono text-[10px]">{{ number_format($embedding->quality_score * 100, 0) }}% Kualitas</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-brand-muted text-xs">
                    Tidak ada file sampel biometrik yang tersimpan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Form Aksi Admin -->
    @if($faceProfile->status === 'pending' || $faceProfile->status === 're_enroll')
        <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-black text-brand-dark">Keputusan Review</h3>
            
            <form action="{{ route('admin.face-profiles.review', $faceProfile) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="notes" class="block text-xs font-bold text-brand-dark mb-1.5">Catatan / Alasan (Opsional untuk Persetujuan, Wajib jika Ditolak)</label>
                    <textarea name="notes" id="notes" rows="2"
                              placeholder="Tuliskan catatan verifikasi..."
                              class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5"></textarea>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" name="action" value="approve"
                            class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-sm transition-colors">
                        ✓ Setujui Profil Wajah
                    </button>
                    <button type="submit" name="action" value="re_enroll"
                            class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-black text-xs shadow-sm transition-colors">
                        🔄 Minta Siswa Re-Enroll
                    </button>
                    <button type="submit" name="action" value="reject"
                            class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-sm transition-colors">
                        ✕ Tolak Profil Wajah
                    </button>
                </div>
            </form>
        </div>
    @endif

</div>
@endsection