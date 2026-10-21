<x-app-layout>
    @section('title', 'Detail Siswa - ' . $student->full_name)

    <div class="space-y-6">

        <!-- FLASH NOTIFICATION (ACCOUNT INFO FROM STORE) -->
        @if(session('account_info'))
            @php $acc = session('account_info'); @endphp
            <div class="p-6 rounded-3xl bg-emerald-50 border border-emerald-200 shadow-sm space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-emerald-900">Siswa & Akun Berhasil Didaftarkan!</h3>
                        <p class="text-xs text-emerald-700">Simpan atau berikan informasi akun berikut kepada siswa dan orang tua/wali murid.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                    <!-- KREDENSIAL SISWA -->
                    <div class="p-4 rounded-2xl bg-white border border-emerald-200 space-y-2">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <span class="text-xs font-black text-brand-dark flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Akun Portal Siswa
                            </span>
                            <span class="text-[10px] font-bold bg-blue-50 text-blue-700 px-2 py-0.5 rounded">Siswa</span>
                        </div>
                        <div class="text-xs space-y-1">
                            <div><span class="text-gray-500">Nama:</span> <strong class="text-gray-900">{{ $acc['student_name'] }}</strong></div>
                            <div><span class="text-gray-500">Login Username (NISN):</span> <strong class="text-brand-primary font-mono">{{ $acc['student_nisn'] }}</strong></div>
                            <div><span class="text-gray-500">Email:</span> <span class="font-mono text-gray-700">{{ $acc['student_email'] }}</span></div>
                            <div><span class="text-gray-500">Kata Sandi:</span> <strong class="text-rose-600 font-mono bg-rose-50 px-2 py-0.5 rounded">{{ $acc['student_password'] }}</strong></div>
                        </div>
                    </div>

                    <!-- KREDENSIAL WALI -->
                    @if(!empty($acc['parent_nik']))
                        <div class="p-4 rounded-2xl bg-white border border-emerald-200 space-y-2">
                            <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                                <span class="text-xs font-black text-brand-dark flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
                                    Akun Orang Tua / Wali
                                </span>
                                <span class="text-[10px] font-bold {{ $acc['is_new_parent'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} px-2 py-0.5 rounded">
                                    {{ $acc['is_new_parent'] ? 'Akun Baru' : 'Akun Sudah Ada' }}
                                </span>
                            </div>
                            <div class="text-xs space-y-1">
                                <div><span class="text-gray-500">Nama Wali:</span> <strong class="text-gray-900">{{ $acc['parent_name'] ?? '-' }}</strong></div>
                                <div><span class="text-gray-500">Login Username (NIK):</span> <strong class="text-purple-700 font-mono">{{ $acc['parent_nik'] }}</strong></div>
                                @if($acc['parent_password'])
                                    <div><span class="text-gray-500">Kata Sandi:</span> <strong class="text-rose-600 font-mono bg-rose-50 px-2 py-0.5 rounded">{{ $acc['parent_password'] }}</strong></div>
                                @else
                                    <div class="text-gray-500 italic text-[11px]">Wali sudah terdaftar sebelumnya (kata sandi lama tetap berlaku).</div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- TOP BAR -->
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.students.index') }}" class="p-2 rounded-xl bg-white border border-brand-border text-brand-dark hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-brand-dark">{{ $student->full_name }}</h2>
                    <p class="text-xs text-brand-muted font-medium">NIS: {{ $student->nis }} &bull; NISN: {{ $student->nisn ?? '-' }} &bull; Kelas: {{ $student->schoolClass->name ?? '-' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.students.download-account', $student->id) }}" class="px-4 py-2 rounded-xl bg-white border border-brand-border text-brand-dark hover:bg-gray-100 font-extrabold text-xs transition-colors flex items-center gap-1.5 shadow-sm">
                    <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Unduh Kartu Akun</span>
                </a>
                <a href="{{ route('admin.students.face-enrollment', $student->id) }}" class="px-4 py-2 rounded-xl bg-brand-primary text-white hover:bg-brand-primary/90 font-extrabold text-xs transition-colors shadow-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                    <span>{{ $student->faceProfile ? 'Daftar Ulang Wajah' : 'Daftar Wajah Siswa' }}</span>
                </a>
                <a href="{{ route('admin.students.edit', $student->id) }}" class="px-4 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-extrabold text-xs transition-colors">
                    Edit Siswa
                </a>
                <form method="POST" action="{{ route('admin.students.destroy', $student->id) }}" onsubmit="return confirm('Hapus siswa ini beserta akun login?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 font-extrabold text-xs transition-colors">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- ASYMMETRIC GRID: PROFIL KIRI, STATS KANAN -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- IDENTITY CARD (KOLOM 1) -->
            <div class="space-y-6">

                <!-- KARTU DATA SISWA -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-6">
                    <div class="text-center space-y-3">
                        <div class="w-20 h-20 rounded-3xl bg-brand-primary text-white font-black text-2xl flex items-center justify-center mx-auto shadow-lg shadow-brand-primary/20">
                            {{ substr($student->full_name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-brand-dark">{{ $student->full_name }}</h3>
                            <p class="text-xs text-brand-muted font-medium">{{ $student->nickname ? '(' . $student->nickname . ')' : '' }}</p>
                            <span class="mt-2 inline-block px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $student->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-700' }}">
                                {{ $student->status === 'active' ? 'Status: Aktif' : 'Status: ' . ucfirst($student->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="divide-y divide-brand-border text-xs">
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">NIS</span>
                            <span class="font-bold text-brand-dark">{{ $student->nis }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">NISN</span>
                            <span class="font-mono font-bold text-brand-primary">{{ $student->nisn ?? '-' }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">Kelas</span>
                            <span class="font-bold text-brand-dark">{{ $student->schoolClass->name ?? '-' }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">Jurusan</span>
                            <span class="font-bold text-brand-dark">{{ $student->schoolClass->major->name ?? '-' }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">Wali Kelas</span>
                            <span class="font-bold text-gray-700">{{ $student->schoolClass->homeroomTeacher->name ?? '-' }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">Tahun Ajaran</span>
                            <span class="font-bold text-brand-dark">{{ $student->academicYear->name ?? '-' }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">Gender</span>
                            <span class="font-bold text-brand-dark">{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">Tempat, Tgl Lahir</span>
                            <span class="font-bold text-brand-dark">
                                {{ $student->birth_place ? $student->birth_place . ', ' : '' }}
                                {{ $student->birth_date ? $student->birth_date->isoFormat('D MMMM Y') : '-' }}
                            </span>
                        </div>
                        <div class="py-2.5 flex justify-between">
                            <span class="text-brand-muted font-medium">Telepon / WA</span>
                            <span class="font-bold text-brand-dark">{{ $student->phone ?? '-' }}</span>
                        </div>
                        <div class="py-2.5">
                            <span class="text-brand-muted font-medium block mb-1">Alamat Domisili</span>
                            <p class="text-gray-700 font-medium">{{ $student->address ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- BIOMETRIC STATUS -->
                    <div class="p-4 rounded-2xl bg-brand-bg space-y-2.5 text-xs">
                        <span class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Status Face Biometrik</span>
                        @if($student->faceProfile)
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-brand-dark">Pendaftaran Wajah:</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase
                                    {{ $student->faceProfile->isApproved() ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $student->faceProfile->isPending() ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $student->faceProfile->isRejected() ? 'bg-rose-100 text-rose-800' : '' }}">
                                    {{ $student->faceProfile->status }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 pt-1">
                                <a href="{{ route('admin.face-profiles.show', $student->faceProfile->id) }}" class="text-brand-primary font-bold hover:underline text-[11px]">
                                    Review Sampel &rarr;
                                </a>
                                <span class="text-gray-300">&bull;</span>
                                <a href="{{ route('admin.students.face-enrollment', $student->id) }}" class="text-amber-700 font-bold hover:underline text-[11px]">
                                    Rekam Ulang &rarr;
                                </a>
                            </div>
                        @else
                            <p class="text-gray-500 text-[11px]">Siswa belum melakukan enrollment biometrik.</p>
                            <a href="{{ route('admin.students.face-enrollment', $student->id) }}" class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-brand-primary text-white font-bold text-xs hover:bg-brand-primary/90 shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                                Daftarkan Wajah Sekarang
                            </a>
                        @endif
                    </div>
                </div>

                <!-- KARTU AKUN LOGIN SISWA -->
                <div class="p-6 rounded-3xl bg-white border border-brand-border shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-brand-border">
                        <h4 class="font-extrabold text-sm text-brand-dark flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            Akun Portal Siswa
                        </h4>
                        @if($student->user)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700">Aktif</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700">Belum Ada</span>
                        @endif
                    </div>

                    @if($student->user)
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between py-1">
                                <span class="text-gray-500">Username Login</span>
                                <span class="font-mono font-bold text-purple-700">{{ $student->user->username ?? $student->nisn ?? $student->nis }}</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-gray-500">Email</span>
                                <span class="font-mono text-gray-800">{{ $student->user->email }}</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-gray-500">Metode Login</span>
                                <span class="font-bold text-gray-700">Username / NISN / Email</span>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-gray-500">Siswa ini belum dibuatkan akun portal login.</p>
                    @endif
                </div>

            </div>

            <!-- ATTENDANCE & PARENT OVERVIEW (KOLOM 2 & 3) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- WALI MURID SECTION (NEW PRIMARY WALI + PIVOT) -->
                <div class="p-6 rounded-3xl bg-white border border-brand-border shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-brand-border">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-black text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-base text-brand-dark">Orang Tua / Wali Terhubung</h3>
                                <p class="text-[11px] text-brand-muted">Identitas wali berbasis NIK dan akun portal wali</p>
                            </div>
                        </div>
                    </div>

                    @if($primaryParent)
                        <div class="p-5 rounded-2xl bg-gradient-to-r from-purple-50/50 to-indigo-50/30 border border-purple-100 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-gray-500 font-medium">Nama Wali:</span>
                                    <div class="font-extrabold text-brand-dark text-sm mt-0.5">{{ $primaryParent->full_name }}</div>
                                    <span class="text-[10px] text-purple-700 font-bold bg-purple-100 px-2 py-0.5 rounded-full mt-1 inline-block">
                                        {{ ucfirst($primaryParent->relationship) }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-500 font-medium">NIK Wali:</span>
                                    <div class="font-mono font-bold text-brand-dark text-sm mt-0.5">{{ $primaryParent->nik }}</div>
                                    <span class="text-[10px] text-gray-400">Kunci Identitas Tunggal</span>
                                </div>
                                <div>
                                    <span class="text-gray-500 font-medium">Nomor WhatsApp / HP:</span>
                                    <div class="font-bold text-gray-800 mt-0.5">{{ $primaryParent->phone ?? '-' }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-500 font-medium">Akun Portal Wali:</span>
                                    @if($primaryParent->user)
                                        <div class="font-mono text-emerald-700 font-bold mt-0.5 flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            Username: {{ $primaryParent->user->username ?? $primaryParent->nik }}
                                        </div>
                                    @else
                                        <div class="text-amber-600 font-bold mt-0.5 text-[11px]">Belum memiliki akun</div>
                                    @endif
                                </div>
                            </div>

                            @if($primaryParent->students && $primaryParent->students->count() > 1)
                                <div class="pt-3 border-t border-purple-100/60">
                                    <span class="text-[11px] font-bold text-gray-600 block mb-2">Anak Lain yang Terhubung dengan Wali Ini:</span>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($primaryParent->students as $sibling)
                                            @if($sibling->id !== $student->id)
                                                <a href="{{ route('admin.students.show', $sibling->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-purple-200 text-brand-dark hover:border-brand-primary text-xs font-bold transition-all">
                                                    <span>{{ $sibling->full_name }}</span>
                                                    <span class="text-[10px] text-gray-400 font-normal">({{ $sibling->nis }})</span>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @elseif($student->parents && $student->parents->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($student->parents as $p)
                                <div class="p-4 rounded-2xl bg-brand-bg space-y-1.5 text-xs">
                                    <div class="font-black text-brand-dark text-sm">{{ $p->full_name }}</div>
                                    <div class="text-purple-700 font-bold">{{ ucfirst($p->relationship) }}</div>
                                    <div class="text-gray-600">Telepon: {{ $p->phone ?? '-' }}</div>
                                    @if($p->nik)
                                        <div class="font-mono text-gray-500 text-[11px]">NIK: {{ $p->nik }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center text-xs text-brand-muted bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                            Belum ada akun atau data wali murid yang ditautkan ke siswa ini.
                        </div>
                    @endif
                </div>

                <!-- ATTENDANCE STATS STRIP -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                    <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                        <span class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Hadir</span>
                        <div class="text-2xl font-black text-emerald-600 mt-1">{{ $attendanceStats['hadir'] }}</div>
                        <span class="text-[10px] text-gray-400">Tepat waktu</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                        <span class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Terlambat</span>
                        <div class="text-2xl font-black text-amber-600 mt-1">{{ $attendanceStats['terlambat'] }}</div>
                        <span class="text-[10px] text-gray-400">Masuk toleransi</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                        <span class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Izin</span>
                        <div class="text-2xl font-black text-sky-600 mt-1">{{ $attendanceStats['izin'] }}</div>
                        <span class="text-[10px] text-gray-400">Surat izin</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                        <span class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Sakit</span>
                        <div class="text-2xl font-black text-brand-purple mt-1">{{ $attendanceStats['sakit'] }}</div>
                        <span class="text-[10px] text-gray-400">Surat dokter</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-sm">
                        <span class="text-[10px] uppercase tracking-wider font-extrabold text-brand-muted">Alpa</span>
                        <div class="text-2xl font-black text-rose-600 mt-1">{{ $attendanceStats['alpa'] }}</div>
                        <span class="text-[10px] text-gray-400">Tanpa kabar</span>
                    </div>
                </div>

                <!-- RECENT ATTENDANCES TABLE -->
                <div class="bg-white rounded-3xl border border-brand-border shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-brand-border flex items-center justify-between">
                        <h3 class="font-extrabold text-base text-brand-dark">Riwayat Presensi Siswa (30 Hari Terakhir)</h3>
                    </div>

                    @if($student->attendances->isEmpty())
                        <div class="p-8 text-center text-xs text-brand-muted">
                            Belum ada catatan presensi untuk siswa ini.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-brand-bg text-brand-muted font-black uppercase text-[10px] tracking-wider border-b border-brand-border">
                                    <tr>
                                        <th class="px-6 py-4">Tanggal</th>
                                        <th class="px-6 py-4">Waktu</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4">Keterangan</th>
                                        <th class="px-6 py-4 text-center">Foto</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-border">
                                    @foreach($student->attendances as $row)
                                        <tr class="hover:bg-brand-bg/50 transition-colors">
                                            <td class="px-6 py-4 font-bold text-brand-dark">
                                                {{ $row->date->isoFormat('dddd, D MMMM Y') }}
                                            </td>
                                            <td class="px-6 py-4 font-medium text-gray-600">
                                                {{ substr($row->time, 0, 5) }} WIB
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $row->status_badge_class }}">
                                                    {{ $row->status_label }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-gray-600 max-w-xs truncate">
                                                {{ $row->notes ?? '-' }}
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if($row->photo_path)
                                                    <a href="{{ route('attendance.photo', $row->id) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1 rounded-xl bg-gray-100 hover:bg-brand-primary hover:text-white text-gray-700 font-bold text-[11px] transition-colors">
                                                        Lihat
                                                    </a>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>

        </div>

    </div>
</x-app-layout>
