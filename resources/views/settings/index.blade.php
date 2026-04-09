<x-app-layout>
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Pengaturan Umum</h2>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola identitas sekolah dan lisensi aplikasi.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center shadow-lg animate-bounce">
            <svg class="w-6 h-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-6 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl shadow-sm">
            <div class="flex items-center mb-3">
                <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-black text-xs uppercase tracking-widest">Ada Masalah pada Input Anda:</span>
            </div>
            <ul class="list-disc list-inside text-xs font-bold space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Sidebar Navigation Settings -->
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm sticky top-8">
                    <nav class="space-y-1">
                        <a href="#section-app" class="flex items-center px-4 py-3 bg-primary-50 text-primary-600 rounded-xl font-bold text-sm transition-all">
                            <svg class="w-4 h-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Informasi Aplikasi
                        </a>
                        <a href="#section-school" class="flex items-center px-4 py-3 text-slate-400 hover:text-primary-600 hover:bg-slate-50 rounded-xl font-bold text-sm transition-all">
                            <svg class="w-4 h-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Identitas Sekolah
                        </a>
                        <a href="#section-head" class="flex items-center px-4 py-3 text-slate-400 hover:text-primary-600 hover:bg-slate-50 rounded-xl font-bold text-sm transition-all">
                            <svg class="w-4 h-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Pejabat Sekolah
                        </a>
                    </nav>

                    <div class="mt-8 pt-8 border-t border-gray-50 uppercase">
                        <button type="submit" class="w-full py-4 bg-primary-600 text-white font-black text-sm rounded-2xl hover:bg-primary-700 shadow-xl shadow-primary-500/20 transition active:scale-95 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- App Section -->
                <div id="section-app" class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm scroll-mt-8">
                    <h3 class="text-xl font-black text-gray-800 mb-6 flex items-center uppercase tracking-tighter">
                        <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mr-3 text-xs">1</span>
                        Informasi Aplikasi
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">Nama Aplikasi</label>
                            <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'Si-MATA' }}" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">Versi Aplikasi</label>
                            <input type="text" name="app_version" value="{{ $settings['app_version'] ?? 'V.1.0-STABLE' }}" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">Nama Pengembang (Developer)</label>
                            <input type="text" name="developer_name" value="{{ $settings['developer_name'] ?? 'STAI TOBOALI' }}" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700">
                        </div>
                    </div>
                </div>

                <!-- School Identity Section -->
                <div id="section-school" class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm scroll-mt-8" x-data="{ imgPreview: '{{ isset($settings['school_logo']) ? asset('storage/' . $settings['school_logo']) : asset('images/default-logo.png') }}' }">
                    <h3 class="text-xl font-black text-gray-800 mb-6 flex items-center uppercase tracking-tighter">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-3 text-xs">2</span>
                        Identitas Sekolah
                    </h3>
                    
                    <div class="flex flex-col md:flex-row gap-8 mb-8 items-start">
                        <div class="relative group">
                            <div class="w-32 h-32 rounded-3xl bg-slate-100 border-2 border-dashed border-slate-200 overflow-hidden flex items-center justify-center shadow-inner">
                                <img :src="imgPreview" class="w-full h-full object-contain p-2" alt="Logo Sekolah" onerror="this.src='https://ui-avatars.com/api/?name=LOGO&background=f1f5f9&color=cbd5e1'">
                            </div>
                            <label class="absolute -bottom-2 -right-2 p-2 bg-white border border-gray-100 rounded-xl shadow-lg cursor-pointer hover:bg-primary-50 transition-all text-primary-600 group-active:scale-95">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <input type="file" name="school_logo" @change="imgPreview = URL.createObjectURL($event.target.files[0])" class="hidden">
                            </label>
                        </div>
                        <div class="flex-1 space-y-4">
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">Nama Resmi Sekolah</label>
                                <input type="text" name="school_name" value="{{ $settings['school_name'] ?? '' }}" placeholder="Contoh: SMK Negeri 1 Toboali" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700 shadow-sm">
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">NPSN</label>
                                <input type="text" name="npsn" value="{{ $settings['npsn'] ?? '' }}" placeholder="8 digit angka" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700 shadow-sm">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">Alamat Lengkap</label>
                            <textarea name="address" rows="3" placeholder="Jl. Raya Nomor..." class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700">{{ $settings['address'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">Kecamatan</label>
                            <input type="text" name="district" value="{{ $settings['district'] ?? '' }}" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">Kabupaten/Kota</label>
                            <input type="text" name="regency" value="{{ $settings['regency'] ?? '' }}" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700">
                        </div>
                    </div>
                </div>

                <!-- Principal Section -->
                <div id="section-head" class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm scroll-mt-8">
                    <h3 class="text-xl font-black text-gray-800 mb-6 flex items-center uppercase tracking-tighter">
                        <span class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center mr-3 text-xs">3</span>
                        Pejabat Sekolah
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">Nama Kepala Sekolah</label>
                            <input type="text" name="principal_name" value="{{ $settings['principal_name'] ?? '' }}" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block">NIP / Identitas Pegawai</label>
                            <input type="text" name="principal_nip" value="{{ $settings['principal_nip'] ?? '' }}" class="w-full px-5 py-3.5 bg-slate-50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 transition-all font-bold text-slate-700">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-app-layout>
