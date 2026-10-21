<x-app-layout>
    @section('title', 'Pendaftaran Siswa Baru')

    <div class="max-w-4xl mx-auto space-y-6" x-data="studentForm()">

        {{-- HEADER --}}
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Data Siswa</span>
                <h2 class="text-2xl font-black text-brand-dark tracking-tight">Pendaftaran Siswa Baru</h2>
                <p class="text-xs text-brand-muted">Lengkapi data pribadi siswa, penempatan kelas, data wali, dan akun login.</p>
            </div>
            <a href="{{ route('admin.students.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
        <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200">
            <p class="text-xs font-black text-rose-700 mb-2">Terdapat kesalahan input:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li class="text-xs text-rose-600">{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.students.store') }}" class="space-y-5">
            @csrf

            {{-- ================================================================
                 SEKSI A: DATA DIRI SISWA
            ================================================================ --}}
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-brand-border">
                    <div class="w-8 h-8 rounded-xl bg-brand-primary flex items-center justify-center text-white font-black text-sm">A</div>
                    <div>
                        <h3 class="font-black text-brand-dark text-sm">Data Pribadi Siswa</h3>
                        <p class="text-[11px] text-brand-muted">Identitas dan informasi dasar siswa</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- NIS --}}
                    <div>
                        <label for="nis" class="block text-xs font-bold text-gray-700 mb-1">
                            NIS (Nomor Induk Siswa) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="nis" name="nis" value="{{ old('nis') }}" required
                               placeholder="Contoh: 2024001"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        @error('nis')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- NISN --}}
                    <div>
                        <label for="nisn" class="block text-xs font-bold text-gray-700 mb-1">
                            NISN (Nomor Induk Siswa Nasional)
                            <span class="text-gray-400 font-normal">(login username siswa)</span>
                        </label>
                        <input type="text" id="nisn" name="nisn" value="{{ old('nisn') }}"
                               x-model="nisn"
                               placeholder="Contoh: 0012345678"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        @error('nisn')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="sm:col-span-2">
                        <label for="full_name" class="block text-xs font-bold text-gray-700 mb-1">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required
                               placeholder="Nama lengkap sesuai akta kelahiran..."
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        @error('full_name')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Nama Panggilan --}}
                    <div>
                        <label for="nickname" class="block text-xs font-bold text-gray-700 mb-1">Nama Panggilan</label>
                        <input type="text" id="nickname" name="nickname" value="{{ old('nickname') }}"
                               placeholder="Nama akrab..."
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div>
                        <label for="gender" class="block text-xs font-bold text-gray-700 mb-1">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        <select id="gender" name="gender" required
                                class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                        @error('gender')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Tempat Lahir --}}
                    <div>
                        <label for="birth_place" class="block text-xs font-bold text-gray-700 mb-1">Tempat Lahir</label>
                        <input type="text" id="birth_place" name="birth_place" value="{{ old('birth_place') }}"
                               placeholder="Kota tempat lahir..."
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div>
                        <label for="birth_date" class="block text-xs font-bold text-gray-700 mb-1">
                            Tanggal Lahir <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        @error('birth_date')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label for="phone" class="block text-xs font-bold text-gray-700 mb-1">No. HP / WhatsApp Siswa</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="block text-xs font-bold text-gray-700 mb-1">
                            Status Siswa <span class="text-rose-500">*</span>
                        </label>
                        <select id="status" name="status" required
                                class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="alumni" {{ old('status') === 'alumni' ? 'selected' : '' }}>Alumni</option>
                            <option value="transferred" {{ old('status') === 'transferred' ? 'selected' : '' }}>Pindah Sekolah</option>
                        </select>
                    </div>

                    {{-- Alamat --}}
                    <div class="sm:col-span-2">
                        <label for="address" class="block text-xs font-bold text-gray-700 mb-1">Alamat Domisili</label>
                        <textarea id="address" name="address" rows="2"
                                  placeholder="Alamat lengkap tempat tinggal siswa..."
                                  class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">{{ old('address') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ================================================================
                 SEKSI B: DATA AKADEMIK
            ================================================================ --}}
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-brand-border">
                    <div class="w-8 h-8 rounded-xl bg-indigo-500 flex items-center justify-center text-white font-black text-sm">B</div>
                    <div>
                        <h3 class="font-black text-brand-dark text-sm">Data Akademik</h3>
                        <p class="text-[11px] text-brand-muted">Penempatan kelas dan tahun ajaran siswa</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Kelas --}}
                    <div>
                        <label for="class_id" class="block text-xs font-bold text-gray-700 mb-1">
                            Rombongan Kelas <span class="text-rose-500">*</span>
                        </label>
                        <select id="class_id" name="class_id" required
                                class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}" {{ old('class_id') == $cls->id ? 'selected' : '' }}>
                                    {{ $cls->name }} ({{ $cls->major->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('class_id')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Tahun Ajaran --}}
                    <div>
                        <label for="academic_year_id" class="block text-xs font-bold text-gray-700 mb-1">
                            Tahun Ajaran <span class="text-rose-500">*</span>
                        </label>
                        <select id="academic_year_id" name="academic_year_id" required
                                class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                            <option value="">-- Pilih Tahun Ajaran --</option>
                            @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ old('academic_year_id') == $ay->id || $ay->is_active ? 'selected' : '' }}>
                                    {{ $ay->name }} - Sem. {{ ucfirst($ay->semester) }}
                                    {{ $ay->is_active ? ' [Aktif]' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- ================================================================
                 SEKSI C: DATA ORANG TUA / WALI
            ================================================================ --}}
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-brand-border">
                    <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center text-white font-black text-sm">C</div>
                    <div>
                        <h3 class="font-black text-brand-dark text-sm">Data Orang Tua / Wali</h3>
                        <p class="text-[11px] text-brand-muted">Masukkan NIK wali — sistem akan otomatis mengecek apakah sudah terdaftar.</p>
                    </div>
                </div>

                {{-- NIK Wali + Lookup --}}
                <div>
                    <label for="parent_nik" class="block text-xs font-bold text-gray-700 mb-1">
                        NIK Orang Tua / Wali
                        <span class="text-gray-400 font-normal">(kunci de-duplikasi wali)</span>
                    </label>
                    <div class="flex gap-2">
                        <input type="text" id="parent_nik" name="parent_nik"
                               x-model="parentNik"
                               value="{{ old('parent_nik') }}"
                               placeholder="16 digit NIK KTP wali..."
                               maxlength="20"
                               class="flex-1 text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        <button type="button"
                                @click="lookupNik()"
                                :disabled="nikLoading || parentNik.length < 6"
                                class="px-4 py-2 rounded-xl bg-brand-primary hover:bg-brand-primary-hover disabled:opacity-50 text-white font-black text-xs transition-colors flex items-center gap-2">
                            <svg x-show="!nikLoading" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <svg x-show="nikLoading" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            Cek NIK
                        </button>
                    </div>
                    @error('parent_nik')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Hasil Lookup NIK --}}
                <div x-show="nikChecked" x-transition>
                    {{-- Wali DITEMUKAN --}}
                    <template x-if="parentFound">
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-3">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-xs font-black text-emerald-700">Wali ditemukan! Akun dan data wali yang ada akan digunakan.</p>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div><span class="text-gray-500">Nama:</span> <span class="font-bold" x-text="nikData.full_name"></span></div>
                                <div><span class="text-gray-500">HP:</span> <span class="font-bold" x-text="nikData.phone || '-'"></span></div>
                                <div><span class="text-gray-500">Hubungan:</span> <span class="font-bold" x-text="nikData.relationship"></span></div>
                                <div>
                                    <span class="text-gray-500">Akun:</span>
                                    <span class="font-bold" :class="nikData.has_account ? 'text-emerald-600' : 'text-amber-600'"
                                          x-text="nikData.has_account ? 'Sudah ada ✓' : 'Belum ada akun'"></span>
                                </div>
                            </div>
                            <div x-show="nikData.children && nikData.children.length > 0">
                                <p class="text-[11px] text-gray-500 font-bold mb-1">Anak yang sudah terdaftar:</p>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="child in nikData.children" :key="child.id">
                                        <span class="px-2 py-0.5 rounded-full bg-white border border-emerald-200 text-[11px] font-bold text-emerald-700"
                                              x-text="child.full_name + ' (' + child.nis + ')'"></span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Wali TIDAK DITEMUKAN / Baru --}}
                    <template x-if="!parentFound">
                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 space-y-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <p class="text-xs font-black text-amber-700">Wali belum terdaftar. Lengkapi data wali baru di bawah ini.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">
                                        Nama Lengkap Wali <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="parent_name" value="{{ old('parent_name') }}"
                                           placeholder="Nama lengkap orang tua/wali..."
                                           class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                                    @error('parent_name')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">No. HP Wali</label>
                                    <input type="text" name="parent_phone" value="{{ old('parent_phone') }}"
                                           placeholder="08xxxxxxxxxx"
                                           class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Hubungan ke Siswa</label>
                                    <select name="relationship"
                                            class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                                        <option value="ayah" {{ old('relationship') === 'ayah' ? 'selected' : '' }}>Ayah</option>
                                        <option value="ibu" {{ old('relationship') === 'ibu' ? 'selected' : '' }}>Ibu</option>
                                        <option value="wali" {{ old('relationship', 'wali') === 'wali' ? 'selected' : '' }}>Wali</option>
                                        <option value="kakek" {{ old('relationship') === 'kakek' ? 'selected' : '' }}>Kakek</option>
                                        <option value="nenek" {{ old('relationship') === 'nenek' ? 'selected' : '' }}>Nenek</option>
                                        <option value="lainnya" {{ old('relationship') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Wali</label>
                                    <textarea name="parent_address" rows="2"
                                              placeholder="Alamat lengkap wali (jika berbeda dengan siswa)..."
                                              class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">{{ old('parent_address') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- ================================================================
                 SEKSI D: AKUN SISWA
            ================================================================ --}}
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-brand-border">
                    <div class="w-8 h-8 rounded-xl bg-purple-500 flex items-center justify-center text-white font-black text-sm">D</div>
                    <div>
                        <h3 class="font-black text-brand-dark text-sm">Akun Login Siswa</h3>
                        <p class="text-[11px] text-brand-muted">Username = NISN siswa. Email & password bisa dikosongkan (akan digenerate otomatis).</p>
                    </div>
                </div>

                {{-- Preview Username Siswa --}}
                <div class="p-3 rounded-xl bg-purple-50 border border-purple-200 flex items-center gap-3">
                    <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <div class="text-xs">
                        <span class="text-gray-500">Username siswa (otomatis dari NISN):</span>
                        <span class="ml-2 font-black text-purple-700 font-mono"
                              x-text="nisn || '(isi NISN di atas)'"></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="student_email" class="block text-xs font-bold text-gray-700 mb-1">
                            Email Siswa
                            <span class="text-gray-400 font-normal">(opsional — digenerate jika kosong)</span>
                        </label>
                        <input type="email" id="student_email" name="student_email" value="{{ old('student_email') }}"
                               placeholder="siswa@sekolah.id"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        @error('student_email')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="student_password" class="block text-xs font-bold text-gray-700 mb-1">
                            Kata Sandi Siswa
                            <span class="text-gray-400 font-normal">(opsional — digenerate jika kosong)</span>
                        </label>
                        <div class="flex gap-2">
                            <input type="text" id="student_password" name="student_password"
                                   x-model="studentPassword"
                                   value="{{ old('student_password') }}"
                                   placeholder="Min. 6 karakter..."
                                   class="flex-1 text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary font-mono">
                            <button type="button" @click="studentPassword = generatePassword()"
                                    class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-[11px] transition-colors shrink-0">
                                Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================================
                 SEKSI E: AKUN WALI (tampil hanya jika wali baru)
            ================================================================ --}}
            <div x-show="nikChecked && !parentFound" x-transition
                 class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-brand-border">
                    <div class="w-8 h-8 rounded-xl bg-teal-500 flex items-center justify-center text-white font-black text-sm">E</div>
                    <div>
                        <h3 class="font-black text-brand-dark text-sm">Akun Login Wali</h3>
                        <p class="text-[11px] text-brand-muted">Username wali = NIK. Biarkan kosong untuk generate otomatis.</p>
                    </div>
                </div>

                {{-- Preview Username Wali --}}
                <div class="p-3 rounded-xl bg-teal-50 border border-teal-200 flex items-center gap-3">
                    <svg class="w-4 h-4 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                    <div class="text-xs">
                        <span class="text-gray-500">Username wali (otomatis dari NIK):</span>
                        <span class="ml-2 font-black text-teal-700 font-mono"
                              x-text="parentNik || '(isi NIK di atas)'"></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center gap-2 sm:col-span-2">
                        <input type="checkbox" id="create_parent_account" name="create_parent_account"
                               value="1" checked
                               x-model="createParentAccount"
                               class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <label for="create_parent_account" class="text-xs font-bold text-gray-700">
                            Buat akun login untuk wali ini
                        </label>
                    </div>

                    <div x-show="createParentAccount">
                        <label class="block text-xs font-bold text-gray-700 mb-1">
                            Email Wali <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <input type="email" name="parent_email" value="{{ old('parent_email') }}"
                               placeholder="wali@email.com (digenerate jika kosong)"
                               class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                        @error('parent_email')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div x-show="createParentAccount">
                        <label class="block text-xs font-bold text-gray-700 mb-1">
                            Kata Sandi Wali <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <div class="flex gap-2">
                            <input type="text" name="parent_password"
                                   x-model="parentPassword"
                                   value="{{ old('parent_password') }}"
                                   placeholder="Min. 6 karakter..."
                                   class="flex-1 text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary font-mono">
                            <button type="button" @click="parentPassword = generatePassword()"
                                    class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-[11px] transition-colors shrink-0">
                                Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="p-6 rounded-3xl bg-white border border-brand-border shadow-sm flex items-center justify-between gap-4">
                <p class="text-[11px] text-gray-400">
                    <span class="text-rose-500">*</span> Kolom wajib diisi. Kolom opsional akan digenerate otomatis.
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.students.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-xs transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-md shadow-brand-primary/30 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Data Siswa
                    </button>
                </div>
            </div>

        </form>
    </div>

    @push('scripts')
    <script>
    function studentForm() {
        return {
            nisn: '{{ old('nisn') }}',
            parentNik: '{{ old('parent_nik') }}',
            nikChecked: false,
            nikLoading: false,
            parentFound: false,
            nikData: {},
            studentPassword: '{{ old('student_password') }}',
            parentPassword: '{{ old('parent_password') }}',
            createParentAccount: true,

            async lookupNik() {
                if (this.parentNik.trim().length < 6) return;
                this.nikLoading = true;
                this.nikChecked = false;
                try {
                    const url = '{{ route('admin.students.lookup-parent-nik') }}?nik=' + encodeURIComponent(this.parentNik.trim());
                    const res = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.parentFound = data.found === true;
                    this.nikData    = data.found ? data : {};
                    this.nikChecked = true;
                } catch(e) {
                    console.error('NIK lookup error:', e);
                } finally {
                    this.nikLoading = false;
                }
            },

            generatePassword() {
                const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let p = '';
                for (let i = 0; i < 10; i++) p += chars[Math.floor(Math.random() * chars.length)];
                return p;
            }
        };
    }
    </script>
    @endpush

</x-app-layout>
