<x-app-layout>
    @section('title', 'Beranda Orang Tua / Wali')

    <div class="space-y-6">

        <!-- HEADER BANNER -->
        <div class="p-6 sm:p-8 rounded-3xl bg-brand-dark text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 z-10">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-purple/40 border border-brand-purple/50 text-purple-200 text-xs font-black uppercase tracking-wider">
                    Portal Wali Murid
                </span>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                    Selamat Datang, {{ $parent->full_name ?? auth()->user()->name }}
                </h2>
                <p class="text-xs sm:text-sm text-gray-300 font-medium">
                    Pantau presensi dan kedisiplinan kehadiran putra/putri Anda secara langsung dan transparan.
                </p>
            </div>

            <div class="z-10 shrink-0">
                <a href="{{ route('orangtua.attendance.index') }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl bg-brand-primary text-white font-black text-xs sm:text-sm shadow-lg shadow-brand-primary/30 hover:bg-brand-primary-hover transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    <span>Lihat Rekap Presensi Anak</span>
                </a>
            </div>

            <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-brand-purple/30 blur-2xl pointer-events-none"></div>
        </div>

        @if($children->isEmpty())
            <div class="p-12 rounded-3xl bg-white border border-brand-border text-center space-y-3">
                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h4 class="font-extrabold text-sm text-brand-dark">Belum Ada Data Siswa Terhubung</h4>
                <p class="text-xs text-brand-muted max-w-sm mx-auto">
                    Akun Anda belum dikaitkan dengan data siswa. Silakan hubungi bagian administrasi sekolah untuk verifikasi.
                </p>
            </div>
        @else
            <!-- LIST OF CHILDREN CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($children as $child)
                    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-6 flex flex-col justify-between">
                        <div class="space-y-4">
                            
                            <!-- Child Header -->
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-brand-primary/10 border border-brand-primary/20 text-brand-primary font-black text-lg flex items-center justify-center">
                                        {{ substr($child->full_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h3 class="font-black text-base text-brand-dark">{{ $child->full_name }}</h3>
                                        <p class="text-xs text-brand-muted font-medium">
                                            NIS: <strong class="text-gray-700">{{ $child->nis }}</strong> &bull; Kelas: <strong class="text-gray-700">{{ $child->schoolClass->name ?? '-' }}</strong>
                                        </p>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <span class="text-[10px] uppercase font-bold text-gray-400">Kehadiran</span>
                                    <div class="text-xl font-black text-brand-primary">{{ $child->attendance_rate }}%</div>
                                </div>
                            </div>

                            <!-- Today Attendance Status Box -->
                            <div class="p-4 rounded-2xl bg-brand-bg space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-bold text-gray-500">Status Hari Ini:</span>
                                    @if($child->attendanceToday)
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black uppercase tracking-wider {{ $child->attendanceToday->status_badge_class }}">
                                            {{ $child->attendanceToday->status_label }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-gray-200 text-gray-700">
                                            Belum Ada Presensi
                                        </span>
                                    @endif
                                </div>
                                @if($child->attendanceToday)
                                    <div class="text-xs text-gray-600 flex items-center justify-between pt-1 border-t border-brand-border/60">
                                        <span>Jam Masuk: <strong class="text-brand-dark">{{ substr($child->attendanceToday->time, 0, 5) }} WIB</strong></span>
                                        @if($child->attendanceToday->photo_path)
                                            <a href="{{ route('attendance.photo', $child->attendanceToday->id) }}" target="_blank" class="text-brand-primary font-bold hover:underline">
                                                Lihat Foto Bukti &rarr;
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- Homeroom Teacher Info -->
                            <div class="text-xs text-gray-600 space-y-1">
                                <p><span class="text-brand-muted">Wali Kelas:</span> <strong class="text-gray-800">{{ $child->schoolClass->homeroomTeacher->name ?? 'Belum Ditentukan' }}</strong></p>
                                <p><span class="text-brand-muted">Jurusan:</span> <strong class="text-gray-800">{{ $child->schoolClass->major->name ?? '-' }}</strong></p>
                            </div>

                        </div>

                        <!-- Action Link -->
                        <div class="pt-4 border-t border-brand-border">
                            <a href="{{ route('orangtua.attendance.index', ['student_id' => $child->id]) }}" class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-brand-bg hover:bg-brand-primary hover:text-white text-brand-dark font-extrabold text-xs transition-all">
                                <span>Lihat Catatan Riwayat Presensi</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>
