<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('exams.index') }}" class="hover:text-primary-600 font-medium transition">Jadwal Ujian</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('exams.show', $exam->id) }}" class="hover:text-primary-600 font-medium transition">{{ $exam->title }}</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-800 font-bold">Edit</span>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
            <h1 class="text-2xl font-extrabold text-gray-800 mb-6">Edit Ujian</h1>

            @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3 rounded-2xl text-sm mb-6">
                <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <form action="{{ route('exams.update', $exam->id) }}" method="POST" class="space-y-6">
                @csrf @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Judul Ujian <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $exam->title) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Bank Soal <span class="text-rose-500">*</span></label>
                    <select name="question_bank_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium bg-white">
                        <option value="">-- Pilih Bank Soal --</option>
                        @foreach($banks as $bank)
                        <option value="{{ $bank->id }}" {{ old('question_bank_id', $exam->question_bank_id) == $bank->id ? 'selected' : '' }}>
                            {{ $bank->title }} ({{ $bank->subject->name ?? '-' }} • {{ $bank->questions_count }} soal)
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Waktu Mulai <span class="text-rose-500">*</span></label>
                        <input type="datetime-local" name="start_time" value="{{ old('start_time', $exam->start_time?->format('Y-m-d\TH:i')) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Waktu Selesai <span class="text-rose-500">*</span></label>
                        <input type="datetime-local" name="end_time" value="{{ old('end_time', $exam->end_time?->format('Y-m-d\TH:i')) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Durasi Pengerjaan (menit) <span class="text-rose-500">*</span></label>
                        <input type="number" name="duration" value="{{ old('duration', $exam->duration) }}" min="5" max="300" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium">
                        <p class="mt-1 text-xs text-gray-400">Waktu yang diberikan ke siswa.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Batas Kesempatan Ujian <span class="text-rose-500">*</span></label>
                        <select name="attempts" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none text-sm font-medium bg-white">
                            <option value="1" {{ old('attempts', $exam->attempts) == 1 ? 'selected' : '' }}>1 Kali Mengerjakan</option>
                            <option value="2" {{ old('attempts', $exam->attempts) == 2 ? 'selected' : '' }}>2 Kali Mengerjakan</option>
                            <option value="3" {{ old('attempts', $exam->attempts) == 3 ? 'selected' : '' }}>3 Kali Mengerjakan</option>
                            <option value="0" {{ old('attempts', $exam->attempts) === 0 ? 'selected' : '' }}>Unlimited (Tanpa Batas)</option>
                        </select>
                        <p class="mt-1 text-xs text-gray-400">Kesempatan re-take siswa.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Kelas Peserta</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @php $selectedClasses = $exam->classRooms->pluck('id')->toArray(); @endphp
                        @foreach($classRooms as $cr)
                        <label class="flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-200 cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-primary-400 has-[:checked]:bg-primary-50">
                            <input type="checkbox" name="class_rooms[]" value="{{ $cr->id }}" {{ in_array($cr->id, old('class_rooms', $selectedClasses)) ? 'checked' : '' }} class="rounded text-primary-600 focus:ring-primary-500">
                            <span class="text-sm font-bold text-gray-700">{{ $cr->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <label class="flex items-center gap-3 cursor-pointer p-4 rounded-xl border border-gray-100 hover:bg-gray-50 transition">
                        <div class="relative">
                            <input type="checkbox" name="randomize_questions" value="1" {{ old('randomize_questions', $exam->randomize_questions) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-primary-600 transition"></div>
                            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow transition peer-checked:translate-x-5"></div>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-700">Acak Urutan Soal</p>
                            <p class="text-xs text-gray-400">Tampilan soal acak per siswa</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer p-4 rounded-xl border border-gray-100 hover:bg-gray-50 transition">
                        <div class="relative">
                            <input type="checkbox" name="strict_mode" value="1" {{ old('strict_mode', $exam->strict_mode) ? 'checked' : '' }} class="sr-only peer" id="strict_mode">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-rose-600 transition"></div>
                            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow transition peer-checked:translate-x-5"></div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-rose-700">Mode Ketat (Anti-Cheat)</p>
                            <p class="text-xs text-gray-400 font-medium">Blokir Copas & Deteksi keluar layar</p>
                        </div>
                    </label>
                </div>

                {{-- Violation Setup --}}
                <div class="bg-rose-50 p-6 rounded-3xl border border-rose-100 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <label class="block text-xs font-bold text-rose-800 uppercase tracking-wider">Maksimal Toleransi Pelanggaran</label>
                            <p class="text-[10px] text-rose-600">Siswa akan otomatis keluar jika melanggar x kali</p>
                        </div>
                        <div class="w-32">
                            <input type="number" name="max_violations" value="{{ old('max_violations', $exam->max_violations ?? 1) }}" min="1" max="10" class="w-full px-4 py-2 rounded-xl border border-rose-200 focus:ring-2 focus:ring-rose-500 outline-none text-center font-black text-rose-700">
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 pt-2 border-t border-gray-100">
                    <a href="{{ route('exams.show', $exam->id) }}" class="flex-1 text-center px-5 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl font-bold text-sm transition">Batal</a>
                    <button type="submit" class="flex-1 px-5 py-3 bg-primary-600 text-white hover:bg-primary-700 rounded-xl font-bold text-sm transition">Perbarui Ujian</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
