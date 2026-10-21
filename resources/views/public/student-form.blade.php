<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Formulir Pendataan Siswa & Wali Murid - {{ config('app.name', 'Presensi Sekolah') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FD] text-[#1E1B4B] font-sans antialiased min-h-screen py-8 px-4 sm:px-6">

    <div class="max-w-3xl mx-auto space-y-6">

        <!-- HEADER -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-[#5B47FB] to-[#8C7BFA]"></div>

            <div class="w-14 h-14 rounded-2xl bg-[#5B47FB]/10 text-[#5B47FB] flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>

            <span class="text-xs font-black uppercase tracking-widest text-[#5B47FB]">Sistem Presensi & Pendataan Sekolah</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#1E1B4B] mt-1">{{ $formLink?->title ?? 'Formulir Pendataan Siswa & Wali Murid' }}</h1>
            <p class="text-xs sm:text-sm text-gray-500 max-w-xl mx-auto mt-2 leading-relaxed">
                {{ $formLink?->description ?? 'Silakan lengkapi formulir di bawah ini dengan data asli dan valid untuk keperluan integrasi akun presensi dan pemantauan orang tua.' }}
            </p>
        </div>

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-xs font-bold text-red-700">
                ✗ {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('public.student-form.submit') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($token))
                <input type="hidden" name="form_token" value="{{ $token }}">
            @endif

            <!-- 1. DATA SISWA -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <span class="w-7 h-7 rounded-xl bg-[#5B47FB] text-white text-xs font-black flex items-center justify-center">1</span>
                    <div>
                        <h2 class="font-black text-sm text-[#1E1B4B]">Data Identitas Siswa</h2>
                        <p class="text-[11px] text-gray-400">Pastikan NISN dan nama lengkap sesuai dengan Akta / Ijazah</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="full_name" class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap Siswa <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required placeholder="Contoh: Muhammad Rizky Pratama" class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                        @error('full_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="nickname" class="block text-xs font-bold text-gray-700 mb-1">Nama Panggilan</label>
                        <input type="text" name="nickname" id="nickname" value="{{ old('nickname') }}" placeholder="Contoh: Rizky" class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                    </div>

                    <div>
                        <label for="gender" class="block text-xs font-bold text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="gender" id="gender" required class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                        @error('gender') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="nisn" class="block text-xs font-bold text-gray-700 mb-1">NISN (10 Digit) <span class="text-red-500">*</span></label>
                        <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}" required placeholder="0012345678" maxlength="20" class="w-full text-xs font-mono rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                        <p class="text-[10px] text-gray-400 mt-1">NISN digunakan sebagai akun username siswa.</p>
                        @error('nisn') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="nis" class="block text-xs font-bold text-gray-700 mb-1">NIS Sekolah (Jika sudah tahu)</label>
                        <input type="text" name="nis" id="nis" value="{{ old('nis') }}" placeholder="Contoh: 2024001" maxlength="50" class="w-full text-xs font-mono rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                    </div>

                    <div>
                        <label for="birth_place" class="block text-xs font-bold text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                        <input type="text" name="birth_place" id="birth_place" value="{{ old('birth_place') }}" required placeholder="Contoh: Bandung" class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                        @error('birth_place') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="birth_date" class="block text-xs font-bold text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}" required class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                        @error('birth_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="class_id" class="block text-xs font-bold text-gray-700 mb-1">Rombongan Kelas <span class="text-red-500">*</span></label>
                        <select name="class_id" id="class_id" required class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                            <option value="">-- Pilih Kelas Anda --</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }} ({{ $c->major->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('class_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-gray-700 mb-1">No WhatsApp / HP Siswa <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" class="w-full text-xs font-mono rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                        @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="student_email" class="block text-xs font-bold text-gray-700 mb-1">Alamat Email Siswa (Opsional)</label>
                        <input type="email" name="student_email" id="student_email" value="{{ old('student_email') }}" placeholder="siswa@gmail.com" class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="address" class="block text-xs font-bold text-gray-700 mb-1">Alamat Lengkap Siswa <span class="text-red-500">*</span></label>
                        <textarea name="address" id="address" rows="2" required placeholder="Nama jalan, RT/RW, kelurahan, kecamatan, kota..." class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">{{ old('address') }}</textarea>
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- 2. DATA ORANG TUA / WALI -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <span class="w-7 h-7 rounded-xl bg-purple-600 text-white text-xs font-black flex items-center justify-center">2</span>
                    <div>
                        <h2 class="font-black text-sm text-[#1E1B4B]">Data Orang Tua / Wali Murid</h2>
                        <p class="text-[11px] text-gray-400">NIK KTP digunakan untuk integrasi akun portal wali murid</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="parent_nik" class="block text-xs font-bold text-gray-700 mb-1">NIK KTP Orang Tua / Wali (16 Digit) <span class="text-red-500">*</span></label>
                        <input type="text" name="parent_nik" id="parent_nik" value="{{ old('parent_nik') }}" required placeholder="320xxxxxxxxxxxxx" maxlength="20" class="w-full text-xs font-mono rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                        <p class="text-[10px] text-purple-600 font-medium mt-1">NIK digunakan untuk menghubungkan akun wali ke seluruh saudara/anak.</p>
                        @error('parent_nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="parent_name" class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap Orang Tua / Wali <span class="text-red-500">*</span></label>
                        <input type="text" name="parent_name" id="parent_name" value="{{ old('parent_name') }}" required placeholder="Nama lengkap sesuai KTP" class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                        @error('parent_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="parent_relationship" class="block text-xs font-bold text-gray-700 mb-1">Hubungan Keluarga <span class="text-red-500">*</span></label>
                        <select name="parent_relationship" id="parent_relationship" required class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                            <option value="ayah" {{ old('parent_relationship') === 'ayah' ? 'selected' : '' }}>Ayah Kandung</option>
                            <option value="ibu" {{ old('parent_relationship') === 'ibu' ? 'selected' : '' }}>Ibu Kandung</option>
                            <option value="wali" {{ old('parent_relationship', 'wali') === 'wali' ? 'selected' : '' }}>Wali</option>
                        </select>
                    </div>

                    <div>
                        <label for="parent_occupation" class="block text-xs font-bold text-gray-700 mb-1">Pekerjaan</label>
                        <input type="text" name="parent_occupation" id="parent_occupation" value="{{ old('parent_occupation') }}" placeholder="Contoh: Wiraswasta, Karyawan, PNS" class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                    </div>

                    <div>
                        <label for="parent_phone" class="block text-xs font-bold text-gray-700 mb-1">No WhatsApp / HP Orang Tua <span class="text-red-500">*</span></label>
                        <input type="text" name="parent_phone" id="parent_phone" value="{{ old('parent_phone') }}" required placeholder="08xxxxxxxxxx" class="w-full text-xs font-mono rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                        <p class="text-[10px] text-gray-400 mt-1">Notifikasi kehadiran siswa akan dikirim ke nomor ini.</p>
                        @error('parent_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="parent_email" class="block text-xs font-bold text-gray-700 mb-1">Email Orang Tua (Opsional)</label>
                        <input type="email" name="parent_email" id="parent_email" value="{{ old('parent_email') }}" placeholder="orangtua@email.com" class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="parent_address" class="block text-xs font-bold text-gray-700 mb-1">Alamat Orang Tua / Wali</label>
                        <textarea name="parent_address" id="parent_address" rows="2" placeholder="Kosongkan jika sama dengan alamat siswa" class="w-full text-xs rounded-xl border-gray-200 focus:border-[#5B47FB] focus:ring-[#5B47FB] px-3.5 py-2.5">{{ old('parent_address') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="text-center pt-2">
                <button type="submit" class="w-full sm:w-auto sm:px-12 py-4 rounded-2xl bg-[#5B47FB] hover:bg-[#4d3af0] text-white font-black text-sm shadow-lg shadow-[#5B47FB]/30 transition-all">
                    Kirim Data Pendaftaran →
                </button>
                <p class="text-[11px] text-gray-400 mt-3">
                    Data Anda akan diverifikasi oleh pihak admin sekolah sebelum akun siswa dan wali aktif.
                </p>
            </div>
        </form>

        <div class="text-center text-xs text-gray-400 pb-8">
            &copy; {{ date('Y') }} {{ config('app.name', 'Presensi Sekolah') }}. Hak Cipta Dilindungi.
        </div>

    </div>

</body>
</html>
