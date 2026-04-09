<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ujian CBT - SiMATA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .animate-\[fadeIn_0\.2s_ease-out\] { animation: fadeIn 0.2s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        @if($exam->strict_mode)
        .no-select {
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            -khtml-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        @endif
    </style>
</head>
<body class="bg-[#eef2f6] font-sans antialiased overflow-hidden {{ $exam->strict_mode ? 'no-select' : '' }}" 
      @if($exam->strict_mode) oncontextmenu="return false;" oncopy="return false;" oncut="return false;" onpaste="return false;" @endif>
    
    <div class="h-screen flex flex-col" x-data="cbtEngine()">
        
        {{-- Fullscreen Overlay --}}
        <div x-show="!isFullscreen" x-cloak class="fixed inset-0 z-[100] bg-slate-900 flex flex-col items-center justify-center text-white">
            <svg class="w-20 h-20 text-blue-500 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5"/></svg>
            <h2 class="text-3xl font-black mb-2">Mode Ujian Layar Penuh</h2>
            <p class="text-gray-400 mb-8 max-w-md text-center">Untuk menjaga integritas CBT, sistem mewajibkan Anda masuk ke mode layar penuh sebelum mulai ujian.</p>
            <button @click="enterFullscreen()" class="px-8 py-4 bg-blue-600 hover:bg-blue-500 rounded-lg font-bold shadow-xl shadow-blue-600/20 text-lg transition uppercase tracking-wide">
                Masuk Ujian Sekarang
            </button>
        </div>

        {{-- CAT BKN Style Header --}}
        <div class="bg-[#1e3a8a] text-white p-4 shadow-md shrink-0 flex flex-col md:flex-row items-center justify-between border-b-4 border-amber-400">
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex w-12 h-12 bg-white rounded-lg items-center justify-center">
                    <svg class="w-8 h-8 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold uppercase tracking-wide">Computer Assisted Test</h1>
                    <p class="text-sm text-blue-200 mt-0.5">{{ $exam->title }}</p>
                </div>
            </div>
            <div class="flex items-center gap-6 mt-3 md:mt-0">
                <div class="text-right">
                    <p class="font-bold text-lg uppercase">{{ auth()->user()->student->name }}</p>
                    <p class="text-xs text-blue-200">Nomor Peserta: {{ auth()->user()->student->nisn }}</p>
                </div>
            </div>
        </div>

        {{-- Main CAT Area --}}
        <div class="flex-1 flex flex-col lg:flex-row overflow-hidden">
            
            {{-- Left Area: Soal --}}
            <div class="flex-1 flex flex-col overflow-y-auto bg-white m-4 rounded shadow">
                <template x-for="(answer, index) in answers" :key="answer.id">
                    <div x-show="currentIndex === index" x-cloak class="flex flex-col h-full animate-[fadeIn_0.2s_ease-out]">
                        
                        {{-- Top Bar of Question --}}
                        <div class="bg-gray-100 px-6 py-3 border-b border-gray-200 flex justify-between items-center shrink-0">
                            <span class="font-bold text-gray-700 bg-white px-3 py-1 border border-gray-300 rounded shadow-sm text-sm">
                                SOAL NOMOR : <span class="text-lg text-blue-700 ml-1" x-text="index + 1"></span>
                            </span>
                            <div class="text-xs font-bold w-32 flex justify-end">
                                <span x-show="answer.is_saved" x-cloak class="text-emerald-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Jawaban Disimpan
                                </span>
                                <span x-show="answer.is_saving" x-cloak class="text-amber-600 flex items-center gap-1 animate-pulse">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Menyimpan...
                                </span>
                            </div>
                        </div>

                        {{-- Question Content --}}
                        <div class="p-6 md:p-8 flex-1 overflow-y-auto text-base text-black">
                            <div class="leading-relaxed mb-6 font-medium text-justify prose prose-sm max-w-none" x-html="answer.question.text"></div>
                            
                            <template x-if="answer.question.image">
                                <img :src="'/storage/' + answer.question.image" alt="gambar soal" class="max-h-64 border border-gray-300 mb-8 max-w-full rounded shadow-sm p-1">
                            </template>

                            {{-- Options --}}
                            <div class="space-y-4 max-w-4xl">
                                <template x-for="opt in ['A','B','C','D','E']" :key="opt">
                                    <template x-if="answer.question['option_' + opt.toLowerCase()]">
                                        <label class="flex items-start cursor-pointer group">
                                            <div class="flex items-center h-5 mt-1 mr-4">
                                                <input type="radio" :name="'question_'+answer.id" :value="opt" x-model="answer.answer" @change="saveAnswer(index)" class="w-5 h-5 text-blue-600 border-gray-400 focus:ring-blue-500 cursor-pointer">
                                            </div>
                                            <div class="flex-1 border p-3 rounded bg-gray-50 group-hover:bg-blue-50 transition"
                                                 :class="answer.answer === opt ? 'border-blue-500 bg-blue-50 ring-1 ring-blue-500' : 'border-gray-200'">
                                                <span class="font-bold text-black" x-text="opt + '. '"></span>
                                                <span class="text-black" x-text="answer.question['option_' + opt.toLowerCase()]"></span>
                                            </div>
                                        </label>
                                    </template>
                                </template>
                            </div>
                        </div>

                        {{-- Bottom Navigation --}}
                        <div class="bg-gray-100 p-4 border-t border-gray-300 flex items-center justify-between shrink-0">
                            <button @click="prevQuestion()" :disabled="currentIndex === 0" class="flex items-center gap-2 px-6 py-2.5 bg-gray-500 text-white rounded font-bold hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed shadow transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Soal Sebelumnya
                            </button>
                            <button @click="nextQuestion()" :disabled="currentIndex === answers.length - 1" class="flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white rounded font-bold hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed shadow transition">
                                Soal Selanjutnya <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Right Area: Panel Timer & Grid --}}
            <div class="w-full lg:w-80 flex flex-col m-4 mt-0 lg:mt-4 lg:ml-0 overflow-hidden shrink-0 gap-4">
                
                {{-- Timer Panel --}}
                <div class="bg-white rounded shadow text-center p-4 border-t-4 border-rose-500">
                    <p class="text-xs font-bold text-gray-500 uppercase mb-1 tracking-wider">Sisa Waktu</p>
                    <div class="text-3xl font-black tabular-nums tracking-widest" :class="remainingSeconds < 300 ? 'text-rose-600 animate-pulse' : 'text-gray-800'" x-text="timerDisplay">--:--:--</div>
                </div>

                {{-- Navigasi Panel --}}
                <div class="bg-white rounded shadow flex-1 flex flex-col overflow-hidden">
                    <div class="bg-gray-100 p-3 border-b border-gray-200 text-center font-bold text-sm text-gray-700 uppercase">
                        Navigasi Soal
                    </div>
                    
                    <div class="p-4 flex-1 overflow-y-auto">
                        <div class="grid grid-cols-5 gap-2">
                            <template x-for="(ans, idx) in answers" :key="idx">
                                <button @click="goToQuestion(idx)"
                                        class="w-full aspect-square rounded font-bold text-sm flex items-center justify-center transition border border-gray-300"
                                        :class="[
                                            currentIndex === idx ? 'ring-2 ring-offset-1 ring-blue-500' : '',
                                            ans.answer 
                                                ? 'bg-emerald-500 text-white border-emerald-600' 
                                                : (currentIndex === idx ? 'bg-blue-50 text-blue-900 border-blue-400' : 'bg-white text-gray-600 hover:bg-gray-100')
                                        ]" x-text="idx + 1"></button>
                            </template>
                        </div>
                        
                        <div class="mt-6 flex flex-col gap-2 text-xs font-medium text-gray-600">
                            <div class="flex items-center gap-2"><div class="w-4 h-4 bg-emerald-500 border border-emerald-600 rounded-sm"></div> Sudah Dijawab</div>
                            <div class="flex items-center gap-2"><div class="w-4 h-4 bg-white border border-gray-300 rounded-sm"></div> Belum Dijawab</div>
                            <div class="flex items-center gap-2"><div class="w-4 h-4 bg-white border border-blue-500 ring-2 ring-offset-1 ring-blue-500 rounded-sm"></div> Posisi Saat Ini</div>
                        </div>
                    </div>

                    <div class="p-4 border-t border-gray-200 bg-gray-50">
                        <button @click="showFinishModal = true" class="w-full py-3 bg-rose-600 hover:bg-rose-700 text-white rounded font-bold shadow uppercase tracking-wide text-sm transition">
                            Selesai Ujian
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Finish Modal --}}
        <div x-show="showFinishModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showFinishModal = false"></div>
            <div class="relative bg-white rounded-lg shadow-2xl w-full max-w-md overflow-hidden text-center" x-transition>
                <div class="bg-rose-600 p-4">
                    <svg class="w-10 h-10 text-white mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Selesai</h3>
                    <div class="mb-6">
                        <template x-if="answers.filter(a => !a.answer).length > 0">
                            <div class="bg-amber-100 text-amber-800 p-3 rounded border border-amber-300 text-sm font-bold mt-4">
                                Masih ada <span x-text="answers.filter(a => !a.answer).length" class="text-amber-900 font-black"></span> soal yang BELUM dijawab!
                            </div>
                        </template>
                        <template x-if="answers.filter(a => !a.answer).length === 0">
                            <p class="text-gray-600 text-sm">Semua soal telah dijawab. Apakah Anda yakin ingin mengakhiri sesi ujian ini? Jawaban tidak dapat diubah setelah diselesaikan.</p>
                        </template>
                    </div>

                    <form action="{{ route('student.exams.finish', $session->id) }}" method="POST" class="flex gap-3">
                        @csrf
                        <button type="button" @click="showFinishModal = false" class="flex-1 px-4 py-2.5 text-gray-700 bg-gray-200 hover:bg-gray-300 rounded font-bold transition">Batal</button>
                        <button type="submit" class="flex-1 px-4 py-2.5 bg-rose-600 text-white hover:bg-rose-700 rounded font-bold shadow transition">Ya, Selesai</button>
                    </form>
                </div>
            </div>
        </div>

        </form>

        {{-- Violation Modal --}}
        <div x-show="showViolationModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-rose-900/90 backdrop-blur-md"></div>
            <div class="relative bg-white rounded-lg shadow-2xl w-full max-w-lg overflow-hidden text-center" x-transition>
                <div class="bg-rose-600 p-6">
                    <svg class="w-16 h-16 text-white mx-auto animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="p-10">
                    <h3 class="text-3xl font-black text-rose-600 mb-4 uppercase italic">Peringatan Pelanggaran!</h3>
                    <p class="text-gray-700 text-lg mb-6 leading-relaxed">
                        Anda terdeteksi melakukan tindakan yang dilarang (keluar layar/pindah tab). 
                        Pelanggaran Anda saat ini: <span class="bg-rose-100 text-rose-700 px-3 py-1 rounded-full font-black text-xl" x-text="violationCount"></span> / <span class="font-bold" x-text="maxViolations"></span>
                    </p>
                    <div class="bg-amber-50 border-l-4 border-amber-500 p-4 mb-8 text-left">
                        <p class="text-amber-800 text-sm font-medium">Batas maksimal pelanggaran ujian ini adalah <span x-text="maxViolations"></span> kali. Jika terlampaui, sistem akan <b>menghentikan ujian Anda secara otomatis</b>.</p>
                    </div>

                    <button @click="showViolationModal = false; enterFullscreen()" class="w-full px-8 py-4 bg-gray-900 text-white rounded-xl font-bold text-lg hover:bg-black transition shadow-xl uppercase tracking-widest">
                        Saya Mengerti, Kembali ke Ujian
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .animate-\[fadeIn_0\.2s_ease-out\] { animation: fadeIn 0.2s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>

    <script>
    function cbtEngine() {
        return {
            answers: @json($answers),
            currentIndex: 0,
            endTime: new Date("{{ $endTime->toIso8601String() }}").getTime(),
            remainingSeconds: 0,
            timerDisplay: '--:--:--',
            timerInterval: null,
            showFinishModal: false,
            isFullscreen: false,
            isStrictMode: {{ $exam->strict_mode ? 'true' : 'false' }},
            maxViolations: {{ $exam->max_violations ?? 1 }},
            violationCount: 0,
            showViolationModal: false,

            init() {
                this.answers = this.answers.map(a => ({...a, is_saving: false, is_saved: !!a.answer}));
                this.updateTimer();
                this.timerInterval = setInterval(() => this.updateTimer(), 1000);

                // Listener Fullscreen
                document.addEventListener('fullscreenchange', () => {
                    this.isFullscreen = !!document.fullscreenElement;
                    if (this.isStrictMode && !this.isFullscreen && this.remainingSeconds > 0) {
                        this.triggerViolation("Anda keluar dari mode layar penuh!");
                    }
                });

                // Listener Tab Switch/Minimize
                if (this.isStrictMode) {
                    document.addEventListener('visibilitychange', () => {
                        if (document.hidden && this.remainingSeconds > 0) {
                            this.triggerViolation("Anda terdeteksi meninggalkan halaman ujian!");
                        }
                    });
                }
            },

            async triggerViolation(msg) {
                this.violationCount++;
                this.showViolationModal = true;
                
                try {
                    const response = await fetch("{{ route('student.exams.report-violation', $session->id) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    
                    const data = await response.json();
                    if (data.finished) {
                        alert("Batas pelanggaran terlampaui. Ujian Anda dihentikan otomatis.");
                        window.location.href = "{{ route('student.exams.index') }}";
                    }
                } catch (e) {
                    console.error("Gagal melapor pelanggaran", e);
                    // Fallback local check
                    if (this.violationCount >= this.maxViolations) {
                        document.getElementById('autoFinishForm').submit();
                    }
                }
            },

            updateTimer() {
                const now = new Date().getTime();
                let diff = Math.floor((this.endTime - now) / 1000);
                
                if (diff <= 0) {
                    clearInterval(this.timerInterval);
                    this.timerDisplay = '00:00:00';
                    this.remainingSeconds = 0;
                    document.getElementById('autoFinishForm').submit();
                    return;
                }

                this.remainingSeconds = diff;
                
                const h = Math.floor(diff / 3600);
                const m = Math.floor((diff % 3600) / 60);
                const s = diff % 60;
                
                this.timerDisplay = 
                    (h > 0 ? String(h).padStart(2, '0') + ':' : '') + 
                    String(m).padStart(2, '0') + ':' + 
                    String(s).padStart(2, '0');
            },

            nextQuestion() {
                if (this.currentIndex < this.answers.length - 1) this.currentIndex++;
            },

            prevQuestion() {
                if (this.currentIndex > 0) this.currentIndex--;
            },

            goToQuestion(idx) {
                this.currentIndex = idx;
            },

            async saveAnswer(idx) {
                const ans = this.answers[idx];
                ans.is_saving = true;
                ans.is_saved = false;

                try {
                    const response = await fetch("{{ route('student.exams.update-answer', $session->id) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            answer_id: ans.id,
                            answer: ans.answer
                        })
                    });

                    if (response.ok) {
                        const data = await response.json();
                        if (data.success) {
                            ans.is_saved = true;
                        } else {
                            alert(data.message || 'Gagal menyimpan jawaban');
                        }
                    } else {
                        alert('Terjadi kesalahan jaringan.');
                    }
                } catch (error) {
                    console.error('Error saving answer:', error);
                } finally {
                    ans.is_saving = false;
                }
            },

            enterFullscreen() {
                const elem = document.documentElement;
                if (elem.requestFullscreen) {
                    elem.requestFullscreen();
                } else if (elem.webkitRequestFullscreen) { /* Safari */
                    elem.webkitRequestFullscreen();
                } else if (elem.msRequestFullscreen) { /* IE11 */
                    elem.msRequestFullscreen();
                }
            }
        }
    }
    </script>
</body>
</html>
