@extends('layouts.app')

@section('title', 'Buat Pengajuan Izin / Sakit')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Back Button & Breadcrumbs -->
    <div class="flex items-center justify-between">
        <a href="{{ route('orangtua.requests.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-brand-muted hover:text-brand-dark transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>Kembali ke Riwayat Izin</span>
        </a>
    </div>

    <!-- FORM CARD -->
    <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-brand-border bg-gradient-to-r from-brand-bg to-white">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-primary/10 text-brand-primary text-xs font-black uppercase tracking-wider mb-2">
                Formulir Resmi
            </span>
            <h2 class="text-xl sm:text-2xl font-black text-brand-dark tracking-tight">
                Pengajuan Ketidakhadiran Siswa
            </h2>
            <p class="text-xs text-brand-muted mt-1">
                Data yang Anda kirimkan akan diverifikasi oleh Admin/Kesiswaan sebelum status presensi diperbarui secara otomatis.
            </p>
        </div>

        <form action="{{ route('orangtua.requests.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- Pilih Anak -->
            <div class="space-y-1.5">
                <label for="student_id" class="block text-xs font-black uppercase tracking-wider text-brand-dark">
                    Nama Siswa <span class="text-rose-500">*</span>
                </label>
                <select name="student_id" id="student_id" required
                        class="w-full rounded-2xl border-brand-border bg-white text-sm font-semibold text-brand-dark focus:border-brand-primary focus:ring-brand-primary py-3 px-4 shadow-sm">
                    <option value="">-- Pilih Siswa (Putra/Putri Anda) --</option>
                    @foreach($children as $child)
                        <option value="{{ $child->id }}" {{ old('student_id') == $child->id ? 'selected' : '' }}>
                            {{ $child->full_name }} (NIS: {{ $child->nis }} - Kelas: {{ $child->schoolClass->name ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <p class="text-xs font-bold text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis Permohonan -->
            <div class="space-y-2">
                <label class="block text-xs font-black uppercase tracking-wider text-brand-dark">
                    Jenis Permohonan <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="flex items-center gap-3 p-4 rounded-2xl border border-brand-border cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="type" value="sakit" {{ old('type') == 'sakit' ? 'checked' : '' }} required class="text-brand-primary focus:ring-brand-primary">
                        <div>
                            <div class="text-sm font-black text-brand-dark">Sakit</div>
                            <div class="text-[11px] text-brand-muted">Disertai surat dokter / keterangan sakit</div>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-4 rounded-2xl border border-brand-border cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="type" value="izin" {{ old('type', 'izin') == 'izin' ? 'checked' : '' }} required class="text-brand-primary focus:ring-brand-primary">
                        <div>
                            <div class="text-sm font-black text-brand-dark">Izin</div>
                            <div class="text-[11px] text-brand-muted">Keperluan keluarga / urusan penting</div>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-4 rounded-2xl border border-brand-border cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="type" value="dispensasi" {{ old('type') == 'dispensasi' ? 'checked' : '' }} required class="text-brand-primary focus:ring-brand-primary">
                        <div>
                            <div class="text-sm font-black text-brand-dark">Dispensasi</div>
                            <div class="text-[11px] text-brand-muted">Tugas sekolah / lomba / kegiatan luar</div>
                        </div>
                    </label>
                </div>
                @error('type')
                    <p class="text-xs font-bold text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Rentang Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="start_date" class="block text-xs font-black uppercase tracking-wider text-brand-dark">
                        Tanggal Mulai <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required
                           class="w-full rounded-2xl border-brand-border text-sm font-semibold text-brand-dark focus:border-brand-primary focus:ring-brand-primary py-3 px-4 shadow-sm">
                    @error('start_date')
                        <p class="text-xs font-bold text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="end_date" class="block text-xs font-black uppercase tracking-wider text-brand-dark">
                        Tanggal Selesai <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', date('Y-m-d')) }}" required
                           class="w-full rounded-2xl border-brand-border text-sm font-semibold text-brand-dark focus:border-brand-primary focus:ring-brand-primary py-3 px-4 shadow-sm">
                    @error('end_date')
                        <p class="text-xs font-bold text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Alasan / Penjelasan -->
            <div class="space-y-1.5">
                <label for="reason" class="block text-xs font-black uppercase tracking-wider text-brand-dark">
                    Alasan / Keterangan Lengkap <span class="text-rose-500">*</span>
                </label>
                <textarea name="reason" id="reason" rows="4" required
                          placeholder="Jelaskan secara rinci alasan ketidakhadiran putra/putri Anda..."
                          class="w-full rounded-2xl border-brand-border text-sm font-medium text-brand-dark focus:border-brand-primary focus:ring-brand-primary p-4 shadow-sm">{{ old('reason') }}</textarea>
                @error('reason')
                    <p class="text-xs font-bold text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Lampiran Berkas Bukti -->
            <div class="space-y-1.5">
                <label for="attachment" class="block text-xs font-black uppercase tracking-wider text-brand-dark">
                    Lampiran Berkas / Surat Keterangan <span class="text-gray-400 font-normal">(Opsional)</span>
                </label>
                <div class="p-4 rounded-2xl border-2 border-dashed border-brand-border hover:border-brand-primary transition-colors bg-gray-50/50">
                    <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-brand-primary file:text-white hover:file:bg-brand-primary-hover file:cursor-pointer cursor-pointer">
                    <p class="text-[11px] text-gray-500 mt-2 font-medium">
                        Format didukung: PDF, JPG, JPEG, PNG (Maksimal 4 MB). Disarankan melampirkan surat dokter untuk jenis Sakit.
                    </p>
                </div>
                @error('attachment')
                    <p class="text-xs font-bold text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="pt-4 border-t border-brand-border flex items-center justify-end gap-3">
                <a href="{{ route('orangtua.requests.index') }}" class="px-5 py-3 rounded-2xl border border-brand-border font-extrabold text-xs text-gray-600 hover:bg-gray-100 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 rounded-2xl bg-brand-primary text-white font-black text-xs sm:text-sm shadow-lg shadow-brand-primary/30 hover:bg-brand-primary-hover transition-all hover:scale-[1.02]">
                    Kirim Permohonan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
