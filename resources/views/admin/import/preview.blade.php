@extends('layouts.app')

@section('title', 'Pratinjau Impor Data')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Header Section -->
    <div class="p-6 sm:p-8 rounded-3xl bg-[#111215] text-white shadow-2xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-lime/20 border border-brand-lime/40 text-brand-lime text-xs font-black uppercase tracking-wider">
                <span>Tahap 2 &bull; Verifikasi Data</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight uppercase">
                Pratinjau Hasil Pembacaan <span class="text-brand-lime">{{ $fileName }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-gray-400 font-medium">
                Periksa kesesuaian data siswa dan wali murid sebelum disimpan ke database.
            </p>
        </div>

        <div class="z-10 shrink-0 flex items-center gap-3">
            <a href="{{ route('admin.import.index') }}" class="px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-black text-xs transition-colors">
                Unggah File Lain
            </a>
        </div>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
            <span class="text-[10px] uppercase font-black text-brand-muted tracking-wider">Total Baris</span>
            <div class="text-3xl font-black text-brand-dark mt-1">{{ $result['total_rows'] }}</div>
            <span class="text-[10px] text-gray-400 font-bold">Data dibaca</span>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
            <span class="text-[10px] uppercase font-black text-emerald-600 tracking-wider">Siap Diimpor</span>
            <div class="text-3xl font-black text-emerald-600 mt-1">{{ $result['valid_count'] }}</div>
            <span class="text-[10px] text-gray-400 font-bold">Lolos verifikasi</span>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
            <span class="text-[10px] uppercase font-black text-amber-500 tracking-wider">Peringatan</span>
            <div class="text-3xl font-black text-amber-500 mt-1">{{ $result['warning_count'] }}</div>
            <span class="text-[10px] text-gray-400 font-bold">Otomatis disesuaikan</span>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
            <span class="text-[10px] uppercase font-black text-rose-500 tracking-wider">Error / Ditolak</span>
            <div class="text-3xl font-black text-rose-500 mt-1">{{ $result['error_count'] }}</div>
            <span class="text-[10px] text-gray-400 font-bold">Perlu perbaikan</span>
        </div>
    </div>

    <!-- Preview Table -->
    <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
        <div class="p-6 border-b border-brand-border flex items-center justify-between flex-wrap gap-4">
            <div>
                <h3 class="text-base font-black text-brand-dark uppercase tracking-wider">Daftar Data Calon Siswa & Orang Tua</h3>
                <p class="text-xs text-brand-muted mt-0.5">Tinjau baris yang akan dibuatkan akun pengguna dan relasi keluarga.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Valid
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Peringatan
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span> Error
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-brand-border bg-brand-bg/50 text-[10px] uppercase tracking-wider font-black text-brand-muted">
                        <th class="py-3.5 px-4 text-center">Baris</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">NIS & NISN</th>
                        <th class="py-3.5 px-4">Nama Siswa</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Akun Siswa (Email)</th>
                        <th class="py-3.5 px-4">Wali Murid / Ortu</th>
                        <th class="py-3.5 px-4">Catatan Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/60">
                    @forelse($result['rows'] as $r)
                        <tr class="hover:bg-brand-bg/30 transition-colors {{ $r['status'] === 'error' ? 'bg-rose-50/40' : ($r['status'] === 'warning' ? 'bg-amber-50/20' : '') }}">
                            <td class="py-3 px-4 text-center font-mono font-bold text-gray-500">{{ $r['row_index'] }}</td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($r['status'] === 'valid')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800">
                                        Valid
                                    </span>
                                @elseif($r['status'] === 'warning')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800">
                                        Peringatan
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-100 text-rose-800">
                                        Error
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-mono font-black text-brand-dark">{{ $r['data']['nis'] }}</span>
                                @if(!empty($r['data']['nisn']))
                                    <div class="text-[10px] text-gray-400 font-mono">NISN: {{ $r['data']['nisn'] }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-black text-brand-dark">{{ $r['data']['full_name'] }}</span>
                                <div class="text-[10px] text-gray-400 font-bold">
                                    {{ $r['data']['gender'] === 'L' ? 'Laki-laki' : 'Perempuan' }} &bull; {{ $r['data']['birth_date'] }}
                                </div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-gray-100 font-black text-gray-800 text-[11px]">
                                    {{ $r['data']['class_name'] }}
                                </span>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-medium text-gray-700">{{ $r['data']['student_email'] }}</div>
                                <div class="text-[10px] text-gray-400 font-mono">Pass: {{ $r['data']['student_password'] }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($r['data']['has_parent'])
                                    <div class="font-bold text-brand-dark">{{ $r['data']['parent_name'] }}</div>
                                    <div class="text-[10px] text-brand-muted">
                                        {{ ucfirst($r['data']['parent_relationship']) }} &bull; {{ $r['data']['parent_email'] }}
                                    </div>
                                    @if($r['data']['parent_exists_in_db'])
                                        <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 text-[9px] font-black">
                                            Akun sudah ada (Ditautkan)
                                        </span>
                                    @endif
                                @else
                                    <span class="text-gray-400 italic text-[11px]">Tanpa wali murid</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-[11px]">
                                @if(!empty($r['errors']))
                                    <ul class="text-rose-600 font-bold space-y-0.5 list-disc list-inside">
                                        @foreach($r['errors'] as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                @elseif(!empty($r['warnings']))
                                    <ul class="text-amber-700 font-medium space-y-0.5 list-disc list-inside">
                                        @foreach($r['warnings'] as $warn)
                                            <li>{{ $warn }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-emerald-600 font-bold flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Semua data valid
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-brand-muted">Tidak ada data ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer Actions Form -->
        <div class="p-6 bg-brand-bg/40 border-t border-brand-border flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
            <div class="space-y-2">
                @if($result['error_count'] > 0)
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="skip_errors" form="execute_import_form" value="1" checked
                               class="w-4 h-4 rounded text-brand-primary focus:ring-brand-primary border-gray-300">
                        <span class="text-xs font-black text-brand-dark">Lewati {{ $result['error_count'] }} baris yang berstatus error dan proses baris yang valid</span>
                    </label>
                @endif

                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="direct_approve" form="execute_import_form" value="1"
                           class="w-4 h-4 rounded text-purple-600 focus:ring-purple-600 border-gray-300">
                    <span class="text-xs font-bold text-gray-700">
                        <strong>Import & Setujui Langsung</strong> (Langsung buat akun & data resmi tanpa tahap review pengajuan)
                    </span>
                </label>
                <p class="text-[11px] text-brand-muted italic">Default: Data akan masuk ke antrean <strong>Data Pengajuan</strong> untuk direview terlebih dahulu.</p>
            </div>

            <div class="flex items-center gap-3 w-full md:w-auto justify-end shrink-0">
                <a href="{{ route('admin.import.index') }}" class="px-5 py-3 rounded-2xl bg-white hover:bg-gray-100 text-brand-dark font-black text-xs border border-brand-border transition-colors">
                    Batalkan
                </a>

                @if($result['valid_count'] > 0)
                    <form id="execute_import_form" action="{{ route('admin.import.execute') }}" method="POST">
                        @csrf
                        <input type="hidden" name="preview_token" value="{{ $previewToken }}">
                        <button type="submit" class="px-6 py-3.5 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-punch transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Proses {{ $result['valid_count'] }} Data Siswa</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
