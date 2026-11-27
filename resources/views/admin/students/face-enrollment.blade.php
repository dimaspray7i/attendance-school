@extends('layouts.app')

@section('title', 'Pendaftaran Wajah Siswa - Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="adminAutoFaceEnrollment()">

    <!-- TOP HEADER -->
    <div class="p-6 sm:p-8 rounded-3xl bg-[#111215] text-white shadow-xl relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-brand-border/20">
        <div class="space-y-2 z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-lime/20 border border-brand-lime/40 text-brand-lime text-xs font-black uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-brand-lime animate-pulse"></span>
                Pendaftaran Wajah Otomatis (AI Biometrik)
            </div>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">Pendaftaran Wajah Siswa</h2>
            <p class="text-xs text-gray-300 font-medium max-w-xl">
                Kamera aktif otomatis dengan panduan suara cerdas. Sistem mendeteksi wajah, mengambil sampel biometrik riil, dan menyimpannya secara otomatis tanpa perlu tombol manual.
            </p>
        </div>
        <div class="z-10 shrink-0">
            <a href="{{ route('admin.students.show', $student->id) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Siswa
            </a>
        </div>
        <div class="absolute -right-10 -bottom-10 w-40 h-40 rounded-full bg-brand-primary/20 blur-2xl pointer-events-none"></div>
    </div>

    <!-- STUDENT IDENTITY STRIP -->
    <div class="p-5 rounded-3xl bg-white border border-brand-border shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-brand-primary text-white font-black text-xl flex items-center justify-center shrink-0 shadow-md">
                {{ substr($student->full_name, 0, 1) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-base font-black text-brand-dark">{{ $student->full_name }}</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-brand-bg text-brand-dark border border-brand-border">
                        NIS: {{ $student->nis }}
                    </span>
                </div>
                <p class="text-xs text-brand-muted mt-0.5 font-medium">
                    Kelas: <strong class="text-brand-dark">{{ $student->schoolClass->name ?? '-' }}</strong> &bull;
                    Wali Kelas: <span class="text-gray-700">{{ $student->schoolClass->homeroomTeacher->name ?? '-' }}</span>
                </p>
            </div>
        </div>

        <div class="shrink-0 flex items-center gap-3">
            <button type="button" @click="toggleSound()"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl border text-xs font-bold transition-colors"
                    :class="soundEnabled ? 'border-brand-lime bg-brand-lime/10 text-brand-dark' : 'border-gray-200 bg-gray-50 text-gray-500'">
                <span x-text="soundEnabled ? '🔊 Suara Aktif' : '🔇 Suara Senyap'"></span>
            </button>

            @if(isset($profile) && $profile)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $profile->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    <span class="w-2 h-2 rounded-full {{ $profile->status === 'approved' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ $profile->status === 'approved' ? 'Sudah Terdaftar' : 'Status: ' . $profile->status }}
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black uppercase tracking-wider bg-rose-100 text-rose-800">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    Belum Terdaftar
                </span>
            @endif
        </div>
    </div>

    <!-- MAIN ENROLLMENT KIOSK -->
    <div class="bg-white rounded-3xl border border-brand-border shadow-sm p-6 sm:p-8 space-y-6">

        <!-- STATUS BANNER / VOICE GUIDANCE INDICATOR -->
        <div class="p-4 sm:p-5 rounded-2xl border transition-all flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
             :class="{
                 'bg-brand-bg border-brand-border text-brand-dark': phase === 'aligning' || phase === 'idle',
                 'bg-amber-50 border-amber-300 text-amber-900': phase === 'capturing',
                 'bg-blue-50 border-blue-300 text-blue-900': phase === 'submitting',
                 'bg-emerald-50 border-emerald-300 text-emerald-900': phase === 'success',
                 'bg-rose-50 border-rose-300 text-rose-900': phase === 'error'
             }">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl shrink-0"
                     :class="{
                         'bg-brand-primary/10 text-brand-primary': phase === 'aligning' || phase === 'idle',
                         'bg-amber-500/20 text-amber-600 animate-pulse': phase === 'capturing',
                         'bg-blue-500/20 text-blue-600 animate-spin': phase === 'submitting',
                         'bg-emerald-500/20 text-emerald-600': phase === 'success',
                         'bg-rose-500/20 text-rose-600': phase === 'error'
                     }">
                    <span x-show="phase === 'aligning' || phase === 'idle'">👤</span>
                    <span x-show="phase === 'capturing'">⏳</span>
                    <span x-show="phase === 'submitting'">⚙️</span>
                    <span x-show="phase === 'success'">✓</span>
                    <span x-show="phase === 'error'">⚠️</span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md text-white"
                              :class="{
                                  'bg-brand-primary': phase === 'aligning' || phase === 'idle',
                                  'bg-amber-500': phase === 'capturing',
                                  'bg-blue-600': phase === 'submitting',
                                  'bg-emerald-600': phase === 'success',
                                  'bg-rose-600': phase === 'error'
                              }"
                              x-text="phaseBadgeLabel"></span>
                        <h4 class="text-sm sm:text-base font-black" x-text="guidanceTitle"></h4>
                    </div>
                    <p class="text-xs opacity-80 font-medium mt-0.5" x-text="guidanceSubtitle"></p>
                </div>
            </div>

            <!-- Auto-Capture Progress Pill -->
            <div class="flex items-center gap-3 shrink-0 self-end sm:self-center">
                <div class="text-right">
                    <span class="text-[10px] uppercase font-bold text-gray-500 block">Progres Biometrik</span>
                    <span class="text-xs font-mono font-black" x-text="capturedSamples.length + ' / ' + targetSampleCount + ' Sampel'"></span>
                </div>
                <div class="w-10 h-10 rounded-full border-4 border-gray-200 flex items-center justify-center relative overflow-hidden"
                     :class="capturedSamples.length >= targetSampleCount ? 'border-emerald-500 bg-emerald-50 text-emerald-600 font-bold' : 'border-brand-primary text-brand-primary font-bold'">
                    <span class="text-xs font-black font-mono" x-text="Math.round((capturedSamples.length / targetSampleCount) * 100) + '%'"></span>
                </div>
            </div>
        </div>

        <!-- CAMERA VIEWPORT & SAMPLE GALLERY -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">

            <!-- VIEWFINDER (COL 8) -->
            <div class="md:col-span-8 space-y-3">
                <div class="relative bg-black rounded-3xl overflow-hidden aspect-[4/3] shadow-inner flex items-center justify-center">
                    <video x-ref="video" autoplay playsinline muted class="w-full h-full object-cover transform -scale-x-100"></video>
                    <canvas x-ref="overlay" class="absolute inset-0 w-full h-full pointer-events-none transform -scale-x-100"></canvas>
                    <canvas x-ref="captureCanvas" class="hidden"></canvas>

                    <!-- Oval Guide Viewfinder -->
                    <div class="absolute inset-0 pointer-events-none flex items-center justify-center" x-show="phase !== 'success'">
                        <div class="relative">
                            <div class="w-48 h-64 sm:w-56 sm:h-72 rounded-[50%] border-4 transition-all duration-300 shadow-xl"
                                 :class="{
                                     'border-white/30 border-dashed': !faceDetected,
                                     'border-amber-400 shadow-[0_0_25px_rgba(251,191,36,0.6)] animate-pulse': faceDetected && phase === 'aligning',
                                     'border-emerald-400 shadow-[0_0_30px_rgba(52,211,153,0.8)] scale-102': phase === 'capturing',
                                     'border-rose-500 shadow-[0_0_25px_rgba(244,63,94,0.7)]': multiFaceWarning
                                 }">
                            </div>
                            <!-- Scanning Animation Line -->
                            <div x-show="faceDetected && phase !== 'success'"
                                 class="absolute inset-0 rounded-[50%] overflow-hidden pointer-events-none">
                                <div class="w-full h-1 bg-gradient-to-r from-transparent via-brand-lime to-transparent absolute animate-bounce"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Live Top-Left Camera Status -->
                    <div class="absolute top-3 left-3 bg-black/80 backdrop-blur-sm rounded-full px-3.5 py-1.5 border border-white/20 text-white text-[11px] font-black flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full"
                              :class="{
                                  'bg-rose-500 animate-ping': multiFaceWarning,
                                  'bg-emerald-400 animate-pulse': faceDetected && !multiFaceWarning,
                                  'bg-amber-400': !faceDetected
                              }"></span>
                        <span x-text="cameraLiveMessage"></span>
                    </div>

                    <!-- Multi-Face Overlay Warning -->
                    <div x-show="multiFaceWarning"
                         x-transition
                         class="absolute inset-0 bg-rose-950/85 backdrop-blur-sm flex flex-col items-center justify-center p-6 text-center space-y-2 z-20">
                        <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center text-2xl font-black">
                            ⚠️
                        </div>
                        <h4 class="text-white font-black text-sm">Terdeteksi Lebih dari 1 Wajah</h4>
                        <p class="text-rose-200 text-xs max-w-xs font-medium">Pastikan hanya siswa yang bersangkutan berada tepat di depan kamera.</p>
                    </div>

                    <!-- Loading Models Overlay -->
                    <div x-show="phase === 'loading_models'"
                         class="absolute inset-0 bg-[#111215]/95 flex flex-col items-center justify-center p-6 text-center space-y-3 z-20">
                        <div class="w-12 h-12 rounded-2xl bg-brand-lime/20 text-brand-lime flex items-center justify-center">
                            <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 12 16 12 8z"/></svg>
                        </div>
                        <h3 class="text-sm font-black text-white">Memuat Sistem AI Wajah...</h3>
                        <p class="text-xs text-gray-400 max-w-xs">Kamera dan modul biometrik sedang diaktifkan otomatis.</p>
                    </div>

                    <!-- Submitting Overlay -->
                    <div x-show="phase === 'submitting'"
                         class="absolute inset-0 bg-[#111215]/90 backdrop-blur-sm flex flex-col items-center justify-center p-6 text-center space-y-3 z-20">
                        <div class="w-12 h-12 rounded-2xl bg-brand-primary text-white flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 12 16 12 8z"/></svg>
                        </div>
                        <h3 class="text-base font-black text-white">Menyimpan Profil Wajah Siswa...</h3>
                        <p class="text-xs text-gray-300 max-w-xs">Mengunggah sampel biometrik dan melakukan approval profil otomatis.</p>
                    </div>

                    <!-- Success Completion Screen -->
                    <div x-show="phase === 'success'"
                         x-transition
                         class="absolute inset-0 bg-emerald-950/95 backdrop-blur-md flex flex-col items-center justify-center space-y-4 p-6 text-center z-30">
                        <div class="w-16 h-16 rounded-3xl bg-emerald-500 text-white flex items-center justify-center text-4xl font-black shadow-xl animate-bounce">
                            ✓
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-xl font-black text-white">Pendaftaran Wajah Berhasil!</h3>
                            <p class="text-emerald-200 text-xs font-medium max-w-xs">Profil biometrik siswa berhasil disimpan dan disetujui. Mengalihkan ke halaman siswa...</p>
                        </div>
                        <div class="w-32 bg-white/20 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-emerald-400 h-full w-full animate-pulse"></div>
                        </div>
                    </div>

                </div>

                <!-- Fallback Manual Controls -->
                <div class="flex items-center justify-between gap-3 pt-1">
                    <button type="button" @click="manualSnap()" :disabled="submitting || phase === 'success'"
                            class="flex-1 py-2.5 px-4 rounded-2xl bg-white border border-brand-border hover:bg-gray-50 text-brand-dark font-extrabold text-xs transition-colors shadow-xs flex items-center justify-center gap-2 disabled:opacity-40">
                        <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                        <span>Jepret Sampel Manual</span>
                    </button>

                    <button type="button" @click="resetEnrollment()" :disabled="submitting"
                            class="py-2.5 px-4 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-extrabold text-xs transition-colors border border-gray-200 flex items-center gap-1.5">
                        <span>🔄 Reset Ulang</span>
                    </button>
                </div>

                <!-- Error Alert Box -->
                <div x-show="errorMessage"
                     class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-bold flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span x-text="errorMessage"></span>
                    </div>
                    <button type="button" @click="resetEnrollment()" class="text-rose-800 underline font-black shrink-0">Coba Lagi</button>
                </div>
            </div>

            <!-- PREVIEW GALERI SAMPEL BIOMETRIK (COL 4) -->
            <div class="md:col-span-4 space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-brand-border">
                    <span class="text-xs font-black uppercase tracking-wider text-brand-dark">Galeri Sampel Otomatis</span>
                    <span class="text-xs font-mono font-black px-2.5 py-0.5 rounded-full bg-brand-bg text-brand-dark">
                        <span x-text="capturedSamples.length"></span> / <span x-text="targetSampleCount"></span> Pose
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <template x-for="idx in [0, 1, 2, 3]" :key="idx">
                        <div class="p-2 rounded-2xl border transition-all"
                             :class="capturedSamples[idx] ? 'border-emerald-400 bg-emerald-50/40 shadow-xs' : 'border-dashed border-gray-200 bg-gray-50'">
                            <div class="aspect-[4/3] rounded-xl overflow-hidden relative bg-black/5 flex items-center justify-center">
                                <template x-if="capturedSamples[idx]">
                                    <img :src="capturedSamples[idx].preview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!capturedSamples[idx]">
                                    <div class="flex flex-col items-center justify-center text-gray-300 text-center p-2">
                                        <span class="text-base font-mono font-black" x-text="'#' + (idx + 1)"></span>
                                        <span class="text-[9px] font-bold mt-0.5">Menunggu...</span>
                                    </div>
                                </template>
                                <template x-if="capturedSamples[idx]">
                                    <div class="absolute bottom-1 right-1 bg-emerald-600 text-white text-[8px] font-black px-1.5 py-0.5 rounded-md">
                                        ✓ Siap
                                    </div>
                                </template>
                            </div>
                            <div class="mt-1 flex items-center justify-between text-[10px]">
                                <span class="font-black text-brand-dark" x-text="'Sampel #' + (idx + 1)"></span>
                                <span class="text-[9px] font-mono text-gray-400" x-text="capturedSamples[idx] ? '128-D AI' : '-'"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-4 rounded-2xl bg-brand-bg border border-brand-border text-xs text-brand-muted space-y-1.5 font-medium">
                    <p class="font-black text-brand-dark text-xs flex items-center gap-1.5">
                        <span>ℹ️</span> Panduan Biometrik:
                    </p>
                    <ul class="list-disc list-inside space-y-1 text-[11px] text-gray-600">
                        <li>Posisikan wajah tepat di dalam bingkai oval.</li>
                        <li>Pastikan pencahayaan ruangan cukup terang.</li>
                        <li>Sistem otomatis mengambil sampel saat wajah stabil.</li>
                        <li>Pendaftaran langsung tersimpan dan disetujui.</li>
                    </ul>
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
            // Cegah antrean teks identik berturut-turut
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
                    }, 150);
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

                // Watchdog fallback
                const watchdogMs = Math.max(3000, (item.text.length * 120) + 2500);
                this.watchdogTimer = setTimeout(() => {
                    console.warn('[VoiceQueue] Watchdog timeout for:', item.text);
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

    function adminAutoFaceEnrollment() {
        return {
            phase: 'loading_models', // loading_models | aligning | capturing | submitting | success | error
            phaseBadgeLabel: 'Memuat AI',
            guidanceTitle: 'Menyiapkan modul kamera biometrik...',
            guidanceSubtitle: 'Mohon tunggu sebentar, kamera akan otomatis aktif.',
            cameraLiveMessage: 'Menyiapkan kamera...',

            soundEnabled: true,
            voiceQueue: new VoiceQueue(),

            targetSampleCount: 4,
            capturedSamples: [], // array of { blob, descriptor, preview }
            
            modelsLoaded: false,
            faceDetected: false,
            multiFaceWarning: false,
            errorMessage: '',
            submitting: false,

            stream: null,
            _detectionLoopRunning: false,
            _stableFaceFrames: 0,
            _lastCaptureTimestamp: 0,
            _lastVoiceAlertTime: 0,

            async init() {
                // Kamera dan AI langsung aktif otomatis ketika halaman dibuka
                await this.startEnrollment();
                window.addEventListener('beforeunload', () => this.cleanup());
            },

            async loadModels() {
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
                    console.error('[AutoEnroll] Gagal memuat model:', e);
                    this.errorMessage = 'Gagal memuat modul AI biometrik. Pastikan model tersedia di public/models.';
                    this.phase = 'error';
                    return false;
                }
            },

            async startEnrollment() {
                this.phase = 'loading_models';
                this.phaseBadgeLabel = 'Memuat AI';
                this.guidanceTitle = 'Menyiapkan Modul Biometrik AI...';
                this.guidanceSubtitle = 'Kamera akan langsung aktif secara otomatis.';
                this.errorMessage = '';
                this.capturedSamples = [];
                this.submitting = false;

                const ok = await this.loadModels();
                if (!ok) return;

                try {
                    this.stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: { ideal: 1280 },
                            height: { ideal: 720 },
                            facingMode: 'user'
                        },
                        audio: false
                    });

                    const video = this.$refs.video;
                    video.srcObject = this.stream;
                    await new Promise(r => { video.onloadedmetadata = r; });
                    await video.play();

                    this.phase = 'aligning';
                    this.phaseBadgeLabel = 'Posisikan Wajah';
                    this.guidanceTitle = 'Silakan posisikan wajah Anda di depan kamera';
                    this.guidanceSubtitle = 'Arahkan wajah tegak lurus di dalam bingkai oval.';
                    this.cameraLiveMessage = 'Kamera Aktif — Menunggu Wajah';

                    // Panduan Suara 1
                    this.voiceQueue.enqueue('Silakan posisikan wajah Anda di depan kamera.');

                    this.startDetectionLoop();

                } catch (err) {
                    console.error('[AutoEnroll] Webcam error:', err);
                    this.phase = 'error';
                    this.phaseBadgeLabel = 'Kamera Gagal';
                    this.guidanceTitle = 'Akses kamera tidak diizinkan atau tidak ditemukan';
                    this.guidanceSubtitle = 'Pastikan kamera terpasang dan izinkan akses webcam pada browser.';
                    this.errorMessage = 'Gagal mengakses webcam: ' + err.message;
                }
            },

            startDetectionLoop() {
                this._detectionLoopRunning = true;
                const video = this.$refs.video;
                const overlay = this.$refs.overlay;

                let lastTick = 0;

                const loop = async (timestamp) => {
                    if (!this._detectionLoopRunning || this.phase === 'submitting' || this.phase === 'success') {
                        return;
                    }

                    if (timestamp - lastTick >= 70 && video.readyState >= 2 && video.videoWidth > 0) {
                        lastTick = timestamp;

                        overlay.width = video.videoWidth;
                        overlay.height = video.videoHeight;
                        const ctx = overlay.getContext('2d');
                        ctx.clearRect(0, 0, overlay.width, overlay.height);

                        try {
                            // Deteksi semua wajah untuk memastikan tidak ada multi-face
                            const detections = await faceapi.detectAllFaces(
                                video,
                                new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.5 })
                            ).withFaceLandmarks().withFaceDescriptors();

                            if (detections.length === 0) {
                                this.faceDetected = false;
                                this.multiFaceWarning = false;
                                this._stableFaceFrames = 0;
                                this.cameraLiveMessage = 'Mencari Wajah...';

                                // Pengingat suara jika wajah tidak tampak selama beberapa saat
                                const now = Date.now();
                                if (this.phase === 'aligning' && now - this._lastVoiceAlertTime > 7000) {
                                    this._lastVoiceAlertTime = now;
                                    this.voiceQueue.enqueue('Silakan posisikan wajah Anda di depan kamera.');
                                }

                            } else if (detections.length > 1) {
                                this.faceDetected = true;
                                this.multiFaceWarning = true;
                                this._stableFaceFrames = 0;
                                this.cameraLiveMessage = '⚠️ Lebih dari 1 wajah terdeteksi';

                                const now = Date.now();
                                if (now - this._lastVoiceAlertTime > 5000) {
                                    this._lastVoiceAlertTime = now;
                                    this.voiceQueue.enqueue('Pastikan hanya satu wajah di depan kamera.');
                                }

                            } else {
                                // Tepat 1 wajah terdeteksi
                                this.faceDetected = true;
                                this.multiFaceWarning = false;
                                const det = detections[0];
                                const box = det.detection.box;

                                // Gambar Bounding Box HUD futuristik
                                this.drawFaceHUD(ctx, box);

                                // Validasi ukuran wajah agar tidak terlalu jauh
                                const minSize = Math.min(video.videoWidth, video.videoHeight) * 0.22;
                                const isSufficientSize = box.width >= minSize;

                                if (isSufficientSize) {
                                    this._stableFaceFrames++;
                                    this.cameraLiveMessage = '🟢 Wajah Terdeteksi Sempurna';

                                    // Ketika wajah stabil selama minimal 2 frame berturut-turut
                                    if (this._stableFaceFrames >= 2) {
                                        if (this.phase === 'aligning') {
                                            this.phase = 'capturing';
                                            this.phaseBadgeLabel = 'Mengambil Sampel';
                                            this.guidanceTitle = 'Wajah berhasil terdeteksi, mohon tunggu';
                                            this.guidanceSubtitle = 'Pertahankan posisi wajah Anda sejenak.';

                                            // Panduan Suara 2
                                            this.voiceQueue.enqueue('Wajah berhasil terdeteksi, mohon tunggu.');
                                            this._lastCaptureTimestamp = Date.now();
                                        }

                                        // Pengambilan sampel otomatis bertahap (setiap ~380ms)
                                        const now = Date.now();
                                        if (this.phase === 'capturing' && now - this._lastCaptureTimestamp >= 380) {
                                            this._lastCaptureTimestamp = now;
                                            await this.captureSingleSample(det);

                                            if (this.capturedSamples.length >= this.targetSampleCount) {
                                                // Semua sampel biometrik terkumpul, auto-submit!
                                                await this.autoSubmitEnrollment();
                                                return;
                                            }
                                        }
                                    }

                                } else {
                                    this.cameraLiveMessage = 'Dekatkan wajah ke kamera';
                                    this._stableFaceFrames = Math.max(0, this._stableFaceFrames - 1);
                                }
                            }

                        } catch (err) {
                            console.warn('[AutoEnroll] Detection error:', err);
                        }
                    }

                    requestAnimationFrame(loop);
                };

                requestAnimationFrame(loop);
            },

            drawFaceHUD(ctx, box) {
                const x = box.x;
                const y = box.y;
                const w = box.width;
                const h = box.height;
                const cornerLen = Math.min(22, w * 0.2);
                const color = (this.phase === 'capturing') ? '#34d399' : '#a3e635';

                ctx.save();
                ctx.strokeStyle = color;
                ctx.lineWidth = 3;
                ctx.shadowColor = color;
                ctx.shadowBlur = 10;

                // 4 Corner Brackets
                ctx.beginPath();
                ctx.moveTo(x, y + cornerLen);
                ctx.lineTo(x, y);
                ctx.lineTo(x + cornerLen, y);
                ctx.stroke();

                ctx.beginPath();
                ctx.moveTo(x + w - cornerLen, y);
                ctx.lineTo(x + w);
                ctx.lineTo(x + w, y + cornerLen);
                ctx.stroke();

                ctx.beginPath();
                ctx.moveTo(x + w, y + h - cornerLen);
                ctx.lineTo(x + w, y + h);
                ctx.lineTo(x + w - cornerLen, y + h);
                ctx.stroke();

                ctx.beginPath();
                ctx.moveTo(x + cornerLen, y + h);
                ctx.lineTo(x, y + h);
                ctx.lineTo(x, y + h - cornerLen);
                ctx.stroke();

                ctx.restore();
            },

            async captureSingleSample(det) {
                if (this.capturedSamples.length >= this.targetSampleCount) return;

                const video = this.$refs.video;
                const canvas = this.$refs.captureCanvas;
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                const previewUrl = canvas.toDataURL('image/jpeg', 0.85);

                const blob = await new Promise(res => {
                    canvas.toBlob(res, 'image/jpeg', 0.90);
                });

                const descriptor = Array.from(det.descriptor);

                this.capturedSamples.push({
                    blob: blob,
                    descriptor: descriptor,
                    preview: previewUrl,
                    type: 'sample_' + (this.capturedSamples.length + 1)
                });
            },

            async manualSnap() {
                if (this.submitting || this.phase === 'success') return;
                const video = this.$refs.video;
                if (!video || video.readyState < 2) return;

                try {
                    const det = await faceapi.detectSingleFace(
                        video,
                        new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.45 })
                    ).withFaceLandmarks().withFaceDescriptor();

                    if (!det) {
                        this.errorMessage = 'Wajah tidak terdeteksi untuk dijepret. Posisikan wajah di kamera.';
                        return;
                    }

                    await this.captureSingleSample(det);

                    if (this.capturedSamples.length >= this.targetSampleCount) {
                        await this.autoSubmitEnrollment();
                    }
                } catch (e) {
                    console.error('Manual snap error:', e);
                }
            },

            async autoSubmitEnrollment() {
                // Strict duplicate submission guard
                if (this.submitting) return;
                this.submitting = true;
                this._detectionLoopRunning = false;

                this.phase = 'submitting';
                this.phaseBadgeLabel = 'Menyimpan';
                this.guidanceTitle = 'Menyimpan data wajah siswa...';
                this.guidanceSubtitle = 'Sedang mengunggah biometrik dan menyetujui profil.';

                const formData = new FormData();
                this.capturedSamples.forEach((item, index) => {
                    formData.append(`samples[${index}][type]`, item.type);
                    formData.append(`samples[${index}][image]`, item.blob, `face_sample_${index + 1}.jpg`);
                    formData.append(`samples[${index}][descriptor]`, JSON.stringify(item.descriptor));
                });

                try {
                    const response = await fetch('{{ route('admin.students.face-enrollment.store', $student->id) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        this.phase = 'success';
                        this.phaseBadgeLabel = 'Berhasil';
                        this.guidanceTitle = 'Pendaftaran wajah berhasil!';
                        this.guidanceSubtitle = 'Profil biometrik telah aktif dan disetujui.';

                        // Panduan Suara 3
                        this.voiceQueue.enqueue('Pendaftaran wajah berhasil.');

                        // Otomatis redirect setelah jeda audio singkat
                        setTimeout(() => {
                            window.location.href = data.redirect || '{{ route('admin.students.show', $student->id) }}';
                        }, 1800);

                    } else {
                        throw new Error(data.message || 'Gagal menyimpan pendaftaran wajah.');
                    }

                } catch (err) {
                    console.error('[AutoEnroll] Submit error:', err);
                    this.phase = 'error';
                    this.phaseBadgeLabel = 'Pendaftaran Gagal';
                    this.guidanceTitle = 'Gagal menyimpan biometrik siswa';
                    this.guidanceSubtitle = err.message || 'Terjadi kesalahan saat mengunggah data.';
                    this.errorMessage = err.message || 'Gagal mengunggah data wajah.';
                    this.submitting = false;
                    this.voiceQueue.enqueue('Pendaftaran wajah belum berhasil, silakan ulangi.');
                }
            },

            resetEnrollment() {
                this.cleanup();
                this.errorMessage = '';
                this.capturedSamples = [];
                this.submitting = false;
                this.startEnrollment();
            },

            toggleSound() {
                this.soundEnabled = !this.soundEnabled;
                this.voiceQueue.setSoundEnabled(this.soundEnabled);
            },

            cleanup() {
                this._detectionLoopRunning = false;
                if (this.stream) {
                    this.stream.getTracks().forEach(t => t.stop());
                    this.stream = null;
                }
                this.voiceQueue.clear();
            }
        };
    }
</script>
@endpush
