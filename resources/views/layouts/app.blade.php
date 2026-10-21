<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-brand-bg text-brand-dark antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistem Presensi Sekolah') &bull; {{ config('app.name', 'Smart School') }}</title>

    <!-- Google Fonts: Plus Jakarta Sans, Inter, Poppins (Chuckle Editorial Pitch Deck Style) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Scripts and Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased text-brand-dark bg-brand-bg selection:bg-brand-primary selection:text-white"
      x-data="{ 
          mobileSidebarOpen: false, 
          sidebarCollapsed: localStorage.getItem('sidebar_collapsed') === 'true',
          serverTimeOffset: {{ round(microtime(true) * 1000) }} - Date.now(),
          liveServerTime: '',
          toggleSidebar() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              localStorage.setItem('sidebar_collapsed', this.sidebarCollapsed);
          },
          initClock() {
              this.updateClock();
              setInterval(() => this.updateClock(), 1000);
          },
          updateClock() {
              const now = new Date(Date.now() + this.serverTimeOffset);
              const h = String(now.getHours()).padStart(2, '0');
              const m = String(now.getMinutes()).padStart(2, '0');
              const s = String(now.getSeconds()).padStart(2, '0');
              this.liveServerTime = `${h}:${m}:${s} WIB`;
          }
      }"
      x-init="initClock()">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileSidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-200" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition-opacity ease-linear duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         @click="mobileSidebarOpen = false" 
         class="fixed inset-0 z-40 bg-black/70 backdrop-blur-xs md:hidden"
         style="display: none;"></div>

    <div class="min-h-screen bg-brand-bg flex">

        <!-- FIXED SIDEBAR (Bold Solid Obsidian Black - Tidak Pucat, Tinggi Penuh, Fixed) -->
        <aside class="fixed inset-y-0 left-0 z-50 flex flex-col h-screen bg-[#111215] text-white border-r border-white/10 transition-all duration-300 ease-in-out shrink-0"
               :class="{
                   'w-72': mobileSidebarOpen,
                   'translate-x-0': mobileSidebarOpen,
                   '-translate-x-full md:translate-x-0': !mobileSidebarOpen,
                   'md:w-64': !sidebarCollapsed,
                   'md:w-20': sidebarCollapsed
               }">
            
            <!-- Branding Header -->
            <div class="flex items-center justify-between h-20 px-4 border-b border-white/10 shrink-0"
                 :class="sidebarCollapsed ? 'md:px-3 md:justify-center' : 'px-6'">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group overflow-hidden">
                    <div class="flex items-center justify-center w-11 h-11 rounded-2xl bg-brand-primary text-white font-black text-xl shadow-punch group-hover:scale-105 transition-transform shrink-0">
                        AS
                    </div>
                    <div x-show="!sidebarCollapsed" class="transition-opacity duration-200" x-cloak>
                        <div class="font-black text-base tracking-tight leading-tight flex items-center gap-1.5 whitespace-nowrap text-white">
                            Absensi<span class="text-brand-lime font-black">Sekolah</span>
                        </div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider whitespace-nowrap">Smart Kiosk System</p>
                    </div>
                </a>

                <!-- Desktop Collapse Button -->
                <button type="button" @click="toggleSidebar()" 
                        :title="sidebarCollapsed ? 'Perbesar Menu' : 'Perkecil Menu'"
                        class="hidden md:flex items-center justify-center w-8 h-8 rounded-xl bg-white/5 hover:bg-white/15 text-gray-400 hover:text-white transition-colors shrink-0">
                    <svg class="w-4 h-4 transition-transform duration-300" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                    </svg>
                </button>

                <!-- Mobile Close Button -->
                <button type="button" @click="mobileSidebarOpen = false" class="p-2 text-gray-400 rounded-xl hover:text-white hover:bg-white/5 md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Role Badge -->
            <div class="px-4 py-3 border-b border-white/10 bg-white/[0.02] shrink-0"
                 :class="sidebarCollapsed ? 'md:hidden' : 'block'">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase tracking-widest font-black text-gray-400">Portal Akses</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider truncate max-w-[130px]
                        {{ auth()->user()->isAdmin() ? 'bg-brand-primary/20 text-brand-primary border border-brand-primary/40' : '' }}
                        {{ auth()->user()->isSiswa() ? 'bg-brand-lime/20 text-brand-lime border border-brand-lime/40' : '' }}
                        {{ auth()->user()->isOrangTua() ? 'bg-brand-purple/30 text-purple-300 border border-brand-purple/40' : '' }}">
                        {{ auth()->user()->isAdmin() ? 'Administrator' : (auth()->user()->isSiswa() ? 'Siswa' : 'Wali Murid') }}
                    </span>
                </div>
            </div>

            <!-- Nav Links (Internal Scrollable Area) -->
            <div class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5 custom-scrollbar">
                
                @if(auth()->user()->isAdmin())
                    <!-- MENU ADMIN: BERANDA -->
                    <a href="{{ route('admin.dashboard') }}" 
                       :title="sidebarCollapsed ? 'Beranda' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Beranda</span>
                    </a>

                    <!-- 1. DATA MASTER -->
                    <div x-show="!sidebarCollapsed" class="pt-3 px-3 pb-1 text-[10px] font-black uppercase tracking-widest text-gray-400 whitespace-nowrap">Data Master</div>

                    <a href="{{ route('admin.students.index') }}" 
                       :title="sidebarCollapsed ? 'Data Siswa' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.students.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Data Siswa</span>
                    </a>

                    <a href="{{ route('admin.parents.index') }}" 
                       :title="sidebarCollapsed ? 'Data Orang Tua/Wali' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.parents.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Data Orang Tua/Wali</span>
                    </a>

                    <a href="{{ route('admin.classes.index') }}" 
                       :title="sidebarCollapsed ? 'Kelas' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.classes.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Kelas</span>
                    </a>

                    <a href="{{ route('admin.majors.index') }}" 
                       :title="sidebarCollapsed ? 'Jurusan' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.majors.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Jurusan</span>
                    </a>

                    <a href="{{ route('admin.academic-years.index') }}" 
                       :title="sidebarCollapsed ? 'Tahun Ajaran' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.academic-years.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Tahun Ajaran</span>
                    </a>

                    <a href="{{ route('admin.teachers.index') }}" 
                       :title="sidebarCollapsed ? 'Data Guru' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.teachers.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Data Guru</span>
                    </a>

                    <!-- 2. PENGUMPULAN DATA -->
                    <div x-show="!sidebarCollapsed" class="pt-3 px-3 pb-1 text-[10px] font-black uppercase tracking-widest text-brand-lime whitespace-nowrap">Pengumpulan Data</div>

                    <a href="{{ route('admin.submissions.create') }}" 
                       :title="sidebarCollapsed ? 'Form Siswa/Wali' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.submissions.create') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Form Siswa/Wali</span>
                    </a>

                    <a href="{{ route('admin.submissions.index') }}" 
                       :title="sidebarCollapsed ? 'Data Pengajuan' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.submissions.index', 'admin.submissions.show', 'admin.submissions.edit') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate flex-1">Data Pengajuan</span>
                        @if(!empty($pendingSubmissionsCount) && $pendingSubmissionsCount > 0)
                            <span x-show="!sidebarCollapsed" class="px-2 py-0.5 rounded-full text-[10px] font-black bg-brand-lime text-brand-dark shadow-sm">
                                {{ $pendingSubmissionsCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.import.index') }}" 
                       :title="sidebarCollapsed ? 'Import Excel' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.import.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Import Excel</span>
                    </a>

                    <!-- 3. EXPORT -->
                    <div x-show="!sidebarCollapsed" class="pt-3 px-3 pb-1 text-[10px] font-black uppercase tracking-widest text-brand-purple whitespace-nowrap">Export</div>

                    <a href="{{ route('admin.students.export-data') }}" 
                       :title="sidebarCollapsed ? 'Export Data' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 text-gray-300 hover:bg-white/10 hover:text-white"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Export Data (.xlsx)</span>
                    </a>

                    <a href="{{ route('admin.students.export-accounts') }}" 
                       :title="sidebarCollapsed ? 'Export Akun' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 text-gray-300 hover:bg-white/10 hover:text-white"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Export Akun (.xlsx)</span>
                    </a>

                    <!-- 4. ABSENSI -->
                    <div x-show="!sidebarCollapsed" class="pt-3 px-3 pb-1 text-[10px] font-black uppercase tracking-widest text-gray-400 whitespace-nowrap">Absensi</div>

                    <a href="{{ route('admin.attendance-sessions.index') }}" 
                       :title="sidebarCollapsed ? 'Sesi Absensi' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.attendance-sessions.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Sesi Absensi</span>
                    </a>

                    <a href="{{ route('admin.attendances.index') }}" 
                       :title="sidebarCollapsed ? 'Data Kehadiran' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.attendances.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Data Kehadiran</span>
                    </a>

                    <a href="{{ route('admin.attendance.camera') }}" 
                       :title="sidebarCollapsed ? 'Kamera Presensi' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.attendance.camera') ? 'bg-brand-lime text-brand-dark shadow-md shadow-brand-lime/30 font-black' : 'text-brand-lime hover:bg-brand-lime/10' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate font-black">Kamera Presensi</span>
                    </a>

                    <a href="{{ route('admin.attendance-requests.index') }}" 
                       :title="sidebarCollapsed ? 'Pengajuan Izin' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.attendance-requests.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Pengajuan Izin</span>
                    </a>

                    <a href="{{ route('admin.face-profiles.index') }}" 
                       :title="sidebarCollapsed ? 'Review Biometrik' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('admin.face-profiles.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Review Biometrik</span>
                    </a>
                @endif

                @if(auth()->user()->isSiswa())
                    <!-- MENU SISWA -->
                    <div x-show="!sidebarCollapsed" class="px-3 pb-1 pt-1 text-[10px] font-black uppercase tracking-widest text-gray-400 whitespace-nowrap">Menu Siswa</div>

                    <a href="{{ route('siswa.dashboard') }}" 
                       :title="sidebarCollapsed ? 'Beranda Siswa' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('siswa.dashboard') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Beranda Siswa</span>
                    </a>

                    <a href="{{ route('siswa.attendance.history') }}" 
                       :title="sidebarCollapsed ? 'Riwayat Absensi' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('siswa.attendance.history') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Riwayat Absensi</span>
                    </a>

                    <a href="{{ route('siswa.face-enrollment.index') }}" 
                       :title="sidebarCollapsed ? 'Pendaftaran Wajah' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('siswa.face-enrollment.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Pendaftaran Wajah</span>
                    </a>
                @endif

                @if(auth()->user()->isOrangTua())
                    <!-- MENU ORANG TUA -->
                    <div x-show="!sidebarCollapsed" class="px-3 pb-1 pt-1 text-[10px] font-black uppercase tracking-widest text-gray-400 whitespace-nowrap">Menu Orang Tua</div>

                    <a href="{{ route('orangtua.dashboard') }}" 
                       :title="sidebarCollapsed ? 'Beranda Wali' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('orangtua.dashboard') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Beranda Wali</span>
                    </a>

                    <a href="{{ route('orangtua.attendance.index') }}" 
                       :title="sidebarCollapsed ? 'Presensi Anak' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('orangtua.attendance.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Presensi Anak</span>
                    </a>

                    <a href="{{ route('orangtua.requests.index') }}" 
                       :title="sidebarCollapsed ? 'Pengajuan Izin' : ''"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-sm transition-all duration-150 {{ request()->routeIs('orangtua.requests.*') ? 'bg-brand-primary text-white shadow-punch font-black' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}"
                       :class="sidebarCollapsed ? 'md:justify-center md:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span x-show="!sidebarCollapsed" class="truncate">Pengajuan Izin</span>
                    </a>
                @endif

            </div>

            <!-- User Footer in Sidebar -->
            <div class="p-3 border-t border-white/10 bg-white/[0.02] shrink-0">
                <div class="flex items-center justify-between p-2 rounded-2xl bg-white/5"
                     :class="sidebarCollapsed ? 'md:justify-center md:p-1' : ''">
                    <div class="flex items-center gap-2.5 min-w-0" x-show="!sidebarCollapsed">
                        <div class="w-9 h-9 rounded-xl bg-brand-primary text-white flex items-center justify-center font-black text-sm shrink-0 shadow-punch">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-black text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-gray-400 font-medium truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar dari sistem" class="p-2 text-gray-400 hover:text-rose-400 hover:bg-white/10 rounded-xl transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

        </aside>

        <!-- MAIN AREA (Independently Scrolled Content with dynamic margin, NO DOUBLE SCROLLBAR) -->
        <div class="flex-1 min-w-0 transition-all duration-300 ease-in-out"
             :class="sidebarCollapsed ? 'md:ml-20' : 'md:ml-64'">

            <!-- TOP NAVBAR (Sticky Top dengan backdrop blur) -->
            <header class="sticky top-0 z-30 h-20 bg-brand-bg/90 backdrop-blur-md border-b border-brand-border px-4 sm:px-8 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button type="button" @click="mobileSidebarOpen = true" class="p-2.5 rounded-2xl bg-white border border-brand-border text-brand-dark hover:bg-gray-100 md:hidden shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-black text-brand-dark tracking-tight">
                            @yield('title', 'Sistem Absensi')
                        </h1>
                        <!-- REALTIME SERVER CLOCK DI NAVBAR -->
                        <p class="text-xs text-brand-muted font-bold hidden sm:flex items-center gap-2">
                            <span>{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
                            <span class="text-gray-300">&bull;</span>
                            <span>Waktu Server: <strong class="font-mono font-black text-brand-dark" x-text="liveServerTime || '{{ now()->format('H:i:s') }} WIB'"></strong></span>
                        </p>
                    </div>
                </div>

                <!-- Top Right Actions -->
                <div class="flex items-center gap-3">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.attendance.camera') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-brand-lime hover:bg-lime-400 text-brand-dark text-xs sm:text-sm font-black shadow-md shadow-brand-lime/25 transition-all hover:scale-102">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <span class="hidden sm:inline">Kamera Presensi</span>
                        </a>
                    @elseif(auth()->user()->isOrangTua())
                        <a href="{{ route('orangtua.requests.create') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs sm:text-sm font-black shadow-punch transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <span>Ajukan Izin</span>
                        </a>
                    @elseif(auth()->user()->isSiswa())
                        <a href="{{ route('siswa.face-enrollment.capture') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs sm:text-sm font-black shadow-punch transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Daftar Wajah</span>
                        </a>
                    @endif

                    <!-- User Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" type="button" class="flex items-center gap-2.5 p-1.5 rounded-2xl hover:bg-white/60 transition-colors border border-transparent hover:border-brand-border">
                            <div class="w-10 h-10 rounded-2xl bg-brand-dark text-white flex items-center justify-center font-black text-sm shadow-sm">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <svg class="w-4 h-4 text-brand-muted hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <div x-show="open" 
                             @click.away="open = false" 
                             x-transition 
                             class="absolute right-0 mt-2 w-60 bg-white rounded-3xl shadow-xl border border-brand-border py-2.5 z-50"
                             style="display: none;">
                            <div class="px-4 py-3 border-b border-brand-border">
                                <p class="text-xs font-black text-brand-dark truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-brand-muted font-medium truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-gray-700 hover:bg-brand-bg transition-colors">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>Pengaturan Akun</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-rose-600 hover:bg-rose-50 text-left transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- MAIN CONTENT AREA -->
            <main class="p-4 sm:p-8">
                
                <!-- Feedback Alerts -->
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 rounded-3xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-bold flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-3xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-bold">
                        <div class="flex items-center gap-2 mb-2 font-black">
                            <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Perhatian:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-xs font-medium pl-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Content Area -->
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset

            </main>
        </div>

    </div>

    @stack('scripts')
</body>
</html>
