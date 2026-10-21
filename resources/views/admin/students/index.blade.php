<x-app-layout>
    @section('title', 'Data Siswa & Wali')

    <div class="space-y-6">

        <!-- HEADER BANNER -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Master Data</span>
                <h2 class="text-2xl sm:text-3xl font-black text-brand-dark tracking-tight">Pusat Data Siswa & Wali</h2>
                <p class="text-xs sm:text-sm text-brand-muted">
                    Kelola data identitas siswa, akun login (NISN / NIK), penempatan kelas, integrasi wali, dan profil biometrik.
                </p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0 flex-wrap">
                <!-- EXPORT BUTTONS -->
                <div class="relative inline-block" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" type="button" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white hover:bg-gray-50 text-brand-dark font-black text-xs sm:text-sm border border-brand-border transition-all">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Export Excel</span>
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-cloak class="absolute right-0 mt-2 w-64 rounded-2xl bg-white border border-brand-border shadow-xl z-30 p-2 space-y-1">
                        <a href="{{ route('admin.students.export-data', request()->query()) }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl hover:bg-brand-bg text-xs font-bold text-brand-dark transition-colors">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Export Data Siswa (.xlsx)</span>
                        </a>
                        <a href="{{ route('admin.students.export-accounts', request()->query()) }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl hover:bg-brand-bg text-xs font-bold text-brand-dark transition-colors">
                            <span class="w-2 h-2 rounded-full bg-brand-primary"></span>
                            <span>Export Akun Siswa & Wali (.xlsx)</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.import.index') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white hover:bg-gray-50 text-brand-dark font-black text-xs sm:text-sm border border-brand-border transition-all">
                    <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    <span>Impor Excel</span>
                </a>

                <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs sm:text-sm shadow-md shadow-brand-primary/20 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Siswa</span>
                </a>
            </div>
        </div>

        <!-- STATS CARDS -->
        @if(isset($stats))
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Total Siswa</span>
                <div class="text-2xl font-black text-brand-dark mt-1">{{ number_format($stats['total']) }}</div>
                <span class="text-[11px] text-gray-400">Siswa terdaftar</span>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-emerald-600">Siswa Aktif</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($stats['aktif']) }}</div>
                <span class="text-[11px] text-emerald-700/60">Status aktif</span>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-purple-600">Terhubung Wali</span>
                <div class="text-2xl font-black text-purple-600 mt-1">{{ number_format($stats['terhubung_wali']) }}</div>
                <span class="text-[11px] text-purple-700/60">Memiliki NIK wali</span>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-teal-600">Total Wali</span>
                <div class="text-2xl font-black text-teal-600 mt-1">{{ number_format($stats['total_wali']) }}</div>
                <span class="text-[11px] text-teal-700/60">Profil wali unik</span>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
                <span class="text-[10px] uppercase tracking-wider font-extrabold text-amber-600">Tanpa Akun</span>
                <div class="text-2xl font-black text-amber-600 mt-1">{{ number_format($stats['tanpa_akun']) }}</div>
                <span class="text-[11px] text-amber-700/60">Perlu dibuatkan akun</span>
            </div>
        </div>
        @endif

        <!-- FILTER BAR -->
        <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
            <form method="GET" action="{{ route('admin.students.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="lg:col-span-2">
                        <label for="search" class="block text-[11px] font-bold text-brand-muted mb-1">Cari Nama / NIS / NISN / NIK Wali</label>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci pencarian..." class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                    </div>
                    <div>
                        <label for="class_id" class="block text-[11px] font-bold text-brand-muted mb-1">Kelas</label>
                        <select id="class_id" name="class_id" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">Semua Kelas</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>
                                    {{ $cls->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="major_id" class="block text-[11px] font-bold text-brand-muted mb-1">Jurusan</label>
                        <select id="major_id" name="major_id" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">Semua Jurusan</option>
                            @foreach($majors as $mj)
                                <option value="{{ $mj->id }}" {{ request('major_id') == $mj->id ? 'selected' : '' }}>
                                    {{ $mj->name }} ({{ $mj->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2 border-t border-gray-100">
                    <div>
                        <label for="gender" class="block text-[11px] font-bold text-brand-muted mb-1">Jenis Kelamin</label>
                        <select id="gender" name="gender" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">Semua</option>
                            <option value="L" {{ request('gender') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ request('gender') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>
                    <div>
                        <label for="status" class="block text-[11px] font-bold text-brand-muted mb-1">Status Siswa</label>
                        <select id="status" name="status" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="alumni" {{ request('status') === 'alumni' ? 'selected' : '' }}>Alumni</option>
                            <option value="transferred" {{ request('status') === 'transferred' ? 'selected' : '' }}>Pindah</option>
                        </select>
                    </div>
                    <div>
                        <label for="has_account" class="block text-[11px] font-bold text-brand-muted mb-1">Status Akun</label>
                        <select id="has_account" name="has_account" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">Semua</option>
                            <option value="yes" {{ request('has_account') === 'yes' ? 'selected' : '' }}>Memiliki Akun</option>
                            <option value="no" {{ request('has_account') === 'no' ? 'selected' : '' }}>Belum Ada Akun</option>
                        </select>
                    </div>
                    <div>
                        <label for="has_parent" class="block text-[11px] font-bold text-brand-muted mb-1">Status Wali</label>
                        <select id="has_parent" name="has_parent" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">Semua</option>
                            <option value="yes" {{ request('has_parent') === 'yes' ? 'selected' : '' }}>Terhubung Wali</option>
                            <option value="no" {{ request('has_parent') === 'no' ? 'selected' : '' }}>Belum Terhubung</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-brand-dark hover:bg-black text-white font-extrabold text-xs transition-colors">
                            Filter
                        </button>
                        <a href="{{ route('admin.students.index') }}" class="py-2 px-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-bold text-xs transition-colors">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- BULK ACTION FLOATING BAR (AKTIF JIKA CHECKBOX DIPILIH) -->
        <div id="bulk-action-bar" class="hidden sticky top-4 z-40 bg-brand-dark text-white p-4 rounded-2xl shadow-xl border border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 transition-all">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-brand-lime animate-pulse"></span>
                <span class="text-xs font-black"><span id="selected-count">0</span> Siswa Dipilih</span>
            </div>
            <form id="bulk-export-form" method="POST" action="{{ route('admin.students.bulk-export') }}" class="flex items-center gap-2 flex-wrap">
                @csrf
                <div id="bulk-hidden-inputs"></div>
                <button type="submit" name="export_type" value="data" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition-colors">
                    Export Data Siswa
                </button>
                <button type="submit" name="export_type" value="accounts" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors">
                    Export Akun & Wali
                </button>
                <button type="submit" name="export_type" value="both" class="px-3 py-1.5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-bold text-xs transition-colors">
                    Export Keduanya (.xlsx)
                </button>
                <button type="button" id="btn-clear-selection" class="px-2.5 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 text-gray-400 hover:text-white text-xs transition-colors">
                    Batal
                </button>
            </form>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
            <div class="p-6 border-b border-brand-border flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-base text-brand-dark">Semua Siswa Terdaftar</h3>
                    <p class="text-xs text-brand-muted mt-0.5">Daftar siswa resmi sekolah yang telah diverifikasi</p>
                </div>
                <span class="text-xs text-brand-muted font-medium">Total: {{ $students->total() }} siswa</span>
            </div>

            @if($students->isEmpty())
                <div class="p-12 text-center space-y-3">
                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h4 class="font-black text-sm text-brand-dark">Belum Ada Data Siswa</h4>
                    <p class="text-xs text-brand-muted max-w-sm mx-auto">Silakan tambahkan data siswa baru melalui tombol di atas atau gunakan alur impor Excel.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-brand-bg text-brand-muted font-black uppercase text-[10px] tracking-wider border-b border-brand-border">
                            <tr>
                                <th class="w-10 px-4 py-4 text-center">
                                    <input type="checkbox" id="select-all" class="rounded border-brand-border text-brand-primary focus:ring-brand-primary cursor-pointer">
                                </th>
                                <th class="px-5 py-4">NIS / NISN</th>
                                <th class="px-5 py-4">Nama Lengkap & Akun</th>
                                <th class="px-5 py-4">Kelas & Jurusan</th>
                                <th class="px-5 py-4">Wali (NIK)</th>
                                <th class="px-5 py-4">Biometrik</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach($students as $st)
                                <tr class="hover:bg-brand-bg/50 transition-colors">
                                    <td class="px-4 py-4 text-center">
                                        <input type="checkbox" value="{{ $st->id }}" class="student-checkbox rounded border-brand-border text-brand-primary focus:ring-brand-primary cursor-pointer">
                                    </td>
                                    <td class="px-5 py-4 font-bold text-brand-dark">
                                        <div>{{ $st->nis }}</div>
                                        <div class="text-[10px] text-gray-400 font-normal">
                                            NISN: <span class="font-mono text-gray-600 font-bold">{{ $st->nisn ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-extrabold text-brand-dark text-sm">{{ $st->full_name }}</div>
                                        <div class="text-[11px] text-brand-muted flex items-center gap-2 mt-0.5">
                                            @if($st->user)
                                                <span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded text-[10px] font-bold">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                    {{ $st->user->username ?? $st->nisn ?? $st->nis }}
                                                </span>
                                            @else
                                                <span class="text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded text-[10px] font-bold">
                                                    Belum ada akun
                                                </span>
                                            @endif
                                            <span class="px-1.5 py-0.5 rounded bg-gray-100 font-bold text-[10px]">{{ $st->gender === 'L' ? 'L' : 'P' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 font-bold text-gray-700">
                                        <div>{{ $st->schoolClass->name ?? '-' }}</div>
                                        <div class="text-[10px] text-gray-400 font-normal">{{ $st->schoolClass->major->name ?? '' }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($st->parent_nik)
                                            <div class="font-bold text-brand-dark text-[11px] font-mono">{{ $st->parent_nik }}</div>
                                            <div class="text-[10px] text-purple-600 font-medium">Terhubung via NIK</div>
                                        @elseif($st->parents && $st->parents->isNotEmpty())
                                            <div class="font-bold text-brand-dark text-[11px]">{{ $st->parents->first()->full_name }}</div>
                                            <div class="text-[10px] text-gray-400">{{ ucfirst($st->parents->first()->relationship) }}</div>
                                        @else
                                            <span class="text-[10px] text-gray-400 italic">Belum ditautkan</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($st->faceProfile)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase
                                                {{ $st->faceProfile->isApproved() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : '' }}
                                                {{ $st->faceProfile->isPending() ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                                                {{ $st->faceProfile->isRejected() ? 'bg-rose-50 text-rose-700 border border-rose-200' : '' }}">
                                                {{ $st->faceProfile->status }}
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500">
                                                Belum
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $st->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $st->status === 'active' ? 'Aktif' : ucfirst($st->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.students.download-account', $st->id) }}" class="p-1.5 text-gray-500 hover:text-brand-primary hover:bg-brand-bg rounded-lg transition-colors" title="Unduh Kartu Akun (.txt)">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            </a>
                                            <a href="{{ route('admin.students.face-enrollment', $st->id) }}" class="p-1.5 text-brand-primary hover:bg-brand-bg rounded-lg transition-colors" title="Daftarkan Biometrik Wajah Siswa">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            </a>
                                            <a href="{{ route('admin.students.show', $st->id) }}" class="p-1.5 text-gray-500 hover:text-brand-dark hover:bg-gray-100 rounded-lg transition-colors" title="Lihat Profil">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <a href="{{ route('admin.students.edit', $st->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.students.destroy', $st->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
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
                    {{ $students->links() }}
                </div>
            @endif
        </div>

    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('select-all');
            const studentCheckboxes = document.querySelectorAll('.student-checkbox');
            const bulkBar = document.getElementById('bulk-action-bar');
            const selectedCount = document.getElementById('selected-count');
            const bulkHiddenInputs = document.getElementById('bulk-hidden-inputs');
            const btnClear = document.getElementById('btn-clear-selection');

            function updateBulkBar() {
                const checked = Array.from(studentCheckboxes).filter(cb => cb.checked);
                const count = checked.length;

                if (selectedCount) selectedCount.textContent = count;

                if (count > 0) {
                    bulkBar.classList.remove('hidden');
                } else {
                    bulkBar.classList.add('hidden');
                }

                // Update hidden inputs for bulk-export-form
                if (bulkHiddenInputs) {
                    bulkHiddenInputs.innerHTML = '';
                    checked.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'student_ids[]';
                        input.value = cb.value;
                        bulkHiddenInputs.appendChild(input);
                    });
                }

                // Sync selectAll checkbox status
                if (selectAll) {
                    selectAll.checked = studentCheckboxes.length > 0 && count === studentCheckboxes.length;
                    selectAll.indeterminate = count > 0 && count < studentCheckboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    studentCheckboxes.forEach(cb => {
                        cb.checked = selectAll.checked;
                    });
                    updateBulkBar();
                });
            }

            studentCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateBulkBar);
            });

            if (btnClear) {
                btnClear.addEventListener('click', function () {
                    studentCheckboxes.forEach(cb => { cb.checked = false; });
                    if (selectAll) selectAll.checked = false;
                    updateBulkBar();
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
