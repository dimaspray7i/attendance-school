@extends('layouts.app')

@section('title', 'Input Presensi Manual')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.attendances.index') }}"
           class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
            <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Koreksi & Input Darurat</p>
            <h1 class="text-2xl font-black text-brand-dark">Input Presensi Manual</h1>
        </div>
    </div>

    {{-- Notice Card --}}
    <div class="rounded-3xl bg-amber-50 border border-amber-200 p-5 flex items-start gap-3">
        <span class="text-amber-700 font-black text-base">ℹ️</span>
        <div class="text-xs text-amber-800 leading-relaxed">
            <strong>Catatan Administrator:</strong> Form ini diperuntukkan bagi kasus khusus (kamera tidak dapat mendeteksi, siswa lupa absen, izin sakit, dinas/dispensasi). Sumber data akan otomatis ditandai sebagai <strong>INPUT MANUAL</strong> untuk keperluan audit.
        </div>
    </div>

    <div class="p-6 rounded-3xl bg-white border border-brand-border shadow-sm">
        <form method="POST" action="{{ route('admin.attendances.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Pilih Siswa -->
            <div>
                <label for="student_id" class="block text-xs font-bold text-gray-700 mb-1.5">Pilih Siswa <span class="text-brand-primary">*</span></label>
                <select id="student_id" name="student_id" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                    <option value="">-- Cari dan Pilih Siswa --</option>
                    @foreach($students as $st)
                        <option value="{{ $st->id }}" {{ old('student_id') == $st->id ? 'selected' : '' }}>
                            {{ $st->full_name }} (NIS: {{ $st->nis }}) - {{ $st->schoolClass->name ?? '-' }}
                        </option>
                    @endforeach
                </select>
                @error('student_id') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            <!-- Pilih Sesi Presensi -->
            <div>
                <label for="session_id" class="block text-xs font-bold text-gray-700 mb-1.5">Sesi Presensi (Opsional)</label>
                <select id="session_id" name="session_id" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                    <option value="">-- Tanpa Sesi Khusus (Presensi Umum) --</option>
                    @foreach($sessions as $sess)
                        <option value="{{ $sess->id }}" {{ old('session_id') == $sess->id ? 'selected' : '' }}>
                            {{ $sess->title }} ({{ substr($sess->start_time, 0, 5) }} - {{ substr($sess->end_time, 0, 5) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Tanggal -->
                <div>
                    <label for="date" class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Absensi <span class="text-brand-primary">*</span></label>
                    <input type="date" id="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required
                           class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                    @error('date') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Jam -->
                <div>
                    <label for="time" class="block text-xs font-bold text-gray-700 mb-1.5">Waktu / Jam Masuk <span class="text-brand-primary">*</span></label>
                    <input type="time" id="time" name="time" value="{{ old('time', now()->format('H:i')) }}" required
                           class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                    @error('time') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Status Kehadiran -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-2">Status Kehadiran <span class="text-brand-primary">*</span></label>
                <div class="grid grid-cols-2 sm:grid-cols-6 gap-2">
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-emerald-50/50">
                        <input type="radio" name="status" value="hadir" {{ old('status', 'hadir') === 'hadir' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                        <span class="text-xs font-bold text-emerald-700">Hadir</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-amber-50/50">
                        <input type="radio" name="status" value="terlambat" {{ old('status') === 'terlambat' ? 'checked' : '' }} class="text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-amber-700">Terlambat</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-sky-50/50">
                        <input type="radio" name="status" value="izin" {{ old('status') === 'izin' ? 'checked' : '' }} class="text-sky-600 focus:ring-sky-500">
                        <span class="text-xs font-bold text-sky-700">Izin</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-purple-50/50">
                        <input type="radio" name="status" value="sakit" {{ old('status') === 'sakit' ? 'checked' : '' }} class="text-purple-600 focus:ring-purple-500">
                        <span class="text-xs font-bold text-purple-700">Sakit</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-amber-50/50">
                        <input type="radio" name="status" value="dispensasi" {{ old('status') === 'dispensasi' ? 'checked' : '' }} class="text-amber-800 focus:ring-amber-600">
                        <span class="text-xs font-bold text-amber-800">Dispensasi</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-brand-border cursor-pointer hover:bg-rose-50/50">
                        <input type="radio" name="status" value="alpa" {{ old('status') === 'alpa' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                        <span class="text-xs font-bold text-rose-700">Alpa</span>
                    </label>
                </div>
                @error('status') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            <!-- Keterangan -->
            <div>
                <label for="notes" class="block text-xs font-bold text-gray-700 mb-1.5">Keterangan / Alasan Tambahan</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Contoh: Mengikuti lomba debat atau sakit flu..."
                          class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">{{ old('notes') }}</textarea>
            </div>

            <!-- Lampiran Dokumen -->
            <div>
                <label for="attachment" class="block text-xs font-bold text-gray-700 mb-1.5">Lampiran Berkas (Surat Dokter / Izin, Opsional)</label>
                <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-bg file:text-brand-dark hover:file:bg-gray-200">
                <p class="text-[11px] text-gray-400 mt-1">Format didukung: PDF, JPG, PNG. Maksimal 4MB.</p>
            </div>

            <div class="pt-4 border-t border-brand-border flex items-center justify-end gap-3">
                <a href="{{ route('admin.attendances.index') }}"
                   class="px-5 py-2.5 rounded-2xl bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-3 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-md shadow-brand-primary/30 transition-all">
                    Simpan Presensi Manual
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
