<x-app-layout>
    @section('title', 'Kelola Link Formulir Pendaftaran')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.submissions.index') }}"
                   class="flex items-center justify-center w-10 h-10 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors shadow-sm">
                    <svg class="w-5 h-5 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Formulir Mandiri & Publik</p>
                    <h1 class="text-2xl font-black text-brand-dark tracking-tight">Kelola Tautan Pendaftaran Siswa & Wali</h1>
                </div>
            </div>

            <button type="button" onclick="document.getElementById('modal-new-link').classList.remove('hidden')" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-md shadow-brand-primary/20 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Buat Tautan Baru</span>
            </button>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-xs font-bold text-emerald-700">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{-- Notice Card --}}
        <div class="p-6 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-1">
                <h3 class="font-extrabold text-sm text-brand-dark">Bagikan Formulir ke Grup WhatsApp / Website Sekolah</h3>
                <p class="text-xs text-brand-muted max-w-2xl">
                    Siswa atau orang tua dapat membuka tautan ini tanpa perlu login. Seluruh data yang diisi otomatis masuk ke <strong>Antrean Pengajuan</strong> untuk Anda verifikasi sebelum resmi dibuatkan akun.
                </p>
            </div>
        </div>

        {{-- Table of Links --}}
        <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
            <div class="p-6 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-extrabold text-base text-brand-dark">Daftar Tautan Formulir</h3>
                <span class="text-xs text-brand-muted font-medium">Total: {{ $links->count() }} tautan</span>
            </div>

            @if($links->isEmpty())
                <div class="p-12 text-center space-y-3">
                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </div>
                    <h4 class="font-black text-sm text-brand-dark">Belum Ada Tautan Formulir</h4>
                    <p class="text-xs text-brand-muted max-w-sm mx-auto">Klik tombol "Buat Tautan Baru" untuk menghasilkan URL pendaftaran yang dapat dibagikan.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-brand-bg text-brand-muted font-black uppercase text-[10px] tracking-wider border-b border-brand-border">
                            <tr>
                                <th class="px-6 py-4">Judul & Keterangan</th>
                                <th class="px-6 py-4">URL Formulir</th>
                                <th class="px-6 py-4">Dibuat Oleh / Tanggal</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach($links as $link)
                                <tr class="hover:bg-brand-bg/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-extrabold text-brand-dark text-sm">{{ $link->title }}</div>
                                        <div class="text-[11px] text-brand-muted mt-0.5">{{ $link->description ?: 'Formulir pendaftaran data siswa' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-xs text-gray-700 bg-gray-100 px-2 py-1 rounded-lg select-all max-w-xs truncate">{{ $link->public_url }}</span>
                                            <button type="button" onclick="navigator.clipboard.writeText('{{ $link->public_url }}'); alert('Tautan disalin!');" class="p-1.5 text-brand-primary hover:bg-brand-bg rounded-lg transition-colors" title="Salin URL">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            </button>
                                            <a href="{{ $link->public_url }}" target="_blank" class="p-1.5 text-gray-500 hover:text-brand-dark rounded-lg transition-colors" title="Buka di Tab Baru">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-brand-muted">
                                        <div>{{ $link->creator->name ?? 'Admin' }}</div>
                                        <div class="text-[10px] text-gray-400">{{ $link->created_at->format('d M Y, H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($link->isValid())
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-gray-100 text-gray-600">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <form method="POST" action="{{ route('admin.submissions.share-links.toggle', $link) }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-extrabold {{ $link->is_active ? 'text-amber-600 hover:underline' : 'text-emerald-600 hover:underline' }}">
                                                {{ $link->is_active ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>

    {{-- MODAL CREATE LINK --}}
    <div id="modal-new-link" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-brand-border space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-black text-lg text-brand-dark">Buat Tautan Formulir Baru</h3>
                <button type="button" onclick="document.getElementById('modal-new-link').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    ✕
                </button>
            </div>
            <form method="POST" action="{{ route('admin.submissions.share-links.generate') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="title" class="block text-xs font-bold text-brand-dark mb-1">Judul Formulir <span class="text-brand-primary">*</span></label>
                    <input type="text" name="title" id="title" required value="Formulir Pendataan Siswa & Wali Murid" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary p-3">
                </div>
                <div>
                    <label for="description" class="block text-xs font-bold text-brand-dark mb-1">Keterangan / Panduan Singkat</label>
                    <textarea name="description" id="description" rows="3" placeholder="Silakan isi data NISN dan NIK KTP orang tua dengan benar..." class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary p-3"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-new-link').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-md">
                        Terbitkan Tautan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
