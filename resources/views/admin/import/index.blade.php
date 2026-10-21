@extends('layouts.app')

@section('title', 'Impor Data Massal Siswa & Orang Tua')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- Header Section -->
    <div class="p-6 sm:p-8 rounded-3xl bg-[#111215] text-white shadow-2xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-primary/20 border border-brand-primary/40 text-brand-primary text-xs font-black uppercase tracking-wider">
                <span>Sinkronisasi Data Massal</span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-black tracking-tight leading-tight uppercase">
                Impor Siswa & <span class="text-brand-lime">Orang Tua</span>
            </h1>
            <p class="text-xs sm:text-sm text-gray-400 font-medium">
                Unggah file CSV atau Excel (XLSX) untuk menambahkan akun siswa dan orang tua sekaligus secara otomatis.
            </p>
        </div>

        <div class="z-10 shrink-0">
            <a href="{{ route('admin.import.template') }}" 
               class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-black text-xs sm:text-sm border border-white/15 transition-all shadow-sm">
                <svg class="w-4 h-4 text-brand-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh Template Excel (.xlsx)</span>
            </a>
        </div>

        <div class="absolute -right-16 -bottom-16 w-60 h-60 rounded-full bg-brand-primary/20 blur-3xl pointer-events-none"></div>
    </div>

    <!-- Upload Card & Instructions Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Form Upload (Col 7) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-sm space-y-6">
            <div class="border-b border-brand-border pb-4">
                <h2 class="text-base font-black text-brand-dark uppercase tracking-wider">Unggah Berkas</h2>
                <p class="text-xs text-brand-muted mt-0.5">Pilih file berformat .csv atau .xlsx yang telah diisi sesuai template.</p>
            </div>

            <form action="{{ route('admin.import.preview') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-brand-dark mb-2">Pilih File Spreadsheet</label>
                    <div class="border-2 border-dashed border-gray-200 hover:border-brand-primary rounded-3xl p-8 text-center transition-all bg-brand-bg/40 hover:bg-brand-primary/5 cursor-pointer"
                         onclick="document.getElementById('import_file_input').click()">
                        <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-brand-primary/10 text-brand-primary flex items-center justify-center font-black">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <p class="text-sm font-black text-brand-dark" id="file_name_display">Klik untuk memilih file CSV / XLSX</p>
                        <p class="text-[11px] text-brand-muted mt-1 font-bold">Maksimal ukuran file: 10 MB</p>
                        <input type="file" id="import_file_input" name="file" accept=".csv,.xlsx,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" class="hidden"
                               onchange="if(this.files.length) { document.getElementById('file_name_display').textContent = this.files[0].name; }">
                    </div>
                    @error('file')
                        <p class="text-xs text-rose-600 font-bold mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <a href="{{ route('admin.students.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-800">
                        &larr; Kembali ke Data Siswa
                    </a>
                    <button type="submit" class="px-6 py-3.5 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-punch transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        <span>Pratinjau & Validasi Berkas</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Instructions (Col 5) -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-brand-border">
                    <span class="w-6 h-6 rounded-full bg-brand-primary/10 text-brand-primary flex items-center justify-center font-black text-xs">i</span>
                    <h3 class="text-xs font-black uppercase tracking-wider text-brand-dark">Aturan & Petunjuk Impor</h3>
                </div>

                <ul class="space-y-3 text-xs text-brand-muted font-medium">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span><strong class="text-brand-dark">Akun Siswa Otomatis:</strong> Setiap siswa akan dibuatkan user login dengan role <em>siswa</em>. Jika email kosong, sistem otomatis membuat email: <code>siswa.[nis]@sekolah.id</code>.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span><strong class="text-brand-dark">Akun Orang Tua Otomatis:</strong> Jika data orang tua diisi, akun login role <em>orang_tua</em> akan dibuatkan dan dihubungkan ke siswa.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span><strong class="text-brand-dark">Grouping Saudara Kandung:</strong> Jika ada beberapa siswa dengan email orang tua yang sama, sistem akan otomatis menghubungkannya ke 1 akun orang tua (relasi aman 1-ke-banyak).</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span><strong class="text-brand-dark">Pencocokan Kelas Cerdas:</strong> Kelas dapat ditulis berdasarkan nama lengkap (misal: <em>X RPL 1</em>) atau kode kelas (misal: <em>10RPL1</em>).</span>
                    </li>
                </ul>
            </div>

            <div class="bg-brand-purple/10 rounded-3xl border border-brand-purple/20 p-5 space-y-2">
                <span class="text-[10px] uppercase font-black tracking-wider text-purple-700">Dukungan Format File</span>
                <p class="text-xs text-purple-900 font-medium">
                    Sistem mendukung format berkas <strong>.CSV</strong> (pemisah koma atau titik koma) dan berkas <strong>.XLSX</strong> standar Microsoft Excel tanpa perlu instalasi pihak ketiga.
                </p>
            </div>
        </div>

    </div>

</div>
@endsection
