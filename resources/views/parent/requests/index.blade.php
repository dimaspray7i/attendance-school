@extends('layouts.app')

@section('title', 'Permohonan Izin & Sakit Anak')

@section('content')
<div class="space-y-6">

    <!-- HEADER BANNER -->
    <div class="p-6 sm:p-8 rounded-3xl bg-brand-dark text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-purple/40 border border-brand-purple/50 text-purple-200 text-xs font-black uppercase tracking-wider">
                Layanan Orang Tua / Wali
            </span>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                Pengajuan Izin, Sakit & Dispensasi
            </h2>
            <p class="text-xs sm:text-sm text-gray-300 font-medium max-w-2xl">
                Ajukan permohonan ketidakhadiran putra/putri Anda secara resmi langsung ke pihak sekolah dan pantau status persetujuannya secara transparan.
            </p>
        </div>

        <div class="z-10 shrink-0">
            <a href="{{ route('orangtua.requests.create') }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl bg-brand-primary text-white font-black text-xs sm:text-sm shadow-lg shadow-brand-primary/30 hover:bg-brand-primary-hover transition-all hover:scale-[1.02]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Buat Pengajuan Baru</span>
            </a>
        </div>

        <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-brand-purple/30 blur-2xl pointer-events-none"></div>
    </div>

    <!-- TABLE CARD -->
    <div class="rounded-3xl bg-white border border-brand-border shadow-sm overflow-hidden">
        <div class="p-6 border-b border-brand-border flex items-center justify-between">
            <h3 class="font-black text-base text-brand-dark">Riwayat Permohonan Izin</h3>
            <span class="text-xs text-brand-muted font-bold">Total: {{ $requests->total() }} Pengajuan</span>
        </div>

        @if($requests->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h4 class="font-extrabold text-sm text-brand-dark">Belum Ada Pengajuan</h4>
                <p class="text-xs text-brand-muted max-w-sm mx-auto">
                    Anda belum pernah membuat pengajuan izin, sakit, atau dispensasi untuk putra/putri Anda.
                </p>
                <div class="pt-2">
                    <a href="{{ route('orangtua.requests.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-primary text-white font-black text-xs hover:bg-brand-primary-hover transition-all">
                        <span>Ajukan Sekarang</span>
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-brand-border text-[11px] font-black uppercase text-gray-500 tracking-wider">
                            <th class="py-3.5 px-6">Siswa</th>
                            <th class="py-3.5 px-6">Jenis</th>
                            <th class="py-3.5 px-6">Rentang Tanggal</th>
                            <th class="py-3.5 px-6">Alasan</th>
                            <th class="py-3.5 px-6">Lampiran</th>
                            <th class="py-3.5 px-6 text-center">Status</th>
                            <th class="py-3.5 px-6 text-right">Diajukan Pada</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @foreach($requests as $req)
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <td class="py-4 px-6 font-semibold">
                                    <div class="font-black text-brand-dark text-sm">{{ $req->student->full_name }}</div>
                                    <div class="text-[11px] text-brand-muted">
                                        NIS: {{ $req->student->nis }} &bull; Kelas: {{ $req->student->schoolClass->name ?? '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    @if($req->type === 'sakit')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                                            Sakit
                                        </span>
                                    @elseif($req->type === 'dispensasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-200">
                                            Dispensasi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                            Izin
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 font-semibold">
                                    <div class="text-brand-dark font-black">
                                        {{ \Carbon\Carbon::parse($req->start_date)->isoFormat('D MMM Y') }}
                                        @if($req->start_date !== $req->end_date)
                                            s.d. {{ \Carbon\Carbon::parse($req->end_date)->isoFormat('D MMM Y') }}
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-brand-muted">
                                        {{ \Carbon\Carbon::parse($req->start_date)->diffInDays(\Carbon\Carbon::parse($req->end_date)) + 1 }} hari
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="text-xs text-gray-700 max-w-xs font-medium line-clamp-2" title="{{ $req->reason }}">
                                        {{ $req->reason }}
                                    </p>
                                </td>
                                <td class="py-4 px-6">
                                    @if($req->attachment_path)
                                        <a href="{{ asset('storage/' . $req->attachment_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-blue-50 text-blue-700 font-bold text-xs hover:bg-blue-100 transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                            <span>Lihat Berkas</span>
                                        </a>
                                    @else
                                        <span class="text-gray-400 font-medium">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if($req->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Disetujui
                                        </span>
                                    @elseif($req->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-800" title="{{ $req->rejection_reason ?? 'Tidak ada catatan' }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            Ditolak
                                        </span>
                                        @if($req->rejection_reason)
                                            <div class="text-[10px] text-rose-600 mt-1 max-w-[150px] mx-auto truncate" title="{{ $req->rejection_reason }}">
                                                {{ $req->rejection_reason }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-800">
                                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                            Menunggu Review
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right text-gray-500 font-medium">
                                    {{ $req->created_at->isoFormat('D MMM Y, HH:mm') }} WIB
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-brand-border">
                {{ $requests->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
