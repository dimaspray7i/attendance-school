@extends('layouts.app')

@section('title', 'Edit Sesi Presensi: ' . $session->title)

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.attendance-sessions.index') }}"
           class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
            <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Manajemen Sesi</p>
            <h1 class="text-2xl font-black text-brand-dark">Edit Sesi Presensi</h1>
        </div>
    </div>

    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-3.5 text-xs font-bold text-red-700">
            ✗ {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.attendance-sessions.update', $session) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-3xl bg-white border border-brand-border p-6 shadow-sm space-y-4">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-2">Informasi Sesi</p>

                    <div>
                        <label for="title" class="block text-xs font-bold text-brand-dark mb-1.5">Judul Sesi <span class="text-brand-primary">*</span></label>
                        <input type="text" name="title" id="title"
                               value="{{ old('title', $session->title) }}"
                               placeholder="Contoh: Presensi Masuk Pagi, Presensi Pulang"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('title') border-red-400 @enderror">
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="date" class="block text-xs font-bold text-brand-dark mb-1.5">Tanggal <span class="text-brand-primary">*</span></label>
                            <input type="date" name="date" id="date"
                                   value="{{ old('date', $session->date ? $session->date->format('Y-m-d') : '') }}"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('date') border-red-400 @enderror">
                            @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="type" class="block text-xs font-bold text-brand-dark mb-1.5">Jenis Presensi <span class="text-brand-primary">*</span></label>
                            <select name="type" id="type"
                                    class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                <option value="masuk" {{ old('type', $session->type) === 'masuk' ? 'selected' : '' }}>Presensi Masuk</option>
                                <option value="pulang" {{ old('type', $session->type) === 'pulang' ? 'selected' : '' }}>Presensi Pulang</option>
                                <option value="kegiatan" {{ old('type', $session->type) === 'kegiatan' ? 'selected' : '' }}>Kegiatan Khusus / Upacara</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="class_id" class="block text-xs font-bold text-brand-dark mb-1.5">Cakupan Kelas</label>
                        <select name="class_id" id="class_id"
                                class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            <option value="">-- Semua Kelas (Seluruh Siswa) --</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ old('class_id', $session->class_id) == $c->id ? 'selected' : '' }}>
                                    Kelas {{ $c->name }} ({{ $c->major->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-brand-muted mt-1">Kosongkan jika sesi ini berlaku untuk seluruh siswa di semua kelas.</p>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold text-brand-dark mb-1.5">Keterangan / Catatan Sesi</label>
                        <textarea name="description" id="description" rows="2"
                                  placeholder="Catatan tambahan untuk sesi ini (opsional)..."
                                  class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">{{ old('description', $session->description) }}</textarea>
                    </div>
                </div>

                {{-- Waktu & Batas Keterlambatan --}}
                <div class="rounded-3xl bg-white border border-brand-border p-6 shadow-sm space-y-4">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-2">Jam Operasional & Toleransi</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="start_time" class="block text-xs font-bold text-brand-dark mb-1.5">Jam Dibuka <span class="text-brand-primary">*</span></label>
                            <input type="time" name="start_time" id="start_time"
                                   value="{{ old('start_time', substr($session->start_time, 0, 5)) }}"
                                   class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('start_time') border-red-400 @enderror">
                            <p class="text-[10px] text-brand-muted mt-1">Kamera mulai aktif menerima absen.</p>
                            @error('start_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="late_tolerance_time" class="block text-xs font-bold text-brand-dark mb-1.5">Batas Tepat Waktu <span class="text-brand-primary">*</span></label>
                            <input type="time" name="late_tolerance_time" id="late_tolerance_time"
                                   value="{{ old('late_tolerance_time', substr($session->late_tolerance_time, 0, 5)) }}"
                                   class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('late_tolerance_time') border-red-400 @enderror">
                            <p class="text-[10px] text-amber-600 font-bold mt-1">Lewat jam ini dianggap TERLAMBAT.</p>
                            @error('late_tolerance_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="end_time" class="block text-xs font-bold text-brand-dark mb-1.5">Jam Ditutup <span class="text-brand-primary">*</span></label>
                            <input type="time" name="end_time" id="end_time"
                                   value="{{ old('end_time', substr($session->end_time, 0, 5)) }}"
                                   class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('end_time') border-red-400 @enderror">
                            <p class="text-[10px] text-brand-muted mt-1">Setelah jam ini kamera tertutup.</p>
                            @error('end_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6 space-y-4">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Status Sesi</p>

                    <div class="p-3.5 rounded-2xl bg-brand-bg flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-brand-dark block">Status Aktif</span>
                            <span class="text-[10px] text-brand-muted">Kamera dapat mendeteksi jika aktif</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $session->is_active) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                        </label>
                    </div>

                    <div class="text-xs text-brand-muted space-y-2 leading-relaxed pt-2 border-t border-brand-border">
                        <p>✓ Mengubah sesi ini tidak membuat duplikat sesi baru.</p>
                        <p>✓ Rekaman kehadiran siswa yang sudah masuk tetap aman dan terhubung ke sesi ini.</p>
                    </div>

                    <button type="submit"
                            class="w-full bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-6 py-3.5 transition-colors shadow-sm">
                        Simpan Perubahan Sesi
                    </button>
                    <a href="{{ route('admin.attendance-sessions.index') }}"
                       class="block w-full text-center bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Batal
                    </a>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
