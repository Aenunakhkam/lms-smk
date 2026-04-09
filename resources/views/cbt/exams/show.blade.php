<x-app-layout>
    <div class="space-y-6">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('exams.index') }}" class="hover:text-primary-600 font-medium transition">Jadwal Ujian</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-800 font-bold">{{ $exam->title }}</span>
        </div>

        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3 rounded-2xl text-sm font-medium flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- Exam Header Card --}}
        <div class="bg-gradient-to-br from-primary-700 to-primary-900 rounded-3xl p-8 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/3 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/3 -translate-x-1/3"></div>
            <div class="relative z-10">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            @if($exam->status === 'draft')
                            <span class="px-3 py-1 rounded-full text-xs font-black bg-white/20 text-white border border-white/30">DRAFT</span>
                            @elseif($exam->status === 'published')
                            <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-400/30 text-emerald-200 border border-emerald-400/40 animate-pulse">● AKTIF</span>
                            @else
                            <span class="px-3 py-1 rounded-full text-xs font-black bg-blue-400/30 text-blue-200 border border-blue-400/40">✓ SELESAI</span>
                            @endif
                            <span class="text-primary-200 text-sm">{{ $exam->questionBank->subject->name ?? '-' }}</span>
                        </div>
                        <h1 class="text-3xl font-extrabold tracking-tight">{{ $exam->title }}</h1>
                        <p class="mt-2 text-primary-200 text-sm">Dibuat oleh {{ $exam->user->name ?? '-' }}</p>

                        <div class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div class="bg-white/10 rounded-2xl px-4 py-3 text-center">
                                <p class="text-2xl font-black">{{ $exam->duration }}</p>
                                <p class="text-xs text-primary-200 font-bold uppercase mt-0.5">Menit</p>
                            </div>
                            <div class="bg-white/10 rounded-2xl px-4 py-3 text-center">
                                <p class="text-2xl font-black">{{ $exam->questionBank->questions_count ?? '?' }}</p>
                                <p class="text-xs text-primary-200 font-bold uppercase mt-0.5">Soal</p>
                            </div>
                            <div class="bg-white/10 rounded-2xl px-4 py-3 text-center">
                                <p class="text-2xl font-black">{{ $exam->sessions_count }}</p>
                                <p class="text-xs text-primary-200 font-bold uppercase mt-0.5">Peserta</p>
                            </div>
                            <div class="bg-white/10 rounded-2xl px-4 py-3 text-center">
                                <p class="text-2xl font-black">{{ $sessions->where('status','finished')->avg('score') ? number_format($sessions->where('status','finished')->avg('score'),1) : '-' }}</p>
                                <p class="text-xs text-primary-200 font-bold uppercase mt-0.5">Rata-rata</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 flex-shrink-0">
                        {{-- Token Card --}}
                        @if($exam->token)
                        <div class="bg-white/10 border border-white/20 rounded-2xl p-4 text-center">
                            <p class="text-xs text-primary-200 font-bold uppercase tracking-widest mb-1">Token Ujian</p>
                            <code class="text-3xl font-black tracking-[0.3em]">{{ $exam->token }}</code>
                            <div class="mt-3">
                                <form action="{{ route('exams.regenerate-token', $exam->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs text-primary-200 hover:text-white underline transition">↻ Ganti Token</button>
                                </form>
                            </div>
                        </div>
                        @endif

                        {{-- Actions --}}
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('exams.preview', $exam->id) }}" class="px-5 py-2.5 bg-amber-400 hover:bg-amber-300 text-amber-900 rounded-xl font-black text-sm text-center transition">Preview Soal</a>
                            <a href="{{ route('exams.edit', $exam->id) }}" class="px-5 py-2.5 bg-white/20 hover:bg-white/30 text-white rounded-xl font-bold text-sm text-center transition">Edit Ujian</a>
                            @if($exam->status === 'draft')
                            <form action="{{ route('exams.status', $exam->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="published">
                                <button type="submit" class="w-full px-5 py-2.5 bg-emerald-400 hover:bg-emerald-300 text-emerald-900 rounded-xl font-black text-sm transition">Publikasikan Ujian</button>
                            </form>
                            @elseif($exam->status === 'published')
                            <form action="{{ route('exams.status', $exam->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="w-full px-5 py-2.5 bg-blue-400 hover:bg-blue-300 text-blue-900 rounded-xl font-black text-sm transition">Selesaikan Ujian</button>
                            </form>
                            @elseif($exam->status === 'completed')
                            <form action="{{ route('exams.status', $exam->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="draft">
                                <button type="submit" class="w-full px-5 py-2.5 bg-white/20 hover:bg-white/30 text-white rounded-xl font-bold text-sm transition">Kembalikan ke Draft</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Jadwal & Kelas --}}
                <div class="mt-6 pt-6 border-t border-white/20 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @if($exam->start_time)
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-primary-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <div>
                            <p class="text-xs text-primary-300 font-bold">Jadwal</p>
                            <p class="text-sm font-bold">{{ $exam->start_time->format('d M Y, H:i') }} — {{ $exam->end_time->format('H:i') }}</p>
                        </div>
                    </div>
                    @endif
                    @if($exam->classRooms->count())
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-primary-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <div>
                            <p class="text-xs text-primary-300 font-bold">Kelas Peserta</p>
                            <p class="text-sm font-bold">{{ $exam->classRooms->pluck('name')->join(', ') }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Hasil Peserta --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-gray-800">Daftar Peserta & Hasil</h2>
                    <span class="text-sm text-gray-400 font-medium">{{ $sessions->count() }} peserta</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('exams.export-excel', $exam->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl hover:bg-emerald-100 transition whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Excel
                    </a>
                    <a href="{{ route('exams.export-pdf', $exam->id) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-rose-50 text-rose-700 text-xs font-bold rounded-xl hover:bg-rose-100 transition whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 00-2 2h2m2 4h10a2 2 0 002-2v-3a2 2 0 00-2-2H7a2 2 0 00-2 2v3a2 2 0 002 2zm0-9a3 3 0 110-6h10a3 3 0 110 6H7z"/></svg>
                        PDF (Cetak)
                    </a>
                </div>
            </div>

            @if($sessions->isEmpty())
            <div class="py-16 text-center">
                <svg class="w-14 h-14 mx-auto text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5zm0 0l9-5-9-5-9 5 9 5zm0 0v6"/></svg>
                <p class="text-gray-400 font-medium">Belum ada peserta yang mengikuti ujian ini.</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Mulai</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Selesai</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nilai</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($sessions as $i => $session)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-6 py-4 text-gray-400 font-medium">{{ $i + 1 }}</td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800">{{ $session->student->name ?? '-' }}</p>
                                <p class="text-xs text-gray-400">NISN: {{ $session->student->nisn ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-gray-600 text-sm">{{ $session->student->classRoom->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($session->finish_type === 'violation')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-600 text-white shadow-sm">🛑 PELANGGARAN</span>
                                @elseif($session->finish_type === 'admin')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-slate-800 text-white shadow-sm">🚫 DIBLOKIR ADMIN</span>
                                @elseif($session->status === 'finished')
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-700">Selesai</span>
                                @elseif($session->violation_count > 0)
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-700 animate-pulse">⚠️ Melanggar ({{ $session->violation_count }})</span>
                                @else
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-700 animate-pulse">Sedang Ujian</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center text-xs text-gray-500">{{ $session->start_time?->format('H:i') ?? '-' }}</td>
                            <td class="px-6 py-4 text-center text-xs text-gray-500">{{ $session->end_time?->format('H:i') ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($session->score !== null)
                                <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl font-black text-sm
                                    {{ $session->score >= 75 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ number_format($session->score, 0) }}
                                </span>
                                @else
                                <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if($session->status === 'finished')
                                    <a href="{{ route('exams.session-detail', $session->id) }}" class="p-2 bg-primary-50 text-primary-600 hover:bg-primary-100 rounded-lg transition" title="Lihat Jawaban">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    @endif

                                    @if($session->status === 'started')
                                    <form action="{{ route('exams.sessions.force-finish', $session->id) }}" method="POST" onsubmit="return confirm('Blokir dan selesaikan paksa pengerjaan siswa ini?');">
                                        @csrf
                                        <button type="submit" class="p-2 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg transition" title="Blokir / Selesaikan Paksa">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </button>
                                    </form>
                                    @endif

                                    <form action="{{ route('exams.sessions.destroy', $session->id) }}" method="POST" onsubmit="return confirm('Reset sesi ujian siswa ini? Jawaban terhapus dan siswa bisa mengulang dari awal.');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg transition" title="Hapus (Reset Ujian)">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
