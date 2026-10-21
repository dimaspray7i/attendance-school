@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.teachers.index') }}"
           class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
            <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Data Guru</p>
            <h1 class="text-2xl font-black text-brand-dark">Tambah Guru Baru</h1>
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.teachers.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Main Fields --}}
            <div class="lg:col-span-2 space-y-4">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-5">Informasi Pribadi</p>

                    {{-- NIP --}}
                    <div class="mb-4">
                        <label for="nip" class="block text-xs font-bold text-brand-dark mb-1.5">NIP <span class="text-brand-primary">*</span></label>
                        <input type="text" name="nip" id="nip"
                               value="{{ old('nip') }}"
                               placeholder="Nomor Induk Pegawai"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('nip') border-red-400 @enderror">
                        @error('nip') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Name --}}
                    <div class="mb-4">
                        <label for="name" class="block text-xs font-bold text-brand-dark mb-1.5">Nama Lengkap <span class="text-brand-primary">*</span></label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name') }}"
                               placeholder="Nama lengkap guru"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('name') border-red-400 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Gender --}}
                    <div class="mb-4">
                        <label for="gender" class="block text-xs font-bold text-brand-dark mb-1.5">Jenis Kelamin <span class="text-brand-primary">*</span></label>
                        <select name="gender" id="gender"
                                class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('gender') border-red-400 @enderror">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="mb-4">
                        <label for="phone" class="block text-xs font-bold text-brand-dark mb-1.5">No. Telepon</label>
                        <input type="text" name="phone" id="phone"
                               value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('phone') border-red-400 @enderror">
                        @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="block text-xs font-bold text-brand-dark mb-1.5">Email</label>
                        <input type="email" name="email" id="email"
                               value="{{ old('email') }}"
                               placeholder="guru@sekolah.id"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('email') border-red-400 @enderror">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <label for="address" class="block text-xs font-bold text-brand-dark mb-1.5">Alamat</label>
                        <textarea name="address" id="address" rows="3"
                                  placeholder="Alamat lengkap..."
                                  class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('address') border-red-400 @enderror">{{ old('address') }}</textarea>
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-4">
                {{-- Status --}}
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-5">Status</p>
                    <select name="status" id="status"
                            class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                {{-- Actions --}}
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6 space-y-3">
                    <button type="submit"
                            class="w-full bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Simpan Guru
                    </button>
                    <a href="{{ route('admin.teachers.index') }}"
                       class="block w-full text-center bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Batal
                    </a>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
