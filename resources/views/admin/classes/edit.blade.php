@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.classes.show', $class) }}"
           class="flex items-center justify-center w-9 h-9 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors">
            <svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Edit Kelas</p>
            <h1 class="text-2xl font-black text-brand-dark">{{ $class->name }}</h1>
        </div>
    </div>

    <form action="{{ route('admin.classes.update', $class) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary mb-5">Informasi Kelas</p>

                    <div class="mb-4">
                        <label for="name" class="block text-xs font-bold text-brand-dark mb-1.5">Nama Kelas <span class="text-brand-primary">*</span></label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $class->name) }}"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 @error('name') border-red-400 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="code" class="block text-xs font-bold text-brand-dark mb-1.5">Kode Kelas <span class="text-brand-primary">*</span></label>
                        <input type="text" name="code" id="code"
                               value="{{ old('code', $class->code) }}"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5 font-mono @error('code') border-red-400 @enderror">
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="grade" class="block text-xs font-bold text-brand-dark mb-1.5">Tingkat <span class="text-brand-primary">*</span></label>
                            <select name="grade" id="grade"
                                    class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                <option value="10" {{ old('grade', $class->grade) == '10' ? 'selected' : '' }}>Kelas 10</option>
                                <option value="11" {{ old('grade', $class->grade) == '11' ? 'selected' : '' }}>Kelas 11</option>
                                <option value="12" {{ old('grade', $class->grade) == '12' ? 'selected' : '' }}>Kelas 12</option>
                            </select>
                        </div>
                        <div>
                            <label for="major_id" class="block text-xs font-bold text-brand-dark mb-1.5">Jurusan <span class="text-brand-primary">*</span></label>
                            <select name="major_id" id="major_id"
                                    class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                @foreach($majors as $major)
                                    <option value="{{ $major->id }}" {{ old('major_id', $class->major_id) == $major->id ? 'selected' : '' }}>
                                        {{ $major->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="teacher_id" class="block text-xs font-bold text-brand-dark mb-1.5">Wali Kelas</label>
                        <select name="teacher_id" id="teacher_id"
                                class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            <option value="">-- Tidak Ada Wali Kelas --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id', $class->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }} ({{ $teacher->nip }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold text-brand-dark mb-1.5">Keterangan</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">{{ old('description', $class->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6 space-y-3">
                    <button type="submit"
                            class="w-full bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.classes.show', $class) }}"
                       class="block w-full text-center bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                        Batal
                    </a>
                </div>

                <div class="rounded-3xl bg-white border border-red-100 shadow-sm p-6">
                    <p class="text-xs font-black uppercase tracking-wider text-red-500 mb-4">Zona Bahaya</p>
                    <form action="{{ route('admin.classes.destroy', $class) }}" method="POST"
                          onsubmit="return confirm('Hapus kelas {{ $class->name }}? Tidak dapat dibatalkan.')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-black text-xs rounded-2xl px-6 py-3 transition-colors border border-red-200">
                            Hapus Kelas
                        </button>
                    </form>
                    <p class="text-[10px] text-red-400 mt-2 text-center">Hanya bisa dihapus jika tidak ada siswa</p>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
