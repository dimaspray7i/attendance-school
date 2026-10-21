<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Tidak Aktif - {{ config('app.name', 'Presensi Sekolah') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FD] text-[#1E1B4B] font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl p-8 border border-gray-100 shadow-xl text-center space-y-6 relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-2 bg-rose-500"></div>

        <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto border-4 border-rose-100">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>

        <div>
            <span class="text-[11px] font-black uppercase tracking-wider text-rose-600">Tautan Tidak Aktif</span>
            <h1 class="text-2xl font-black text-[#1E1B4B] mt-1">Formulir Telah Ditutup</h1>
            <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                Tautan formulir pendataan yang Anda akses sudah tidak aktif, kedaluwarsa, atau telah dinonaktifkan oleh administrator sekolah.
            </p>
        </div>

        <div class="p-4 rounded-2xl bg-gray-50 text-gray-600 text-xs leading-relaxed text-left">
            <p class="font-bold">Apa yang dapat Anda lakukan?</p>
            <p class="mt-1">
                Silakan hubungi pihak tata usaha atau panitia penerimaan sekolah untuk mendapatkan tautan pendaftaran terbaru atau bantuan langsung.
            </p>
        </div>

        <a href="/" class="block w-full py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-black text-xs transition-colors">
            Kembali ke Halaman Utama
        </a>
    </div>

</body>
</html>
