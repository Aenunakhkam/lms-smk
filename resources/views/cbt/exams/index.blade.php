<x-app-layout>
    <div class="space-y-6" x-data="examPage()">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Jadwal Ujian</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola ujian CBT, atur jadwal, dan pantau hasil peserta</p>
            </div>
            <a href="{{ route('exams.create') }}" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition shadow-lg shadow-primary-500/20 text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Buat Ujian Baru
            </a>
        </div>

        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3 rounded-2xl text-sm font-medium flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- Status Filter Tabs --}}
        <div class="flex items-center gap-2 flex-wrap">
            <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-primary-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50'" class="px-4 py-2 rounded-xl text-sm font-bold border border-gray-200 transition">
                Semua ({{ $exams->count() }})
            </button>
            <button @click="filter = 'draft'" :class="filter === 'draft' ? 'bg-gray-700 text-white' : 'bg-white text-gray-500 hover:bg-gray-50'" class="px-4 py-2 rounded-xl text-sm font-bold border border-gray-200 transition">
                Draft ({{ $exams->where('status','draft')->count() }})
            </button>
            <button @click="filter = 'published'" :class="filter === 'published' ? 'bg-emerald-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50'" class="px-4 py-2 rounded-xl text-sm font-bold border border-gray-200 transition">
                Aktif ({{ $exams->where('status','published')->count() }})
            </button>
            <button @click="filter = 'completed'" :class="filter === 'completed' ? 'bg-blue-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50'" class="px-4 py-2 rounded-xl text-sm font-bold border border-gray-200 transition">
                Selesai ({{ $exams->where('status','completed')->count() }})
            </button>
        </div>

        {{-- Exam Cards --}}
        @if($exams->isEmpty())
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm py-20 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-gray-400 font-medium">Belum ada ujian. Buat ujian pertama!</p>
        </div>
        @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @foreach($exams as $exam)
            <div x-show="filter === 'all' || filter === '{{ $exam->status }}'"
                 class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden group">
                {{-- Status bar --}}
                <div class="h-1.5 w-full {{ $exam->status === 'published' ? 'bg-emerald-500' : ($exam->status === 'completed' ? 'bg-blue-500' : 'bg-gray-300') }}"></div>
                <div class="p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                @if($exam->status === 'draft')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-gray-100 text-gray-600">DRAFT</span>
                                @elseif($exam->status === 'published')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-emerald-100 text-emerald-700 animate-pulse">● AKTIF</span>
                                @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-blue-100 text-blue-700">✓ SELESAI</span>
                                @endif
                                <span class="text-xs text-gray-400">{{ $exam->questionBank->subject->name ?? '-' }}</span>
                            </div>
                            <h3 class="text-lg font-extrabold text-gray-800 group-hover:text-primary-700 transition">{{ $exam->title }}</h3>

                            <div class="mt-3 grid grid-cols-3 gap-3">
                                <div class="bg-gray-50 rounded-xl px-3 py-2 text-center">
                                    <p class="text-lg font-black text-gray-800">{{ $exam->duration }}</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">Menit</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl px-3 py-2 text-center">
                                    <p class="text-lg font-black text-gray-800">{{ $exam->questionBank->questions_count ?? '?' }}</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">Soal</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl px-3 py-2 text-center">
                                    <p class="text-lg font-black text-gray-800">{{ $exam->sessions_count }}</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">Peserta</p>
                                </div>
                            </div>

                            @if($exam->start_time)
                            <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $exam->start_time->format('d M Y, H:i') }} — {{ $exam->end_time->format('d M Y, H:i') }}
                            </div>
                            @endif

                            @if($exam->token)
                            <div class="mt-3 flex items-center gap-2">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Token:</span>
                                <code class="px-3 py-1 bg-primary-50 text-primary-700 rounded-lg text-sm font-black tracking-widest border border-primary-100">{{ $exam->token }}</code>
                            </div>
                            @endif

                            @if($exam->classRooms->count())
                            <div class="mt-3 flex items-center gap-1.5 flex-wrap">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kelas:</span>
                                @foreach($exam->classRooms as $cr)
                                <span class="px-2 py-0.5 bg-amber-50 text-amber-700 text-xs font-bold rounded-lg border border-amber-100">{{ $cr->name }}</span>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-gray-50 flex items-center gap-2 flex-wrap">
                        <a href="{{ route('exams.show', $exam->id) }}" class="flex-1 text-center px-4 py-2.5 bg-primary-600 text-white rounded-xl font-bold text-sm hover:bg-primary-700 transition">
                            Detail & Hasil
                        </a>
                        @if($exam->status === 'draft')
                        <form action="{{ route('exams.status', $exam->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="published">
                            <button type="submit" class="px-4 py-2.5 bg-emerald-600 text-white rounded-xl font-bold text-sm hover:bg-emerald-700 transition">Publikasikan</button>
                        </form>
                        @elseif($exam->status === 'published')
                        <form action="{{ route('exams.status', $exam->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="px-4 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 transition">Selesaikan</button>
                        </form>
                        @endif
                        <a href="{{ route('exams.edit', $exam->id) }}" class="p-2.5 text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-xl transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                        <button @click="confirmDelete({{ $exam->id }}, '{{ addslashes($exam->title) }}')" class="p-2.5 text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Modal Delete --}}
        <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showDelete = false"></div>
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 text-center">
                <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-gray-800 mb-2">Hapus Ujian?</h3>
                <p class="text-gray-500 text-sm mb-6">Ujian <strong x-text="deleteTitle"></strong> beserta seluruh sesi dan jawaban akan dihapus permanen.</p>
                <form :action="deleteAction" method="POST" class="flex gap-3">
                    @csrf @method('DELETE')
                    <button type="button" @click="showDelete = false" class="flex-1 px-5 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl font-bold text-sm transition">Batal</button>
                    <button type="submit" class="flex-1 px-5 py-3 bg-rose-600 text-white hover:bg-rose-700 rounded-xl font-bold text-sm transition">Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function examPage() {
        return {
            filter: 'all',
            showDelete: false,
            deleteAction: '',
            deleteTitle: '',
            confirmDelete(id, title) {
                this.deleteAction = `/exams/${id}`;
                this.deleteTitle = title;
                this.showDelete = true;
            },
        }
    }
    </script>
</x-app-layout>
