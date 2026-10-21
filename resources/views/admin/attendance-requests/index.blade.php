@extends('layouts.app')

@section('title', 'Persetujuan Izin & Sakit Siswa')

@section('content')
<div class="space-y-6">

    <!-- HEADER BANNER -->
    <div class="p-6 sm:p-8 rounded-3xl bg-brand-dark text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-primary/30 border border-brand-primary/50 text-brand-lime text-xs font-black uppercase tracking-wider">
                Verifikasi Absensi
            </span>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                Permohonan Izin & Sakit Siswa
            </h2>
            <p class="text-xs sm:text-sm text-gray-300 font-medium max-w-2xl">
                Tinjau surat izin, surat sakit, atau dispensasi yang diajukan oleh orang tua/wali murid. Persetujuan akan langsung mengupdate rekap presensi siswa.
            </p>
        </div>

        <div class="z-10 shrink-0 flex items-center gap-3">
            <a href="{{ route('admin.attendances.index') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-black text-xs transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                <span>Lihat Data Presensi</span>
            </a>
        </div>

        <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-brand-primary/20 blur-2xl pointer-events-none"></div>
    </div>

    <!-- FILTER & TABS -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 p-1.5 rounded-2xl bg-white border border-brand-border shadow-sm overflow-x-auto">
            <a href="{{ route('admin.attendance-requests.index', ['status' => 'pending']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-2 shrink-0 {{ $status === 'pending' ? 'bg-amber-500 text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <span>Menunggu</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] {{ $status === 'pending' ? 'bg-white text-amber-600' : 'bg-amber-100 text-amber-800' }}">
                    {{ $counts['pending'] }}
                </span>
            </a>

            <a href="{{ route('admin.attendance-requests.index', ['status' => 'approved']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-2 shrink-0 {{ $status === 'approved' ? 'bg-emerald-600 text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <span>Disetujui</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] {{ $status === 'approved' ? 'bg-white text-emerald-700' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $counts['approved'] }}
                </span>
            </a>

            <a href="{{ route('admin.attendance-requests.index', ['status' => 'rejected']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-2 shrink-0 {{ $status === 'rejected' ? 'bg-rose-600 text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <span>Ditolak</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] {{ $status === 'rejected' ? 'bg-white text-rose-700' : 'bg-rose-100 text-rose-800' }}">
                    {{ $counts['rejected'] }}
                </span>
            </a>

            <a href="{{ route('admin.attendance-requests.index', ['status' => 'all']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-2 shrink-0 {{ $status === 'all' ? 'bg-brand-dark text-white shadow' : 'text-gray-600 hover:bg-gray-100' }}">
                <span>Semua</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] {{ $status === 'all' ? 'bg-white text-brand-dark' : 'bg-gray-200 text-gray-700' }}">
                    {{ $counts['all'] }}
                </span>
            </a>
        </div>

        <!-- Search Box -->
        <form method="GET" action="{{ route('admin.attendance-requests.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative w-full sm:w-64">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / NIS siswa..."
                       class="w-full pl-9 pr-4 py-2.5 rounded-2xl border-brand-border text-xs font-semibold focus:border-brand-primary focus:ring-brand-primary shadow-sm">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            @if($search)
                <a href="{{ route('admin.attendance-requests.index', ['status' => $status]) }}" class="px-3 py-2.5 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- TABLE CARD -->
    <div class="rounded-3xl bg-white border border-brand-border shadow-sm overflow-hidden">
        @if($requests->isEmpty())
            <div class="p-12 text-center space-y-3">
                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h4 class="font-extrabold text-sm text-brand-dark">Tidak Ada Permohonan</h4>
                <p class="text-xs text-brand-muted max-w-sm mx-auto">
                    Tidak ditemukan permohonan izin dengan kriteria atau status yang Anda pilih.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-brand-border text-[11px] font-black uppercase text-gray-500 tracking-wider">
                            <th class="py-3.5 px-6">Siswa</th>
                            <th class="py-3.5 px-6">Wali Murid</th>
                            <th class="py-3.5 px-6">Jenis</th>
                            <th class="py-3.5 px-6">Rentang Tanggal</th>
                            <th class="py-3.5 px-6">Alasan</th>
                            <th class="py-3.5 px-6">Lampiran</th>
                            <th class="py-3.5 px-6 text-center">Status</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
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
                                <td class="py-4 px-6 font-semibold">
                                    <div class="text-brand-dark font-bold">{{ $req->parentProfile->full_name ?? '-' }}</div>
                                    <div class="text-[11px] text-brand-muted">{{ $req->parentProfile->phone_number ?? '-' }}</div>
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
                                            <span class="text-gray-400 font-normal">s.d.</span> {{ \Carbon\Carbon::parse($req->end_date)->isoFormat('D MMM Y') }}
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
                                            <span>Lampiran</span>
                                        </a>
                                    @else
                                        <span class="text-gray-400 font-medium">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if($req->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800">
                                            Disetujui
                                        </span>
                                    @elseif($req->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-800">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-800 animate-pulse">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.attendance-requests.show', $req) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-brand-primary text-white font-bold text-xs hover:bg-brand-primary-hover shadow-sm transition-all">
                                        <span>Detail & Review</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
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
