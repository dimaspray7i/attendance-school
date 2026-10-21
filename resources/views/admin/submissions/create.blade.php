<x-app-layout>
    @section('title', 'Input Pengajuan Siswa Baru')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.submissions.index') }}"
               class="flex items-center justify-center w-10 h-10 rounded-2xl bg-white border border-brand-border hover:bg-brand-bg transition-colors shadow-sm">
                <svg class="w-5 h-5 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Formulir Pendataan</p>
                <h1 class="text-2xl font-black text-brand-dark tracking-tight">Input Pengajuan Calon Siswa & Wali</h1>
            </div>
        </div>

        {{-- Notice --}}
        <div class="p-5 rounded-3xl bg-amber-50 border border-amber-200 flex items-start gap-4">
            <div class="w-8 h-8 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 font-bold">i</div>
            <div class="text-xs text-amber-900 space-y-1">
                <p class="font-extrabold text-sm">Alur Staging / Antrean Pengajuan</p>
                <p>
                    Data yang diisi pada formulir ini akan disimpan ke dalam <strong>Antrean Pengajuan</strong> (belum langsung menjadi data siswa aktif). Anda dapat meninjau, mengoreksi, dan menyetujuinya kapan saja untuk menerbitkan akun portal resmi.
                </p>
            </div>
        </div>

        <form action="{{ route('admin.submissions.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- MAIN FORM (STUDENT & PARENT DATA) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- SECTION: DATA SISWA -->
                    <div class="rounded-3xl bg-white border border-brand-border p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-2 pb-3 border-b border-brand-border">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-primary"></span>
                            <h3 class="font-black text-sm text-brand-dark uppercase tracking-wider">1. Data Calon Siswa</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="full_name" class="block text-xs font-bold text-brand-dark mb-1">Nama Lengkap Siswa <span class="text-brand-primary">*</span></label>
                                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required placeholder="Contoh: Muhammad Rizky Pratama" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                @error('full_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="nickname" class="block text-xs font-bold text-brand-dark mb-1">Nama Panggilan</label>
                                <input type="text" name="nickname" id="nickname" value="{{ old('nickname') }}" placeholder="Contoh: Rizky" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div>
                                <label for="gender" class="block text-xs font-bold text-brand-dark mb-1">Jenis Kelamin <span class="text-brand-primary">*</span></label>
                                <select name="gender" id="gender" required class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                                    <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                                </select>
                                @error('gender') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="nisn" class="block text-xs font-bold text-brand-dark mb-1">NISN (10 Digit Kemdikbud)</label>
                                <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}" placeholder="0012345678" maxlength="20" class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                <p class="text-[10px] text-brand-muted mt-1">NISN akan digunakan sebagai Username login siswa.</p>
                            </div>

                            <div>
                                <label for="nis" class="block text-xs font-bold text-brand-dark mb-1">NIS (Nomor Induk Sekolah)</label>
                                <input type="text" name="nis" id="nis" value="{{ old('nis') }}" placeholder="Contoh: 2024001" maxlength="50" class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div>
                                <label for="birth_place" class="block text-xs font-bold text-brand-dark mb-1">Tempat Lahir</label>
                                <input type="text" name="birth_place" id="birth_place" value="{{ old('birth_place') }}" placeholder="Contoh: Bandung" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div>
                                <label for="birth_date" class="block text-xs font-bold text-brand-dark mb-1">Tanggal Lahir</label>
                                <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div>
                                <label for="class_id" class="block text-xs font-bold text-brand-dark mb-1">Rombongan Kelas</label>
                                <select name="class_id" id="class_id" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($classes as $c)
                                        <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }} ({{ $c->major->name ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="academic_year_id" class="block text-xs font-bold text-brand-dark mb-1">Tahun Ajaran</label>
                                <select name="academic_year_id" id="academic_year_id" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                    <option value="">-- Gunakan Tahun Aktif --</option>
                                    @foreach($academicYears as $ay)
                                        <option value="{{ $ay->id }}" {{ old('academic_year_id') == $ay->id ? 'selected' : '' }}>
                                            {{ $ay->name }} {{ $ay->is_active ? '(Aktif)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="phone" class="block text-xs font-bold text-brand-dark mb-1">Nomor WhatsApp / HP Siswa</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div>
                                <label for="student_email" class="block text-xs font-bold text-brand-dark mb-1">Email Siswa (Opsional)</label>
                                <input type="email" name="student_email" id="student_email" value="{{ old('student_email') }}" placeholder="siswa@sekolah.sch.id" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="address" class="block text-xs font-bold text-brand-dark mb-1">Alamat Tempat Tinggal</label>
                                <textarea name="address" id="address" rows="2" placeholder="Alamat jalan, RT/RW, kelurahan, kecamatan..." class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">{{ old('address') }}</textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="student_password" class="block text-xs font-bold text-brand-dark mb-1">Password Khusus Siswa (Opsional)</label>
                                <input type="text" name="student_password" id="student_password" value="{{ old('student_password') }}" placeholder="Kosongkan untuk generate password default (NISN / 12345678)" class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION: DATA WALI -->
                    <div class="rounded-3xl bg-white border border-brand-border p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-2 pb-3 border-b border-brand-border">
                            <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span>
                            <h3 class="font-black text-sm text-brand-dark uppercase tracking-wider">2. Data Orang Tua / Wali</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="parent_nik" class="block text-xs font-bold text-brand-dark mb-1">NIK KTP Wali (16 Digit)</label>
                                <input type="text" name="parent_nik" id="parent_nik" value="{{ old('parent_nik') }}" placeholder="320xxxxxxxxxxxxx" maxlength="20" class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                <p class="text-[10px] text-brand-muted mt-1">NIK digunakan untuk menghubungkan anak-anak dalam satu keluarga.</p>
                            </div>

                            <div>
                                <label for="parent_name" class="block text-xs font-bold text-brand-dark mb-1">Nama Lengkap Orang Tua / Wali</label>
                                <input type="text" name="parent_name" id="parent_name" value="{{ old('parent_name') }}" placeholder="Nama sesuai KTP" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div>
                                <label for="parent_relationship" class="block text-xs font-bold text-brand-dark mb-1">Hubungan Keluarga</label>
                                <select name="parent_relationship" id="parent_relationship" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                                    <option value="ayah" {{ old('parent_relationship') === 'ayah' ? 'selected' : '' }}>Ayah</option>
                                    <option value="ibu" {{ old('parent_relationship') === 'ibu' ? 'selected' : '' }}>Ibu</option>
                                    <option value="wali" {{ old('parent_relationship', 'wali') === 'wali' ? 'selected' : '' }}>Wali</option>
                                </select>
                            </div>

                            <div>
                                <label for="parent_occupation" class="block text-xs font-bold text-brand-dark mb-1">Pekerjaan</label>
                                <input type="text" name="parent_occupation" id="parent_occupation" value="{{ old('parent_occupation') }}" placeholder="Contoh: Wiraswasta, PNS, Karyawan" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div>
                                <label for="parent_phone" class="block text-xs font-bold text-brand-dark mb-1">No WhatsApp / HP Wali</label>
                                <input type="text" name="parent_phone" id="parent_phone" value="{{ old('parent_phone') }}" placeholder="08xxxxxxxxxx" class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div>
                                <label for="parent_email" class="block text-xs font-bold text-brand-dark mb-1">Email Wali (Opsional)</label>
                                <input type="email" name="parent_email" id="parent_email" value="{{ old('parent_email') }}" placeholder="wali@email.com" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="parent_address" class="block text-xs font-bold text-brand-dark mb-1">Alamat Orang Tua / Wali</label>
                                <textarea name="parent_address" id="parent_address" rows="2" placeholder="Kosongkan jika sama dengan alamat siswa" class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">{{ old('parent_address') }}</textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="parent_password" class="block text-xs font-bold text-brand-dark mb-1">Password Khusus Akun Wali (Opsional)</label>
                                <input type="text" name="parent_password" id="parent_password" value="{{ old('parent_password') }}" placeholder="Kosongkan untuk generate password default (NIK / 12345678)" class="w-full text-xs font-mono rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary px-3 py-2.5">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- SIDEBAR ACTION -->
                <div class="space-y-6">
                    <div class="rounded-3xl bg-white border border-brand-border shadow-sm p-6 space-y-4">
                        <p class="text-xs font-black uppercase tracking-wider text-brand-primary">Aksi Penyimpanan</p>
                        <p class="text-xs text-brand-muted leading-relaxed">
                            Data akan disimpan sebagai <strong>Pengajuan Masuk</strong>. Admin dapat mereview atau langsung menyetujui di halaman antrean.
                        </p>

                        <button type="submit" class="w-full bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-6 py-3.5 transition-colors shadow-sm">
                            Simpan ke Antrean Pengajuan
                        </button>
                        <a href="{{ route('admin.submissions.index') }}" class="block w-full text-center bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs rounded-2xl px-6 py-3 transition-colors">
                            Batal
                        </a>
                    </div>
                </div>

            </div>
        </form>

    </div>
</x-app-layout>
