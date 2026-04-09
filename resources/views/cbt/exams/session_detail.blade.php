<x-app-layout>
    <div class="space-y-6">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('exams.index') }}" class="hover:text-primary-600 font-medium transition">Jadwal Ujian</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('exams.show', $session->exam_id) }}" class="hover:text-primary-600 font-medium transition">{{ $session->exam->title }}</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-800 font-bold">Detail Jawaban</span>
        </div>

        {{-- Student Info Card --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-primary-100 text-primary-700 flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-extrabold text-gray-800">{{ $session->student->name ?? '-' }}</h2>
                        <p class="text-sm text-gray-500">NISN: {{ $session->student->nisn ?? '-' }} • Kelas: {{ $session->student->classRoom->name ?? '-' }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            Mulai: {{ $session->start_time?->format('d M Y, H:i') ?? '-' }} |
                            Selesai: {{ $session->end_time?->format('H:i') ?? '-' }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    @php
                        $totalQ    = $session->answers->count();
                        $correct   = $session->answers->where('is_correct', true)->count();
                        $wrong     = $totalQ - $correct;
                        $score     = $session->score ?? 0;
                    @endphp
                    <div class="text-center">
                        <p class="text-4xl font-black {{ $score >= 75 ? 'text-emerald-600' : 'text-rose-600' }}">{{ number_format($score, 0) }}</p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nilai</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-black text-emerald-600">{{ $correct }}</p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Benar</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-black text-rose-600">{{ $wrong }}</p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Salah</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-black text-gray-800">{{ $totalQ }}</p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total</p>
                    </div>
                </div>
            </div>

            {{-- Score bar --}}
            <div class="mt-6">
                <div class="flex items-center justify-between text-xs font-bold text-gray-500 mb-2">
                    <span>Progress Jawaban Benar</span>
                    <span>{{ $totalQ > 0 ? number_format(($correct/$totalQ)*100, 0) : 0 }}%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-3">
                    <div class="h-3 rounded-full {{ $score >= 75 ? 'bg-emerald-500' : 'bg-rose-500' }} transition-all"
                         style="width: {{ $totalQ > 0 ? ($correct/$totalQ)*100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        {{-- Answers List --}}
        <div class="space-y-4">
            @forelse($session->answers as $i => $answer)
            <div class="bg-white rounded-2xl border {{ $answer->is_correct ? 'border-emerald-200' : 'border-rose-200' }} shadow-sm overflow-hidden">
                <div class="flex items-center gap-4 px-6 py-3 {{ $answer->is_correct ? 'bg-emerald-50' : 'bg-rose-50' }} border-b {{ $answer->is_correct ? 'border-emerald-100' : 'border-rose-100' }}">
                    <div class="w-8 h-8 rounded-xl {{ $answer->is_correct ? 'bg-emerald-500' : 'bg-rose-500' }} text-white font-black text-sm flex items-center justify-center">
                        {{ $i + 1 }}
                    </div>
                    <span class="flex-1 text-sm font-bold {{ $answer->is_correct ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ $answer->is_correct ? '✓ Benar' : '✗ Salah' }}
                    </span>
                    <div class="flex items-center gap-4 text-sm font-bold">
                        <span class="text-gray-500">Jawaban: <span class="{{ $answer->is_correct ? 'text-emerald-700' : 'text-rose-700' }}">{{ $answer->answer ?? '-' }}</span></span>
                        @if(!$answer->is_correct && $answer->question)
                        <span class="text-gray-500">Kunci: <span class="text-emerald-700">{{ $answer->question->correct_answer }}</span></span>
                        @endif
                    </div>
                </div>
                @if($answer->question)
                <div class="p-6">
                    <p class="text-gray-800 font-medium leading-relaxed mb-4">{{ $answer->question->text }}</p>
                    @if($answer->question->image)
                    <img src="{{ asset('storage/'.$answer->question->image) }}" alt="gambar" class="h-28 rounded-xl object-cover mb-4 border border-gray-100">
                    @endif
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach(['A','B','C','D','E'] as $opt)
                        @php $optVal = 'option_'.strtolower($opt); @endphp
                        @if($answer->question->$optVal)
                        <div class="flex items-start gap-2.5 px-3 py-2 rounded-xl
                            {{ $answer->question->correct_answer === $opt ? 'bg-emerald-50 border border-emerald-200' : ($answer->answer === $opt && !$answer->is_correct ? 'bg-rose-50 border border-rose-200' : 'bg-gray-50') }}">
                            <span class="w-5 h-5 rounded-full text-xs font-black flex items-center justify-center flex-shrink-0 mt-0.5
                                {{ $answer->question->correct_answer === $opt ? 'bg-emerald-500 text-white' : ($answer->answer === $opt && !$answer->is_correct ? 'bg-rose-500 text-white' : 'bg-gray-200 text-gray-600') }}">{{ $opt }}</span>
                            <span class="text-sm {{ $answer->question->correct_answer === $opt ? 'text-emerald-800 font-semibold' : 'text-gray-700' }}">{{ $answer->question->$optVal }}</span>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm py-12 text-center">
                <p class="text-gray-400 font-medium">Tidak ada data jawaban.</p>
            </div>
            @endforelse
        </div>

        <div class="flex justify-center pt-4">
            <a href="{{ route('exams.show', $session->exam_id) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 text-white font-bold rounded-2xl hover:bg-primary-700 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Hasil Ujian
            </a>
        </div>
    </div>
</x-app-layout>
