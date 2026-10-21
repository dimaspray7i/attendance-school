<x-app-layout>
    @section('title', 'Data Pengajuan & Verifikasi Siswa')

    <div class="space-y-6">

        <!-- HEADER BANNER -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Pengumpulan & Validasi Data</span>
                <h2 class="text-2xl sm:text-3xl font-black text-brand-dark tracking-tight">Antrean Pengajuan Siswa & Wali</h2>
                <p class="text-xs sm:text-sm text-brand-muted">
                    Data siswa dan wali yang masuk dari form mandiri atau impor Excel ditampung di sini terlebih dahulu untuk direview dan disetujui sebelum menjadi data resmi.
                </p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0 flex-wrap">
                <a href="{{ route('admin.submissions.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white hover:bg-gray-50 text-brand-dark font-black text-xs sm:text-sm border border-brand-border transition-all">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Export Pengajuan (.xlsx)</span>
                </a>
                <a href="{{ route('admin.submissions.share-links') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white hover:bg-gray-50 text-brand-dark font-black text-xs sm:text-sm border border-brand-border transition-all">
                    <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    <span>Link Form Publik</span>
                </a>
                <a href="{{ route('admin.submissions.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs sm:text-sm shadow-md shadow-brand-primary/20 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Input Form Baru</span>
                </a>
            </div>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-xs font-bold text-emerald-700">
                ✓ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-3.5 text-xs font-bold text-red-700">
                ✗ {{ session('error') }}
            </div>
        @endif

        <!-- QUICK SHARE LINK BANNER (JIKA ADA LINK AKTIF) -->
        @if($activeLink)
        <div class="p-5 rounded-3xl bg-brand-dark text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-lime animate-ping"></span>
                    <span class="text-[10px] font-black uppercase tracking-wider text-brand-lime">Link Pendaftaran Aktif</span>
                </div>
                <h4 class="font-black text-sm text-white">{{ $activeLink->title }}</h4>
                <p class="text-xs text-gray-300 font-mono select-all">{{ $activeLink->public_url }}</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="navigator.clipboard.writeText('{{ $activeLink->public_url }}'); alert('Tautan formulir berhasil disalin ke clipboard!');" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white font-black text-xs transition-colors">
                    Salin Link
                </button>
                <a href="{{ $activeLink->public_url }}" target="_blank" class="px-4 py-2 rounded-xl bg-brand-lime text-brand-dark font-black text-xs hover:opacity-90 transition-opacity">
                    Buka Formulir ↗
                </a>
            </div>
        </div>
        @endif

        <!-- STATS CARDS -->
        @if(isset($stats))
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Total Pengajuan</span>
                <div class="text-2xl font-black text-brand-dark mt-1">{{ number_format($stats['total']) }}</div>
                <span class="text-[11px] text-gray-400">Semua pengajuan</span>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-amber-600">Menunggu Verifikasi</span>
                <div class="text-2xl font-black text-amber-600 mt-1">{{ number_format($stats['submitted']) }}</div>
                <span class="text-[11px] text-amber-700/60">Perlu tindakan review</span>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-emerald-600">Telah Disetujui</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($stats['approved']) }}</div>
                <span class="text-[11px] text-emerald-700/60">Data resmi dibuat</span>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-rose-600">Ditolak</span>
                <div class="text-2xl font-black text-rose-600 mt-1">{{ number_format($stats['rejected']) }}</div>
                <span class="text-[11px] text-rose-700/60">Tidak memenuhi syarat</span>
            </div>
        </div>
        @endif

        <!-- FILTER BAR -->
        <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
            <form method="GET" action="{{ route('admin.submissions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-2">
                    <label for="search" class="block text-[11px] font-bold text-brand-muted mb-1">Cari Nama / NIS / NISN / NIK Wali / Kode</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci..." class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                </div>
                <div>
                    <label for="status" class="block text-[11px] font-bold text-brand-muted mb-1">Status Verifikasi</label>
                    <select id="status" name="status" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        <option value="">Semua Status</option>
                        <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Menunggu Review</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                <div>
                    <label for="source" class="block text-[11px] font-bold text-brand-muted mb-1">Sumber Pengajuan</label>
                    <select id="source" name="source" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        <option value="">Semua Sumber</option>
                        <option value="form_public" {{ request('source') === 'form_public' ? 'selected' : '' }}>Form Publik / Tautan</option>
                        <option value="form_admin" {{ request('source') === 'form_admin' ? 'selected' : '' }}>Admin Input</option>
                        <option value="excel_import" {{ request('source') === 'excel_import' ? 'selected' : '' }}>Impor Excel</option>
                        <option value="form_student" {{ request('source') === 'form_student' ? 'selected' : '' }}>Mandiri Siswa</option>
                        <option value="form_parent" {{ request('source') === 'form_parent' ? 'selected' : '' }}>Mandiri Wali</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-brand-dark hover:bg-black text-white font-extrabold text-xs transition-colors">
                        Filter
                    </button>
                    <a href="{{ route('admin.submissions.index') }}" class="py-2 px-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-bold text-xs transition-colors">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
            <div class="p-6 border-b border-brand-border flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-base text-brand-dark">Daftar Antrean Pengajuan</h3>
                    <p class="text-xs text-brand-muted mt-0.5">Tinjau dan validasi berkas pendaftaran sebelum dimasukkan ke database resmi</p>
                </div>
                <span class="text-xs text-brand-muted font-medium">Total: {{ $submissions->total() }} pengajuan</span>
            </div>

            @if($submissions->isEmpty())
                <div class="p-12 text-center space-y-3">
                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h4 class="font-black text-sm text-brand-dark">Belum Ada Data Pengajuan</h4>
                    <p class="text-xs text-brand-muted max-w-sm mx-auto">Pengajuan yang masuk melalui tautan publik atau form admin akan ditampilkan di sini untuk ditinjau.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-brand-bg text-brand-muted font-black uppercase text-[10px] tracking-wider border-b border-brand-border">
                            <tr>
                                <th class="px-5 py-4">Kode & Tanggal</th>
                                <th class="px-5 py-4">Calon Siswa (NIS / NISN)</th>
                                <th class="px-5 py-4">Kelas & Jurusan</th>
                                <th class="px-5 py-4">Data Wali (NIK)</th>
                                <th class="px-5 py-4">Sumber</th>
                                <th class="px-5 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach($submissions as $sub)
                                <tr class="hover:bg-brand-bg/50 transition-colors">
                                    <td class="px-5 py-4 font-bold text-brand-dark">
                                        <div class="font-mono text-xs text-brand-primary font-black">{{ $sub->submission_code }}</div>
                                        <div class="text-[10px] text-gray-400 font-normal mt-0.5">
                                            {{ $sub->created_at->format('d M Y, H:i') }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-extrabold text-brand-dark text-sm">{{ $sub->full_name }}</div>
                                        <div class="text-[11px] text-brand-muted flex items-center gap-2 mt-0.5">
                                            <span>NIS: <strong class="text-gray-700">{{ $sub->nis ?: '-' }}</strong></span>
                                            <span>•</span>
                                            <span>NISN: <strong class="text-gray-700 font-mono">{{ $sub->nisn ?: '-' }}</strong></span>
                                            <span class="px-1.5 py-0.5 rounded bg-gray-100 font-bold text-[10px]">{{ $sub->gender === 'L' ? 'L' : 'P' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 font-bold text-gray-700">
                                        <div>{{ $sub->schoolClass->name ?? 'Belum Ditentukan' }}</div>
                                        <div class="text-[10px] text-gray-400 font-normal">{{ $sub->schoolClass->major->name ?? '' }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($sub->parent_name || $sub->parent_nik)
                                            <div class="font-bold text-brand-dark text-[11px]">{{ $sub->parent_name ?: '-' }}</div>
                                            <div class="text-[10px] text-gray-500 font-mono">NIK: {{ $sub->parent_nik ?: '-' }}</div>
                                            <div class="text-[10px] text-brand-muted">{{ ucfirst($sub->parent_relationship ?? 'Wali') }} • {{ $sub->parent_phone ?? '-' }}</div>
                                        @else
                                            <span class="text-[10px] text-gray-400 italic">Belum diisi</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        {!! $sub->badge_source !!}
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        {!! $sub->status_badge !!}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.submissions.show', $sub) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-brand-primary text-white font-extrabold text-[11px] hover:bg-brand-primary-hover transition-colors shadow-sm" title="Review & Setujui">
                                                <span>Review</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                            </a>
                                            <a href="{{ route('admin.submissions.edit', $sub) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit Data Pengajuan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.submissions.destroy', $sub) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data antrean pengajuan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Pengajuan">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-brand-border">
                    {{ $submissions->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
