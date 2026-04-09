<x-app-layout>
    {{-- Quill Editor CDN --}}
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

    <div class="space-y-6" x-data="questionPage()">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('question-banks.index') }}" class="hover:text-primary-600 font-medium transition">Bank Soal</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-800 font-bold">{{ $bank->title }}</span>
        </div>

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">{{ $bank->title }}</h1>
                <div class="flex items-center gap-3 mt-1.5">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-primary-50 text-primary-700 border border-primary-100">
                        {{ $bank->subject->name ?? '-' }}
                    </span>
                    @if($bank->class_level)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                        Kelas {{ $bank->class_level }}
                    </span>
                    @endif
                    <span class="text-xs text-gray-400 font-medium">{{ $bank->questions_count }} soal</span>
                </div>
            </div>
            <button @click="openCreate()" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition shadow-lg shadow-primary-500/20 text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Soal
            </button>
        </div>

        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3 rounded-2xl text-sm font-medium flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3 rounded-2xl text-sm">
            <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        {{-- Soal List --}}
        @if($questions->isEmpty())
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm py-20 text-center px-6">
            <svg class="w-16 h-16 mx-auto text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-gray-400 font-medium mb-4">Belum ada soal dalam bank ini.</p>
            <button @click="openCreate()" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition text-sm">
                Tambah Soal Pertama
            </button>
        </div>
        @else
        <div class="space-y-4">
            @foreach($questions as $i => $q)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="p-4 sm:p-6">
                    <div class="flex flex-col sm:flex-row items-start justify-between gap-4">
                        <div class="flex items-start gap-3 sm:gap-4 flex-1">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-primary-100 text-primary-700 font-black text-xs sm:text-sm flex items-center justify-center flex-shrink-0">
                                {{ $i + 1 }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-gray-800 font-medium text-sm sm:text-base leading-relaxed prose prose-sm max-w-none">{!! $q->text !!}</div>
                                @if($q->image)
                                <img src="{{ asset('storage/'.$q->image) }}" alt="gambar soal" class="mt-3 h-32 sm:h-40 w-full sm:w-auto rounded-xl object-contain bg-gray-50 border border-gray-100">
                                @endif
                                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-2">
                                    @foreach(['A','B','C','D','E'] as $opt)
                                    @php $optVal = 'option_'.strtolower($opt); @endphp
                                    @if($q->$optVal)
                                    <div class="flex items-start gap-2.5 px-3 py-2 rounded-xl {{ $q->correct_answer === $opt ? 'bg-emerald-50 border border-emerald-200' : 'bg-gray-50' }}">
                                        <span class="w-5 h-5 rounded-full {{ $q->correct_answer === $opt ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-600' }} text-[10px] font-black flex items-center justify-center flex-shrink-0 mt-0.5">{{ $opt }}</span>
                                        <span class="text-xs sm:text-sm {{ $q->correct_answer === $opt ? 'text-emerald-800 font-semibold' : 'text-gray-700' }}">{{ $q->$optVal }}</span>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="flex sm:flex-col items-center gap-2 flex-shrink-0 w-full sm:w-auto pt-4 sm:pt-0 border-t sm:border-0 border-gray-50 mt-2 sm:mt-0 justify-end">
                            <button @click="openEdit({{ json_encode($q) }})" class="flex-1 sm:flex-none p-2.5 sm:p-2 text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-lg transition flex items-center justify-center gap-2 text-xs font-bold sm:font-normal">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span class="sm:hidden">Edit</span>
                            </button>
                            <button @click="confirmDelete({{ $q->id }})" class="flex-1 sm:flex-none p-2.5 sm:p-2 text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition flex items-center justify-center gap-2 text-xs font-bold sm:font-normal">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span class="sm:hidden">Hapus</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Modal Create / Edit --}}
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" @keydown.escape.window="showModal = false">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
            <div class="relative bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl w-full max-w-3xl p-6 sm:p-8 max-h-[95vh] overflow-y-auto" @click.stop x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-y-full sm:translate-y-0 sm:scale-95 opacity-0" x-transition:enter-end="translate-y-0 sm:scale-100 opacity-100">
                <div class="flex items-center justify-between mb-6 sticky top-0 bg-white py-2 z-10 border-b border-gray-50">
                    <h2 class="text-xl font-extrabold text-gray-800" x-text="modalTitle"></h2>
                    <button @click="showModal = false" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="formAction" method="POST" enctype="multipart/form-data" class="space-y-5 pb-4" @submit="form.text = quill.root.innerHTML">
                    @csrf
                    <input type="hidden" name="_method" x-bind:value="formMethod">
                    <input type="hidden" name="text" x-model="form.text">

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Pertanyaan (Format Word) <span class="text-rose-500">*</span></label>
                        <div id="editor-container" class="bg-white rounded-xl overflow-hidden border border-gray-200">
                            <div id="quill-editor" style="height: 200px;" class="text-sm"></div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Gambar Soal (Opsional)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-200 border-dashed rounded-2xl bg-gray-50/50">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <label class="relative cursor-pointer bg-white rounded-md font-bold text-primary-600 hover:text-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500">
                                        <span>Upload file</span>
                                        <input type="file" name="image" accept="image/*" class="sr-only">
                                    </label>
                                </div>
                                <p class="text-[10px] text-gray-500 italic">PNG, JPG, GIF up to 10MB</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Opsi A <span class="text-rose-500">*</span></label>
                            <input type="text" name="option_a" x-model="form.option_a" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium shadow-sm" placeholder="Opsi A">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Opsi B <span class="text-rose-500">*</span></label>
                            <input type="text" name="option_b" x-model="form.option_b" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium shadow-sm" placeholder="Opsi B">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Opsi C <span class="text-rose-500">*</span></label>
                            <input type="text" name="option_c" x-model="form.option_c" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium shadow-sm" placeholder="Opsi C">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Opsi D <span class="text-rose-500">*</span></label>
                            <input type="text" name="option_d" x-model="form.option_d" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium shadow-sm" placeholder="Opsi D">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Opsi E (Opsional)</label>
                            <input type="text" name="option_e" x-model="form.option_e" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium shadow-sm" placeholder="Opsi E (kosongkan jika tidak ada)">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Jawaban Benar <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-5 gap-2 sm:gap-3">
                            @foreach(['A','B','C','D','E'] as $opt)
                            <label class="cursor-pointer">
                                <input type="radio" name="correct_answer" value="{{ $opt }}" x-model="form.correct_answer" class="sr-only peer" required>
                                <div class="text-center py-3 rounded-xl border-2 border-gray-200 font-black text-gray-500 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition text-sm shadow-sm">{{ $opt }}</div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit" class="order-first sm:order-last flex-1 px-5 py-4 sm:py-3 bg-primary-600 text-white hover:bg-primary-700 rounded-2xl font-bold text-sm transition shadow-lg shadow-primary-500/20">Simpan Soal</button>
                        <button type="button" @click="showModal = false" class="flex-1 px-5 py-4 sm:py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-2xl font-bold text-sm transition font-medium">Batal</button>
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
                <h3 class="text-xl font-extrabold text-gray-800 mb-2">Hapus Soal?</h3>
                <p class="text-gray-500 text-sm mb-6">Soal ini akan dihapus permanen dan tidak bisa dikembalikan.</p>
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
    function questionPage() {
        return {
            quill: null,
            showModal: false,
            showDelete: false,
            modalTitle: '',
            formAction: '',
            formMethod: 'POST',
            deleteAction: '',
            form: { text: '', option_a: '', option_b: '', option_c: '', option_d: '', option_e: '', correct_answer: 'A' },
            init() {
                this.quill = new Quill('#quill-editor', {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            ['clean']
                        ]
                    }
                });
            },
            openCreate() {
                this.modalTitle = 'Tambah Soal Baru';
                this.formAction = '{{ route("questions.store", $bank->id) }}';
                this.formMethod = 'POST';
                this.form = { text: '', option_a: '', option_b: '', option_c: '', option_d: '', option_e: '', correct_answer: 'A' };
                this.quill.setContents([]);
                this.showModal = true;
            },
            openEdit(q) {
                this.modalTitle = 'Edit Soal';
                this.formAction = `/questions/${q.id}`;
                this.formMethod = 'PUT';
                this.form = {
                    text: q.text,
                    option_a: q.option_a,
                    option_b: q.option_b,
                    option_c: q.option_c,
                    option_d: q.option_d,
                    option_e: q.option_e ?? '',
                    correct_answer: q.correct_answer,
                };
                this.quill.root.innerHTML = q.text;
                this.showModal = true;
            },
            confirmDelete(id) {
                this.deleteAction = `/questions/${id}`;
                this.showDelete = true;
            },
        }
    }
    </script>
</x-app-layout>
