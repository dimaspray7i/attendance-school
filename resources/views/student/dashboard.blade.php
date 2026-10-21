<x-app-layout>
    @section('title', 'Beranda Siswa')

    @if(!$student)
        <div class="p-8 rounded-3xl bg-white border border-brand-border text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mx-auto text-2xl font-black">!</div>
            <h3 class="text-xl font-black text-brand-dark">Profil Siswa Belum Ditautkan</h3>
            <p class="text-xs text-brand-muted max-w-md mx-auto">Akun ini belum terhubung dengan data siswa di sistem. Silakan hubungi administrator sekolah untuk mengaitkan akun Anda.</p>
        </div>
    @else
        <div class="space-y-6">

            <!-- HERO WELCOME BANNER -->
            <div class="p-6 sm:p-8 rounded-3xl bg-brand-dark text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2 z-10">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-lime/20 border border-brand-lime/30 text-brand-lime text-xs font-black uppercase tracking-wider">
                        Selamat Datang Kembali
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                        Halo, {{ $student->nickname ?? $student->full_name }}! 👋
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-300 font-medium">
                        Kelas: <strong class="text-white">{{ $student->schoolClass->name ?? '-' }}</strong> &bull; NIS: <strong class="text-white">{{ $student->nis }}</strong> &bull; Wali Kelas: <strong class="text-white">{{ $student->schoolClass->homeroomTeacher->name ?? 'Belum Ditentukan' }}</strong>
                    </p>
                </div>

                <!-- Live Quick Action -->
                <div class="z-10 shrink-0">
                    @if($attendanceToday)
                        <div class="px-6 py-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 text-center">
                            <span class="text-[10px] uppercase font-bold tracking-widest text-gray-300">Status Hari Ini</span>
                            <div class="mt-1 flex items-center justify-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="text-lg font-black text-white uppercase tracking-wide">{{ $attendanceToday->status_label }}</span>
                            </div>
                            <p class="text-[11px] text-gray-300 mt-0.5">Pukul {{ substr($attendanceToday->time, 0, 5) }} WIB ({{ $attendanceToday->source === 'FACE_RECOGNITION' ? 'Kamera Wajah' : 'Manual' }})</p>
                        </div>
                    @else
                        <div class="px-6 py-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 text-center">
                            <span class="text-[10px] uppercase font-bold tracking-widest text-amber-300">Presensi Hari Ini</span>
                            <div class="mt-1 flex items-center justify-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                                <span class="text-base font-black text-white uppercase tracking-wide">Belum Tercatat</span>
                            </div>
                            <p class="text-[11px] text-gray-300 mt-0.5">Silakan lakukan pindai wajah di Kamera Kiosk Sekolah</p>
                        </div>
                    @endif
                </div>

                <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-brand-primary/20 blur-2xl pointer-events-none"></div>
            </div>

            <!-- ATTENDANCE STATS ASYMMETRIC GRID -->
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col justify-between">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Kehadiran</div>
                    <div class="text-3xl font-black text-brand-dark mt-2">{{ $stats['rate'] }}%</div>
                    <div class="mt-2 text-[11px] text-emerald-600 font-bold flex items-center gap-1">
                        <span>{{ $stats['hadir'] }} hari tepat waktu</span>
                    </div>
                </div>

                <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col justify-between">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Terlambat</div>
                    <div class="text-3xl font-black text-amber-600 mt-2">{{ $stats['terlambat'] }}</div>
                    <div class="mt-2 text-[11px] text-gray-500 font-medium">Masuk toleransi</div>
                </div>

                <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col justify-between">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Izin</div>
                    <div class="text-3xl font-black text-sky-600 mt-2">{{ $stats['izin'] }}</div>
                    <div class="mt-2 text-[11px] text-gray-500 font-medium">Keterangan izin</div>
                </div>

                <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col justify-between">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Sakit</div>
                    <div class="text-3xl font-black text-brand-purple mt-2">{{ $stats['sakit'] }}</div>
                    <div class="mt-2 text-[11px] text-gray-500 font-medium">Surat keterangan</div>
                </div>

                <div class="col-span-2 lg:col-span-1 p-5 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col justify-between">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Alpa</div>
                    <div class="text-3xl font-black text-rose-600 mt-2">{{ $stats['alpa'] }}</div>
                    <div class="mt-2 text-[11px] text-rose-600 font-semibold">Tanpa keterangan</div>
                </div>
            </div>

            <!-- TWO COLUMN SECTION -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- RECENT ATTENDANCES -->
                <div class="lg:col-span-2 p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-extrabold text-base text-brand-dark">Aktivitas Presensi Terakhir</h3>
                        <a href="{{ route('siswa.attendance.history') }}" class="text-xs font-bold text-brand-primary hover:underline">
                            Lihat Semua &rarr;
                        </a>
                    </div>

                    @if($recentAttendances->isEmpty())
                        <div class="py-8 text-center text-xs text-brand-muted">
                            Belum ada catatan presensi sebelumnya.
                        </div>
                    @else
                        <div class="divide-y divide-brand-border">
                            @foreach($recentAttendances as $att)
                                <div class="py-3 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-brand-bg flex items-center justify-center font-black text-xs text-brand-dark">
                                            {{ $att->date->format('d') }}
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-brand-dark">{{ $att->date->isoFormat('dddd, D MMMM Y') }}</p>
                                            <p class="text-[11px] text-gray-500">Pukul {{ substr($att->time, 0, 5) }} WIB</p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider {{ $att->status_badge_class }}">
                                        {{ $att->status_label }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- BIOMETRIC STATUS & PROFILE CARD -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-6 flex flex-col justify-between">
                    <div class="space-y-4">
                        <h3 class="font-extrabold text-base text-brand-dark">Status Wajah Biometrik</h3>
                        
                        @php
                            $fp = $student->faceProfile;
                        @endphp

                        @if($fp)
                            <div class="p-4 rounded-2xl bg-brand-bg space-y-3 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-brand-muted font-medium">Status</span>
                                    @if($fp->isApproved())
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold">Disetujui</span>
                                    @elseif($fp->isPending())
                                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">Menunggu Review</span>
                                    @elseif($fp->isRejected())
                                        <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold">Ditolak</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-800 font-bold">{{ ucfirst($fp->status) }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-brand-muted font-medium">Sampel Wajah</span>
                                    <span class="font-bold text-brand-dark">{{ $fp->sample_count }} Sampel</span>
                                </div>
                                @if($fp->overall_quality_score)
                                    <div class="flex items-center justify-between">
                                        <span class="text-brand-muted font-medium">Skor Kualitas</span>
                                        <span class="font-bold text-emerald-700">{{ round($fp->overall_quality_score * 100) }}%</span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-brand-bg text-center space-y-3">
                                <p class="text-xs text-brand-muted">Anda belum mendaftarkan data wajah biometrik.</p>
                                <a href="{{ route('siswa.face-enrollment.capture') }}" class="inline-block px-4 py-2 rounded-xl bg-brand-primary text-white font-extrabold text-xs hover:bg-brand-primary-hover transition-colors">
                                    Daftarkan Wajah Sekarang
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-brand-border">
                        <a href="{{ route('siswa.face-enrollment.index') }}" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-brand-bg hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors">
                            <span>Kelola Pendaftaran Wajah</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    @endif
</x-app-layout>
