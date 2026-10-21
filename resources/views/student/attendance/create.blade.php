<x-app-layout>
    @section('title', 'Absensi Kamera')

    <div class="max-w-4xl mx-auto space-y-6">

        <!-- HEADER BANNER -->
        <div class="p-6 sm:p-8 rounded-3xl bg-brand-dark text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-lime/20 border border-brand-lime/30 text-brand-lime text-xs font-black uppercase tracking-wider">
                    Presensi Digital
                </div>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                    Absensi Kehadiran Siswa
                </h2>
                <p class="text-sm text-gray-300 font-medium">
                    Siswa: <span class="text-white font-bold">{{ $student->full_name }}</span> (NIS: {{ $student->nis }}) &bull; Kelas: <span class="text-white font-bold">{{ $student->schoolClass->name ?? '-' }}</span>
                </p>
            </div>

            <!-- Jam Server Card -->
            <div class="z-10 bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/10 text-center shrink-0">
                <div class="text-[10px] uppercase tracking-widest text-gray-300 font-bold">Waktu Sekarang</div>
                <div class="text-3xl font-black text-brand-lime tracking-tight" id="live-clock">
                    {{ now()->format('H:i:s') }} <span class="text-xs text-white font-semibold">WIB</span>
                </div>
                <div class="mt-1 text-[11px] font-semibold text-gray-300">
                    Batas Tepat Waktu: <span class="text-white font-bold">07:15 WIB</span>
                </div>
            </div>

            <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-brand-primary/20 blur-2xl pointer-events-none"></div>
        </div>

        @if($attendanceToday)
            <!-- SUDAH ABSEN HARI INI -->
            <div class="p-8 rounded-3xl bg-white border border-brand-border shadow-sm text-center space-y-6">
                <div class="w-16 h-16 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-700 flex items-center justify-center mx-auto text-3xl font-black shadow-inner">
                    ✓
                </div>

                <div class="space-y-1">
                    <span class="inline-block px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $attendanceToday->status_badge_class }}">
                        {{ $attendanceToday->status_label }}
                    </span>
                    <h3 class="text-xl sm:text-2xl font-black text-brand-dark">
                        Anda Sudah Melakukan Absensi Hari Ini
                    </h3>
                    <p class="text-sm text-brand-muted">
                        Presensi berhasil dicatat pada sistem pada tanggal {{ $attendanceToday->date->isoFormat('D MMMM Y') }}.
                    </p>
                </div>

                <div class="max-w-md mx-auto grid grid-cols-2 gap-4 p-4 rounded-2xl bg-brand-bg text-left text-xs">
                    <div>
                        <span class="text-brand-muted font-medium">Jam Masuk</span>
                        <p class="font-extrabold text-base text-brand-dark mt-0.5">{{ substr($attendanceToday->time, 0, 5) }} WIB</p>
                    </div>
                    <div>
                        <span class="text-brand-muted font-medium">Status</span>
                        <p class="font-extrabold text-base text-brand-dark mt-0.5">{{ $attendanceToday->status_label }}</p>
                    </div>
                    <div class="col-span-2">
                        <span class="text-brand-muted font-medium">Keterangan</span>
                        <p class="font-bold text-gray-700 mt-0.5">{{ $attendanceToday->notes ?? '-' }}</p>
                    </div>
                </div>

                @if($attendanceToday->photo_path)
                    <div class="max-w-xs mx-auto">
                        <p class="text-xs font-bold text-brand-muted mb-2">Foto Bukti Presensi</p>
                        <div class="aspect-square rounded-2xl overflow-hidden border-2 border-brand-border shadow-sm">
                            <img src="{{ route('attendance.photo', $attendanceToday->id) }}" alt="Bukti Foto" class="w-full h-full object-cover">
                        </div>
                    </div>
                @endif

                <div class="pt-4">
                    <a href="{{ route('siswa.attendance.history') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-brand-dark text-white font-extrabold text-sm hover:bg-black transition-all">
                        <span>Lihat Riwayat Presensi Lengkap</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        @else
            <!-- INTERAKTIF KAMERA ABSENSI -->
            <div x-data="cameraAttendance()" x-init="init()" class="space-y-6">

                <!-- MAIN CAMERA CARD -->
                <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm space-y-6">

                    <!-- Camera Viewport Container -->
                    <div class="relative max-w-lg mx-auto aspect-[4/3] bg-brand-dark rounded-3xl overflow-hidden shadow-2xl border-4 border-brand-dark">
                        
                        <!-- Video Live Preview -->
                        <video x-ref="video" 
                               x-show="cameraActive && !captured" 
                               autoplay 
                               playsinline 
                               muted 
                               class="w-full h-full object-cover"></video>

                        <!-- Canvas Hidden (for snapshotting) -->
                        <canvas x-ref="canvas" class="hidden"></canvas>

                        <!-- Captured Image Preview -->
                        <template x-if="captured">
                            <img :src="capturedPhoto" alt="Preview Foto Absensi" class="w-full h-full object-cover">
                        </template>

                        <!-- Face Frame Guide Overlay (Live) -->
                        <div x-show="cameraActive && !captured" 
                             class="absolute inset-0 pointer-events-none flex flex-col items-center justify-center p-6">
                            <!-- Oval Face Contour Guide -->
                            <div class="w-48 h-64 sm:w-56 sm:h-72 border-2 border-dashed border-brand-lime/80 rounded-[50%] shadow-[0_0_0_9999px_rgba(0,0,0,0.35)] transition-all flex items-center justify-center">
                                <span class="px-3 py-1 rounded-full bg-black/70 text-white text-[11px] font-bold tracking-wide">
                                    Posisikan Wajah di Sini
                                </span>
                            </div>
                        </div>

                        <!-- Initial Inactive State -->
                        <div x-show="!cameraActive && !errorMessage && !successData" 
                             class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center space-y-4 bg-brand-dark text-white">
                            <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-brand-lime">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-lg">Kamera Belum Aktif</h3>
                                <p class="text-xs text-gray-400 mt-1 max-w-xs">Tekan tombol di bawah untuk mengizinkan dan membuka kamera perangkat Anda.</p>
                            </div>
                            <button type="button" 
                                    @click="startCamera()" 
                                    class="px-6 py-3 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-extrabold text-sm shadow-lg shadow-brand-primary/30 transition-all hover:scale-105">
                                Aktifkan Kamera
                            </button>
                        </div>

                        <!-- Camera Error State -->
                        <div x-show="errorMessage" 
                             class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center space-y-4 bg-brand-dark text-white" 
                             style="display: none;">
                            <div class="w-14 h-14 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center text-2xl font-black">
                                !
                            </div>
                            <div>
                                <h3 class="font-extrabold text-base text-rose-400">Akses Kamera Bermasalah</h3>
                                <p class="text-xs text-gray-300 mt-1 max-w-sm" x-text="errorMessage"></p>
                            </div>
                            <button type="button" 
                                    @click="startCamera()" 
                                    class="px-5 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white font-bold text-xs transition-colors">
                                Coba Lagi
                            </button>
                        </div>

                        <!-- Camera Loading Indicator -->
                        <div x-show="loadingCamera" 
                             class="absolute inset-0 flex flex-col items-center justify-center bg-brand-dark/90 text-white space-y-3 z-20"
                             style="display: none;">
                            <div class="w-10 h-10 border-4 border-brand-primary border-t-transparent rounded-full animate-spin"></div>
                            <p class="text-xs font-bold text-gray-300">Menghubungkan ke kamera...</p>
                        </div>

                    </div>

                    <!-- CAMERA CONTROLS -->
                    <div class="max-w-lg mx-auto space-y-4">
                        
                        <!-- State 1: Kamera Aktif, Belum Ambil Foto -->
                        <template x-if="cameraActive && !captured">
                            <div class="space-y-3">
                                <button type="button" 
                                        @click="takeSnapshot()" 
                                        class="w-full flex items-center justify-center gap-3 py-4 px-6 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-base shadow-lg shadow-brand-primary/30 transition-all hover:scale-[1.01] active:scale-[0.99]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                                    <span>Ambil Foto</span>
                                </button>
                                <p class="text-center text-xs text-brand-muted font-medium">
                                    Pastikan wajah menghadap depan dan pencahayaan cukup terang.
                                </p>
                            </div>
                        </template>

                        <!-- State 2: Foto Sudah Diambil, Pilihan Ambil Ulang atau Kirim -->
                        <template x-if="captured && !submitting && !successData">
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-3">
                                    <button type="button" 
                                            @click="retakeSnapshot()" 
                                            class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-dark font-extrabold text-sm transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                        <span>Ambil Ulang</span>
                                    </button>

                                    <button type="button" 
                                            @click="submitAttendance()" 
                                            class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-sm shadow-md shadow-brand-primary/30 transition-all hover:scale-[1.01]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <span>Gunakan Foto & Kirim</span>
                                    </button>
                                </div>

                                <!-- Optional Notes -->
                                <div>
                                    <label for="student_notes" class="block text-xs font-bold text-gray-700 mb-1">Catatan Tambahan (Opsional):</label>
                                    <input type="text" 
                                           id="student_notes" 
                                           x-model="notes" 
                                           placeholder="Contoh: Terlambat karena kendala transportasi..." 
                                           class="w-full text-xs rounded-xl border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                                </div>
                            </div>
                        </template>

                        <!-- State 3: Submitting Loading -->
                        <template x-if="submitting">
                            <div class="text-center py-6 space-y-3">
                                <div class="w-10 h-10 border-4 border-brand-primary border-t-transparent rounded-full animate-spin mx-auto"></div>
                                <p class="text-sm font-bold text-brand-dark">Mengirim dan memverifikasi presensi Anda...</p>
                            </div>
                        </template>

                        <!-- State 4: Sukses! -->
                        <template x-if="successData">
                            <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-300 text-center space-y-4">
                                <div class="w-14 h-14 rounded-full bg-emerald-600 text-white flex items-center justify-center mx-auto text-2xl font-black">
                                    ✓
                                </div>
                                <div>
                                    <h4 class="text-lg font-black text-emerald-900">Presensi Berhasil Dicatat!</h4>
                                    <p class="text-xs text-emerald-700 mt-1" x-text="successData.message"></p>
                                </div>
                                <div class="p-4 rounded-xl bg-white border border-emerald-200 text-xs font-semibold text-gray-700 grid grid-cols-2 gap-2 text-left">
                                    <div><span class="text-gray-400">Tanggal:</span> <span class="font-bold text-brand-dark" x-text="successData.data.date"></span></div>
                                    <div><span class="text-gray-400">Jam:</span> <span class="font-bold text-brand-dark" x-text="successData.data.time + ' WIB'"></span></div>
                                    <div><span class="text-gray-400">Nama:</span> <span class="font-bold text-brand-dark" x-text="successData.data.student_name"></span></div>
                                    <div><span class="text-gray-400">Status:</span> <span class="font-bold text-emerald-700" x-text="successData.data.status_label"></span></div>
                                </div>
                                <div>
                                    <a href="{{ route('siswa.attendance.history') }}" class="inline-block px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-xs transition-colors">
                                        Buka Riwayat Absensi
                                    </a>
                                </div>
                            </div>
                        </template>

                    </div>
                </div>

                <!-- PANDUAN PENGGUNAAN -->
                <div class="p-6 rounded-3xl bg-white border border-brand-border shadow-sm">
                    <h4 class="font-extrabold text-sm text-brand-dark mb-3 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand-primary/10 text-brand-primary flex items-center justify-center text-xs font-black">i</span>
                        Aturan & Petunjuk Presensi Kamera
                    </h4>
                    <ul class="text-xs text-gray-600 space-y-2 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <span class="font-bold text-brand-primary">&bull;</span>
                            <span><strong>Jam Kehadiran:</strong> Siswa yang melakukan absensi sebelum pukul <strong>07:15 WIB</strong> dicatat sebagai <strong>Hadir</strong>. Absensi setelah 07:15 WIB akan otomatis berstatus <strong>Terlambat</strong>.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="font-bold text-brand-primary">&bull;</span>
                            <span><strong>Pencahayaan:</strong> Pastikan Anda berada di area dengan cahaya cukup agar wajah terekam dengan jelas tanpa bayangan gelap.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="font-bold text-brand-primary">&bull;</span>
                            <span><strong>Anti-Duplikasi:</strong> Setiap siswa hanya dapat melakukan presensi satu kali dalam sehari untuk sesi tanggal yang bersangkutan.</span>
                        </li>
                    </ul>
                </div>

            </div>
        @endif

    </div>

    @push('scripts')
    <script>
        // Live Clock Script
        function updateLiveClock() {
            const el = document.getElementById('live-clock');
            if (el) {
                const now = new Date();
                const h = String(now.getHours()).padStart(2, '0');
                const m = String(now.getMinutes()).padStart(2, '0');
                const s = String(now.getSeconds()).padStart(2, '0');
                el.innerHTML = `${h}:${m}:${s} <span class="text-xs text-white font-semibold">WIB</span>`;
            }
        }
        setInterval(updateLiveClock, 1000);

        // Alpine Camera Component
        function cameraAttendance() {
            return {
                cameraActive: false,
                loadingCamera: false,
                errorMessage: '',
                captured: false,
                capturedPhoto: '',
                submitting: false,
                notes: '',
                successData: null,
                mediaStream: null,

                init() {
                    // Otomatis bersihkan stream saat meninggalkan halaman
                    window.addEventListener('beforeunload', () => {
                        this.stopCamera();
                    });
                },

                async startCamera() {
                    this.loadingCamera = true;
                    this.errorMessage = '';
                    
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        this.loadingCamera = false;
                        this.errorMessage = 'Browser Anda tidak mendukung fitur akses kamera (getUserMedia). Silakan gunakan browser Chrome atau Edge versi terbaru.';
                        return;
                    }

                    try {
                        // Prioritaskan kamera depan smartphone
                        const stream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: 'user',
                                width: { ideal: 1280 },
                                height: { ideal: 720 }
                            },
                            audio: false
                        });

                        this.mediaStream = stream;
                        const video = this.$refs.video;
                        if (video) {
                            video.srcObject = stream;
                            await video.play();
                        }
                        this.cameraActive = true;
                        this.loadingCamera = false;
                    } catch (err) {
                        this.loadingCamera = false;
                        if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                            this.errorMessage = 'Kamera belum diizinkan. Silakan klik ikon izin kamera pada browser Anda dan pilih "Izinkan" (Allow).';
                        } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                            this.errorMessage = 'Kamera tidak ditemukan pada perangkat Anda.';
                        } else {
                            this.errorMessage = 'Gagal mengakses kamera: ' + err.message;
                        }
                    }
                },

                stopCamera() {
                    if (this.mediaStream) {
                        this.mediaStream.getTracks().forEach(track => track.stop());
                        this.mediaStream = null;
                    }
                    this.cameraActive = false;
                },

                takeSnapshot() {
                    const video = this.$refs.video;
                    const canvas = this.$refs.canvas;
                    if (!video || !canvas) return;

                    canvas.width = video.videoWidth || 640;
                    canvas.height = video.videoHeight || 480;

                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                    this.capturedPhoto = canvas.toDataURL('image/jpeg', 0.9);
                    this.captured = true;
                },

                retakeSnapshot() {
                    this.captured = false;
                    this.capturedPhoto = '';
                },

                async submitAttendance() {
                    if (!this.capturedPhoto) return;
                    this.submitting = true;

                    try {
                        const response = await fetch("{{ route('siswa.attendance.store') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                image: this.capturedPhoto,
                                notes: this.notes
                            })
                        });

                        const result = await response.json();
                        this.submitting = false;

                        if (result.success) {
                            this.successData = result;
                            this.stopCamera();
                        } else {
                            alert(result.message || 'Terjadi kesalahan saat memproses absensi.');
                        }
                    } catch (err) {
                        this.submitting = false;
                        alert('Terjadi kesalahan jaringan. Silakan periksa koneksi internet Anda dan coba lagi.');
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
