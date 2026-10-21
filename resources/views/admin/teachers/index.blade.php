<x-app-layout>
    @section('title', 'Data Guru')

    <div class="space-y-6">

        <!-- HEADER BANNER -->
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-xs font-black uppercase tracking-wider text-brand-purple">Tenaga Pendidik</span>
                <h2 class="text-2xl sm:text-3xl font-black text-brand-dark tracking-tight">Daftar Dewan Guru</h2>
                <p class="text-xs sm:text-sm text-brand-muted">
                    Kelola data dewan guru, penugasan wali kelas, serta informasi kontak pengajar.
                </p>
            </div>
            <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs sm:text-sm shadow-md shadow-brand-primary/20 transition-all shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Guru Baru</span>
            </a>
        </div>

        <!-- SEARCH BAR -->
        <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm">
            <form method="GET" action="{{ route('admin.teachers.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label for="search" class="block text-[11px] font-bold text-brand-muted mb-1">Cari Nama Guru / NIP / Email</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci pencarian..." class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-brand-dark hover:bg-black text-white font-extrabold text-xs transition-colors">
                        Cari
                    </button>
                    <a href="{{ route('admin.teachers.index') }}" class="py-2 px-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-bold text-xs transition-colors">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
            <div class="p-6 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-extrabold text-base text-brand-dark">Semua Guru Terdaftar</h3>
                <span class="text-xs text-brand-muted font-medium">Total: {{ $teachers->total() }} guru</span>
            </div>

            @if($teachers->isEmpty())
                <div class="p-12 text-center space-y-3">
                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                    <h4 class="font-black text-sm text-brand-dark">Belum Ada Data Guru</h4>
                    <p class="text-xs text-brand-muted max-w-sm mx-auto">Silakan tambahkan data guru baru melalui tombol di atas.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-brand-bg text-brand-muted font-black uppercase text-[10px] tracking-wider border-b border-brand-border">
                            <tr>
                                <th class="px-6 py-4">Nama Lengkap</th>
                                <th class="px-6 py-4">NIP</th>
                                <th class="px-6 py-4">Kontak</th>
                                <th class="px-6 py-4">Wali Kelas</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach($teachers as $t)
                                <tr class="hover:bg-brand-bg/50 transition-colors">
                                    <td class="px-6 py-4 font-extrabold text-brand-dark text-sm">
                                        {{ $t->name }}
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-600">
                                        {{ $t->nip ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-gray-700 font-bold">{{ $t->phone ?? '-' }}</div>
                                        <div class="text-[11px] text-brand-muted">{{ $t->email ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($t->classes_count > 0)
                                            <span class="px-2.5 py-1 rounded-full bg-brand-purple/10 text-brand-purple border border-brand-purple/20 font-black text-[10px]">
                                                {{ $t->classes_count }} Kelas
                                            </span>
                                        @else
                                            <span class="text-gray-400 font-medium">Bukan wali kelas</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $t->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $t->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.teachers.show', $t->id) }}" class="p-1.5 text-gray-500 hover:text-brand-dark hover:bg-gray-100 rounded-lg transition-colors" title="Lihat Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <a href="{{ route('admin.teachers.edit', $t->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <form method="POST" action="{{ route('admin.teachers.destroy', $t->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?')">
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
                    {{ $teachers->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
