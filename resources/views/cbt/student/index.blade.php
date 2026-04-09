<x-app-layout>
    <div class="max-w-5xl mx-auto space-y-8 py-8">
        {{-- Welcome Section --}}
        <div class="bg-gradient-to-br from-primary-600 to-primary-900 p-8 rounded-3xl text-white relative overflow-hidden shadow-lg">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/3 -translate-x-1/3"></div>
            <div class="relative z-10">
                <p class="text-primary-100 text-sm font-bold uppercase tracking-widest mb-1">Portal Siswa</p>
                <h1 class="text-3xl font-extrabold tracking-tight">Halo, {{ auth()->user()->student->name ?? auth()->user()->name }} 👋</h1>
                <p class="text-primary-100 mt-2 text-sm max-w-lg">
                    Berikut adalah daftar ujian yang tersedia untuk Anda. Pastikan persiapan Anda sudah matang sebelum memulai ujian.
                </p>
            </div>
        </div>

        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3 rounded-2xl text-sm font-medium flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3 rounded-2xl text-sm font-medium flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            {{ session('error') }}
        </div>
        @endif

        <h2 class="text-xl font-extrabold text-gray-800 flex items-center gap-3">
            <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            Ujian Tersedia
        </h2>

        @if($exams->isEmpty())
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm py-20 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-gray-400 font-medium">Belum ada ujian yang tersedia untuk Anda saat ini.</p>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($exams as $exam)
            @php 
                $session = $sessions[$exam->id] ?? null;
                $status = $session ? $session->status : 'available';
                $isTime = (!$exam->start_time || \Carbon\Carbon::now()->gte($exam->start_time)) && (!$exam->end_time || \Carbon\Carbon::now()->lte($exam->end_time));
            @endphp
            <div class="bg-white rounded-3xl border {{ $status === 'started' ? 'border-amber-300 shadow-amber-100' : 'border-gray-100' }} shadow-sm overflow-hidden flex flex-col transition hover:shadow-md">
                <div class="p-6 flex-1">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-primary-50 text-primary-700 border border-primary-100">
                            {{ $exam->questionBank->subject->name ?? '-' }}
                        </span>
                        @if($status === 'started')
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-amber-100 text-amber-700 animate-pulse uppercase tracking-wider">Sedang Dikerjakan</span>
                        @elseif($status === 'finished')
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-emerald-100 text-emerald-700 uppercase tracking-wider">Selesai</span>
                        @else
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-gray-100 text-gray-500 uppercase tracking-wider">Belum Dikerjakan</span>
                        @endif
                    </div>
                    
                    <h3 class="text-xl font-extrabold text-gray-800 leading-tight mb-4">{{ $exam->title }}</h3>
                    
                    <div class="flex flex-wrap gap-y-3 gap-x-6 text-sm text-gray-500 mb-2">
                        <div class="flex items-center gap-2 font-medium">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $exam->duration }} Menit
                        </div>
                        <div class="flex items-center gap-2 font-medium">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            {{ $exam->questionBank->questions_count ?? 0 }} Soal
                        </div>
                    </div>

                    @if($exam->start_time || $exam->end_time)
                    <div class="text-xs font-bold text-gray-400 bg-gray-50 p-2.5 rounded-xl border border-gray-100 flex flex-col gap-1 mt-4">
                        @if($exam->start_time)
                        <span>Mulai: {{ $exam->start_time->format('d M Y, H:i') }}</span>
                        @endif
                        @if($exam->end_time)
                        <span>Selesai: {{ $exam->end_time->format('d M Y, H:i') }}</span>
                        @endif
                    </div>
                    @endif
                </div>

                <div class="p-4 border-t border-gray-50 bg-gray-50">
                    @if($status === 'finished')
                        <button disabled class="w-full py-3 bg-gray-200 text-gray-500 rounded-xl font-bold text-sm cursor-not-allowed">
                            Ujian Sudah Diselesaikan
                        </button>
                    @elseif($status === 'started')
                        <a href="{{ route('student.exams.take', $session->id) }}" class="block text-center w-full py-3 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-bold text-sm transition shadow-lg shadow-amber-500/20">
                            Lanjutkan Ujian
                        </a>
                    @else
                        @if($isTime)
                        <a href="{{ route('student.exams.show', $exam->id) }}" class="block text-center w-full py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-xl font-bold text-sm transition shadow-lg shadow-primary-500/20">
                            Mulai Kerjakan
                        </a>
                        @else
                        <button disabled class="w-full py-3 bg-gray-200 text-gray-500 rounded-xl font-bold text-sm cursor-not-allowed">
                            Waktu Ujian Belum Tiba / Sudah Berakhir
                        </button>
                        @endif
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>
