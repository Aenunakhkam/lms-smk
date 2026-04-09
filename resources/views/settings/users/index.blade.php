<x-app-layout>
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Kelola Akun (Users)</h1>
                <p class="text-sm text-gray-500 mt-1">Manajemen akses dan hak otentikasi ke dalam sistem Si-MATA</p>
            </div>
            
            @if($stats['unlinked_students'] > 0)
            <form action="{{ route('users.generate-students') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition shadow-lg shadow-primary-500/20 text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Generate {{ $stats['unlinked_students'] }} Akun Siswa (NISN)
                </button>
            </form>
            @else
            <button disabled class="inline-flex items-center px-5 py-2.5 bg-gray-200 text-gray-500 font-bold rounded-xl cursor-not-allowed text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Semua Siswa Sudah Punya Akun
            </button>
            @endif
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

        {{-- Stats Row --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm">
                <p class="text-3xl font-black text-gray-800">{{ $stats['total'] }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Akun</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm">
                <p class="text-3xl font-black text-rose-600">{{ $stats['admin'] }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Admin</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm">
                <p class="text-3xl font-black text-amber-600">{{ $stats['guru'] }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Guru & Staff</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm">
                <p class="text-3xl font-black text-emerald-600">{{ $stats['siswa'] }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Siswa</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden" x-data="{ showDelete: false, deleteUrl: '', confirmDelete(url) { this.deleteUrl = url; this.showDelete = true; } }">
            <div class="p-4 border-b border-gray-100 flex gap-2">
                <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold border border-gray-200 transition {{ request('role') == 'all' || !request('role') ? 'bg-primary-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50' }}">Semua</a>
                <a href="{{ route('users.index', ['role' => 'admin']) }}" class="px-4 py-2 rounded-xl text-sm font-bold border border-gray-200 transition {{ request('role') == 'admin' ? 'bg-rose-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50' }}">Admin</a>
                <a href="{{ route('users.index', ['role' => 'guru']) }}" class="px-4 py-2 rounded-xl text-sm font-bold border border-gray-200 transition {{ request('role') == 'guru' ? 'bg-amber-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50' }}">Guru</a>
                <a href="{{ route('users.index', ['role' => 'siswa']) }}" class="px-4 py-2 rounded-xl text-sm font-bold border border-gray-200 transition {{ request('role') == 'siswa' ? 'bg-emerald-600 text-white' : 'bg-white text-gray-500 hover:bg-gray-50' }}">Siswa</a>
            </div>

            @if($users->isEmpty())
            <div class="py-20 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <p class="text-gray-400 font-medium">Belum ada akun untuk role ini.</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Akun</th>
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Email / Username</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Dibuat Pada</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800">{{ $user->name }}</p>
                                @if($user->student)
                                <p class="text-xs text-gray-400">Tersambung ke Data Siswa</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-600">{{ $user->email }}</span>
                                @if($user->role === 'siswa' && $user->student)
                                <p class="text-xs text-amber-600 font-bold mt-1">Pass: {{ $user->student->nisn }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($user->role === 'admin')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-100">Admin</span>
                                @elseif($user->role === 'guru')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">Guru</span>
                                @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">Siswa</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                {{ $user->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    @if(auth()->id() !== $user->id)
                                    <button @click="confirmDelete('/accounts/{{ $user->id }}')" title="Hapus" class="p-2 text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                    @else
                                    <span class="text-xs text-gray-400 font-bold bg-gray-100 px-2 py-1 rounded-md">Saat ini</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            {{-- Modal Delete --}}
            <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showDelete = false"></div>
                <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 text-center" @click.stop>
                    <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-5">
                        <svg class="w-8 h-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <h3 class="text-xl font-extrabold text-gray-800 mb-2">Hapus Akun?</h3>
                    <p class="text-gray-500 text-sm mb-6">Akun pengguna akan dihapus permanen. Siswa/guru terkait tidak akan dapat login lagi.</p>
                    <form :action="deleteUrl" method="POST" class="flex gap-3">
                        @csrf @method('DELETE')
                        <button type="button" @click="showDelete = false" class="flex-1 px-5 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl font-bold text-sm transition">Batal</button>
                        <button type="submit" class="flex-1 px-5 py-3 bg-rose-600 text-white hover:bg-rose-700 rounded-xl font-bold text-sm transition">Hapus</button>
                    </form>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
