<x-app-layout>
    @section('title', 'Riwayat Presensi Anak')

    <div class="space-y-6">

        <!-- HEADER BANNER -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-xs font-black uppercase tracking-wider text-brand-purple">Monitoring Orang Tua</span>
                <h2 class="text-2xl font-black text-brand-dark tracking-tight">Presensi Putra / Putri</h2>
                <p class="text-xs sm:text-sm text-brand-muted">
                    Rekap catatan kehadiran harian, keterlambatan, dan perizinan sekolah.
                </p>
            </div>

            <!-- Child Selector Dropdown if multiple children -->
            @if($children->count() > 1)
                <div class="flex items-center gap-2">
                    <label for="child_select" class="text-xs font-bold text-brand-muted shrink-0">Pilih Anak:</label>
                    <form method="GET" action="{{ route('orangtua.attendance.index') }}">
                        <select id="child_select" name="student_id" onchange="this.form.submit()" class="text-xs rounded-xl border-brand-border font-bold">
                            @foreach($children as $child)
                                <option value="{{ $child->id }}" {{ $selectedStudent?->id === $child->id ? 'selected' : '' }}>
                                    {{ $child->full_name }} ({{ $child->schoolClass->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @endif
        </div>

        @if(!$selectedStudent)
            <div class="p-12 rounded-3xl bg-white border border-brand-border text-center text-xs text-brand-muted">
                Tidak ada data siswa yang dapat ditampilkan.
            </div>
        @else
            <!-- SUMMARY STATS -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Total Hadir</div>
                    <div class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['hadir'] }}</div>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Terlambat</div>
                    <div class="text-2xl font-black text-amber-600 mt-1">{{ $stats['terlambat'] }}</div>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Izin</div>
                    <div class="text-2xl font-black text-sky-600 mt-1">{{ $stats['izin'] }}</div>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Sakit</div>
                    <div class="text-2xl font-black text-brand-purple mt-1">{{ $stats['sakit'] }}</div>
                </div>
                <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Alpa</div>
                    <div class="text-2xl font-black text-rose-600 mt-1">{{ $stats['alpa'] }}</div>
                </div>
                <div class="p-4 rounded-2xl bg-brand-dark text-white shadow-sm">
                    <div class="text-[10px] uppercase tracking-wider font-extrabold text-gray-300">Persentase</div>
                    @php
                        $rate = $stats['total'] > 0 ? round((($stats['hadir'] + $stats['terlambat']) / $stats['total']) * 100) : 100;
                    @endphp
                    <div class="text-2xl font-black text-brand-lime mt-1">{{ $rate }}%</div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
                <div class="p-6 border-b border-brand-border flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-base text-brand-dark">Catatan Presensi: {{ $selectedStudent->full_name }}</h3>
                        <p class="text-xs text-brand-muted">NIS: {{ $selectedStudent->nis }} &bull; Kelas: {{ $selectedStudent->schoolClass->name ?? '-' }}</p>
                    </div>
                </div>

                @if($attendances->isEmpty())
                    <div class="p-12 text-center text-xs text-brand-muted">
                        Belum ada riwayat presensi yang tercatat untuk siswa ini.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-brand-bg text-brand-muted font-black uppercase text-[10px] tracking-wider border-b border-brand-border">
                                <tr>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Waktu</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4">Keterangan</th>
                                    <th class="px-6 py-4 text-center">Foto Bukti</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border">
                                @foreach($attendances as $row)
                                    <tr class="hover:bg-brand-bg/50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-brand-dark">
                                            {{ $row->date->isoFormat('dddd, D MMMM Y') }}
                                        </td>
                                        <td class="px-6 py-4 font-medium text-gray-600">
                                            {{ substr($row->time, 0, 5) }} WIB
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider {{ $row->status_badge_class }}">
                                                {{ $row->status_label }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $row->notes ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($row->photo_path)
                                                <a href="{{ route('attendance.photo', $row->id) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1 rounded-xl bg-gray-100 hover:bg-brand-primary hover:text-white text-gray-700 font-bold text-[11px] transition-colors">
                                                    Lihat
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
        @endif

    </div>
</x-app-layout>
