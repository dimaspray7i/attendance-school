<x-app-layout>
    @section('title', 'Detail Catatan Presensi')

    <div class="max-w-2xl mx-auto space-y-6">

        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-6">
            <div class="flex items-center justify-between pb-6 border-b border-brand-border">
                <div>
                    <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Data Verifikasi</span>
                    <h2 class="text-xl font-black text-brand-dark">Detail Presensi Siswa</h2>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.attendances.edit', $attendance->id) }}" class="px-4 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-extrabold text-xs transition-colors">
                        Edit Data
                    </a>
                    <a href="{{ route('admin.attendances.index', ['date' => $attendance->date->format('Y-m-d')]) }}" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors">
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Identity Card -->
            <div class="p-4 rounded-2xl bg-brand-bg flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-brand-primary text-white font-black text-lg flex items-center justify-center">
                        {{ substr($attendance->student->full_name ?? 'S', 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-black text-base text-brand-dark">{{ $attendance->student->full_name ?? '-' }}</h3>
                        <p class="text-xs text-brand-muted">NIS: {{ $attendance->student->nis ?? '-' }} &bull; Kelas: {{ $attendance->student->schoolClass->name ?? '-' }}</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $attendance->status_badge_class }}">
                    {{ $attendance->status_label }}
                </span>
            </div>

            <!-- Metadata Grid -->
            <div class="grid grid-cols-2 gap-4 text-xs">
                <div class="p-3 rounded-xl border border-brand-border">
                    <span class="text-brand-muted font-medium">Tanggal Presensi</span>
                    <p class="font-black text-brand-dark text-sm mt-0.5">{{ $attendance->date->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
                <div class="p-3 rounded-xl border border-brand-border">
                    <span class="text-brand-muted font-medium">Waktu Masuk</span>
                    <p class="font-black text-brand-dark text-sm mt-0.5">{{ substr($attendance->time, 0, 5) }} WIB</p>
                </div>
                <div class="p-3 rounded-xl border border-brand-border">
                    <span class="text-brand-muted font-medium">Alamat IP</span>
                    <p class="font-bold text-gray-700 text-xs mt-0.5">{{ $attendance->ip_address ?? 'Tidak tercatat' }}</p>
                </div>
                <div class="p-3 rounded-xl border border-brand-border">
                    <span class="text-brand-muted font-medium">Perangkat / Browser</span>
                    <p class="font-bold text-gray-700 text-xs mt-0.5 truncate">{{ $attendance->device_info ?? 'Kamera Browser' }}</p>
                </div>
                <div class="col-span-2 p-3 rounded-xl border border-brand-border">
                    <span class="text-brand-muted font-medium">Keterangan Catatan</span>
                    <p class="font-medium text-gray-800 text-xs mt-0.5">{{ $attendance->notes ?? '-' }}</p>
                </div>
            </div>

            <!-- Photo Evidence -->
            @if($attendance->photo_path)
                <div>
                    <h4 class="text-xs font-bold text-gray-700 mb-2">Bukti Foto Tangkapan Kamera</h4>
                    <div class="max-w-xs rounded-2xl overflow-hidden border-2 border-brand-border shadow-sm">
                        <img src="{{ route('attendance.photo', $attendance->id) }}" alt="Bukti Presensi" class="w-full h-auto object-cover">
                    </div>
                </div>
            @endif

            <!-- Attachment File -->
            @if($attendance->attachment_path)
                <div class="p-4 rounded-2xl bg-brand-bg flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-brand-dark">Berkas Lampiran Tambahan</p>
                        <p class="text-[11px] text-gray-500">Surat keterangan dokter atau izin resmi</p>
                    </div>
                    <a href="{{ Storage::disk('local')->url($attendance->attachment_path) }}" target="_blank" class="px-4 py-2 rounded-xl bg-brand-dark text-white font-bold text-xs hover:bg-black transition-colors">
                        Unduh Berkas
                    </a>
                </div>
            @endif

        </div>

    </div>
</x-app-layout>
