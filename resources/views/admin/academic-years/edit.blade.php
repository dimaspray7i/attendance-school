@extends('layouts.app')

@section('title', 'Edit Tahun Ajaran')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.academic-years.show', $academicYear) }}"
           class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
            <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Edit Tahun Ajaran</p>
            <h1 class="text-2xl font-black text-brand-dark">{{ $academicYear->name }}</h1>
        </div>
    </div>

    <form action="{{ route('admin.academic-years.update', $academicYear) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-5">Periode Akademik</p>

                    <div class="mb-4">
                        <label for="name" class="block text-xs font-bold text-brand-dark mb-1.5">Nama Tahun Ajaran <span class="text-brand-primary">*</span></label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $academicYear->name) }}"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('name') border-red-400 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="start_year" class="block text-xs font-bold text-brand-dark mb-1.5">Tahun Mulai <span class="text-brand-primary">*</span></label>
                            <input type="number" name="start_year" id="start_year"
                                   value="{{ old('start_year', $academicYear->start_year) }}"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('start_year') border-red-400 @enderror">
                            @error('start_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="end_year" class="block text-xs font-bold text-brand-dark mb-1.5">Tahun Selesai <span class="text-brand-primary">*</span></label>
                            <input type="number" name="end_year" id="end_year"
                                   value="{{ old('end_year', $academicYear->end_year) }}"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('end_year') border-red-400 @enderror">
                            @error('end_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="start_date" class="block text-xs font-bold text-brand-dark mb-1.5">Tanggal Mulai <span class="text-brand-primary">*</span></label>
                            <input type="date" name="start_date" id="start_date"
                                   value="{{ old('start_date', $academicYear->start_date ? $academicYear->start_date->format('Y-m-d') : '') }}"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('start_date') border-red-400 @enderror">
                            @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="end_date" class="block text-xs font-bold text-brand-dark mb-1.5">Tanggal Selesai <span class="text-brand-primary">*</span></label>
                            <input type="date" name="end_date" id="end_date"
                                   value="{{ old('end_date', $academicYear->end_date ? $academicYear->end_date->format('Y-m-d') : '') }}"
                                   class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('end_date') border-red-400 @enderror">
                            @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold text-brand-dark mb-1.5">Keterangan</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">{{ old('description', $academicYear->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-4">Status</p>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $academicYear->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-brand-primary focus:ring-brand-primary border-brand-border">
                        <span class="text-xs font-bold text-brand-dark">Jadikan Tahun Ajaran Aktif</span>
                    </label>
                </div>

                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6 space-y-3">
                    <button type="submit"
                            class="w-full bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.academic-years.show', $academicYear) }}"
                       class="block w-full text-center bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Batal
                    </a>
                </div>

                <div class="rounded-3xl bg-white border border-red-100 shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-red-500 mb-4">Zona Bahaya</p>
                    <form action="{{ route('admin.academic-years.destroy', $academicYear) }}" method="POST"
                          onsubmit="return confirm('Hapus tahun ajaran {{ $academicYear->name }}? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-black text-xs rounded-2xl px-6 py-3 transition-colors border border-red-200">
                            Hapus Tahun Ajaran
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
