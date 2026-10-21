@extends('layouts.app')

@section('title', 'Dasbor Administrator')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto">

    <!-- 1. HERO PITCH-DECK BANNER (Editorial Bold) -->
    <div class="p-6 sm:p-10 rounded-3xl bg-[#111215] text-white shadow-2xl relative overflow-hidden flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-3 z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-primary/25 border border-brand-primary/40 text-brand-primary text-xs font-black uppercase tracking-wider">
                <span>Pusat Kendali Kehadiran</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight uppercase">
                Ringkasan Presensi <span class="text-brand-lime">Sekolah</span>
            </h1>
            <p class="text-xs sm:text-sm text-gray-300 font-medium leading-relaxed">
                Tahun Pelajaran: <strong class="text-white font-bold">{{ $activeAcademicYear->name ?? 'Belum Diatur' }}</strong> &bull; {{ now()->isoFormat('dddd, D MMMM Y') }}.
            </p>
        </div>

        <!-- Action Buttons (No manual input as main CTA, focus on Kamera Presensi) -->
        <div class="z-10 flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('admin.attendance-sessions.index') }}"
               class="inline-flex items-center gap-2 px-4 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-black text-xs sm:text-sm transition-all border border-white/10">
                <svg class="w-4 h-4 text-brand-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Buka Presensi</span>
            </a>
            <a href="{{ route('admin.attendance.camera') }}"
               class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-brand-lime hover:bg-lime-400 text-brand-dark font-black text-xs sm:text-sm shadow-md shadow-brand-lime/25 transition-all hover:scale-102">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                <span>Kamera Presensi</span>
            </a>
            <a href="{{ route('admin.attendances.index') }}"
               class="inline-flex items-center gap-2 px-4 py-3.5 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs sm:text-sm shadow-punch transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <span>Data Absensi</span>
            </a>
        </div>

        <div class="absolute -right-20 -bottom-20 w-72 h-72 rounded-full bg-brand-primary/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -top-20 w-72 h-72 rounded-full bg-brand-purple/30 blur-3xl pointer-events-none"></div>
    </div>

    <!-- 2. ASYMMETRIC STATS CARDS (Pitch Deck Chuckle Style) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- HIGHLIGHT CARD 1: TINGKAT KEHADIRAN (Col 7 - Royal Purple Card) -->
        <div class="lg:col-span-7 p-6 sm:p-8 rounded-3xl bg-brand-purple text-white shadow-purple flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between z-10">
                <span class="text-xs font-black uppercase tracking-widest bg-white/20 px-3.5 py-1 rounded-full">
                    Kehadiran Hari Ini
                </span>
                <span class="text-xs font-mono font-black text-brand-lime bg-black/20 px-3 py-1 rounded-full">
                    {{ $todayAttendance['present'] }} dari {{ $todayAttendance['total_students'] }} Siswa
                </span>
            </div>

            <div class="my-6 z-10">
                <div class="flex items-baseline gap-3">
                    <span class="text-5xl sm:text-7xl font-black tracking-tight leading-none text-white">{{ $todayAttendance['rate'] }}%</span>
                    <span class="text-sm font-black text-brand-lime uppercase tracking-wider">Tingkat Kehadiran</span>
                </div>
                <div class="w-full bg-white/20 h-3 rounded-full mt-4 overflow-hidden">
                    <div class="bg-brand-lime h-full rounded-full transition-all duration-700" style="width: {{ $todayAttendance['rate'] }}%"></div>
                </div>
            </div>

            <div class="grid grid-cols-4 gap-2 pt-4 border-t border-white/15 z-10 text-center">
                <div class="p-2 rounded-2xl bg-white/10">
                    <div class="text-[10px] uppercase font-bold text-gray-300">Tepat Waktu</div>
                    <div class="text-lg font-black text-brand-lime">{{ $todayAttendance['hadir'] }}</div>
                </div>
                <div class="p-2 rounded-2xl bg-white/10">
                    <div class="text-[10px] uppercase font-bold text-gray-300">Terlambat</div>
                    <div class="text-lg font-black text-amber-300">{{ $todayAttendance['terlambat'] }}</div>
                </div>
                <div class="p-2 rounded-2xl bg-white/10">
                    <div class="text-[10px] uppercase font-bold text-gray-300">Izin/Sakit</div>
                    <div class="text-lg font-black text-sky-300">{{ $todayAttendance['izin'] + $todayAttendance['sakit'] }}</div>
                </div>
                <div class="p-2 rounded-2xl bg-white/10">
                    <div class="text-[10px] uppercase font-bold text-gray-300">Alpa</div>
                    <div class="text-lg font-black text-rose-300">{{ $todayAttendance['alpa'] }}</div>
                </div>
            </div>

            <div class="absolute -right-16 -bottom-16 w-48 h-48 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
        </div>

        <!-- HIGHLIGHT CARD 2: STATUS SESI & KAMERA SCAN (Col 5 - Solid White / Punch Border) -->
        <div class="lg:col-span-5 p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Gerbang Masuk</span>
                @if($activeSession && $isSessionOpen)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Kamera Siap
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-300">
                        Belum Dibuka
                    </span>
                @endif
            </div>

            <div class="my-4 space-y-1">
                <h3 class="text-xl font-black text-brand-dark truncate">
                    {{ $activeSession->title ?? 'Belum Ada Sesi Dibuka' }}
                </h3>
                <p class="text-xs text-brand-muted font-medium">
                    @if($activeSession)
                        Jam Operasional: <strong class="font-mono text-brand-dark">{{ substr($activeSession->start_time, 0, 5) }} - {{ substr($activeSession->end_time, 0, 5) }} WIB</strong>
                    @else
                        Silakan buka sesi presensi harian agar siswa dapat melakukan presensi wajah.
                    @endif
                </p>
            </div>

            <div class="pt-4 border-t border-brand-border flex items-center justify-between">
                <a href="{{ route('admin.attendance.camera') }}"
                   class="w-full text-center py-3 px-4 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-punch transition-all">
                    Buka Layar Kamera Presensi &rarr;
                </a>
            </div>
        </div>

    </div>

    <!-- 3. MASTER DATA MINI CARDS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.students.index') }}" class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm hover:shadow-md transition-shadow group flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase tracking-wider font-black text-brand-muted">Total Siswa</span>
                <div class="text-3xl font-black text-brand-dark mt-1 group-hover:text-brand-primary transition-colors">{{ $totalStudents }}</div>
                <span class="text-[10px] text-gray-400 font-bold">Terdaftar aktif</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-primary/10 text-brand-primary flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </a>

        <a href="{{ route('admin.teachers.index') }}" class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm hover:shadow-md transition-shadow group flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase tracking-wider font-black text-brand-muted">Dewan Guru</span>
                <div class="text-3xl font-black text-brand-dark mt-1 group-hover:text-brand-purple transition-colors">{{ $totalTeachers }}</div>
                <span class="text-[10px] text-gray-400 font-bold">Tenaga pendidik</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-purple/10 text-brand-purple flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
        </a>

        <a href="{{ route('admin.classes.index') }}" class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm hover:shadow-md transition-shadow group flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase tracking-wider font-black text-brand-muted">Rombel Kelas</span>
                <div class="text-3xl font-black text-brand-dark mt-1 group-hover:text-brand-lime transition-colors">{{ $totalClasses }}</div>
                <span class="text-[10px] text-gray-400 font-bold">Kelas aktif</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-lime/20 text-lime-900 flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
        </a>

        <a href="{{ route('admin.face-profiles.index') }}" class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm hover:shadow-md transition-shadow group flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase tracking-wider font-black text-brand-muted">Wajah Terdaftar</span>
                <div class="text-3xl font-black text-brand-dark mt-1 group-hover:text-emerald-600 transition-colors">{{ $totalApprovedFaces }}</div>
                <span class="text-[10px] text-gray-400 font-bold">Biometrik approved</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>
    </div>

    <!-- 4. AI-ASSISTED ATTENDANCE INSIGHTS & ANOMALY DETECTOR -->
    <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-brand-border">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-primary/10 border border-brand-primary/20 text-brand-primary text-[10px] font-black uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-brand-primary animate-ping"></span>
                    <span>AI Analytics & Anomaly Engine</span>
                </div>
                <h2 class="text-lg sm:text-xl font-black text-brand-dark uppercase tracking-tight">Wawasan Cerdas & Deteksi Anomali Kehadiran</h2>
                <p class="text-xs text-brand-muted font-medium">Analisis prediktif keterlambatan berulang, lonjakan kiosk, dan anomali waktu kedatangan siswa.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-mono font-black text-brand-dark bg-brand-bg px-3 py-1.5 rounded-xl border border-brand-border">
                    Update: {{ now('Asia/Jakarta')->format('H:i') }} WIB
                </span>
            </div>
        </div>

        <!-- Insight Banners Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($aiInsights['insights'] as $insight)
                <div class="p-5 rounded-2xl border transition-all
                    {{ $insight['severity'] === 'danger' ? 'bg-rose-50/60 border-rose-200 text-rose-950' : '' }}
                    {{ $insight['severity'] === 'warning' ? 'bg-amber-50/60 border-amber-200 text-amber-950' : '' }}
                    {{ $insight['severity'] === 'info' ? 'bg-sky-50/60 border-sky-200 text-sky-950' : '' }}
                    {{ $insight['severity'] === 'success' ? 'bg-emerald-50/60 border-emerald-200 text-emerald-950' : '' }}">
                    
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider
                            {{ $insight['severity'] === 'danger' ? 'bg-rose-200/80 text-rose-900' : '' }}
                            {{ $insight['severity'] === 'warning' ? 'bg-amber-200/80 text-amber-900' : '' }}
                            {{ $insight['severity'] === 'info' ? 'bg-sky-200/80 text-sky-900' : '' }}
                            {{ $insight['severity'] === 'success' ? 'bg-emerald-200/80 text-emerald-900' : '' }}">
                            {{ $insight['badge'] }}
                        </span>
                    </div>

                    <h4 class="font-black text-xs leading-snug mb-1.5">{{ $insight['title'] }}</h4>
                    <p class="text-[11px] leading-relaxed opacity-90 font-medium">{{ $insight['description'] }}</p>
                </div>
            @empty
                <div class="col-span-3 text-center py-4 text-xs text-brand-muted">
                    Tidak ada anomali atau peringatan yang terdeteksi saat ini.
                </div>
            @endforelse
        </div>

        @if(!empty($aiInsights['anomalies']))
            <!-- Arrival Outliers Table -->
            <div class="pt-4 border-t border-brand-border space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-black uppercase tracking-wider text-brand-dark flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Siswa Mengalami Pergeseran Waktu Kedatangan Signifikan Hari Ini</span>
                    </h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-brand-border bg-brand-bg/50 text-[10px] uppercase font-black text-brand-muted">
                                <th class="py-2.5 px-3">Siswa</th>
                                <th class="py-2.5 px-3">Kelas</th>
                                <th class="py-2.5 px-3">Jam Datang Hari Ini</th>
                                <th class="py-2.5 px-3">Rata-rata Jam Biasa</th>
                                <th class="py-2.5 px-3">Deviasi</th>
                                <th class="py-2.5 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border/60">
                            @foreach($aiInsights['anomalies'] as $ano)
                                <tr class="hover:bg-brand-bg/30">
                                    <td class="py-2 px-3 font-black text-brand-dark">{{ $ano['name'] }}</td>
                                    <td class="py-2 px-3">{{ $ano['class_name'] }}</td>
                                    <td class="py-2 px-3 font-mono font-bold">{{ $ano['today_time'] }} WIB</td>
                                    <td class="py-2 px-3 font-mono text-gray-500">{{ $ano['usual_time'] }} WIB</td>
                                    <td class="py-2 px-3 font-black {{ $ano['shift_min'] > 0 ? 'text-amber-600' : 'text-sky-600' }}">
                                        {{ $ano['shift_min'] > 0 ? '+' : '' }}{{ $ano['shift_min'] }} menit
                                    </td>
                                    <td class="py-2 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ $ano['status'] === 'terlambat' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ strtoupper($ano['status']) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <!-- 5. AKTIVITAS TERKINI & REKAP PER KELAS (Grid 2 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Feed Presensi Kamera Terkini (Col 7) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-brand-border">
                <div>
                    <h3 class="text-sm font-black text-brand-dark uppercase tracking-wider">Aktivitas Presensi Hari Ini</h3>
                    <p class="text-xs text-brand-muted font-medium">Rekaman kehadiran siswa terbaru.</p>
                </div>
                <a href="{{ route('admin.attendances.index') }}" class="text-xs font-black text-brand-primary hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-brand-border/60">
                @forelse($recentAttendances as $att)
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-xl bg-brand-bg text-brand-dark font-black flex items-center justify-center shrink-0">
                                {{ substr($att->student->full_name ?? '?', 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-black text-brand-dark truncate">{{ $att->student->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-brand-muted font-bold truncate">{{ $att->student->schoolClass->name ?? '' }} &bull; NIS: {{ $att->student->nis ?? '' }}</div>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                {{ $att->status === 'hadir' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $att->status === 'terlambat' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ in_array($att->status, ['izin', 'sakit']) ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $att->status === 'alpa' ? 'bg-rose-100 text-rose-800' : '' }}">
                                {{ strtoupper($att->status) }}
                            </span>
                            <div class="font-mono text-[10px] text-gray-500 font-bold mt-0.5">{{ substr($att->time, 0, 5) }} WIB</div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-brand-muted text-xs font-bold">
                        Belum ada aktivitas presensi tercatat hari ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Rekap Kehadiran per Kelas (Col 5) -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-4">
            <div class="pb-3 border-b border-brand-border">
                <h3 class="text-sm font-black text-brand-dark uppercase tracking-wider">Kehadiran per Rombel</h3>
                <p class="text-xs text-brand-muted font-medium">Persentase siswa hadir per kelas hari ini.</p>
            </div>

            <div class="space-y-3.5">
                @forelse($classAttendanceRate as $cls)
                    <div class="space-y-1.5 text-xs">
                        <div class="flex items-center justify-between font-bold">
                            <span class="text-brand-dark font-black">{{ $cls->name }}</span>
                            <span class="font-mono text-brand-primary font-black">{{ $cls->rate }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-brand-bg overflow-hidden border border-brand-border/60">
                            <div class="h-full bg-brand-primary rounded-full transition-all duration-500" style="width: {{ $cls->rate }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[10px] text-gray-400 font-bold">
                            <span>Hadir: {{ $cls->present_count }} siswa</span>
                            <span>Total: {{ $cls->students_count }} siswa</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-brand-muted text-xs font-bold">
                        Belum ada data kelas aktif.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
