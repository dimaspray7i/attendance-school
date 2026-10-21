@extends('layouts.app')

@section('title', 'Tambah Jurusan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.majors.index') }}"
           class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
            <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Manajemen Jurusan</p>
            <h1 class="text-2xl font-black text-brand-dark">Tambah Jurusan Baru</h1>
        </div>
    </div>

    <form action="{{ route('admin.majors.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-5">Informasi Jurusan</p>

                    {{-- Name --}}
                    <div class="mb-4">
                        <label for="name" class="block text-xs font-bold text-brand-dark mb-1.5">Nama Jurusan <span class="text-brand-primary">*</span></label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Teknik Komputer dan Jaringan"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('name') border-red-400 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Code --}}
                    <div class="mb-4">
                        <label for="code" class="block text-xs font-bold text-brand-dark mb-1.5">Kode Jurusan <span class="text-brand-primary">*</span></label>
                        <input type="text" name="code" id="code"
                               value="{{ old('code') }}"
                               placeholder="Contoh: TKJ"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 font-mono @error('code') border-red-400 @enderror">
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-xs font-bold text-brand-dark mb-1.5">Deskripsi</label>
                        <textarea name="description" id="description" rows="4"
                                  placeholder="Penjelasan ringkas mengenai jurusan..."
                                  class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6 space-y-3">
                    <button type="submit"
                            class="w-full bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Simpan Jurusan
                    </button>
                    <a href="{{ route('admin.majors.index') }}"
                       class="block w-full text-center bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Batal
                    </a>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
