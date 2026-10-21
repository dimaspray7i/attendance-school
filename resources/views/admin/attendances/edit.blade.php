<x-app-layout>
    @section('title', 'Ubah Catatan Presensi')

    <div class="max-w-2xl mx-auto space-y-6">

        <div class="p-6 rounded-3xl bg-white border border-brand-border shadow-sm">
            <div class="flex items-center justify-between pb-6 border-b border-brand-border">
                <div>
                    <h2 class="text-xl font-black text-brand-dark">Edit Presensi Siswa</h2>
                    <p class="text-xs text-brand-muted">Siswa: <strong class="text-brand-dark">{{ $attendance->student->full_name }}</strong> &bull; Tanggal: {{ $attendance->date->isoFormat('D MMMM Y') }}</p>
                </div>
                <a href="{{ route('admin.attendances.index', ['date' => $attendance->date->format('Y-m-d')]) }}" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors">
                    Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('admin.attendances.update', $attendance->id) }}" class="pt-6 space-y-4">
                @csrf
                @method('PUT')

                <!-- Jam -->
                <div>
                    <label for="time" class="block text-xs font-bold text-gray-700 mb-1">Waktu Absensi <span class="text-rose-500">*</span></label>
                    <input type="time" id="time" name="time" value="{{ old('time', substr($attendance->time, 0, 5)) }}" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                </div>

                <!-- Status Kehadiran -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">Status Kehadiran <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-brand-bg">
                            <input type="radio" name="status" value="hadir" {{ old('status', $attendance->status) === 'hadir' ? 'checked' : '' }} class="text-brand-primary focus:ring-brand-primary">
                            <span class="text-xs font-bold text-emerald-700">Hadir</span>
                        </label>
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-brand-bg">
                            <input type="radio" name="status" value="terlambat" {{ old('status', $attendance->status) === 'terlambat' ? 'checked' : '' }} class="text-brand-primary focus:ring-brand-primary">
                            <span class="text-xs font-bold text-amber-700">Terlambat</span>
                        </label>
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-brand-bg">
                            <input type="radio" name="status" value="izin" {{ old('status', $attendance->status) === 'izin' ? 'checked' : '' }} class="text-brand-primary focus:ring-brand-primary">
                            <span class="text-xs font-bold text-sky-700">Izin</span>
                        </label>
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-brand-bg">
                            <input type="radio" name="status" value="sakit" {{ old('status', $attendance->status) === 'sakit' ? 'checked' : '' }} class="text-brand-primary focus:ring-brand-primary">
                            <span class="text-xs font-bold text-brand-purple">Sakit</span>
                        </label>
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-brand-bg">
                            <input type="radio" name="status" value="alpa" {{ old('status', $attendance->status) === 'alpa' ? 'checked' : '' }} class="text-brand-primary focus:ring-brand-primary">
                            <span class="text-xs font-bold text-rose-700">Alpa</span>
                        </label>
                    </div>
                </div>

                <!-- Keterangan -->
                <div>
                    <label for="notes" class="block text-xs font-bold text-gray-700 mb-1">Keterangan / Alasan Perubahan</label>
                    <textarea id="notes" name="notes" rows="3" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">{{ old('notes', $attendance->notes) }}</textarea>
                </div>

                <div class="pt-4 border-t border-brand-border flex items-center justify-end gap-3">
                    <a href="{{ route('admin.attendances.index', ['date' => $attendance->date->format('Y-m-d')]) }}" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-md shadow-brand-primary/30 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
