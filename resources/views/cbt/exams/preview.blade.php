<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6 pb-20">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('exams.index') }}" class="hover:text-primary-600 font-medium transition">Jadwal Ujian</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('exams.show', $exam->id) }}" class="hover:text-primary-600 font-medium transition">{{ $exam->title }}</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-800 font-bold">Preview Soal</span>
        </div>

        <div class="bg-amber-50 border border-amber-200 p-4 rounded-2xl flex items-start gap-4">
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-amber-800 uppercase tracking-widest mb-1">Mode Preview (Simulator)</p>
                <p class="text-sm text-amber-700">Ini adalah tampilan pratinjau soal ujian dari perspective siswa. Tidak ada timer dan jawaban tidak akan disimpan ke dalam database.</p>
            </div>
        </div>

        @if($exam->questionBank->questions->isEmpty())
        <div class="bg-white rounded-3xl border border-gray-100 p-12 text-center shadow-sm">
            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-gray-400 font-medium">Bank soal ini masih kosong.</p>
        </div>
        @else
            @foreach($exam->questionBank->questions as $i => $q)
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden mb-6">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-3 border-b border-gray-100 pb-4 mb-6">
                        <span class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-primary-50 text-primary-700 font-extrabold text-sm border border-primary-100">
                            Soal Nomor {{ $i + 1 }}
                        </span>
                        <span class="text-xs text-emerald-500 font-bold ml-auto bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100">Kunci: {{ $q->correct_answer }}</span>
                    </div>

                    <div class="text-lg text-gray-800 font-medium leading-relaxed mb-6">{{ $q->text }}</div>
                    
                    @if($q->image)
                        <img src="{{ asset('storage/'.$q->image) }}" alt="gambar soal" class="max-h-64 rounded-xl border border-gray-200 mb-8 max-w-full">
                    @endif

                    <div class="space-y-3">
                        @foreach(['A','B','C','D','E'] as $opt)
                            @php $optVal = 'option_'.strtolower($opt); @endphp
                            @if($q->$optVal)
                            <div class="flex items-start p-4 rounded-2xl border-2 {{ $q->correct_answer === $opt ? 'border-emerald-500 bg-emerald-50' : 'border-gray-100 bg-gray-50' }} transition">
                                <div class="flex items-center h-5">
                                    <input type="radio" disabled {{ $q->correct_answer === $opt ? 'checked' : '' }} class="w-5 h-5 text-emerald-600 border-gray-300">
                                </div>
                                <div class="ml-4 flex-1">
                                    <span class="block w-6 h-6 rounded border font-black text-xs flex items-center justify-center mb-2 {{ $q->correct_answer === $opt ? 'bg-emerald-500 text-white border-emerald-500' : 'bg-white text-gray-500 border-gray-200' }}">{{ $opt }}</span>
                                    <span class="text-sm font-medium {{ $q->correct_answer === $opt ? 'text-emerald-900 font-bold' : 'text-gray-700' }}">{{ $q->$optVal }}</span>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        @endif

    </div>
</x-app-layout>
