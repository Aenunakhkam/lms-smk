<x-app-layout>
    <div class="space-y-8" x-data="{ openAddModal: false, openEditModal: false, editData: {} }">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Manajemen Kelas</h2>
                <p class="text-gray-500 mt-1">Kelola daftar rombongan belajar dan tingkat pendidikan.</p>
            </div>
            <button @click="openAddModal = true" class="inline-flex items-center px-6 py-3 bg-primary-600 text-white font-bold rounded-2xl hover:bg-primary-700 transition shadow-lg shadow-primary-500/20">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Kelas
            </button>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center animate-bounce">
                <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Table Card -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Tingkat</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Kelas</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Jurusan</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($classes as $class)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-8 py-5">
                                    <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">{{ $class->grade }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="font-bold text-gray-700">{{ $class->name }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-sm font-medium text-gray-500">{{ $class->department->name }}</span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button @click="editData = {{ $class }}; openEditModal = true" class="p-2 text-gray-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('class-rooms.destroy', $class) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v2m3 4h6" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Modal -->
        <div x-show="openAddModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="openAddModal = false"></div>
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl z-10 p-8">
                <h3 class="text-2xl font-black text-gray-800 mb-6">Tambah Kelas</h3>
                <form action="{{ route('class-rooms.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 block">Tingkat</label>
                        <select name="grade" required class="w-full px-5 py-3.5 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 transition-all">
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 block">Jurusan</label>
                        <select name="department_id" required class="w-full px-5 py-3.5 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 transition-all">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 block">Nama Kelas</label>
                        <input type="text" name="name" required placeholder="Contoh: XII RPL 1" class="w-full px-5 py-3.5 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 transition-all">
                    </div>
                    <div class="pt-4 flex space-x-3">
                        <button type="button" @click="openAddModal = false" class="flex-1 py-3.5 px-6 border border-gray-100 text-gray-400 font-bold rounded-2xl hover:bg-gray-50 transition">Batal</button>
                        <button type="submit" class="flex-1 py-3.5 px-6 bg-primary-600 text-white font-bold rounded-2xl hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="openEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="openEditModal = false"></div>
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl z-10 p-8">
                <h3 class="text-2xl font-black text-gray-800 mb-6">Edit Kelas</h3>
                <form :action="'{{ url('class-rooms') }}/' + editData.id" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 block">Tingkat</label>
                        <select name="grade" x-model="editData.grade" required class="w-full px-5 py-3.5 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 transition-all">
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 block">Jurusan</label>
                        <select name="department_id" x-model="editData.department_id" required class="w-full px-5 py-3.5 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 transition-all">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 block">Nama Kelas</label>
                        <input type="text" name="name" x-model="editData.name" required class="w-full px-5 py-3.5 bg-gray-50 border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 transition-all">
                    </div>
                    <div class="pt-4 flex space-x-3">
                        <button type="button" @click="openEditModal = false" class="flex-1 py-3.5 px-6 border border-gray-100 text-gray-400 font-bold rounded-2xl hover:bg-gray-50 transition">Batal</button>
                        <button type="submit" class="flex-1 py-3.5 px-6 bg-primary-600 text-white font-bold rounded-2xl hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
