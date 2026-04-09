<x-app-layout>
    <div class="max-w-xl mx-auto py-12">
        <div class="text-center mb-8">
            <a href="{{ route('student.exams.index') }}" class="inline-flex items-center text-sm font-bold text-gray-500 hover:text-primary-600 transition mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Ujian
            </a>
            <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg class="w-10 h-10 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight mb-2">Konfirmasi Token</h1>
            <p class="text-gray-500 max-w-sm mx-auto text-sm">Masukkan token ujian yang diberikan oleh Pengawas untuk memulai ujian CBT ini.</p>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl p-8">
            <div class="mb-8 p-5 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col gap-2 relative overflow-hidden">
                <div class="absolute -right-4 -bottom-4 opacity-5">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="relative z-10">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Detail Ujian</p>
                    <p class="text-lg font-black text-gray-800">{{ $exam->title }}</p>
                    <p class="text-sm font-bold text-primary-600 mt-1">{{ $exam->questionBank->subject->name ?? '-' }} • {{ $exam->duration }} Menit</p>
                </div>
            </div>

            @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3 rounded-2xl text-sm font-medium flex items-center gap-3 mb-6">
                <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('student.exams.start', $exam->id) }}" method="POST">
                @csrf
                <div class="mb-8">
                    <label class="block text-sm font-extrabold text-gray-700 uppercase tracking-wider mb-3 text-center">Token Ujian <span class="text-rose-500">*</span></label>
                    <input type="text" name="token" required autofocus autocomplete="off" class="w-full text-center text-4xl font-black tracking-[0.3em] uppercase py-4 rounded-2xl border-2 border-gray-200 focus:border-primary-500 focus:ring-0 outline-none text-gray-800 placeholder-gray-200 transition" placeholder="XXXXXX">
                </div>

                <button type="submit" class="w-full py-4 bg-primary-600 hover:bg-primary-700 text-white rounded-2xl font-black text-lg transition shadow-xl shadow-primary-500/30 flex items-center justify-center gap-3">
                    Mulai Kerjakan
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
                
                <p class="text-center text-xs font-bold text-gray-400 mt-5">Waktu ujian akan langsung berjalan begitu Anda klik tombol Mulai. Pastikan koneksi internet stabil.</p>
            </form>
        </div>
    </div>
</x-app-layout>
