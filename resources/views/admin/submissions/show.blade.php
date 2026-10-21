<x-app-layout>
    @section('title', 'Review Pengajuan: ' . $submission->full_name)

    <div class="space-y-6">

        {{-- Header & Navigation --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.submissions.index') }}"
                   class="flex items-center justify-center w-10 h-10 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors shadow-sm">
                    <svg class="w-5 h-5 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Review & Verifikasi</span>
                        <span class="font-mono text-xs font-bold text-gray-400">#{{ $submission->submission_code }}</span>
                    </div>
                    <h1 class="text-2xl font-black text-brand-dark tracking-tight">{{ $submission->full_name }}</h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                @if($submission->isApproved())
                    @if($submission->approvedStudent)
                        <a href="{{ route('admin.students.show', $submission->approvedStudent) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md transition-all">
                            <span>Buka Data Siswa Resmi →</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('admin.submissions.edit', $submission) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg text-brand-dark font-extrabold text-xs transition-colors shadow-sm">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Edit Data</span>
                    </a>

                    <form method="POST" action="{{ route('admin.submissions.approve', $submission) }}" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini? Data siswa, wali, dan akun pengguna resmi akan dibuat secara otomatis.');">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md shadow-emerald-600/20 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Setujui & Jadikan Resmi</span>
                        </button>
                    </form>

                    <button type="button" onclick="document.getElementById('reject-modal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-extrabold text-xs border border-rose-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Tolak Pengajuan</span>
                    </button>
                @endif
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

        {{-- DUPLICATE & INTEGRATION CHECKS (NOTICES) --}}
        <div class="space-y-3">
            @if($existingParent)
                <div class="p-5 rounded-3xl bg-blue-50 border border-blue-200 flex items-start gap-4">
                    <div class="w-8 h-8 rounded-2xl bg-blue-500 text-white flex items-center justify-center shrink-0 font-black">i</div>
                    <div class="text-xs text-blue-900 space-y-1">
                        <p class="font-extrabold text-sm">NIK Orang Tua / Wali Sudah Terdaftar di Sistem</p>
                        <p>
                            NIK <strong>{{ $submission->parent_nik }}</strong> sudah terdaftar sebagai wali atas nama: <strong>{{ $existingParent->full_name }}</strong>.
                        </p>
                        <p class="text-blue-700">
                            Saat Anda menyetujui pengajuan ini, siswa akan <strong>otomatis dihubungkan</strong> ke akun wali tersebut tanpa membuat akun ganda. Wali dapat memantau seluruh anaknya dalam satu akun login.
                        </p>
                    </div>
                </div>
            @endif

            @if($duplicateNis)
                <div class="p-5 rounded-3xl bg-amber-50 border border-amber-300 flex items-start gap-4">
                    <div class="w-8 h-8 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 font-black">!</div>
                    <div class="text-xs text-amber-900 space-y-1">
                        <p class="font-extrabold text-sm">Peringatan Duplikasi NIS!</p>
                        <p>
                            NIS <strong>{{ $submission->nis }}</strong> sudah digunakan oleh siswa resmi: <strong>{{ $duplicateNis->full_name }}</strong> (Kelas: {{ $duplicateNis->schoolClass->name ?? '-' }}).
                        </p>
                        <p class="text-amber-800">
                            Silakan edit pengajuan terlebih dahulu untuk mengganti NIS sebelum menyetujui pengajuan ini.
                        </p>
                    </div>
                </div>
            @endif

            @if($duplicateNisn)
                <div class="p-5 rounded-3xl bg-amber-50 border border-amber-300 flex items-start gap-4">
                    <div class="w-8 h-8 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 font-black">!</div>
                    <div class="text-xs text-amber-900 space-y-1">
                        <p class="font-extrabold text-sm">Peringatan Duplikasi NISN!</p>
                        <p>
                            NISN <strong>{{ $submission->nisn }}</strong> sudah terdaftar di database untuk: <strong>{{ $duplicateNisn->full_name }}</strong>.
                        </p>
                    </div>
                </div>
            @endif

            @if($submission->isRejected())
                <div class="p-5 rounded-3xl bg-rose-50 border border-rose-200 flex items-start gap-4">
                    <div class="w-8 h-8 rounded-2xl bg-rose-500 text-white flex items-center justify-center shrink-0 font-black">✕</div>
                    <div class="text-xs text-rose-900 space-y-1">
                        <p class="font-extrabold text-sm">Pengajuan Ini Berstatus Ditolak</p>
                        <p><strong>Catatan Penolakan:</strong> {{ $submission->rejection_note ?: 'Tidak ada catatan penolakan spesifik.' }}</p>
                        <p class="text-[11px] text-rose-700">Ditolak oleh: {{ $submission->reviewer->name ?? 'Admin' }} pada {{ $submission->reviewed_at?->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- GRID DETAIL --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- DATA SISWA -->
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-3xl bg-white border border-brand-border p-6 shadow-sm space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-brand-border">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-primary"></span>
                            <h3 class="font-black text-sm text-brand-dark">Data Pribadi Calon Siswa</h3>
                        </div>
                        <span class="text-xs text-brand-muted font-bold">Status: {!! $submission->status_badge !!}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-brand-muted block text-[11px]">Nama Lengkap Siswa:</span>
                            <span class="font-extrabold text-brand-dark text-sm">{{ $submission->full_name }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Nama Panggilan:</span>
                            <span class="font-bold text-gray-700">{{ $submission->nickname ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Nomor Induk Siswa (NIS):</span>
                            <span class="font-extrabold font-mono text-gray-800">{{ $submission->nis ?: '<belum diisi>' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">NISN:</span>
                            <span class="font-extrabold font-mono text-brand-primary">{{ $submission->nisn ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Jenis Kelamin:</span>
                            <span class="font-bold text-gray-700">{{ $submission->gender === 'L' ? 'Laki-laki (L)' : 'Perempuan (P)' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Tempat, Tanggal Lahir:</span>
                            <span class="font-bold text-gray-700">
                                {{ $submission->birth_place ?: '-' }}, {{ $submission->birth_date ? $submission->birth_date->format('d F Y') : '-' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Rombongan Kelas:</span>
                            <span class="font-black text-brand-dark">
                                {{ $submission->schoolClass->name ?? 'Belum Ditentukan' }}
                                @if($submission->schoolClass?->major)
                                    <span class="text-gray-400 font-normal">({{ $submission->schoolClass->major->name }})</span>
                                @endif
                            </span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Tahun Ajaran:</span>
                            <span class="font-bold text-gray-700">{{ $submission->academicYear->name ?? 'Tahun Aktif' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Nomor WhatsApp / HP Siswa:</span>
                            <span class="font-bold font-mono text-gray-700">{{ $submission->phone ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Email Siswa:</span>
                            <span class="font-bold text-gray-700">{{ $submission->student_email ?: '-' }}</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-brand-muted block text-[11px]">Alamat Tempat Tinggal:</span>
                            <span class="font-medium text-gray-800">{{ $submission->address ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- DATA ORANG TUA / WALI -->
                <div class="rounded-3xl bg-white border border-brand-border p-6 shadow-sm space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-brand-border">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span>
                            <h3 class="font-black text-sm text-brand-dark">Data Orang Tua / Wali</h3>
                        </div>
                        @if($existingParent)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-100 text-blue-800">
                                Profil Wali Ditemukan di DB
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-brand-muted block text-[11px]">NIK Orang Tua / Wali (KTP):</span>
                            <span class="font-black font-mono text-purple-700 text-sm">{{ $submission->parent_nik ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Nama Lengkap Wali:</span>
                            <span class="font-extrabold text-brand-dark text-sm">{{ $submission->parent_name ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Hubungan dengan Siswa:</span>
                            <span class="font-bold text-gray-700">{{ ucfirst($submission->parent_relationship ?? 'Wali') }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Pekerjaan:</span>
                            <span class="font-bold text-gray-700">{{ $submission->parent_occupation ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">No Telepon / WhatsApp:</span>
                            <span class="font-bold font-mono text-gray-700">{{ $submission->parent_phone ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted block text-[11px]">Email Wali:</span>
                            <span class="font-bold text-gray-700">{{ $submission->parent_email ?: '-' }}</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-brand-muted block text-[11px]">Alamat Wali:</span>
                            <span class="font-medium text-gray-800">{{ $submission->parent_address ?: $submission->address ?: '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR INFO -->
            <div class="space-y-6">
                <div class="rounded-3xl bg-white border border-brand-border p-6 shadow-sm space-y-4">
                    <h3 class="font-black text-xs uppercase tracking-wider text-brand-primary">Metadata Pengajuan</h3>

                    <div class="space-y-3 text-xs">
                        <div>
                            <span class="text-brand-muted text-[11px] block">Kode Pengajuan:</span>
                            <span class="font-mono font-bold text-brand-dark text-sm">{{ $submission->submission_code }}</span>
                        </div>
                        <div>
                            <span class="text-brand-muted text-[11px] block">Sumber Pengajuan:</span>
                            <div class="mt-1">{!! $submission->badge_source !!}</div>
                        </div>
                        <div>
                            <span class="text-brand-muted text-[11px] block">Waktu Submit:</span>
                            <span class="font-bold text-gray-700">{{ $submission->created_at->format('d F Y, H:i:s') }}</span>
                        </div>
                        @if($submission->submitter)
                            <div>
                                <span class="text-brand-muted text-[11px] block">Diajukan Oleh Akun:</span>
                                <span class="font-bold text-gray-700">{{ $submission->submitter->name }} ({{ $submission->submitter->email }})</span>
                            </div>
                        @endif
                        @if($submission->reviewer)
                            <div class="pt-3 border-t border-brand-border">
                                <span class="text-brand-muted text-[11px] block">Direview Oleh:</span>
                                <span class="font-bold text-gray-700">{{ $submission->reviewer->name }}</span>
                                <span class="text-[10px] text-gray-400 block">{{ $submission->reviewed_at?->format('d M Y, H:i') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-brand-border">
                        <a href="{{ route('admin.submissions.edit', $submission) }}" class="block w-full py-2.5 text-center rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors">
                            Edit Berkas Ini
                        </a>
                    </div>
                </div>

                <!-- CARA KERJA PERSETUJUAN -->
                <div class="rounded-3xl bg-brand-bg border border-brand-border p-5 text-xs text-brand-muted space-y-2">
                    <span class="font-black text-brand-dark block uppercase tracking-wider text-[10px]">Alur Persetujuan:</span>
                    <p>1. Memeriksa validitas NIS dan kelas penempatan.</p>
                    <p>2. Membuat record resmi di tabel Siswa.</p>
                    <p>3. Membuat akun login siswa dengan username = <strong>NISN</strong> (atau NIS jika belum ada NISN).</p>
                    <p>4. Menautkan ke orang tua/wali berdasarkan <strong>NIK</strong> (atau membuat profil dan akun orang tua baru jika NIK belum pernah ada).</p>
                </div>
            </div>

        </div>

    </div>

    {{-- REJECT MODAL --}}
    <div id="reject-modal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-brand-border space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-black text-lg text-brand-dark">Tolak Pengajuan Siswa</h3>
                <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    ✕
                </button>
            </div>
            <p class="text-xs text-brand-muted">
                Silakan tuliskan alasan penolakan agar dapat dijadikan bahan evaluasi atau perbaikan oleh calon siswa/orang tua.
            </p>
            <form method="POST" action="{{ route('admin.submissions.reject', $submission) }}" class="space-y-4">
                @csrf
                <div>
                    <label for="rejection_note" class="block text-xs font-bold text-brand-dark mb-1">Catatan / Alasan Penolakan <span class="text-brand-primary">*</span></label>
                    <textarea name="rejection_note" id="rejection_note" rows="4" required placeholder="Contoh: NISN tidak terdaftar di Kemdikbud, atau data alamat belum lengkap." class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary p-3"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-md">
                        Konfirmasi Tolak Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
