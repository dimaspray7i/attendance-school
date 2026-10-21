@extends('layouts.app')

@section('title', 'Tambah Orang Tua / Wali')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.parents.index') }}"
           class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
            <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Manajemen Orang Tua</p>
            <h1 class="text-2xl font-black text-brand-dark">Tambah Akun Orang Tua / Wali Baru</h1>
        </div>
    </div>

    <form action="{{ route('admin.parents.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">
                {{-- Data Pribadi --}}
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-5">Informasi Pribadi & Kontak</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="nik" class="block text-xs font-bold text-brand-dark mb-1.5">
                                NIK Wali (KTP)
                                <span class="text-gray-400 font-normal">(kunci login portal)</span>
                            </label>
                            <input type="text" name="nik" id="nik"
                                   value="{{ old('nik') }}"
                                   placeholder="16 digit NIK..."
                                   maxlength="20"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 font-mono @error('nik') border-red-400 @enderror">
                            @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="full_name" class="block text-xs font-bold text-brand-dark mb-1.5">Nama Lengkap <span class="text-brand-primary">*</span></label>
                            <input type="text" name="full_name" id="full_name"
                                   value="{{ old('full_name') }}"
                                   placeholder="Nama lengkap orang tua / wali"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('full_name') border-red-400 @enderror">
                            @error('full_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="relationship" class="block text-xs font-bold text-brand-dark mb-1.5">Hubungan Keluarga <span class="text-brand-primary">*</span></label>
                            <select name="relationship" id="relationship"
                                    class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('relationship') border-red-400 @enderror">
                                <option value="">-- Pilih Hubungan --</option>
                                <option value="ayah" {{ old('relationship') === 'ayah' ? 'selected' : '' }}>Ayah</option>
                                <option value="ibu" {{ old('relationship') === 'ibu' ? 'selected' : '' }}>Ibu</option>
                                <option value="wali" {{ old('relationship', 'wali') === 'wali' ? 'selected' : '' }}>Wali</option>
                                <option value="kakek" {{ old('relationship') === 'kakek' ? 'selected' : '' }}>Kakek</option>
                                <option value="nenek" {{ old('relationship') === 'nenek' ? 'selected' : '' }}>Nenek</option>
                                <option value="lainnya" {{ old('relationship') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('relationship') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="block text-xs font-bold text-brand-dark mb-1.5">No. Telepon / WhatsApp <span class="text-brand-primary">*</span></label>
                            <input type="text" name="phone" id="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('phone') border-red-400 @enderror">
                            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="occupation" class="block text-xs font-bold text-brand-dark mb-1.5">Pekerjaan</label>
                        <input type="text" name="occupation" id="occupation"
                               value="{{ old('occupation') }}"
                               placeholder="Contoh: Wiraswasta / Karyawan Swasta"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                    </div>

                    <div>
                        <label for="address" class="block text-xs font-bold text-brand-dark mb-1.5">Alamat Domisili</label>
                        <textarea name="address" id="address" rows="3"
                                  placeholder="Alamat tempat tinggal lengkap..."
                                  class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">{{ old('address') }}</textarea>
                    </div>
                </div>

                {{-- Akun Login --}}
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-5">Kredensial Login Pengguna</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-bold text-brand-dark mb-1.5">Email Akun <span class="text-brand-primary">*</span></label>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email') }}"
                                   placeholder="ortu@sekolah.id"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('email') border-red-400 @enderror">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password" class="block text-xs font-bold text-brand-dark mb-1.5">Password <span class="text-brand-primary">*</span></label>
                            <input type="password" name="password" id="password"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('password') border-red-400 @enderror">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar: Hubungkan Anak / Siswa --}}
            <div class="space-y-4">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-2">Pilih Siswa / Anak <span class="text-brand-primary">*</span></p>
                    <p class="text-[10px] text-brand-muted mb-4">Centang satu atau lebih siswa yang dinaungi</p>

                    @error('student_ids')
                        <p class="text-red-500 text-xs mb-3 font-bold">{{ $message }}</p>
                    @enderror

                    <div class="max-h-72 overflow-y-auto space-y-2 pr-1 divide-y divide-brand-border/40">
                        @forelse($students as $student)
                            <label class="flex items-center gap-3 pt-2 cursor-pointer hover:bg-brand-bg/50 p-2 rounded-xl transition-colors">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}"
                                       {{ in_array($student->id, old('student_ids', [])) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded text-brand-primary focus:ring-brand-primary border-brand-border">
                                <div class="text-xs">
                                    <p class="font-bold text-brand-dark">{{ $student->full_name }}</p>
                                    <p class="text-[10px] text-brand-muted">NIS: {{ $student->nis }} · {{ $student->schoolClass->name ?? '-' }}</p>
                                </div>
                            </label>
                        @empty
                            <p class="text-xs text-brand-muted text-center py-4">Belum ada siswa terdaftar</p>
                        @endforelse
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6 space-y-3">
                    <button type="submit"
                            class="w-full bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Simpan Orang Tua
                    </button>
                    <a href="{{ route('admin.parents.index') }}"
                       class="block w-full text-center bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Batal
                    </a>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
