@extends('layouts.app')

@section('title', 'Detail Permohonan Izin / Sakit')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Back Button -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.attendance-requests.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-brand-muted hover:text-brand-dark transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>Kembali ke Daftar Permohonan</span>
        </a>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
        
        <!-- Header -->
        <div class="p-6 sm:p-8 border-b border-brand-border flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-brand-bg to-white">
            <div>
                <div class="flex items-center gap-2.5 mb-1.5">
                    <span class="text-xs font-black uppercase tracking-wider text-brand-muted">ID Pengajuan #{{ $attendanceRequest->id }}</span>
                    @if($attendanceRequest->type === 'sakit')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-wider bg-rose-100 text-rose-800">
                            Sakit
                        </span>
                    @elseif($attendanceRequest->type === 'dispensasi')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-wider bg-purple-100 text-purple-800">
                            Dispensasi
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-wider bg-amber-100 text-amber-800">
                            Izin
                        </span>
                    @endif
                </div>
                <h2 class="text-2xl font-black text-brand-dark tracking-tight">
                    {{ $attendanceRequest->student->full_name }}
                </h2>
                <p class="text-xs text-brand-muted font-medium mt-0.5">
                    NIS: <strong class="text-gray-700">{{ $attendanceRequest->student->nis }}</strong> &bull;
                    Kelas: <strong class="text-gray-700">{{ $attendanceRequest->student->schoolClass->name ?? '-' }}</strong>
                </p>
            </div>

            <div class="shrink-0 text-left sm:text-right">
                <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Status Pengajuan</span>
                @if($attendanceRequest->status === 'approved')
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Disetujui
                    </span>
                @elseif($attendanceRequest->status === 'rejected')
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-rose-100 text-rose-800 text-xs font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Ditolak
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-100 text-amber-800 text-xs font-black animate-pulse">
                        <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Menunggu Review
                    </span>
                @endif
            </div>
        </div>

        <!-- Body Details -->
        <div class="p-6 sm:p-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Data Pemohon -->
                <div class="p-5 rounded-2xl bg-gray-50 border border-brand-border space-y-3">
                    <h3 class="text-xs font-black uppercase tracking-wider text-brand-dark flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span>Informasi Pemohon (Wali Murid)</span>
                    </h3>
                    <div class="text-xs space-y-1.5 text-gray-700">
                        <div class="flex justify-between py-1 border-b border-gray-200">
                            <span class="text-gray-500 font-medium">Nama Wali:</span>
                            <span class="font-bold text-brand-dark">{{ $attendanceRequest->parentProfile->full_name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-gray-200">
                            <span class="text-gray-500 font-medium">Nomor WhatsApp/HP:</span>
                            <span class="font-bold text-brand-dark">{{ $attendanceRequest->parentProfile->phone_number ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-gray-200">
                            <span class="text-gray-500 font-medium">Email Akun:</span>
                            <span class="font-bold text-brand-dark">{{ $attendanceRequest->parentProfile->user->email ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-gray-500 font-medium">Waktu Pengajuan:</span>
                            <span class="font-bold text-brand-dark">{{ $attendanceRequest->created_at->isoFormat('dddd, D MMMM Y - HH:mm') }} WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Rentang Waktu & Durasi -->
                <div class="p-5 rounded-2xl bg-gray-50 border border-brand-border space-y-3">
                    <h3 class="text-xs font-black uppercase tracking-wider text-brand-dark flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Rentang Izin</span>
                    </h3>
                    <div class="text-xs space-y-1.5 text-gray-700">
                        <div class="flex justify-between py-1 border-b border-gray-200">
                            <span class="text-gray-500 font-medium">Tanggal Mulai:</span>
                            <span class="font-bold text-brand-dark">{{ \Carbon\Carbon::parse($attendanceRequest->start_date)->isoFormat('dddd, D MMMM Y') }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-gray-200">
                            <span class="text-gray-500 font-medium">Tanggal Selesai:</span>
                            <span class="font-bold text-brand-dark">{{ \Carbon\Carbon::parse($attendanceRequest->end_date)->isoFormat('dddd, D MMMM Y') }}</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-gray-500 font-medium">Total Hari:</span>
                            <span class="font-black text-brand-primary">
                                {{ \Carbon\Carbon::parse($attendanceRequest->start_date)->diffInDays(\Carbon\Carbon::parse($attendanceRequest->end_date)) + 1 }} Hari
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alasan -->
            <div class="space-y-2">
                <h4 class="text-xs font-black uppercase tracking-wider text-brand-dark">Keterangan / Alasan dari Wali Murid:</h4>
                <div class="p-4 rounded-2xl bg-brand-bg text-gray-800 text-sm leading-relaxed border border-brand-border/60">
                    {{ $attendanceRequest->reason }}
                </div>
            </div>

            <!-- Lampiran Berkas -->
            <div class="space-y-2">
                <h4 class="text-xs font-black uppercase tracking-wider text-brand-dark">Berkas Lampiran / Bukti:</h4>
                @if($attendanceRequest->attachment_path)
                    <div class="p-4 rounded-2xl border border-brand-border bg-gray-50 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs font-black text-brand-dark">Berkas Surat Keterangan</p>
                                <p class="text-[11px] text-gray-500 font-medium">{{ basename($attendanceRequest->attachment_path) }}</p>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $attendanceRequest->attachment_path) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand-primary text-white font-bold text-xs hover:bg-brand-primary-hover shadow-sm transition-all">
                            <span>Buka / Unduh Berkas</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    </div>
                @else
                    <p class="text-xs text-brand-muted italic">Tidak ada berkas lampiran yang diunggah.</p>
                @endif
            </div>

            <!-- Review Logs if already processed -->
            @if($attendanceRequest->status !== 'pending')
                <div class="p-5 rounded-2xl {{ $attendanceRequest->status === 'approved' ? 'bg-emerald-50 border-emerald-200' : 'bg-rose-50 border-rose-200' }} border space-y-2">
                    <h4 class="text-xs font-black uppercase tracking-wider {{ $attendanceRequest->status === 'approved' ? 'text-emerald-900' : 'text-rose-900' }}">
                        Riwayat Verifikasi
                    </h4>
                    <p class="text-xs {{ $attendanceRequest->status === 'approved' ? 'text-emerald-800' : 'text-rose-800' }}">
                        Diproses oleh: <strong>{{ $attendanceRequest->approvedByUser->name ?? 'Admin' }}</strong>
                        pada {{ $attendanceRequest->approved_at ? \Carbon\Carbon::parse($attendanceRequest->approved_at)->isoFormat('D MMMM Y, HH:mm') . ' WIB' : '-' }}
                    </p>
                    @if($attendanceRequest->status === 'approved')
                        <p class="text-xs text-emerald-700 font-semibold">
                            ✓ Status presensi siswa pada rentang tanggal tersebut telah berhasil dicatat ke sistem presensi.
                        </p>
                    @endif
                    @if($attendanceRequest->status === 'rejected' && $attendanceRequest->rejection_reason)
                        <div class="pt-2 border-t border-rose-200">
                            <span class="text-xs font-bold text-rose-900">Alasan Penolakan:</span>
                            <p class="text-xs text-rose-800 mt-0.5">{{ $attendanceRequest->rejection_reason }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- ACTION BUTTONS (Only if pending) -->
            @if($attendanceRequest->status === 'pending')
                <div class="pt-6 border-t border-brand-border flex flex-col sm:flex-row items-center justify-end gap-3" x-data="{ rejectModalOpen: false }">
                    
                    <!-- Reject Trigger Button -->
                    <button type="button" @click="rejectModalOpen = true"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-2xl border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 font-black text-xs transition-colors flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <span>Tolak Permohonan</span>
                    </button>

                    <!-- Approve Form -->
                    <form action="{{ route('admin.attendance-requests.approve', $attendanceRequest) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin menyetujui permohonan ini? Rekap presensi siswa akan otomatis terisi untuk rentang tanggal tersebut.');">
                        @csrf
                        <button type="submit"
                                class="w-full sm:w-auto px-6 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs sm:text-sm shadow-lg shadow-emerald-600/30 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Setujui Permohonan</span>
                        </button>
                    </form>

                    <!-- Reject Modal -->
                    <div x-show="rejectModalOpen" 
                         x-transition 
                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                         style="display: none;">
                        <div @click.away="rejectModalOpen = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
                            <h3 class="text-base font-black text-brand-dark">Tolak Permohonan Izin</h3>
                            <p class="text-xs text-brand-muted">
                                Berikan alasan penolakan agar orang tua siswa dapat mengetahui alasan ketidaksesuaian berkas atau izin.
                            </p>

                            <form action="{{ route('admin.attendance-requests.reject', $attendanceRequest) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Penolakan <span class="text-rose-500">*</span></label>
                                    <textarea name="rejection_reason" rows="3" required
                                              placeholder="Contoh: Berkas surat keterangan tidak jelas / surat dokter tidak terlampir."
                                              class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary p-3"></textarea>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-2">
                                    <button type="button" @click="rejectModalOpen = false" class="px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100">
                                        Batal
                                    </button>
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                                        Konfirmasi Tolak
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            @endif

        </div>

    </div>

</div>
@endsection
