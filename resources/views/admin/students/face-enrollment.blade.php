@extends('layouts.app')

@section('title', 'Pendaftaran Wajah Siswa - Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="adminFaceEnrollment()">

    <!-- TOP HEADER -->
    <div class="p-6 sm:p-8 rounded-3xl bg-brand-dark text-white shadow-xl relative overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-2 z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-lime/20 border border-brand-lime/40 text-brand-lime text-xs font-black uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-brand-lime animate-pulse"></span>
                Admin Kiosk Biometrik AI
            </div>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">Pendaftaran Wajah Siswa</h2>
            <p class="text-xs text-gray-300 font-medium max-w-xl">
                Daftarkan profil biometrik wajah siswa secara terpandu dengan pendeteksian AI otomatis, 6 pose liveness detection tanpa timer, dan ekstraksi fitur wajah riil.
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

        <div class="shrink-0 text-right">
            @if(isset($profile) && $profile)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $profile->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    <span class="w-2 h-2 rounded-full {{ $profile->status === 'approved' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ $profile->status === 'approved' ? 'Terdaftar (Disetujui)' : 'Status: ' . $profile->status }}
                </span>
                <span class="block text-[10px] text-brand-muted mt-1 font-mono">Pendaftaran ulang akan menimpa sampel sebelumnya</span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-rose-100 text-rose-800">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    Belum Terdaftar
                </span>
            @endif
        </div>
    </div>

    <!-- MAIN ENROLLMENT WORKFLOW -->
    <div class="bg-white rounded-3xl border border-brand-border shadow-sm p-6 sm:p-8 space-y-6">

        <!-- STEPPER TABS: 6 TAHAPAN POSE BIOMETRIK -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider text-brand-primary">Tahapan Pendaftaran Biometrik (Liveness AI)</span>
                <span class="text-xs font-bold text-brand-dark tabular-nums bg-brand-bg px-3 py-1 rounded-full border border-brand-border">
                    Langkah <strong class="text-brand-primary" x-text="Math.min(currentStepIndex + 1, steps.length)"></strong> dari <strong x-text="steps.length"></strong>
                </span>
            </div>

            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2 sm:gap-3">
                <template x-for="(st, idx) in steps" :key="st.type">
                    <div class="p-2 sm:p-2.5 rounded-2xl border text-center transition-all flex flex-col items-center justify-center gap-1 relative overflow-hidden"
                         :class="{
                             'bg-brand-primary text-white border-brand-primary shadow-punch scale-102': phase !== 'done' && currentStepIndex === idx,
                             'bg-emerald-50 text-emerald-800 border-emerald-300': capturedSamples[idx],
                             'bg-gray-50 text-gray-400 border-gray-200': !capturedSamples[idx] && currentStepIndex !== idx
                         }">
                        <div class="text-base sm:text-xl" x-text="capturedSamples[idx] ? '✓' : st.icon"></div>
                        <div class="text-[9px] sm:text-[10px] font-black truncate max-w-full" x-text="st.title"></div>
                        <div x-show="capturedSamples[idx]" class="text-[8px] font-bold text-emerald-600">Siap</div>
                    </div>
                </template>
            </div>
        </div>

        <!-- PANDUAN AKTIF BANNER -->
        <div x-show="phase !== 'idle' && phase !== 'done'"
             class="p-4 sm:p-5 rounded-2xl bg-brand-bg border border-brand-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-brand-primary/10 text-brand-primary text-2xl flex items-center justify-center shrink-0">
                    <span x-text="currentStep.icon"></span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-brand-primary text-white" x-text="'Langkah ' + (currentStepIndex + 1)"></span>
                        <h4 class="text-sm sm:text-base font-black text-brand-dark" x-text="currentStep.title"></h4>
                        <span x-show="stepVerificationStatus" class="text-[10px] font-black px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800" x-text="stepVerificationStatus"></span>
                    </div>
                    <p class="text-xs text-brand-muted font-medium mt-0.5" x-text="currentStep.instruction"></p>
                </div>
            </div>

            <!-- Voice Toggle -->
            <div class="flex items-center gap-2.5 shrink-0 self-end sm:self-center">
                <button type="button" @click="toggleSound()" class="p-2.5 rounded-xl border border-brand-border bg-white text-xs font-bold text-gray-700 hover:bg-gray-50 transition-colors" :title="soundEnabled ? 'Matikan Panduan Suara' : 'Nyalakan Panduan Suara'">
                    <span x-text="soundEnabled ? '🔊 Suara Aktif (ID)' : '🔇 Suara Senyap'"></span>
                </button>
            </div>
        </div>

        <!-- Area Kamera & Pratinjau Grid -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">

            <!-- KAMERA VIEWFINDER (col 7) -->
            <div class="md:col-span-7 space-y-3">
                <div class="relative bg-black rounded-3xl overflow-hidden aspect-[4/3] shadow-inner flex items-center justify-center">
                    <video x-ref="video" autoplay playsinline muted class="w-full h-full object-cover transform -scale-x-100"></video>
                    <canvas x-ref="overlay" class="absolute inset-0 w-full h-full pointer-events-none transform -scale-x-100"></canvas>
                    <canvas x-ref="captureCanvas" class="hidden"></canvas>

                    <!-- Bingkai Panduan Oval -->
                    <div class="absolute inset-0 pointer-events-none flex items-center justify-center" x-show="phase !== 'idle' && phase !== 'done'">
                        <div class="relative">
                            <div class="w-48 h-64 sm:w-56 sm:h-72 rounded-[50%] border-4 transition-all duration-300 shadow-xl"
                                 :class="{
                                     'border-white/40 border-dashed': !faceDetected,
                                     'border-brand-lime shadow-[0_0_25px_rgba(163,230,53,0.6)]': faceDetected && !stepSatisfied,
                                     'border-emerald-500 shadow-[0_0_30px_rgba(34,197,94,0.8)] scale-102': stepSatisfied
                                 }">
                            </div>
                            <!-- Scanning Animation Line -->
                            <div x-show="faceDetected && !stepSatisfied"
                                 class="absolute inset-0 rounded-[50%] overflow-hidden pointer-events-none">
                                <div class="w-full h-1 bg-gradient-to-r from-transparent via-brand-lime to-transparent absolute animate-bounce"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Badge Status Realtime di Atas Kamera -->
                    <div x-show="phase !== 'idle' && phase !== 'done'"
                         class="absolute top-3 left-3 bg-black/80 backdrop-blur-sm rounded-full px-3.5 py-1.5 border border-white/20 text-white text-[11px] font-black flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full"
                              :class="{
                                  'bg-rose-500 animate-ping': multiFaceWarning,
                                  'bg-emerald-400 animate-pulse': faceDetected && !multiFaceWarning,
                                  'bg-amber-400': !faceDetected
                              }"></span>
                        <span x-text="cameraLiveMessage"></span>
                    </div>

                    <!-- Quality Warning Pill -->
                    <div x-show="qualityWarningMessage"
                         x-transition
                         class="absolute top-12 left-3 bg-amber-500/90 backdrop-blur-sm rounded-full px-3 py-1 text-black font-black text-[10px] flex items-center gap-1.5 shadow-md">
                        <span>⚠️</span>
                        <span x-text="qualityWarningMessage"></span>
                    </div>

                    <!-- Overlay Peringatan Multi Wajah -->
                    <div x-show="multiFaceWarning"
                         x-transition
                         class="absolute inset-0 bg-rose-950/80 backdrop-blur-sm flex flex-col items-center justify-center p-6 text-center space-y-2 z-20">
                        <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center text-2xl font-black">
                            ⚠️
                        </div>
                        <h4 class="text-white font-black text-sm">Terdeteksi Lebih dari 1 Wajah</h4>
                        <p class="text-rose-200 text-xs max-w-xs font-medium">Pastikan hanya siswa yang bersangkutan berada di depan kamera.</p>
                    </div>

                    <!-- Overlay Memuat Model AI -->
                    <div x-show="phase === 'loading_models'"
                         class="absolute inset-0 bg-brand-dark/95 flex flex-col items-center justify-center p-6 text-center space-y-3 z-20">
                        <div class="w-12 h-12 rounded-2xl bg-brand-lime/20 text-brand-lime flex items-center justify-center">
                            <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 12 16 12 8z"/></svg>
                        </div>
                        <h3 class="text-sm font-black text-white">Memuat Sistem AI Biometrik...</h3>
                        <p class="text-xs text-gray-400 max-w-xs">Menyiapkan modul TinyFace & Face Landmarks berkecepatan tinggi.</p>
                    </div>

                    <!-- Tombol Mulai Kamera jika Idle -->
                    <div x-show="phase === 'idle'"
                         class="absolute inset-0 bg-brand-dark/95 flex flex-col items-center justify-center p-6 text-center space-y-4 z-20">
                        <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-brand-lime">
                            <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="space-y-1 max-w-sm">
                            <h3 class="text-base font-black text-white">Nyalakan Kamera Pendaftaran</h3>
                            <p class="text-xs text-gray-300">Admin akan memandu siswa menyelesaikan 6 tahapan pose biometrik secara realtime.</p>
                        </div>
                        <button type="button" @click="startEnrollmentProcess()"
                                class="px-6 py-3.5 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-xs shadow-punch transition-all">
                            Buka Kamera Siswa &rarr;
                        </button>
                    </div>

                    <!-- Overlay Selesai -->
                    <div x-show="phase === 'done'"
                         class="absolute inset-0 bg-[#111215]/95 backdrop-blur-sm flex flex-col items-center justify-center space-y-3 p-6 text-center z-20">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-3xl font-black">
                            ✓
                        </div>
                        <h3 class="text-white font-black text-lg">6 Sampel Biometrik Lengkap!</h3>
                        <p class="text-gray-300 text-xs font-medium max-w-xs">Data wajah siswa siap disimpan dan akan langsung disetujui untuk presensi sekolah.</p>
                        <button type="button" @click="submitForm()" :disabled="submitting"
                                class="px-6 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-brand-dark font-black text-xs shadow-lg transition-all">
                            <span x-show="!submitting">Simpan & Setujui Sekarang &rarr;</span>
                            <span x-show="submitting">Menyimpan...</span>
                        </button>
                    </div>
                </div>

                <!-- Fallback Manual -->
                <div x-show="phase !== 'idle' && phase !== 'done'" class="flex items-center justify-between gap-3">
                    <button type="button" @click="forceCaptureCurrentStep()"
                            class="flex-1 py-2.5 px-4 rounded-2xl bg-white border border-brand-border hover:bg-gray-50 text-brand-dark font-extrabold text-xs transition-colors shadow-xs flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                        <span>Jepret Pose Saat Ini (Manual Admin)</span>
                    </button>
                </div>

                <!-- Pesan Error -->
                <div x-show="errorMessage"
                     class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-bold flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span x-text="errorMessage"></span>
                </div>
            </div>

            <!-- PRATINJAU 6 SAMPEL (col 5) -->
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-brand-border">
                    <span class="text-xs font-black uppercase tracking-wider text-brand-dark">Galeri Sampel Siswa</span>
                    <span class="text-xs font-mono font-black px-2.5 py-0.5 rounded-full"
                          :class="capturedSamples.filter(Boolean).length >= totalSamples ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700'">
                        <span x-text="capturedSamples.filter(Boolean).length"></span> / <span x-text="totalSamples"></span> Pose
                    </span>
                </div>

                <!-- Grid Slot Sampel -->
                <div class="grid grid-cols-2 gap-2">
                    <template x-for="(st, idx) in steps" :key="st.type">
                        <div class="p-2 rounded-2xl border transition-all"
                             :class="capturedSamples[idx] ? 'border-emerald-400 bg-emerald-50/40' : 'border-dashed border-gray-200 bg-gray-50'">
                            <div class="aspect-[4/3] rounded-xl overflow-hidden relative bg-black/5 flex items-center justify-center">
                                <img x-show="capturedSamples[idx]"
                                     :src="capturedSamples[idx]?.preview"
                                     class="w-full h-full object-cover">
                                <div x-show="!capturedSamples[idx]"
                                     class="flex flex-col items-center justify-center text-gray-300 text-center p-2">
                                    <span class="text-lg" x-text="st.icon"></span>
                                    <span class="text-[9px] font-bold mt-1">Belum diambil</span>
                                </div>
                                <div x-show="capturedSamples[idx]"
                                     class="absolute bottom-1 right-1 bg-emerald-600 text-white text-[8px] font-black px-1.5 py-0.5 rounded-md">
                                    ✓ Siap
                                </div>
                            </div>
                            <div class="mt-1 flex items-center justify-between text-[10px]">
                                <span class="font-black text-brand-dark truncate" x-text="st.title"></span>
                                <span class="text-[9px] font-mono text-gray-400" x-text="'#' + (idx + 1)"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-2 pt-2">
                    <button type="button"
                            x-show="phase === 'done' || capturedSamples.filter(Boolean).length > 0"
                            @click="resetCapture()"
                            class="w-full py-2.5 px-4 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-extrabold text-xs transition-colors border border-gray-200">
                        🔄 Ulangi Semua Pose dari Awal
                    </button>

                    <button type="button"
                            x-show="phase === 'done'"
                            @click="submitForm()"
                            :disabled="submitting"
                            class="w-full py-3.5 px-6 rounded-2xl bg-brand-primary hover:bg-brand-primary-hover text-white font-black text-sm shadow-punch disabled:opacity-60 disabled:cursor-not-allowed transition-all">
                        <span x-show="!submitting" class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Simpan & Setujui Wajah Siswa
                        </span>
                        <span x-show="submitting" class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 12 16 12 8z"/></svg>
                            Menyimpan ke Server...
                        </span>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Hidden Form -->
    <form id="admin-enrollment-form" action="{{ route('admin.students.face-enrollment.store', $student->id) }}" method="POST" enctype="multipart/form-data" class="hidden">
        @csrf
    </form>

</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/face-api/face-api.js') }}"></script>
<script>
    function adminFaceEnrollment() {
        const ENROLL_STEPS = [
            {
                type: 'front',
                title: 'Hadap Depan',
                icon: '👤',
                instruction: 'Posisikan wajah siswa tegak lurus menghadap kamera di tengah bingkai.',
                promptVoice: 'Silakan hadap lurus ke depan kamera.',
                successVoice: 'Posisi depan sudah sesuai.'
            },
            {
                type: 'blink',
                title: 'Kedip Mata',
                icon: '👁️',
                instruction: 'Minta siswa mengedipkan kedua mata secara wajar untuk deteksi keaslian (liveness).',
                promptVoice: 'Silakan kedipkan kedua mata.',
                successVoice: 'Kedipan mata berhasil.'
            },
            {
                type: 'left',
                title: 'Hadap Kiri',
                icon: '👈',
                instruction: 'Minta siswa menengokkan kepala sedikit ke arah kiri layar (20-30 derajat).',
                promptVoice: 'Silakan menengok sedikit ke kiri.',
                successVoice: 'Hadap kiri berhasil.'
            },
            {
                type: 'right',
                title: 'Hadap Kanan',
                icon: '👉',
                instruction: 'Minta siswa menengokkan kepala sedikit ke arah kanan layar (20-30 derajat).',
                promptVoice: 'Silakan menengok sedikit ke kanan.',
                successVoice: 'Hadap kanan berhasil.'
            },
            {
                type: 'mouth_open',
                title: 'Buka Mulut',
                icon: '😃',
                instruction: 'Minta siswa membuka mulut sebentar atau tersenyum untuk verifikasi biometrik.',
                promptVoice: 'Silakan buka mulut sebentar.',
                successVoice: 'Buka mulut berhasil.'
            },
            {
                type: 'front_final',
                title: 'Hadap Depan Kembali',
                icon: '✨',
                instruction: 'Kembali hadap lurus ke depan kamera untuk konfirmasi akhir.',
                promptVoice: 'Silakan kembali menghadap ke depan.',
                successVoice: 'Wajah berhasil diverifikasi.'
            }
        ];

        return {
            // State Reactive
            steps: ENROLL_STEPS,
            currentStepIndex: 0,
            phase: 'idle', // idle | loading_models | detecting | done
            totalSamples: ENROLL_STEPS.length,
            capturedSamples: [],
            stream: null,
            submitting: false,
            errorMessage: '',
            soundEnabled: true,

            // AI Biometric States
            modelsLoaded: false,
            faceDetected: false,
            multiFaceWarning: false,
            qualityWarningMessage: '',
            stepSatisfied: false,
            stepVerificationStatus: '',
            cameraLiveMessage: 'Mempersiapkan kamera...',

            // Internal Engine (Non-reactive variables)
            _rafId: null,
            _isProcessing: false,
            _lastTickMs: 0,
            _overlayCtx: null,
            _inferCanvas: null,
            _inferCtx: null,
            _stableCount: 0,
            _blinkPhase: 'waiting_closed', // waiting_closed | detected_closed
            _blinkClosedTimestamp: 0,
            _earBaseline: null,
            _earBaselineFrames: [],
            _lastSpokenStep: -1,
            _cachedVoices: [],

            get currentStep() {
                return this.steps[this.currentStepIndex] || this.steps[0];
            },

            async init() {
                if ('speechSynthesis' in window) {
                    this._cachedVoices = window.speechSynthesis.getVoices();
                    window.speechSynthesis.onvoiceschanged = () => {
                        this._cachedVoices = window.speechSynthesis.getVoices();
                    };
                }
                window.addEventListener('beforeunload', () => this._cleanup());
            },

            async loadFaceApiModels() {
                if (this.modelsLoaded) return true;
                this.phase = 'loading_models';
                try {
                    const modelPath = '{{ asset('models') }}';
                    // Muat TinyFace, Landmarks68, dan FaceRecognition
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri(modelPath),
                        faceapi.nets.faceLandmark68Net.loadFromUri(modelPath),
                        faceapi.nets.faceRecognitionNet.loadFromUri(modelPath)
                    ]);
                    this.modelsLoaded = true;
                    return true;
                } catch (e) {
                    console.error('[FaceEnroll] Gagal memuat model:', e);
                    this.errorMessage = 'Gagal memuat modul AI wajah. Pastikan file model tersedia di public/models.';
                    this.phase = 'idle';
                    return false;
                }
            },

            async startEnrollmentProcess() {
                this.errorMessage = '';
                const modelsOk = await this.loadFaceApiModels();
                if (!modelsOk) return;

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
                    if (video.readyState < 1) {
                        await new Promise((res) => { video.onloadedmetadata = res; });
                    }
                    await video.play();

                    // Buat inference canvas khusus (320px) dengan willReadFrequently: true
                    // untuk kecepatan inferensi CPU maksimal dan hilangkan warning Canvas2D
                    if (!this._inferCanvas) {
                        this._inferCanvas = document.createElement('canvas');
                    }
                    const vw = video.videoWidth || 640;
                    const vh = video.videoHeight || 480;
                    const scale = 320 / vw;
                    this._inferCanvas.width = 320;
                    this._inferCanvas.height = Math.round(vh * scale);
                    this._inferCtx = this._inferCanvas.getContext('2d', { willReadFrequently: true });

                    const overlay = this.$refs.overlay;
                    this._overlayCtx = overlay.getContext('2d');

                    this.phase = 'detecting';
                    this.cameraLiveMessage = '🟢 Kamera siap — mendeteksi wajah...';
                    this.currentStepIndex = 0;
                    this.capturedSamples = [];
                    this._lastSpokenStep = -1;
                    this._earBaseline = null;
                    this._earBaselineFrames = [];

                    this._startCurrentStepGuidance();
                    this._startDetectionLoop();

                } catch (err) {
                    if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                        this.errorMessage = 'Izin kamera ditolak. Mohon berikan izin webcam di browser lalu muat ulang halaman.';
                    } else if (err.name === 'NotFoundError') {
                        this.errorMessage = 'Kamera tidak ditemukan. Pastikan perangkat webcam terhubung.';
                    } else {
                        this.errorMessage = 'Gagal mengakses kamera: ' + err.message;
                    }
                    console.error('[FaceEnroll] Camera error:', err);
                    this.phase = 'idle';
                }
            },

            _startCurrentStepGuidance() {
                this.stepSatisfied = false;
                this.stepVerificationStatus = '';
                this._stableCount = 0;
                this._blinkPhase = 'waiting_closed';
                this._blinkClosedTimestamp = 0;

                const step = this.currentStep;
                if (this._lastSpokenStep !== this.currentStepIndex) {
                    this._speak(step.promptVoice);
                    this._lastSpokenStep = this.currentStepIndex;
                }
            },

            _startDetectionLoop() {
                if (this._rafId) {
                    cancelAnimationFrame(this._rafId);
                }

                const INTERVAL_MS = 50; // ~20 FPS inferensi cepat & responsif
                const video = this.$refs.video;
                const overlay = this.$refs.overlay;

                const runLoop = async (timestamp) => {
                    if (this.phase === 'done' || this.phase === 'idle') {
                        return;
                    }

                    this._rafId = requestAnimationFrame(runLoop);

                    // Skip jika inferensi sebelumnya belum selesai atau interval belum tercapai
                    if (this._isProcessing) return;
                    if (timestamp - this._lastTickMs < INTERVAL_MS) return;
                    if (video.readyState < 2 || video.videoWidth === 0) return;

                    this._lastTickMs = timestamp;
                    this._isProcessing = true;

                    // Sinkronisasi ukuran canvas overlay dengan video asli
                    if (overlay.width !== video.videoWidth || overlay.height !== video.videoHeight) {
                        overlay.width = video.videoWidth;
                        overlay.height = video.videoHeight;
                    }

                    // Gambar video ke canvas inferensi resolusi optimal (320px)
                    this._inferCtx.drawImage(video, 0, 0, this._inferCanvas.width, this._inferCanvas.height);

                    try {
                        // Deteksi wajah + landmark dari canvas inferensi
                        const rawDetections = await faceapi.detectAllFaces(
                            this._inferCanvas,
                            new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.38 })
                        ).withFaceLandmarks();

                        // Skalakan hasil deteksi kembali ke dimensi video asli untuk overlay & kualitas
                        const detections = faceapi.resizeResults(rawDetections, {
                            width: video.videoWidth,
                            height: video.videoHeight
                        });

                        this._handleDetections(detections, overlay, video);

                    } catch (err) {
                        if (err && err.message && !err.message.includes('cancel')) {
                            console.warn('[FaceEnroll] Frame warning:', err.message);
                        }
                    } finally {
                        this._isProcessing = false;
                    }
                };

                this._rafId = requestAnimationFrame(runLoop);
            },

            _handleDetections(detections, overlay, video) {
                this._overlayCtx.clearRect(0, 0, overlay.width, overlay.height);

                if (detections.length === 0) {
                    this.faceDetected = false;
                    this.multiFaceWarning = false;
                    this.qualityWarningMessage = '';
                    this.cameraLiveMessage = 'Wajah tidak terdeteksi di kamera';
                    this.stepVerificationStatus = '';
                    return;
                }

                if (detections.length > 1) {
                    this.faceDetected = true;
                    this.multiFaceWarning = true;
                    this.qualityWarningMessage = 'Pastikan hanya 1 siswa di depan kamera';
                    this.cameraLiveMessage = '⚠️ Terdeteksi lebih dari 1 wajah!';
                    this.stepVerificationStatus = 'Harap 1 orang saja';
                    faceapi.draw.drawFaceLandmarks(overlay, detections);
                    return;
                }

                // Tepat 1 wajah
                this.faceDetected = true;
                this.multiFaceWarning = false;

                const det = detections[0];
                const detectionBox = det.detection && det.detection.box;
                const landmarks = det.landmarks;

                if (!detectionBox || !landmarks || !landmarks.positions || landmarks.positions.length < 68) {
                    this.cameraLiveMessage = '🔵 Membaca fitur wajah...';
                    return;
                }

                // Gambar landmark pada canvas overlay
                faceapi.draw.drawFaceLandmarks(overlay, det);

                // Validasi kualitas wajah (jarak & posisi tengah)
                const qualityOk = this._checkFaceQuality(detectionBox, video.videoWidth, video.videoHeight);
                if (!qualityOk) {
                    return;
                }

                // Proses liveness step secara otomatis
                this._processBiometricStep(landmarks);
            },

            _checkFaceQuality(box, vw, vh) {
                if (!box || typeof box.width !== 'number') {
                    this.qualityWarningMessage = '';
                    return true;
                }

                // Jarak wajah (minimal 10% lebar frame, maksimal 75%)
                if (box.width < vw * 0.10) {
                    this.qualityWarningMessage = 'Wajah terlalu jauh, silakan mendekat ke kamera';
                    return false;
                }
                if (box.width > vw * 0.75) {
                    this.qualityWarningMessage = 'Wajah terlalu dekat, silakan mundur sedikit';
                    return false;
                }

                // Posisi wajah (tengah frame dengan toleransi 30%)
                const boxCenterX = box.x + box.width / 2;
                const frameCenterX = vw / 2;
                if (Math.abs(boxCenterX - frameCenterX) > vw * 0.30) {
                    this.qualityWarningMessage = 'Posisikan wajah siswa di tengah bingkai';
                    return false;
                }

                this.qualityWarningMessage = '';
                return true;
            },

            _processBiometricStep(landmarks) {
                if (this.stepSatisfied || this.phase !== 'detecting') return;

                const step = this.currentStep;
                const pts = landmarks.positions;

                // 1. EAR (Eye Aspect Ratio)
                const leftEAR = this._calcEAR(pts.slice(36, 42));
                const rightEAR = this._calcEAR(pts.slice(42, 48));
                const avgEAR = (leftEAR + rightEAR) / 2.0;

                // Kalibrasi adaptif resting EAR pada posisi depan
                if (this._earBaseline === null && (step.type === 'front' || step.type === 'front_final')) {
                    this._earBaselineFrames.push(avgEAR);
                    if (this._earBaselineFrames.length >= 10) {
                        const sorted = [...this._earBaselineFrames].sort((a, b) => a - b);
                        this._earBaseline = sorted[Math.floor(sorted.length * 0.70)]; // 70th percentile
                    }
                }

                // Ambang batas mata terbuka & tertutup
                const baseline = this._earBaseline || 0.28;
                const EAR_OPEN = Math.max(0.20, baseline * 0.80);
                const EAR_CLOSED = Math.min(0.20, baseline * 0.60);

                // 2. Yaw Ratio (Rasio jarak hidung ke pipi kiri vs kanan)
                const leftJawX = pts[0].x;
                const rightJawX = pts[16].x;
                const noseX = pts[30].x;
                const distLeft = Math.abs(noseX - leftJawX);
                const distRight = Math.abs(rightJawX - noseX);
                const yawRatio = distLeft / (distRight + 0.001);

                // 3. MAR (Mouth Aspect Ratio)
                const mouthHeight = Math.hypot(pts[62].x - pts[66].x, pts[62].y - pts[66].y);
                const mouthWidth = Math.hypot(pts[60].x - pts[64].x, pts[60].y - pts[64].y);
                const MAR = mouthHeight / (mouthWidth + 0.001);

                let isFulfilled = false;

                if (step.type === 'front' || step.type === 'front_final') {
                    // Posisi depan: simetris yaw & mata terbuka
                    if (yawRatio >= 0.70 && yawRatio <= 1.42 && avgEAR >= EAR_OPEN) {
                        this._stableCount++;
                        this.cameraLiveMessage = '✓ Posisi depan pas. Tahan...';
                        this.stepVerificationStatus = 'Tahan posisi...';
                        if (this._stableCount >= 3) {
                            isFulfilled = true;
                        }
                    } else {
                        this._stableCount = 0;
                        this.cameraLiveMessage = 'Posisikan siswa tegak lurus menghadap kamera';
                    }
                } else if (step.type === 'blink') {
                    // Liveness blink: transisi OPEN -> CLOSED -> OPEN
                    if (this._blinkPhase === 'waiting_closed') {
                        if (avgEAR <= EAR_CLOSED) {
                            this._blinkPhase = 'detected_closed';
                            this._blinkClosedTimestamp = Date.now();
                            this.cameraLiveMessage = 'Kedipan terdeteksi, buka mata kembali...';
                            this.stepVerificationStatus = 'Buka mata kembali';
                        } else {
                            this.cameraLiveMessage = 'Silakan kedipkan kedua mata secara wajar';
                        }
                    } else if (this._blinkPhase === 'detected_closed') {
                        // Jika mata terbuka kembali
                        if (avgEAR >= EAR_OPEN) {
                            this.cameraLiveMessage = '✓ Kedipan berhasil!';
                            this.stepVerificationStatus = 'Kedipan terverifikasi';
                            isFulfilled = true;
                        } else if (Date.now() - this._blinkClosedTimestamp > 2500) {
                            // Reset jika mata tertutup terlalu lama (bukan kedipan wajar)
                            this._blinkPhase = 'waiting_closed';
                            this.cameraLiveMessage = 'Silakan kedipkan mata secara wajar';
                        }
                    }
                } else if (step.type === 'left') {
                    // Layar cermin: tengok kiri fisik = hidung ke kanan raw = yawRatio >= 1.28
                    if (yawRatio >= 1.28) {
                        this._stableCount++;
                        this.cameraLiveMessage = '✓ Hadap kiri terdeteksi!';
                        this.stepVerificationStatus = 'Terverifikasi';
                        if (this._stableCount >= 2) {
                            isFulfilled = true;
                        }
                    } else {
                        this._stableCount = 0;
                        this.cameraLiveMessage = 'Minta siswa menengok sedikit ke kiri';
                    }
                } else if (step.type === 'right') {
                    // Layar cermin: tengok kanan fisik = hidung ke kiri raw = yawRatio <= 0.76
                    if (yawRatio <= 0.76) {
                        this._stableCount++;
                        this.cameraLiveMessage = '✓ Hadap kanan terdeteksi!';
                        this.stepVerificationStatus = 'Terverifikasi';
                        if (this._stableCount >= 2) {
                            isFulfilled = true;
                        }
                    } else {
                        this._stableCount = 0;
                        this.cameraLiveMessage = 'Minta siswa menengok sedikit ke kanan';
                    }
                } else if (step.type === 'mouth_open') {
                    if (MAR >= 0.26) {
                        this._stableCount++;
                        this.cameraLiveMessage = '✓ Buka mulut terdeteksi!';
                        this.stepVerificationStatus = 'Terverifikasi';
                        if (this._stableCount >= 2) {
                            isFulfilled = true;
                        }
                    } else {
                        this._stableCount = 0;
                        this.cameraLiveMessage = 'Minta siswa membuka mulut sebentar atau tersenyum';
                    }
                }

                if (isFulfilled) {
                    this.stepSatisfied = true;
                    this._captureCurrentPoseAndDescriptor();
                }
            },

            _calcEAR(eye) {
                const p1 = eye[0], p2 = eye[1], p3 = eye[2], p4 = eye[3], p5 = eye[4], p6 = eye[5];
                const d1 = Math.hypot(p2.x - p6.x, p2.y - p6.y);
                const d2 = Math.hypot(p3.x - p5.x, p3.y - p5.y);
                const d3 = Math.hypot(p1.x - p4.x, p1.y - p4.y);
                return (d1 + d2) / (2.0 * (d3 + 0.001));
            },

            forceCaptureCurrentStep() {
                if (this.phase === 'detecting' && !this.stepSatisfied) {
                    this.stepSatisfied = true;
                    this._captureCurrentPoseAndDescriptor();
                }
            },

            async _captureCurrentPoseAndDescriptor() {
                const video = this.$refs.video;
                const canvas = this.$refs.captureCanvas;

                if (!video || video.readyState < 2 || video.videoWidth === 0) {
                    this.stepSatisfied = false;
                    return;
                }

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                // Ekstraksi 128-d descriptor riil dari foto resolusi penuh
                let descriptor = null;
                try {
                    const detWithDesc = await faceapi.detectSingleFace(
                        canvas,
                        new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.38 })
                    ).withFaceLandmarks().withFaceDescriptor();

                    if (detWithDesc && detWithDesc.descriptor) {
                        descriptor = Array.from(detWithDesc.descriptor);
                    }
                } catch (e) {
                    console.warn('[FaceEnroll] Ekstraksi descriptor:', e.message);
                }

                canvas.toBlob((blob) => {
                    if (!blob || blob.size < 3000) {
                        this.stepSatisfied = false;
                        return;
                    }

                    const preview = URL.createObjectURL(blob);
                    const stepObj = this.currentStep;

                    this.capturedSamples[this.currentStepIndex] = {
                        blob,
                        preview,
                        type: stepObj.type,
                        title: stepObj.title,
                        descriptor: descriptor
                    };

                    this._speak(stepObj.successVoice);

                    setTimeout(() => {
                        if (this.currentStepIndex + 1 < this.steps.length) {
                            this.currentStepIndex++;
                            this._startCurrentStepGuidance();
                        } else {
                            this._finishAllSteps();
                        }
                    }, 350);

                }, 'image/jpeg', 0.90);
            },

            _finishAllSteps() {
                this.phase = 'done';
                this._stopDetectionLoop();
                this._speak('Seluruh sampel biometrik berhasil diverifikasi. Menyimpan data wajah.');
                setTimeout(() => {
                    this.submitForm();
                }, 800);
            },

            _stopDetectionLoop() {
                if (this._rafId) {
                    cancelAnimationFrame(this._rafId);
                    this._rafId = null;
                }
                this._isProcessing = false;
            },

            _cleanup() {
                this._stopDetectionLoop();
                if (this.stream) {
                    this.stream.getTracks().forEach(t => t.stop());
                    this.stream = null;
                    if (this.$refs.video) this.$refs.video.srcObject = null;
                }
                if ('speechSynthesis' in window) {
                    window.speechSynthesis.cancel();
                }
            },

            resetCapture() {
                this._cleanup();
                this.capturedSamples.forEach(s => {
                    if (s && s.preview) URL.revokeObjectURL(s.preview);
                });
                this.capturedSamples = [];
                this.currentStepIndex = 0;
                this.phase = 'idle';
                this.errorMessage = '';
                this._lastSpokenStep = -1;
                this._earBaseline = null;
                this._earBaselineFrames = [];
                this.cameraLiveMessage = 'Mempersiapkan kamera...';
                this.faceDetected = false;
                this.multiFaceWarning = false;
                this.qualityWarningMessage = '';
                this.stepSatisfied = false;
                this.stepVerificationStatus = '';
            },

            _speak(text) {
                if (!this.soundEnabled || !('speechSynthesis' in window)) return;
                try {
                    window.speechSynthesis.cancel();
                    const utterance = new SpeechSynthesisUtterance(text);
                    utterance.lang = 'id-ID';
                    utterance.rate = 1.05;
                    utterance.pitch = 1.0;

                    const idVoice = this._cachedVoices.find(v => v.lang === 'id-ID' || v.lang.startsWith('id'));
                    if (idVoice) utterance.voice = idVoice;

                    window.speechSynthesis.speak(utterance);
                } catch (e) {
                    // Speech async best-effort
                }
            },

            toggleSound() {
                this.soundEnabled = !this.soundEnabled;
            },

            async submitForm() {
                const validSamples = this.capturedSamples.filter(Boolean);
                if (validSamples.length < this.totalSamples) {
                    this.errorMessage = 'Sampel biometrik belum lengkap (' + validSamples.length + '/' + this.totalSamples + ').';
                    return;
                }

                this.submitting = true;
                this.errorMessage = '';

                try {
                    const form = document.getElementById('admin-enrollment-form');
                    const formData = new FormData(form);

                    validSamples.forEach((sample, idx) => {
                        const file = new File([sample.blob], `sample_${sample.type}.jpg`, { type: 'image/jpeg' });
                        formData.append(`samples[${idx}][image]`, file);
                        formData.append(`samples[${idx}][type]`, sample.type);
                        if (sample.descriptor && sample.descriptor.length === 128) {
                            formData.append(`samples[${idx}][descriptor]`, JSON.stringify(sample.descriptor));
                        }
                    });

                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json, text/html',
                        },
                        body: formData,
                        redirect: 'follow',
                    });

                    if (response.redirected || response.status === 200 || response.status === 302) {
                        window.location.href = response.url || '{{ route('admin.students.show', $student->id) }}';
                        return;
                    }

                    const contentType = response.headers.get('content-type') || '';
                    if (contentType.includes('application/json')) {
                        const data = await response.json();
                        if (data.errors || data.message) {
                            const msgs = data.errors
                                ? Object.values(data.errors).flat().join(', ')
                                : data.message;
                            this.errorMessage = 'Gagal: ' + msgs;
                            this.submitting = false;
                            return;
                        }
                    }

                    window.location.href = '{{ route('admin.students.show', $student->id) }}';

                } catch (err) {
                    this.errorMessage = 'Gagal menyimpan sampel biometrik: ' + err.message;
                    this.submitting = false;
                }
            }
        };
    }
</script>
@endpush
