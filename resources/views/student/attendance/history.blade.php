<x-app-layout>
    @section('title', 'Riwayat Absensi Siswa')

    <div class="space-y-6">

        <!-- HEADER BANNER -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Catatan Kehadiran</span>
                <h2 class="text-2xl font-black text-brand-dark tracking-tight">Riwayat Presensi Saya</h2>
                <p class="text-xs sm:text-sm text-brand-muted">
                    Rekapitulasi lengkap kehadiran siswa atas nama <strong class="text-brand-dark">{{ $student->full_name }}</strong> (NIS: {{ $student->nis }}).
                </p>
            </div>
            <a href="{{ route('siswa.face-enrollment.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs sm:text-sm shadow-md shadow-brand-primary/20 transition-all shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Profil Wajah Biometrik</span>
            </a>
        </div>

        <!-- STATS CARDS -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Total Hadir</div>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['hadir'] }}</div>
                <div class="text-[10px] text-gray-400 mt-0.5">Tepat waktu</div>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Terlambat</div>
                <div class="text-2xl font-black text-amber-600 mt-1">{{ $stats['terlambat'] }}</div>
                <div class="text-[10px] text-gray-400 mt-0.5">Masuk toleransi</div>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Izin</div>
                <div class="text-2xl font-black text-sky-600 mt-1">{{ $stats['izin'] }}</div>
                <div class="text-[10px] text-gray-400 mt-0.5">Keterangan izin</div>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Sakit</div>
                <div class="text-2xl font-black text-brand-purple mt-1">{{ $stats['sakit'] }}</div>
                <div class="text-[10px] text-gray-400 mt-0.5">Surat dokter</div>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Alpa</div>
                <div class="text-2xl font-black text-rose-600 mt-1">{{ $stats['alpa'] }}</div>
                <div class="text-[10px] text-gray-400 mt-0.5">Tanpa kabar</div>
            </div>
            <div class="p-4 rounded-2xl bg-brand-dark text-white shadow-sm">
                <div class="text-[10px] uppercase tracking-wider font-extrabold text-gray-300">Tingkat Kehadiran</div>
                @php
                    $rate = $stats['total'] > 0 ? round((($stats['hadir'] + $stats['terlambat']) / $stats['total']) * 100) : 100;
                @endphp
                <div class="text-2xl font-black text-brand-lime mt-1">{{ $rate }}%</div>
                <div class="text-[10px] text-gray-400 mt-0.5">{{ $stats['total'] }} hari tercatat</div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
            <form method="GET" action="{{ route('siswa.attendance.history') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="month" class="block text-[11px] font-bold text-brand-muted mb-1">Filter Bulan</label>
                    <input type="month" id="month" name="month" value="{{ request('month') }}" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                </div>
                <div>
                    <label for="status" class="block text-[11px] font-bold text-brand-muted mb-1">Filter Status</label>
                    <select id="status" name="status" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="dispensasi" {{ request('status') === 'dispensasi' ? 'selected' : '' }}>Dispensasi</option>
                        <option value="alpa" {{ request('status') === 'alpa' ? 'selected' : '' }}>Alpa</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-brand-dark hover:bg-black text-white font-extrabold text-xs transition-colors">
                        Terapkan Filter
                    </button>
                    @if(request()->hasAny(['month', 'status']))
                        <a href="{{ route('siswa.attendance.history') }}" class="py-2 px-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-bold text-xs transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- ATTENDANCE TABLE -->
        <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
            <div class="p-6 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-extrabold text-base text-brand-dark">Daftar Kehadiran</h3>
                <span class="text-xs text-brand-muted font-medium">Menampilkan {{ $attendances->count() }} dari {{ $attendances->total() }} data</span>
            </div>

            @if($attendances->isEmpty())
                <div class="p-12 text-center space-y-3">
                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h4 class="font-black text-sm text-brand-dark">Belum Ada Riwayat Absensi</h4>
                    <p class="text-xs text-brand-muted max-w-sm mx-auto">
                        Belum ditemukan catatan absensi untuk filter yang Anda pilih. Silakan lakukan absensi kamera pada hari sekolah.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-brand-bg text-brand-muted font-black uppercase text-[10px] tracking-wider border-b border-brand-border">
                            <tr>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Sesi Presensi</th>
                                <th class="px-6 py-4">Waktu</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Metode</th>
                                <th class="px-6 py-4">Keterangan</th>
                                <th class="px-6 py-4 text-center">Bukti Foto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach($attendances as $row)
                                <tr class="hover:bg-brand-bg/50 transition-colors">
                                    <td class="px-6 py-4 font-bold text-brand-dark">
                                        {{ $row->date->isoFormat('dddd, D MMMM Y') }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-700">
                                        {{ $row->attendanceSession->title ?? 'Sesi Harian' }}
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-600">
                                        {{ substr($row->time, 0, 5) }} WIB
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider {{ $row->status_badge_class }}">
                                            {{ $row->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($row->source === 'FACE_RECOGNITION')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                📷 Kamera
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                                ✍ Manual
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 max-w-xs truncate">
                                        {{ $row->notes ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($row->photo_path)
                                            <a href="{{ route('attendance.photo', $row->id) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-brand-primary hover:text-white text-gray-700 font-bold text-[11px] transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                <span>Lihat</span>
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-brand-border">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
