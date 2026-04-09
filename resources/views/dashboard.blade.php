<x-app-layout>
    <div class="space-y-8">
        {{-- Welcome Section --}}
        <div class="bg-gradient-to-br from-primary-700 to-primary-900 p-8 rounded-3xl text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/4"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/4"></div>
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-4">
                <div>
                    <p class="text-primary-200 text-sm font-bold uppercase tracking-widest mb-1">Selamat Datang</p>
                    <h1 class="text-3xl font-extrabold tracking-tight">{{ auth()->user()->name }} 👋</h1>
                    <p class="text-primary-200 mt-2 text-sm">
                    </p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('exams.create') }}" class="inline-flex items-center px-5 py-2.5 bg-white text-primary-700 font-bold rounded-xl hover:bg-primary-50 transition text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Buat Ujian
                    </a>
                    <a href="{{ route('question-banks.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white/20 text-white font-bold rounded-xl hover:bg-white/30 transition text-sm border border-white/30">
                        Bank Soal
                    </a>
                </div>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            {{-- Siswa --}}
            <a href="{{ route('students.index') }}" class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition group overflow-hidden relative block">
                <div class="relative z-10">
                    <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l9-5-9-5-9 5 9 5zm0 0v6"/></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Total Siswa</p>
                    <h3 class="text-3xl font-black text-gray-800">{{ $stats['students'] }}</h3>
                    <div class="mt-3 flex items-center text-primary-500 text-xs font-bold">Terdaftar →</div>
                </div>
                <div class="absolute -right-4 -bottom-4 text-primary-50 group-hover:text-primary-100 transition-colors">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5zm0 0l9-5-9-5-9 5 9 5zm0 0v6"/></svg>
                </div>
            </a>

            {{-- Guru & Staff --}}
            <a href="{{ route('staff.index') }}" class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition group overflow-hidden relative block">
                <div class="relative z-10">
                    <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Guru & Staff</p>
                    <h3 class="text-3xl font-black text-gray-800">{{ $stats['teachers'] }}</h3>
                    <div class="mt-3 flex items-center text-amber-500 text-xs font-bold">Lihat →</div>
                </div>
                <div class="absolute -right-4 -bottom-4 text-amber-50 group-hover:text-amber-100 transition-colors">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </a>

            {{-- Bank Soal --}}
            <a href="{{ route('question-banks.index') }}" class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition group overflow-hidden relative block">
                <div class="relative z-10">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Bank Soal</p>
                    <h3 class="text-3xl font-black text-gray-800">{{ $stats['banks'] }}</h3>
                    <div class="mt-3 flex items-center text-emerald-500 text-xs font-bold">Kelola →</div>
                </div>
                <div class="absolute -right-4 -bottom-4 text-emerald-50 group-hover:text-emerald-100 transition-colors">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </a>

            {{-- Ujian Aktif --}}
            <a href="{{ route('exams.index') }}" class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition group overflow-hidden relative block">
                <div class="relative z-10">
                    <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Ujian Berjalan</p>
                    <h3 class="text-3xl font-black text-gray-800">{{ $stats['active_exams'] }}</h3>
                    <div class="mt-3 flex items-center text-rose-500 text-xs font-bold">
                        @if($stats['active_exams'] > 0)
                        <span class="inline-flex w-2 h-2 bg-rose-500 rounded-full mr-1.5 animate-pulse"></span>
                        @endif
                        Sedang Berlangsung
                    </div>
                </div>
                <div class="absolute -right-4 -bottom-4 text-rose-50 group-hover:text-rose-100 transition-colors">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </a>
        </div>

        {{-- Bottom Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Quick Links --}}
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-sm font-extrabold text-gray-700 uppercase tracking-widest mb-5">Akses Cepat</h3>
                <div class="space-y-2">
                    @php
                        $links = [
                            ['label' => 'Buat Ujian Baru',     'url' => route('exams.create'),           'icon' => 'M12 4v16m8-8H4', 'color' => 'text-primary-600 bg-primary-50'],
                            ['label' => 'Tambah Bank Soal',    'url' => route('question-banks.index'),   'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'text-emerald-600 bg-emerald-50'],
                            ['label' => 'Data Siswa',          'url' => route('students.index'),         'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l9-5-9-5-9 5 9 5zm0 0v6', 'color' => 'text-amber-600 bg-amber-50'],
                            ['label' => 'Manajemen Kelas',     'url' => route('class-rooms.index'),      'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 'color' => 'text-indigo-600 bg-indigo-50'],
                            ['label' => 'Mata Pelajaran',      'url' => route('subjects.index'),         'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'color' => 'text-rose-600 bg-rose-50'],
                            ['label' => 'Pengaturan',          'url' => route('settings.index'),         'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'color' => 'text-gray-600 bg-gray-100'],
                        ];
                    @endphp
                    @foreach($links as $link)
                    <a href="{{ $link['url'] }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition group">
                        <div class="w-8 h-8 {{ $link['color'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}"/></svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700 group-hover:text-primary-600 transition">{{ $link['label'] }}</span>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-primary-400 ml-auto transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Stats Ujian --}}
            <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                <h3 class="text-sm font-extrabold text-gray-700 uppercase tracking-widest mb-5">Ringkasan Ujian</h3>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="text-center p-4 bg-gray-50 rounded-2xl">
                        <p class="text-3xl font-black text-gray-800">{{ $stats['exams'] }}</p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Total Ujian</p>
                    </div>
                    <div class="text-center p-4 bg-emerald-50 rounded-2xl">
                        <p class="text-3xl font-black text-emerald-700">{{ $stats['active_exams'] }}</p>
                        <p class="text-xs font-bold text-emerald-400 uppercase tracking-wider mt-1">Sedang Aktif</p>
                    </div>
                    <div class="text-center p-4 bg-primary-50 rounded-2xl">
                        <p class="text-3xl font-black text-primary-700">{{ $stats['banks'] }}</p>
                        <p class="text-xs font-bold text-primary-400 uppercase tracking-wider mt-1">Bank Soal</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-gray-50 rounded-2xl">
                        <p class="text-2xl font-black text-gray-800">{{ $stats['classes'] }}</p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Data Kelas</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-2xl">
                        <p class="text-2xl font-black text-gray-800">{{ $stats['subjects'] }}</p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Mata Pelajaran</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
