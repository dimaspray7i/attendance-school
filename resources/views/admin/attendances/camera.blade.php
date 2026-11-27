@extends('layouts.app')

@section('title', 'Kamera Presensi Wajah Otomatis')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="kioskAttendance()">

    <!-- 1. EDITORIAL HEADER & REALTIME CLOCK -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
        <div class="space-y-2 z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-lime/20 border border-brand-lime/50 text-brand-dark text-xs font-black uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full {{ $isSessionOpen ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                <span>Kiosk Presensi Multi-Face AI Realtime</span>
            </div>
            
            <h1 class="text-2xl sm:text-4xl font-black text-brand-dark tracking-tight uppercase leading-tight">
                Kamera Presensi Wajah Otomatis
            </h1>

            <p class="text-xs sm:text-sm font-bold text-brand-muted flex flex-wrap items-center gap-2">
                <span>{{ \Carbon\Carbon::parse($today)->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                <span class="text-gray-300">&bull;</span>
                <span class="text-brand-dark">Waktu Server: <strong class="font-mono font-black text-brand-primary text-sm sm:text-base ml-1" x-text="serverClock">--:--:-- WIB</strong></span>
            </p>
        </div>

        <div class="z-10 flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('admin.attendance-sessions.index') }}"
               class="inline-flex items-center gap-2 bg-brand-bg hover:bg-brand-border text-brand-dark font-black text-xs sm:text-sm rounded-2xl px-4 py-3 transition-colors border border-brand-border shadow-xs">
                <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Kelola Sesi</span>
            </a>
            <a href="{{ route('admin.attendances.index') }}"
               class="inline-flex items-center gap-2 bg-[#111215] hover:bg-black text-white font-black text-xs sm:text-sm rounded-2xl px-4 py-3 transition-colors shadow-sm">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <span>Data Absensi</span>
            </a>
        </div>
    </div>

    <!-- 2. STATUS SESI PRESENSI (Sesi Dibuka / Belum Dibuka) -->
    <div class="bg-white rounded-3xl border border-brand-border p-5 sm:p-6 shadow-sm">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 items-center">
            
            <div class="space-y-1">
                <span class="text-[10px] uppercase font-black tracking-wider text-brand-muted">Nama Sesi</span>
                <p class="text-sm font-black text-brand-dark truncate">
                    {{ $activeSession->title ?? 'Belum Ada Sesi Aktif' }}
                </p>
            </div>

            <div class="space-y-1">
                <span class="text-[10px] uppercase font-black tracking-wider text-brand-muted">Status Sesi</span>
                <div class="flex items-center gap-2 flex-wrap">
                    @if($activeSession && $isSessionOpen)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            SESI AKTIF
                        </span>
                        <form action="{{ route('admin.attendance-sessions.toggle', $activeSession) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" onclick="return confirm('Tutup sesi presensi ini sekarang?')"
                                    class="text-[10px] font-black px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition-colors">
                                Tutup Sesi
                            </button>
                        </form>
                    @elseif($activeSession && !$isSessionOpen)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-300">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            DI LUAR JAM
                        </span>
                        @if($activeSession->is_active)
                            <form action="{{ route('admin.attendance-sessions.toggle', $activeSession) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" onclick="return confirm('Tutup dan nonaktifkan sesi ini?')"
                                        class="text-[10px] font-black px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition-colors">
                                    Tutup Sesi
                                </button>
                            </form>
                        @endif
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-rose-100 text-rose-800 border border-rose-300">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            BELUM DIBUKA
                        </span>
                    @endif
                </div>
            </div>

            <div class="space-y-1">
                <span class="text-[10px] uppercase font-black tracking-wider text-brand-muted">Batas Toleransi (Hadir)</span>
                <p class="text-xs font-mono font-black text-emerald-700">
                    @if($activeSession)
                        s.d. {{ substr($activeSession->late_tolerance_time, 0, 5) }} WIB
                    @else
                        -
                    @endif
                </p>
            </div>

            <div class="space-y-1">
                <span class="text-[10px] uppercase font-black tracking-wider text-brand-muted">Jam Tutup Sesi</span>
                <p class="text-xs font-mono font-black text-rose-700">
                    @if($activeSession)
                        {{ substr($activeSession->end_time, 0, 5) }} WIB
                    @else
                        -
                    @endif
                </p>
            </div>

        </div>

        @if(!$isSessionOpen)
            <div class="mt-4 pt-4 border-t border-brand-border/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2 text-amber-800 font-bold">
                    <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>
                        @if($activeSession)
                            Presensi ditutup sementara karena waktu server berada di luar jam operasional sesi ini.
                        @else
                            Presensi belum dibuka. Silakan buka sesi presensi terlebih dahulu agar kamera dapat mencatat kehadiran.
                        @endif
                    </span>
                </div>
                <a href="{{ route('admin.attendance-sessions.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-black shrink-0 transition-colors shadow-xs">
                    <span>Buka Sesi Presensi Sekarang &rarr;</span>
                </a>
            </div>
        @endif
    </div>

    <!-- 3. KAMERA VIEWFINDER & LIVE ACTIVITY -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI: KAMERA KIOSK (Col 8) -->
        <div class="lg:col-span-8 space-y-4">
            <div class="rounded-3xl bg-[#111215] border border-brand-border overflow-hidden shadow-2xl relative">
                
                <!-- Status Bar Video -->
                <div class="px-5 py-3.5 bg-white/5 border-b border-white/10 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full"
                              :class="{
                                  'bg-emerald-400 animate-pulse': cameraStatus === 'active' && detectedCount > 0,
                                  'bg-blue-400': cameraStatus === 'active' && detectedCount === 0,
                                  'bg-amber-400 animate-ping': isProcessing,
                                  'bg-rose-500': cameraStatus === 'error' || cameraStatus === 'off'
                              }"></span>
                        <span class="font-black uppercase tracking-wider text-white text-[11px]" x-text="statusLabel"></span>
                    </div>

                    <div class="flex items-center gap-3 font-mono text-xs">
                        <span class="text-brand-lime font-bold" x-text="'Terdeteksi: ' + detectedCount + ' Wajah'"></span>
                        <button type="button" @click="toggleSound()" title="Aktif/Nonaktifkan Suara"
                                class="p-1 rounded-lg hover:bg-white/10 text-brand-lime transition-colors">
                            <span x-show="soundEnabled">🔊</span>
                            <span x-show="!soundEnabled" class="text-gray-500">🔇</span>
                        </button>
                    </div>
                </div>

                <!-- Video Viewfinder Container -->
                <div class="relative aspect-video max-h-[460px] bg-black flex items-center justify-center overflow-hidden">
                    <video x-ref="video" autoplay playsinline muted class="w-full h-full object-cover transform -scale-x-100"></video>
                    <canvas x-ref="overlay" class="absolute inset-0 w-full h-full pointer-events-none transform -scale-x-100"></canvas>
                    <canvas x-ref="captureCanvas" class="hidden"></canvas>

                    <!-- Overlay Kamera Mati -->
                    <div x-show="cameraStatus === 'off' || cameraStatus === 'error'"
                         class="absolute inset-0 bg-black/90 flex flex-col items-center justify-center p-6 text-center z-20 space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-white/10 flex items-center justify-center text-brand-lime">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-black text-white" x-text="cameraErrorMessage || 'Kamera Belum Dinyalakan'"></h3>
                        <p class="text-xs text-gray-400 max-w-xs">Izinkan akses kamera browser Anda untuk memulai pemindaian multi-wajah otomatis.</p>
                        <button type="button" @click="startCamera()"
                                class="bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs rounded-2xl px-6 py-3 transition-colors shadow-punch">
                            Nyalakan Kamera Sekarang
                        </button>
                    </div>

                    <!-- Banner Hasil Presensi Terkini -->
                    <div x-show="showResultModal"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute bottom-4 inset-x-4 z-30">
                        <div class="rounded-3xl p-4 sm:p-5 shadow-2xl border backdrop-blur-md transition-all"
                             :class="{
                                 'bg-emerald-950/95 border-emerald-400 text-white': lastResult.status === 'hadir',
                                 'bg-amber-950/95 border-amber-400 text-white': lastResult.status === 'terlambat',
                                 'bg-blue-950/95 border-blue-400 text-white': lastResult.status === 'sudah_absen'
                             }">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center font-black text-xl shrink-0 border border-white/20">
                                    <span x-text="lastResult.student ? lastResult.student.name.substring(0, 1) : '?'"></span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider"
                                              :class="{
                                                  'bg-emerald-400 text-emerald-950': lastResult.status === 'hadir',
                                                  'bg-amber-400 text-amber-950': lastResult.status === 'terlambat',
                                                  'bg-blue-400 text-blue-950': lastResult.status === 'sudah_absen'
                                              }"
                                              x-text="lastResult.status_label || lastResult.status"></span>
                                        <span class="text-xs font-mono opacity-80" x-text="lastResult.time"></span>
                                    </div>
                                    <h4 class="font-black text-base sm:text-lg truncate mt-0.5" x-text="lastResult.student ? lastResult.student.name : '-'"></h4>
                                    <p class="text-xs opacity-90 truncate" x-text="lastResult.student ? (lastResult.student.nis + ' &bull; ' + (lastResult.student.class || '')) : ''"></p>
                                </div>
                                <div class="shrink-0 text-3xl">
                                    <span x-show="lastResult.status === 'hadir'">🎉</span>
                                    <span x-show="lastResult.status === 'terlambat'">⚠️</span>
                                    <span x-show="lastResult.status === 'sudah_absen'">ℹ️</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Status Bar -->
                <div class="px-5 py-3 bg-white/5 border-t border-white/10 flex items-center justify-between text-xs text-gray-400 font-bold">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-brand-lime animate-ping" x-show="cameraStatus === 'active'"></span>
                        <span>Resolusi: 1280x720 &bull; Multi-Face Realtime Biometrics &bull; HUD Bounding Box</span>
                    </span>
                    <button type="button" @click="triggerManualScan()" :disabled="!isSessionOpen || cameraStatus !== 'active' || isProcessing"
                            class="px-4 py-1.5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs disabled:opacity-40 transition-all shadow-punch">
                        Scan Sekarang
                    </button>
                </div>

            </div>
        </div>

        <!-- KOLOM KANAN: LIVE ACTIVITY PANEL -->
        <div class="lg:col-span-4 space-y-4">
            <div class="rounded-3xl bg-white border border-brand-border p-5 sm:p-6 shadow-sm space-y-4">
                
                <div class="flex items-center justify-between border-b border-brand-border/60 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-primary"></span>
                        <h3 class="text-sm font-black uppercase tracking-wider text-brand-dark">Aktivitas Presensi</h3>
                    </div>
                    <span class="text-[10px] font-mono font-black px-2.5 py-0.5 rounded-full bg-brand-bg text-brand-muted">
                        5 Terbaru
                    </span>
                </div>

                <!-- List Presensi Terbaru -->
                <div class="space-y-2.5">
                    <template x-for="(item, idx) in recentScans.slice(0, 5)" :key="item.id || idx">
                        <div class="p-3.5 rounded-2xl border transition-all duration-300 flex items-center justify-between gap-3 animate-fadeIn"
                             :class="{
                                 'bg-emerald-50/70 border-emerald-200 text-emerald-950': item.status === 'hadir',
                                 'bg-amber-50/70 border-amber-200 text-amber-950': item.status === 'terlambat',
                                 'bg-brand-bg border-brand-border text-brand-dark': item.status !== 'hadir' && item.status !== 'terlambat'
                             }">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center font-black text-xs shrink-0"
                                     :class="{
                                         'bg-emerald-600 text-white': item.status === 'hadir',
                                         'bg-brand-primary text-white': item.status === 'terlambat',
                                         'bg-gray-400 text-white': item.status !== 'hadir' && item.status !== 'terlambat'
                                     }">
                                    <span x-text="item.student_name.substring(0, 1)"></span>
                                </div>
                                <div class="min-w-0">
                                    <div class="font-black text-xs truncate" x-text="item.student_name"></div>
                                    <div class="text-[10px] text-gray-500 font-bold truncate" x-text="item.class_name || 'Siswa'"></div>
                                </div>
                            </div>
                            <div class="text-right shrink-0 space-y-0.5">
                                <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider block"
                                      :class="{
                                          'bg-emerald-200 text-emerald-900': item.status === 'hadir',
                                          'bg-amber-200 text-amber-900': item.status === 'terlambat',
                                          'bg-gray-200 text-gray-800': item.status !== 'hadir' && item.status !== 'terlambat'
                                      }"
                                      x-text="item.status_label || item.status"></span>
                                <span class="font-mono text-[10px] font-bold text-gray-500" x-text="item.time"></span>
                            </div>
                        </div>
                    </template>

                    <template x-if="recentScans.length === 0">
                        <div class="py-10 text-center text-brand-muted text-xs space-y-2">
                            <div class="text-2xl">⏳</div>
                            <p class="font-bold">Belum ada aktivitas presensi pada sesi ini.</p>
                            <p class="text-[11px] text-gray-400">Presensi yang berhasil akan langsung muncul di sini.</p>
                        </div>
                    </template>
                </div>

                <!-- Footer Summary Activity -->
                <div class="pt-3 border-t border-brand-border/60 flex items-center justify-between text-[11px] text-brand-muted font-bold">
                    <span>Deteksi Banyak Siswa Sekaligus</span>
                    <span class="text-brand-dark font-black">Multi-Face Otomatis</span>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/face-api/face-api.js') }}"></script>
<script>
    class VoiceQueue {
        constructor() {
            this.queue = [];
            this.isPlaying = false;
            this.currentUtterance = null;
            this.watchdogTimer = null;
            this.soundEnabled = true;
            this.activeVoices = [];

            if ('speechSynthesis' in window) {
                this.activeVoices = window.speechSynthesis.getVoices();
                window.speechSynthesis.onvoiceschanged = () => {
                    this.activeVoices = window.speechSynthesis.getVoices();
                };
            }
        }

        setSoundEnabled(enabled) {
            this.soundEnabled = enabled;
            if (!enabled) {
                this.clear();
            }
        }

        enqueue(text, options = {}) {
            if (!this.soundEnabled || !text || !('speechSynthesis' in window)) return;

            const cleanText = text.trim();
            // Prevent duplicate announcements waiting in queue simultaneously
            if (this.queue.some(item => item.text.toLowerCase() === cleanText.toLowerCase())) {
                return;
            }

            this.queue.push({
                text: cleanText,
                rate: options.rate || 1.0,
                pitch: options.pitch || 1.0,
                lang: options.lang || 'id-ID',
                onStart: options.onStart || null,
                onEnd: options.onEnd || null
            });

            if (!this.isPlaying) {
                this.playNext();
            }
        }

        playNext() {
            if (!this.soundEnabled || this.queue.length === 0) {
                this.isPlaying = false;
                this.currentUtterance = null;
                if (this.watchdogTimer) {
                    clearTimeout(this.watchdogTimer);
                    this.watchdogTimer = null;
                }
                return;
            }

            this.isPlaying = true;
            const item = this.queue.shift();

            if (!('speechSynthesis' in window)) {
                this.isPlaying = false;
                return;
            }

            try {
                const utterance = new SpeechSynthesisUtterance(item.text);
                utterance.lang = item.lang;
                utterance.rate = item.rate;
                utterance.pitch = item.pitch;

                const voices = this.activeVoices.length > 0 ? this.activeVoices : window.speechSynthesis.getVoices();
                const idVoice = voices.find(v => v.lang.startsWith('id') || v.lang.includes('ID'));
                if (idVoice) {
                    utterance.voice = idVoice;
                }

                let finished = false;
                const complete = () => {
                    if (finished) return;
                    finished = true;
                    if (this.watchdogTimer) {
                        clearTimeout(this.watchdogTimer);
                        this.watchdogTimer = null;
                    }
                    this.currentUtterance = null;
                    if (typeof item.onEnd === 'function') {
                        item.onEnd();
                    }
                    setTimeout(() => {
                        this.playNext();
                    }, 180);
                };

                utterance.onstart = () => {
                    if (typeof item.onStart === 'function') {
                        item.onStart();
                    }
                };

                utterance.onend = () => {
                    complete();
                };

                utterance.onerror = (e) => {
                    console.warn('[VoiceQueue] Speech error:', e);
                    complete();
                };

                // Watchdog fallback: prevents browser TTS stall (e.g. background tab or utterance freeze)
                const watchdogMs = Math.max(3000, (item.text.length * 120) + 2500);
                this.watchdogTimer = setTimeout(() => {
                    console.warn('[VoiceQueue] Watchdog timeout triggered for:', item.text);
                    complete();
                }, watchdogMs);

                this.currentUtterance = utterance;
                window.speechSynthesis.speak(utterance);
            } catch (e) {
                console.error('[VoiceQueue] Speech synthesis error:', e);
                this.isPlaying = false;
                this.playNext();
            }
        }

        clear() {
            this.queue = [];
            this.isPlaying = false;
            this.currentUtterance = null;
            if (this.watchdogTimer) {
                clearTimeout(this.watchdogTimer);
                this.watchdogTimer = null;
            }
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
            }
        }
    }

    function kioskAttendance() {
        return {
            cameraStatus: 'off',
            statusLabel: 'Kamera Nonaktif',
            isProcessing: false,
            soundEnabled: true,
            voiceQueue: new VoiceQueue(),
            cameraErrorMessage: '',
            sessionId: {{ $activeSession ? $activeSession->id : 'null' }},
            isSessionOpen: {{ $isSessionOpen ? 'true' : 'false' }},
            
            // SERVER TIME SYNCHRONIZATION REALTIME
            serverTimeOffset: {{ $serverTimestamp }} - Date.now(),
            serverClock: '',
            
            clockInterval: null,
            stream: null,
            recentCooldowns: {}, // student_id => timestamp
            lastScanTime: 0,
            detectedCount: 0,
            modelsLoaded: false,
            detectionLoopRunning: false,
            activeFacesMap: {}, // faceIndex => { studentName, status, color }

            lastResult: {
                student: null,
                status: '',
                status_label: '',
                time: ''
            },
            showResultModal: false,
            resultTimeout: null,
            recentScans: [
                @foreach($recentScans as $sc)
                {
                    id: {{ $sc->id }},
                    student_name: "{{ addslashes($sc->student->full_name ?? '') }}",
                    class_name: "{{ addslashes($sc->student->schoolClass->name ?? '') }}",
                    time: "{{ substr($sc->time, 0, 8) }}",
                    status: "{{ $sc->status }}",
                    status_label: "{{ $sc->status_label }}"
                },
                @endforeach
            ],

            init() {
                this.updateServerClock();
                this.clockInterval = setInterval(() => this.updateServerClock(), 1000);

                if (this.isSessionOpen) {
                    this.startCamera();
                } else {
                    this.statusLabel = 'Sesi Presensi Belum Dibuka';
                }
            },

            updateServerClock() {
                const currentServerTime = new Date(Date.now() + this.serverTimeOffset);
                const hours = String(currentServerTime.getHours()).padStart(2, '0');
                const minutes = String(currentServerTime.getMinutes()).padStart(2, '0');
                const seconds = String(currentServerTime.getSeconds()).padStart(2, '0');
                this.serverClock = `${hours}:${minutes}:${seconds} WIB`;
            },

            async loadFaceApiModels() {
                if (this.modelsLoaded) return true;
                try {
                    const modelPath = '{{ asset('models') }}';
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri(modelPath),
                        faceapi.nets.faceLandmark68Net.loadFromUri(modelPath),
                        faceapi.nets.faceRecognitionNet.loadFromUri(modelPath)
                    ]);
                    this.modelsLoaded = true;
                    return true;
                } catch (e) {
                    console.error('Failed to load face-api models for camera:', e);
                    return false;
                }
            },

            async startCamera() {
                try {
                    this.cameraStatus = 'processing';
                    this.statusLabel = 'Memuat Modul AI Kamera...';

                    await this.loadFaceApiModels();

                    this.statusLabel = 'Menghubungkan Webcam...';

                    this.stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: { ideal: 1280 },
                            height: { ideal: 720 },
                            facingMode: 'user'
                        }
                    });

                    const video = this.$refs.video;
                    video.srcObject = this.stream;
                    await new Promise((res) => { video.onloadedmetadata = res; });
                    await video.play();

                    this.cameraStatus = 'active';
                    this.statusLabel = 'Mendeteksi Wajah Siswa...';

                    if (!this.detectionLoopRunning) {
                        this.startMultiFaceDetectionLoop();
                    }

                } catch (err) {
                    this.cameraStatus = 'error';
                    this.cameraErrorMessage = 'Gagal mengakses webcam: ' + err.message;
                    this.statusLabel = 'Akses Kamera Gagal';
                }
            },

            startMultiFaceDetectionLoop() {
                this.detectionLoopRunning = true;
                const video = this.$refs.video;
                const overlay = this.$refs.overlay;

                let lastDetectTime = 0;

                const loop = async (timestamp) => {
                    if (!this.detectionLoopRunning || this.cameraStatus !== 'active') {
                        return;
                    }

                    // Deteksi setiap ~60ms (~16 FPS) dengan TinyFaceDetector ultra-cepat
                    if (timestamp - lastDetectTime >= 60 && video.readyState >= 2 && video.videoWidth > 0) {
                        lastDetectTime = timestamp;

                        overlay.width = video.videoWidth;
                        overlay.height = video.videoHeight;
                        const ctx = overlay.getContext('2d');
                        ctx.clearRect(0, 0, overlay.width, overlay.height);

                        try {
                            if (this.modelsLoaded) {
                                // Multi-face detection dengan landmarks dan descriptors
                                const detections = await faceapi.detectAllFaces(
                                    video,
                                    new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.45 })
                                ).withFaceLandmarks().withFaceDescriptors();

                                this.detectedCount = detections.length;

                                // Gambar bounding box untuk setiap wajah yang terdeteksi
                                detections.forEach((det, idx) => {
                                    const box = det.detection && det.detection.box;
                                    if (!box) return;
                                    const faceInfo = this.activeFacesMap[idx] || null;
                                    this.drawBoundingBoxHUD(ctx, box, idx, faceInfo);
                                });

                                // Proses pengenalan berkala untuk setiap wajah
                                if (detections.length > 0 && this.isSessionOpen && !this.isProcessing) {
                                    const now = Date.now();
                                    if (now - this.lastScanTime > 1200) {
                                        this.processAllDetectedFaces(detections);
                                    }
                                }
                            }
                        } catch (e) {
                            console.warn('Detection error:', e);
                        }
                    }

                    requestAnimationFrame(loop);
                };

                requestAnimationFrame(loop);
            },

            drawBoundingBoxHUD(ctx, box, index, faceInfo) {
                const x = box.x;
                const y = box.y;
                const w = box.width;
                const h = box.height;
                const cornerLen = Math.min(24, w * 0.2);

                let themeColor = '#a3e635'; // default neon lime
                let labelText = `Wajah #${index + 1}`;

                if (faceInfo) {
                    if (faceInfo.status === 'hadir') {
                        themeColor = '#10b981'; // emerald
                        labelText = `✓ ${faceInfo.studentName} (HADIR)`;
                    } else if (faceInfo.status === 'terlambat') {
                        themeColor = '#f59e0b'; // amber
                        labelText = `⚠️ ${faceInfo.studentName} (TERLAMBAT)`;
                    } else if (faceInfo.status === 'sudah_absen') {
                        themeColor = '#3b82f6'; // blue
                        labelText = `ℹ️ ${faceInfo.studentName} (SUDAH ABSEN)`;
                    } else if (faceInfo.status === 'unknown') {
                        themeColor = '#9ca3af'; // gray
                        labelText = 'Belum Terdaftar';
                    }
                }

                ctx.save();

                ctx.strokeStyle = themeColor;
                ctx.lineWidth = 3;
                ctx.shadowColor = themeColor;
                ctx.shadowBlur = 10;

                // 4 Sudut futuristik HUD (Corner Brackets)
                // Top-Left
                ctx.beginPath();
                ctx.moveTo(x, y + cornerLen);
                ctx.lineTo(x, y);
                ctx.lineTo(x + cornerLen, y);
                ctx.stroke();

                // Top-Right
                ctx.beginPath();
                ctx.moveTo(x + w - cornerLen, y);
                ctx.lineTo(x + w, y);
                ctx.lineTo(x + w, y + cornerLen);
                ctx.stroke();

                // Bottom-Right
                ctx.beginPath();
                ctx.moveTo(x + w, y + h - cornerLen);
                ctx.lineTo(x + w, y + h);
                ctx.lineTo(x + w - cornerLen, y + h);
                ctx.stroke();

                // Bottom-Left
                ctx.beginPath();
                ctx.moveTo(x + cornerLen, y + h);
                ctx.lineTo(x, y + h);
                ctx.lineTo(x, y + h - cornerLen);
                ctx.stroke();

                // Border tipis sekeliling
                ctx.strokeStyle = themeColor;
                ctx.lineWidth = 1;
                ctx.shadowBlur = 0;
                ctx.strokeRect(x, y, w, h);

                // Label HUD di atas kotak wajah
                ctx.fillStyle = 'rgba(17, 18, 21, 0.88)';
                const labelH = 24;
                const labelW = Math.max(120, w * 0.85);
                ctx.fillRect(x, Math.max(0, y - labelH - 4), labelW, labelH);

                ctx.strokeStyle = themeColor;
                ctx.lineWidth = 1;
                ctx.strokeRect(x, Math.max(0, y - labelH - 4), labelW, labelH);

                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 11px system-ui, sans-serif';
                ctx.fillText(labelText, x + 8, Math.max(16, y - 8));

                ctx.restore();
            },

            triggerManualScan() {
                if (this.isSessionOpen && this.cameraStatus === 'active' && !this.isProcessing) {
                    this.lastScanTime = 0;
                }
            },

            async processAllDetectedFaces(detections) {
                if (this.isProcessing || !this.isSessionOpen) return;

                this.isProcessing = true;
                this.lastScanTime = Date.now();

                const video = this.$refs.video;
                const canvas = this.$refs.captureCanvas;
                if (!video || video.readyState < 2) {
                    this.isProcessing = false;
                    return;
                }

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                const base64Image = canvas.toDataURL('image/jpeg', 0.85);

                // Proses setiap wajah yang terdeteksi
                for (let i = 0; i < detections.length; i++) {
                    const det = detections[i];
                    const descriptor = Array.from(det.descriptor);

                    try {
                        const response = await fetch('{{ route('admin.attendance.recognize') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                image: base64Image,
                                descriptor: descriptor,
                                session_id: this.sessionId
                            })
                        });

                        const data = await response.json();

                        if (data.success && data.student) {
                            const studentId = data.student.id;
                            const now = Date.now();

                            // Per-student cooldown (15 detik) agar tidak berulang tapi siswa lain tetap diproses
                            if (!this.recentCooldowns[studentId] || (now - this.recentCooldowns[studentId]) > 15000) {
                                this.recentCooldowns[studentId] = now;

                                this.activeFacesMap[i] = {
                                    studentName: data.student.name,
                                    status: data.status,
                                    color: data.status === 'hadir' ? '#10b981' : '#f59e0b'
                                };

                                this.statusLabel = '✓ ' + data.student.name + ' (' + (data.status_label || data.status) + ')';
                                
                                // Panggilan nama dinamis format "{Nama Siswa} hadir" atau "{Nama Siswa} terlambat"
                                const voiceText = data.voice_text || (data.status === 'terlambat' ? `${data.student.name} terlambat.` : `${data.student.name} hadir.`);
                                this.voiceQueue.enqueue(voiceText);

                                this.lastResult = {
                                    student: data.student,
                                    status: data.status,
                                    status_label: data.status_label,
                                    time: data.time || new Date().toLocaleTimeString('id-ID')
                                };
                                this.showResultModal = true;

                                if (this.resultTimeout) clearTimeout(this.resultTimeout);
                                this.resultTimeout = setTimeout(() => {
                                    this.showResultModal = false;
                                }, 4000);

                                this.recentScans.unshift({
                                    id: Date.now(),
                                    student_name: data.student.name,
                                    class_name: data.student.class || '',
                                    time: data.time || new Date().toLocaleTimeString('id-ID'),
                                    status: data.status,
                                    status_label: data.status_label
                                });
                                if (this.recentScans.length > 5) {
                                    this.recentScans = this.recentScans.slice(0, 5);
                                }
                            }

                        } else if (data.already_attended) {
                            const studentId = data.student ? data.student.id : 'unknown';
                            const now = Date.now();

                            if (!this.recentCooldowns[studentId] || (now - this.recentCooldowns[studentId]) > 15000) {
                                this.recentCooldowns[studentId] = now;

                                this.activeFacesMap[i] = {
                                    studentName: data.student?.name || 'Siswa',
                                    status: 'sudah_absen',
                                    color: '#3b82f6'
                                };

                                const voiceText = data.voice_text || `${data.student?.name || 'Siswa'} sudah presensi.`;
                                this.voiceQueue.enqueue(voiceText);

                                this.lastResult = {
                                    student: data.student,
                                    status: 'sudah_absen',
                                    status_label: 'SUDAH ABSEN',
                                    time: data.time || new Date().toLocaleTimeString('id-ID')
                                };
                                this.showResultModal = true;
                                if (this.resultTimeout) clearTimeout(this.resultTimeout);
                                this.resultTimeout = setTimeout(() => {
                                    this.showResultModal = false;
                                }, 3500);
                            }

                        } else if (data.code === 'SESSION_CLOSED') {
                            this.isSessionOpen = false;
                            this.statusLabel = data.message || 'Sesi presensi saat ini telah ditutup.';
                            this.voiceQueue.enqueue('Perhatian. Sesi presensi ditutup.');
                            break;
                        } else {
                            this.activeFacesMap[i] = {
                                studentName: 'Belum Terdaftar',
                                status: 'unknown',
                                color: '#9ca3af'
                            };
                        }

                    } catch (err) {
                        console.warn('Recognition request error for face #' + i, err);
                    }
                }

                this.isProcessing = false;
                setTimeout(() => {
                    this.activeFacesMap = {};
                }, 3000);
            },

            speak(text) {
                if (!this.soundEnabled || !text) return;
                this.voiceQueue.enqueue(text);
            },

            toggleSound() {
                this.soundEnabled = !this.soundEnabled;
                this.voiceQueue.setSoundEnabled(this.soundEnabled);
            }
        };
    }
</script>
@endpush
