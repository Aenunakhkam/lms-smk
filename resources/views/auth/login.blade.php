<x-guest-layout>
    <div class="flex flex-col items-center mb-10">
        <div class="flex items-center space-x-3 mb-2">
            <x-application-logo class="w-10 h-10 fill-current text-primary-500" />
            <h1 class="text-2xl font-bold text-gray-700 tracking-tight">Si-MATA <span class="text-primary-600 font-black">CBT</span></h1>
        </div>
        <span class="px-3 py-1 bg-primary-600 text-[10px] font-bold text-white rounded-full uppercase tracking-widest shadow-lg shadow-primary-500/30">Versi 1.1.0</span>
        <p class="mt-6 text-sm text-gray-400 font-medium">Silahkan login untuk mengakses portal ujian Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Identity: Email / NUPTK / NIP / NISN -->
        <div>
            <x-input-label for="identity" :value="__('Email / NISN')" class="text-gray-500 text-xs font-semibold mb-1.5 ml-1" />
            <x-text-input id="identity" class="block w-full px-4 py-3 bg-white border-gray-200 text-gray-700 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 rounded-lg placeholder-gray-300 shadow-sm" 
                type="text" name="identity" :value="old('identity')" required autofocus 
                placeholder="Masukkan Email atau NISN" />
            <x-input-error :messages="$errors->get('identity')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div x-data="{ show: false }">
            <x-input-label for="password" :value="__('Password')" class="text-gray-500 text-xs font-semibold mb-1.5 ml-1" />
            <div class="relative">
                <x-text-input id="password" class="block w-full px-4 py-3 bg-white border-gray-200 text-gray-700 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 rounded-lg placeholder-gray-300 shadow-sm"
                    ::type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                    placeholder="••••••" />
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.29 3.29m0 0a10.05 10.05 0 011.563-3.029c1.274-4.057 5.064-7 9.542-7 4.477 0 8.268 2.943 9.542 7a10.025 10.025 0 01-1.563 3.029m-5.858-.908a3 3 0 00-4.243-4.243" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>



        <div class="flex items-center space-x-3 py-1">
            <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 transition-all cursor-pointer" name="remember">
            <label for="remember_me" class="text-sm text-gray-500 font-medium cursor-pointer select-none">{{ __('Simpan Login') }}</label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3.5 text-sm font-bold bg-primary-600 hover:bg-primary-700 active:bg-primary-800 shadow-xl shadow-primary-500/20 transition-all duration-200 rounded-lg">
                {{ __('Login') }}
            </x-primary-button>
        </div>

    </form>

    </form>
</x-guest-layout>



