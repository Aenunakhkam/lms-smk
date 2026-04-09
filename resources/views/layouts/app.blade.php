<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Si-MATA') }}</title>

        <!-- Fonts: Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Tailwind CSS via CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                        },
                        colors: {
                            primary: {
                                50: '#f5f3ff',
                                100: '#ede9fe',
                                200: '#ddd6fe',
                                300: '#c4b5fd',
                                400: '#a78bfa',
                                500: '#8b5cf6',
                                600: '#7c3aed',
                                700: '#6d28d9',
                                800: '#5b21b6',
                                900: '#4c1d95',
                                950: '#2e1065',
                            },
                        }
                    }
                }
            }
        </script>

        <style>
            [x-cloak] { display: none !important; }
            body { background-color: #f8fafc; }
            .sidebar-link-active {
                background-color: rgba(255, 255, 255, 0.1);
                border-left: 4px solid #8b5cf6;
                color: white;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-gray-900 overflow-x-hidden" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">
        <div class="min-h-screen flex">
            
            {{-- Mobile Backdrop --}}
            <div 
                x-show="sidebarOpen" 
                @click="sidebarOpen = false" 
                x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-20 bg-slate-900/60 backdrop-blur-sm lg:hidden"
                x-cloak
            ></div>

            <!-- Sidebar -->
            <aside 
                class="fixed inset-y-0 left-0 z-30 w-72 bg-slate-900 text-white transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-0 shadow-2xl lg:shadow-none"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                x-cloak
            >
                <!-- Sidebar Header -->
                <div class="flex items-center justify-between lg:justify-center h-20 border-b border-slate-800 px-6">
                    <div class="flex items-center">
                        <x-application-logo class="w-8 h-8 mr-3 fill-current text-primary-400" />
                        <span class="text-xl font-bold tracking-tighter">Si-MATA <span class="text-primary-500 font-black">CBT</span></span>
                    </div>
                    <button @click="sidebarOpen = false" class="lg:hidden p-2 text-slate-400 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="mt-6 px-4 space-y-2 overflow-y-auto max-h-[calc(100vh-120px)] pb-20 custom-scrollbar">
                    
                    @if(auth()->user()->role !== 'siswa')
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3.5 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('dashboard') ? 'sidebar-link-active shadow-lg shadow-primary-500/20' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="font-bold text-sm">Dashboard</span>
                    </a>

                    <div class="pt-8 pb-3 px-4">
                        <span class="text-[10px] uppercase font-black text-slate-600 tracking-[0.2em]">Master Data</span>
                    </div>

                    <a href="{{ route('departments.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('departments.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span class="font-medium text-sm">Jurusan</span>
                    </a>

                    <a href="{{ route('subjects.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('subjects.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="font-medium text-sm">Mata Pelajaran</span>
                    </a>

                    <a href="{{ route('class-rooms.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('class-rooms.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span class="font-medium text-sm">Data Kelas</span>
                    </a>

                    <div class="pt-8 pb-3 px-4">
                        <span class="text-[10px] uppercase font-black text-slate-600 tracking-[0.2em]">Personalia</span>
                    </div>

                    <a href="{{ route('staff.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('staff.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="font-medium text-sm">Guru & Staff</span>
                    </a>

                    <a href="{{ route('students.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('students.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l9-5-9-5-9 5 9 5zm0 0v6" />
                        </svg>
                        <span class="font-medium text-sm">Data Siswa</span>
                    </a>

                    <div class="pt-8 pb-3 px-4">
                        <span class="text-[10px] uppercase font-black text-slate-600 tracking-[0.2em]">Ujian & CBT</span>
                    </div>

                    <a href="{{ route('question-banks.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('question-banks.*', 'questions.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span class="font-medium text-sm">Bank Soal</span>
                    </a>

                    <a href="{{ route('exams.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('exams.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-medium text-sm">Jadwal Ujian</span>
                    </a>
                    

                    <div class="pt-8 pb-3 px-4">
                        <span class="text-[10px] uppercase font-black text-slate-600 tracking-[0.2em]">Sistem</span>
                    </div>

                    <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('users.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="font-medium text-sm">Kelola Akun (Users)</span>
                    </a>

                    <a href="{{ route('settings.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition {{ request()->routeIs('settings.*') ? 'sidebar-link-active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="font-medium text-sm">Pengaturan Umum</span>
                    </a>
                    @else
                    <a href="{{ route('student.exams.index') }}" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-2xl transition sidebar-link-active">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span class="font-medium text-sm">Ujianku</span>
                    </a>
                    @endif
                </nav>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                <!-- Navbar -->
                <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-20">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = true" class="p-2 -ml-2 text-gray-500 hover:text-primary-600 focus:outline-none lg:hidden">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>

                    <!-- User Actions -->
                    <div class="flex items-center space-x-3 sm:space-x-6">
                        <div class="flex flex-col text-right">
                            <span class="text-xs sm:text-sm font-bold text-gray-800 line-clamp-1">{{ auth()->user()->name }}</span>
                            <span class="text-[9px] sm:text-[10px] text-gray-400 uppercase font-black tracking-tighter">ID: {{ auth()->user()->nip ?? auth()->user()->nisn ?? '-' }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 sm:p-2.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-xl transition duration-200 group">
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="p-4 sm:p-8 flex-1 overflow-y-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>
        
        <!-- Alpine.js -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </body>
</html>

