<x-app-layout>
    <div class="space-y-6" x-data="bankPage()">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Bank Soal</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola kumpulan soal ujian per mata pelajaran</p>
            </div>
            <button @click="openCreate()" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition shadow-lg shadow-primary-500/20 text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Bank Soal
            </button>
        </div>

        {{-- Alert --}}
        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3 rounded-2xl text-sm font-medium flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- Stats Row --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm">
                <p class="text-3xl font-black text-primary-600">{{ $banks->count() }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Bank</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm">
                <p class="text-3xl font-black text-emerald-600">{{ $banks->sum('questions_count') }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Total Soal</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm">
                <p class="text-3xl font-black text-amber-600">{{ $subjects->count() }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Mata Pelajaran</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm">
                <p class="text-3xl font-black text-rose-600">{{ $banks->where('questions_count', 0)->count() }}</p>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Bank Kosong</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            @if($banks->isEmpty())
            <div class="py-20 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <p class="text-gray-400 font-medium">Belum ada bank soal. Buat bank soal pertama Anda!</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Judul Bank Soal</th>
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tingkat</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah Soal</th>
                            <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Dibuat Oleh</th>
                            <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($banks as $bank)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800">{{ $bank->title }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">Dibuat {{ $bank->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-primary-50 text-primary-700 border border-primary-100">
                                    {{ $bank->subject->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($bank->class_level)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">Kelas {{ $bank->class_level }}</span>
                                @else
                                <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('questions.index', $bank->id) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl font-black text-sm {{ $bank->questions_count > 0 ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-gray-100 text-gray-400' }} transition">
                                    {{ $bank->questions_count }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $bank->user->name ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('questions.index', $bank->id) }}" title="Kelola Soal" class="p-2 text-primary-600 bg-primary-50 hover:bg-primary-100 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <button @click="openEdit({{ $bank->id }}, '{{ addslashes($bank->title) }}', {{ $bank->subject_id }}, '{{ $bank->class_level }}')" title="Edit" class="p-2 text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button @click="confirmDelete({{ $bank->id }}, '{{ addslashes($bank->title) }}')" title="Hapus" class="p-2 text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- Modal Create / Edit --}}
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showModal = false">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg p-8" @click.stop>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-extrabold text-gray-800" x-text="modalTitle"></h2>
                    <button @click="showModal = false" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form :action="formAction" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="_method" x-bind:value="formMethod">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Judul Bank Soal <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" x-model="form.title" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium" placeholder="cth: Soal UAS Matematika Kelas X">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Mata Pelajaran <span class="text-rose-500">*</span></label>
                        <select name="subject_id" x-model="form.subject_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium bg-white">
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Tingkat Kelas</label>
                        <select name="class_level" x-model="form.class_level" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium bg-white">
                            <option value="">-- Semua Tingkat --</option>
                            <option value="X">Kelas X</option>
                            <option value="XI">Kelas XI</option>
                            <option value="XII">Kelas XII</option>
                        </select>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="showModal = false" class="flex-1 px-5 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl font-bold text-sm transition">Batal</button>
                        <button type="submit" class="flex-1 px-5 py-3 bg-primary-600 text-white hover:bg-primary-700 rounded-xl font-bold text-sm transition">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Delete --}}
        <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showDelete = false">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showDelete = false"></div>
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 text-center" @click.stop>
                <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-gray-800 mb-2">Hapus Bank Soal?</h3>
                <p class="text-gray-500 text-sm mb-6">Semua soal di dalam <strong x-text="deleteTitle"></strong> akan ikut terhapus permanen.</p>
                <form :action="deleteAction" method="POST" class="flex gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="showDelete = false" class="flex-1 px-5 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl font-bold text-sm transition">Batal</button>
                    <button type="submit" class="flex-1 px-5 py-3 bg-rose-600 text-white hover:bg-rose-700 rounded-xl font-bold text-sm transition">Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function bankPage() {
        return {
            showModal: false,
            showDelete: false,
            modalTitle: '',
            formAction: '',
            formMethod: 'POST',
            deleteAction: '',
            deleteTitle: '',
            form: { title: '', subject_id: '', class_level: '' },
            openCreate() {
                this.modalTitle = 'Tambah Bank Soal';
                this.formAction = '{{ route("question-banks.store") }}';
                this.formMethod = 'POST';
                this.form = { title: '', subject_id: '', class_level: '' };
                this.showModal = true;
            },
            openEdit(id, title, subjectId, classLevel) {
                this.modalTitle = 'Edit Bank Soal';
                this.formAction = `/question-banks/${id}`;
                this.formMethod = 'PUT';
                this.form = { title: title, subject_id: String(subjectId), class_level: classLevel ?? '' };
                this.showModal = true;
            },
            confirmDelete(id, title) {
                this.deleteAction = `/question-banks/${id}`;
                this.deleteTitle = title;
                this.showDelete = true;
            },
        }
    }
    </script>
</x-app-layout>
