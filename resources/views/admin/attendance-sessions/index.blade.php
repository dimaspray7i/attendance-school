@extends('layouts.app')

@section('title', 'Buka Presensi - Manajemen Sesi')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Presensi Sekolah</p>
            <h1 class="text-2xl font-black text-brand-dark">Buka Presensi & Manajemen Sesi</h1>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.attendance.camera') }}"
               class="inline-flex items-center gap-2 bg-brand-lime hover:opacity-90 text-brand-dark font-black text-xs rounded-2xl px-5 py-3 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                Buka Kamera Presensi
            </a>
            <a href="{{ route('admin.attendance-sessions.create') }}"
               class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-5 py-3 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Sesi Baru
            </a>
        </div>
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

    {{-- Highlight: Sesi Aktif Hari Ini --}}
    <div class="rounded-3xl bg-brand-dark text-white p-7 shadow-lg relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-brand-primary/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full {{ $activeSession ? 'bg-emerald-400 animate-ping' : 'bg-rose-400' }}"></span>
                    <span class="text-xs font-black uppercase tracking-widest text-brand-lime">
                        {{ $activeSession ? 'SESI PRESENSI AKTIF HARI INI' : 'TIDAK ADA SESI PRESENSI AKTIF' }}
                    </span>
                </div>
                <span class="text-xs font-mono text-gray-400">{{ now()->format('l, d F Y') }}</span>
            </div>

            @if($activeSession)
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <div class="md:col-span-2">
                        <h2 class="text-2xl font-black text-white">{{ $activeSession->title }}</h2>
                        <p class="text-xs text-gray-300 mt-1">
                            Cakupan Kelas: <strong class="text-white">{{ $activeSession->schoolClass->name ?? 'Semua Kelas (Seluruh Siswa)' }}</strong>
                        </p>
                        <div class="flex flex-wrap gap-4 mt-3 text-xs">
                            <div class="bg-white/10 px-3 py-1.5 rounded-xl">
                                <span class="text-gray-400">Jam Operasional:</span>
                                <span class="font-mono font-bold text-brand-lime ml-1">
                                    {{ substr($activeSession->start_time, 0, 5) }} - {{ substr($activeSession->end_time, 0, 5) }} WIB
                                </span>
                            </div>
                            <div class="bg-white/10 px-3 py-1.5 rounded-xl">
                                <span class="text-gray-400">Batas Normal:</span>
                                <span class="font-mono font-bold text-amber-400 ml-1">
                                    {{ substr($activeSession->late_tolerance_time, 0, 5) }} WIB
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="text-center md:text-left bg-white/5 p-4 rounded-2xl border border-white/10">
                        <p class="text-[10px] uppercase font-bold text-gray-400">Presensi Masuk</p>
                        <p class="text-3xl font-black text-white mt-1">{{ $activeSession->attendances_count }}</p>
                        <p class="text-[10px] text-gray-400">siswa tercatat</p>
                    </div>

                    <div class="flex flex-col gap-2.5">
                        <a href="{{ route('admin.attendance.camera') }}"
                           class="w-full text-center bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-xl py-3 transition-colors shadow-md shadow-brand-primary/30">
                            Buka Kamera Presensi →
                        </a>
                        <form action="{{ route('admin.attendance-sessions.toggle', $activeSession) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    onclick="return confirm('Apakah Anda yakin ingin menutup sesi presensi ini? Siswa tidak akan bisa absen lewat kamera lagi.')"
                                    class="w-full text-center bg-white/10 hover:bg-white/20 text-gray-300 hover:text-white font-bold text-xs rounded-xl py-2.5 transition-colors">
                                Tutup Sesi Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="py-4 text-center md:text-left flex flex-col md:flex-row items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-black text-white">Presensi belum dibuka untuk hari ini.</h2>
                        <p class="text-xs text-gray-400 mt-1">Buka sesi presensi baru agar kamera dapat mendeteksi wajah dan mencatat kehadiran siswa.</p>
                    </div>
                    <a href="{{ route('admin.attendance-sessions.create') }}"
                       class="bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-xl px-6 py-3 transition-colors">
                        + Buka Sesi Hari Ini
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Filter & Daftar Sesi --}}
    <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-5">
        <form method="GET" action="{{ route('admin.attendance-sessions.index') }}" class="flex flex-wrap gap-3">
            <input type="date" name="date" value="{{ request('date', $today) }}"
                   class="text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">

            <select name="class_id" class="text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                <option value="">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-brand-dark text-white font-black text-xs rounded-xl px-5 py-2.5 hover:opacity-90 transition-opacity">
                Filter
            </button>
            @if(request()->hasAny(['date', 'class_id']))
                <a href="{{ route('admin.attendance-sessions.index') }}" class="bg-brand-bg text-brand-muted font-black text-xs rounded-xl px-5 py-2.5 hover:bg-brand-border transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Riwayat Sesi --}}
    <div class="rounded-3xl bg-white border border-brand-border shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-brand-border flex items-center justify-between">
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Riwayat & Daftar Sesi Presensi</p>
            <span class="text-xs text-brand-muted font-bold">{{ $sessions->total() }} sesi</span>
        </div>

        @if($sessions->count() > 0)
            <table class="w-full">
                <thead class="bg-brand-bg">
                    <tr>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Nama Sesi</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Tanggal</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Jam Buka - Tutup</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Batas Normal</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-wider text-brand-muted">Kelas</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-wider text-brand-muted">Presensi Masuk</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-wider text-brand-muted">Status</th>
                        <th class="px-6 py-3 text-right text-[10px] font-black uppercase tracking-wider text-brand-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @foreach($sessions as $sess)
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-xs font-black text-brand-dark">{{ $sess->title }}</p>
                                <p class="text-[10px] text-brand-muted">Oleh: {{ $sess->creator->name ?? 'Admin' }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-dark">
                                {{ $sess->date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-xs font-mono text-brand-dark">
                                {{ substr($sess->start_time, 0, 5) }} - {{ substr($sess->end_time, 0, 5) }}
                            </td>
                            <td class="px-6 py-4 text-xs font-mono text-amber-700">
                                {{ substr($sess->late_tolerance_time, 0, 5) }} WIB
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-dark">
                                {{ $sess->schoolClass->name ?? 'Semua Kelas' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="rounded-full bg-brand-purple/10 text-brand-purple px-2.5 py-1 text-xs font-black">
                                    {{ $sess->attendances_count }} siswa
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                {!! $sess->status_badge !!}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2.5">
                                    <a href="{{ route('admin.attendance-sessions.edit', $sess) }}"
                                       class="text-[10px] font-black text-blue-600 hover:text-blue-800 hover:underline">
                                        Edit
                                    </a>
                                    <span class="text-gray-300">|</span>
                                    <form action="{{ route('admin.attendance-sessions.toggle', $sess) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="text-[10px] font-black {{ $sess->is_active ? 'text-amber-600 hover:underline' : 'text-emerald-600 hover:underline' }}">
                                            {{ $sess->is_active ? 'Tutup Sesi' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <span class="text-gray-300">|</span>
                                    @if($sess->attendances_count > 0)
                                        <span class="text-[10px] font-semibold text-gray-400 cursor-not-allowed" title="Sesi tidak dapat dihapus karena sudah memiliki rekaman presensi">
                                            Terkunci
                                        </span>
                                    @else
                                        <form action="{{ route('admin.attendance-sessions.destroy', $sess) }}" method="POST"
                                              onsubmit="return confirm('Hapus sesi \'{{ $sess->title }}\'? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[10px] font-black text-rose-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($sessions->hasPages())
                <div class="px-6 py-4 border-t border-brand-border">
                    {{ $sessions->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-16">
                <p class="text-sm font-bold text-brand-muted">Belum ada sesi presensi tersimpan</p>
            </div>
        @endif
    </div>

</div>
@endsection
