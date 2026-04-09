<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-white tracking-tight">Daftar Akun</h2>
        <p class="text-gray-400 mt-2">Bergabung dengan platform <span class="text-primary-400 font-medium">SimSMK</span>.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-300 mb-2" />
            <x-text-input id="name" class="block w-full py-3 px-4 bg-white/5 border-white/10 text-white placeholder-gray-500 focus:ring-primary-500 focus:border-primary-500 transition-all duration-300" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" class="text-gray-300 mb-2" />
            <x-text-input id="email" class="block w-full py-3 px-4 bg-white/5 border-white/10 text-white placeholder-gray-500 focus:ring-primary-500 focus:border-primary-500 transition-all duration-300" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" class="text-gray-300 mb-2" />
            <x-text-input id="password" class="block w-full py-3 px-4 bg-white/5 border-white/10 text-white placeholder-gray-500 focus:ring-primary-500 focus:border-primary-500 transition-all duration-300"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="Min. 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" class="text-gray-300 mb-2" />
            <x-text-input id="password_confirmation" class="block w-full py-3 px-4 bg-white/5 border-white/10 text-white placeholder-gray-500 focus:ring-primary-500 focus:border-primary-500 transition-all duration-300"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="Ulangi kata sandi" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-4">
            <x-primary-button class="w-full justify-center py-4 text-sm font-bold tracking-wider bg-primary-600 hover:bg-primary-500 active:bg-primary-700 shadow-lg shadow-primary-900/20 transition-all duration-300 transform hover:-translate-y-1">
                {{ __('DAFTAR SEKARANG') }}
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-primary-400 hover:text-primary-300 font-semibold underline underline-offset-4 decoration-primary-500/30">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>

