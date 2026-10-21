<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Berhasil Dikirim - {{ config('app.name', 'Presensi Sekolah') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FD] text-[#1E1B4B] font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl p-8 border border-gray-100 shadow-xl text-center space-y-6 relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-2 bg-emerald-500"></div>

        <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto border-4 border-emerald-100">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        </div>

        <div>
            <span class="text-[11px] font-black uppercase tracking-wider text-emerald-600">Berhasil Dikirim</span>
            <h1 class="text-2xl font-black text-[#1E1B4B] mt-1">Data Anda Telah Diterima!</h1>
            <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                Terima kasih telah mengisi formulir pendataan. Berkas pendaftaran Anda telah tercatat di sistem sekolah dan sedang dalam antrean verifikasi oleh pihak admin.
            </p>
        </div>

        <div class="p-4 rounded-2xl bg-[#F8F9FD] border border-gray-100 text-left space-y-2 text-xs">
            <div class="flex justify-between items-center pb-2 border-b border-gray-200">
                <span class="text-gray-400">Kode Pengajuan:</span>
                <span class="font-mono font-black text-[#5B47FB] text-sm">{{ $submission->submission_code }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-400">Nama Siswa:</span>
                <span class="font-bold text-gray-800">{{ $submission->full_name }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-400">NISN:</span>
                <span class="font-mono font-bold text-gray-800">{{ $submission->nisn ?: '-' }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-400">Wali (NIK):</span>
                <span class="font-mono font-bold text-gray-800">{{ $submission->parent_nik ?: '-' }}</span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                <span class="text-gray-400">Status Saat Ini:</span>
                <span class="font-extrabold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full text-[10px]">
                    Menunggu Verifikasi Sekolah
                </span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-blue-50 text-blue-800 text-[11px] leading-relaxed text-left">
            <p class="font-bold">Langkah Selanjutnya:</p>
            <p class="mt-1">
                Admin sekolah akan meninjau data Anda. Setelah disetujui, akun login portal siswa (menggunakan <strong>NISN</strong>) dan akun orang tua (menggunakan <strong>NIK</strong>) akan otomatis aktif dan dibagikan.
            </p>
        </div>

        <a href="/" class="block w-full py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-black text-xs transition-colors">
            Kembali ke Beranda
        </a>
    </div>

</body>
</html>
