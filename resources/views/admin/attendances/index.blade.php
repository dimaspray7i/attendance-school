@extends('layouts.app')

@section('title', 'Data & Monitoring Presensi')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto">

    <!-- 1. EDITORIAL HERO HEADER (Pitch-Deck Style) -->
    <div class="p-6 sm:p-10 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative overflow-hidden">
        <div class="space-y-2.5 z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-primary text-white text-[11px] font-black uppercase tracking-wider shadow-punch">
                <span>Manajemen Kehadiran</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-brand-dark tracking-tight uppercase leading-none">
                Data &amp; Monitoring <span class="text-brand-primary">Presensi</span>
            </h1>
            <p class="text-xs sm:text-sm text-brand-muted font-medium leading-relaxed">
                Pantau kehadiran siswa secara lengkap, kelola rekaman presensi kamera dan input manual.
            </p>
        </div>

        <!-- Action Buttons (Bold, Colorful & Visible) -->
        <div class="z-10 flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('admin.attendance.camera') }}"
               class="inline-flex items-center gap-2.5 px-5 py-3.5 rounded-2xl bg-brand-lime hover:bg-lime-400 text-brand-dark font-black text-xs sm:text-sm shadow-md shadow-brand-lime/30 transition-all hover:scale-102">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                <span>Buka Kamera Scan</span>
            </a>

            <a href="{{ route('admin.attendances.create') }}"
               class="inline-flex items-center gap-2.5 px-5 py-3.5 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs sm:text-sm shadow-punch transition-all hover:scale-102">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>+ Input Presensi Manual</span>
            </a>

            <a href="{{ route('admin.attendances.export', ['start_date' => $selectedDate, 'end_date' => $selectedDate, 'class_id' => request('class_id')]) }}"
               class="inline-flex items-center gap-2 px-4 py-3.5 rounded-2xl bg-[#111215] hover:bg-black text-white font-black text-xs sm:text-sm transition-all shadow-sm">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export CSV</span>
            </a>
        </div>

        <div class="absolute -right-20 -top-20 w-64 h-64 rounded-full bg-brand-lime/15 blur-3xl pointer-events-none"></div>
    </div>

    <!-- 2. STATISTIK ABSENSI (Asymmetric Pitch-Deck Layout) -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 sm:gap-4">
        
        <!-- CARD BESAR: HADIR (Highlight Lime) -->
        <div class="col-span-2 p-6 rounded-3xl bg-brand-lime text-brand-dark shadow-sm border border-brand-lime/80 flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-widest bg-black/10 px-3 py-1 rounded-full">✓ Tepat Waktu</span>
                <span class="text-xs font-black font-mono">
                    @php
                        $rate = $stats['total_students'] > 0 ? round(($stats['hadir'] / $stats['total_students']) * 100) : 0;
                    @endphp
                    {{ $rate }}% Kehadiran
                </span>
            </div>
            <div class="my-3">
                <div class="text-4xl sm:text-6xl font-black tracking-tight leading-none">{{ $stats['hadir'] }}</div>
                <div class="text-xs font-black uppercase tracking-wider mt-1 text-brand-dark/80">Siswa Hadir Hari Ini</div>
            </div>
            <div class="w-full bg-black/10 h-2 rounded-full overflow-hidden">
                <div class="bg-brand-dark h-full rounded-full" style="width: {{ $rate }}%"></div>
            </div>
        </div>

        <!-- CARD BESAR: TERLAMBAT (Highlight Punch Orange) -->
        <div class="col-span-2 p-6 rounded-3xl bg-brand-primary text-white shadow-punch flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-widest bg-white/20 px-3 py-1 rounded-full">⏱ Toleransi</span>
                <span class="text-xs font-black font-mono opacity-80">
                    {{ $stats['total_students'] > 0 ? round(($stats['terlambat'] / $stats['total_students']) * 100) : 0 }}%
                </span>
            </div>
            <div class="my-3">
                <div class="text-4xl sm:text-6xl font-black tracking-tight leading-none">{{ $stats['terlambat'] }}</div>
                <div class="text-xs font-black uppercase tracking-wider mt-1 text-white/90">Siswa Terlambat</div>
            </div>
            <div class="text-[11px] font-bold text-white/80">
                Masuk setelah batas toleransi
            </div>
        </div>

        <!-- CARD SOLID: TOTAL SISWA -->
        <div class="col-span-2 sm:col-span-2 p-5 rounded-3xl bg-[#111215] text-white shadow-sm flex flex-col justify-between">
            <span class="text-[10px] uppercase font-black tracking-wider text-gray-400">Total Siswa Terdaftar</span>
            <div class="text-3xl sm:text-4xl font-black tracking-tight my-1 text-white">{{ $stats['total_students'] }}</div>
            <span class="text-[11px] font-bold text-gray-400">Seluruh rombel aktif</span>
        </div>

        <!-- CARD: BELUM ABSEN -->
        <div class="col-span-2 sm:col-span-2 p-5 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col justify-between">
            <span class="text-[10px] uppercase font-black tracking-wider text-brand-muted">Belum Ada Catatan</span>
            <div class="text-3xl sm:text-4xl font-black tracking-tight my-1 text-gray-800">{{ $stats['belum_absen'] }}</div>
            <span class="text-[11px] font-bold text-gray-400">Menunggu sesi/scan</span>
        </div>

        <!-- MINI CARDS STATUS: IZIN, SAKIT, DISPENSASI, ALPA -->
        <div class="col-span-1 md:col-span-2 p-4 rounded-3xl bg-blue-50 border border-blue-200 text-blue-900 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] uppercase font-black tracking-wider text-blue-700">Izin</span>
            <div class="text-2xl sm:text-3xl font-black my-0.5 text-blue-700">{{ $stats['izin'] }}</div>
            <span class="text-[10px] font-bold text-blue-600">Disetujui wali</span>
        </div>

        <div class="col-span-1 md:col-span-2 p-4 rounded-3xl bg-purple-50 border border-purple-200 text-purple-900 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] uppercase font-black tracking-wider text-purple-700">Sakit</span>
            <div class="text-2xl sm:text-3xl font-black my-0.5 text-purple-700">{{ $stats['sakit'] }}</div>
            <span class="text-[10px] font-bold text-purple-600">Keterangan medis</span>
        </div>

        <div class="col-span-1 md:col-span-2 p-4 rounded-3xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] uppercase font-black tracking-wider text-amber-700">Dispensasi</span>
            <div class="text-2xl sm:text-3xl font-black my-0.5 text-amber-700">{{ $stats['dispensasi'] }}</div>
            <span class="text-[10px] font-bold text-amber-600">Tugas sekolah</span>
        </div>

        <div class="col-span-1 md:col-span-2 p-4 rounded-3xl bg-rose-50 border border-rose-200 text-rose-900 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] uppercase font-black tracking-wider text-rose-700">Alpa</span>
            <div class="text-2xl sm:text-3xl font-black my-0.5 text-rose-700">{{ $stats['alpa'] }}</div>
            <span class="text-[10px] font-bold text-rose-600">Tanpa keterangan</span>
        </div>

    </div>

    <!-- 3. FILTER CONTAINER (Clean & Responsive) -->
    <div class="bg-white rounded-3xl border border-brand-border p-5 sm:p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.attendances.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
                
                <!-- Filter Tanggal -->
                <div>
                    <label for="date" class="block text-[11px] font-black uppercase tracking-wider text-brand-dark mb-1.5">Tanggal</label>
                    <input type="date" name="date" id="date" value="{{ $selectedDate }}"
                           class="w-full text-xs font-bold rounded-2xl border-brand-border bg-brand-bg/40 focus:border-brand-primary focus:ring-brand-primary px-3.5 py-2.5">
                </div>

                <!-- Filter Kelas -->
                <div>
                    <label for="class_id" class="block text-[11px] font-black uppercase tracking-wider text-brand-dark mb-1.5">Kelas</label>
                    <select name="class_id" id="class_id"
                            class="w-full text-xs font-bold rounded-2xl border-brand-border bg-brand-bg/40 focus:border-brand-primary focus:ring-brand-primary px-3.5 py-2.5">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status -->
                <div>
                    <label for="status" class="block text-[11px] font-black uppercase tracking-wider text-brand-dark mb-1.5">Status</label>
                    <select name="status" id="status"
                            class="w-full text-xs font-bold rounded-2xl border-brand-border bg-brand-bg/40 focus:border-brand-primary focus:ring-brand-primary px-3.5 py-2.5">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="dispensasi" {{ request('status') === 'dispensasi' ? 'selected' : '' }}>Dispensasi</option>
                        <option value="alpa" {{ request('status') === 'alpa' ? 'selected' : '' }}>Alpa</option>
                    </select>
                </div>

                <!-- Filter Sumber Input -->
                <div>
                    <label for="source" class="block text-[11px] font-black uppercase tracking-wider text-brand-dark mb-1.5">Sumber Input</label>
                    <select name="source" id="source"
                            class="w-full text-xs font-bold rounded-2xl border-brand-border bg-brand-bg/40 focus:border-brand-primary focus:ring-brand-primary px-3.5 py-2.5">
                        <option value="">Semua Sumber</option>
                        <option value="FACE_RECOGNITION" {{ request('source') === 'FACE_RECOGNITION' ? 'selected' : '' }}>Kamera Wajah</option>
                        <option value="MANUAL" {{ request('source') === 'MANUAL' ? 'selected' : '' }}>Input Manual Admin</option>
                    </select>
                </div>

                <!-- Pencarian Siswa -->
                <div>
                    <label for="search" class="block text-[11px] font-black uppercase tracking-wider text-brand-dark mb-1.5">Cari Siswa</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nama / NIS..."
                           class="w-full text-xs font-bold rounded-2xl border-brand-border bg-brand-bg/40 focus:border-brand-primary focus:ring-brand-primary px-3.5 py-2.5">
                </div>

            </div>

            <!-- Tombol Filter -->
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-brand-border/60">
                <a href="{{ route('admin.attendances.index') }}"
                   class="px-4 py-2 rounded-xl bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs transition-colors">
                    Reset
                </a>
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-[#111215] hover:bg-black text-white font-black text-xs transition-colors shadow-sm">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- 4. TABEL CATATAN PRESENSI (Editorial & Legible) -->
    <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
        
        <div class="p-5 sm:p-6 border-b border-brand-border flex items-center justify-between">
            <div>
                <h3 class="text-base font-black text-brand-dark">Catatan Presensi: {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd, D MMMM Y') }}</h3>
                <p class="text-xs text-brand-muted font-medium">Menampilkan {{ $attendances->count() }} rekaman absensi sesuai filter.</p>
            </div>
            <span class="text-xs font-black font-mono px-3 py-1 rounded-full bg-brand-bg border border-brand-border">
                Total: {{ $attendances->total() }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-brand-border bg-brand-bg text-brand-muted uppercase tracking-wider font-black text-[10px]">
                        <th class="py-3.5 px-5">Siswa</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Waktu Absen</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Sumber Input</th>
                        <th class="py-3.5 px-4 text-center">Foto</th>
                        <th class="py-3.5 px-4">Keterangan</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/60 font-medium">
                    @forelse($attendances as $att)
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            
                            <!-- Siswa -->
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-brand-primary text-white flex items-center justify-center font-black text-xs shrink-0 shadow-xs">
                                        {{ substr($att->student->full_name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-black text-brand-dark text-sm">{{ $att->student->full_name ?? '-' }}</div>
                                        <div class="text-[11px] text-brand-muted font-mono">NIS: {{ $att->student->nis ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Kelas -->
                            <td class="py-3.5 px-4 text-brand-dark font-bold">
                                {{ $att->student->schoolClass->name ?? '-' }}
                            </td>

                            <!-- Waktu -->
                            <td class="py-3.5 px-4 font-mono font-bold text-gray-700">
                                {{ substr($att->time, 0, 8) }} WIB
                            </td>

                            <!-- Status Kehadiran (Semantic Bold Badges) -->
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $statusClasses = match($att->status) {
                                        'hadir' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                        'terlambat' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'izin' => 'bg-blue-100 text-blue-800 border-blue-300',
                                        'sakit' => 'bg-purple-100 text-purple-800 border-purple-300',
                                        'dispensasi' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                        'alpa' => 'bg-rose-100 text-rose-800 border-rose-300',
                                        default => 'bg-gray-100 text-gray-800 border-gray-300',
                                    };
                                    $statusLabel = match($att->status) {
                                        'hadir' => 'HADIR',
                                        'terlambat' => 'TERLAMBAT',
                                        'izin' => 'IZIN',
                                        'sakit' => 'SAKIT',
                                        'dispensasi' => 'DISPENSASI',
                                        'alpa' => 'ALPA',
                                        default => strtoupper($att->status),
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $statusClasses }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <!-- Sumber Input -->
                            <td class="py-3.5 px-4 text-center">
                                @if($att->source === 'FACE_RECOGNITION')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-brand-lime/30 text-lime-900 border border-brand-lime/50">
                                        📷 Kamera Wajah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-gray-100 text-gray-700 border border-gray-200">
                                        ✍ Input Manual
                                    </span>
                                @endif
                            </td>

                            <!-- Foto Snapshot Kamera -->
                            <td class="py-3.5 px-4 text-center">
                                @if($att->photo_path)
                                    <a href="{{ route('attendance.photo', $att) }}" target="_blank"
                                       class="inline-block w-8 h-8 rounded-lg overflow-hidden border border-brand-border hover:opacity-80 transition-opacity">
                                        <img src="{{ route('attendance.photo', $att) }}" alt="Snapshot" class="w-full h-full object-cover">
                                    </a>
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>

                            <!-- Keterangan -->
                            <td class="py-3.5 px-4 text-brand-muted text-[11px] max-w-xs truncate">
                                {{ $att->notes ?? '-' }}
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <form action="{{ route('admin.attendances.destroy', $att) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus rekaman absensi siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-xl text-rose-600 hover:bg-rose-50 font-bold text-xs transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-brand-muted font-bold text-xs">
                                Tidak ada data presensi yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attendances->hasPages())
            <div class="p-5 border-t border-brand-border">
                {{ $attendances->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
