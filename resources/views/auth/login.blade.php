<x-guest-layout>
    <!-- Header Form -->
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-[#161E54]">Selamat Datang</h2>
        <p class="text-sm text-gray-600">Silakan login untuk menyampaikan aspirasi Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[#161E54] font-semibold" />
            <x-text-input id="email" 
                class="block mt-1 w-full border-gray-300 focus:border-[#161E54] focus:ring-[#161E54]" 
                type="email" name="email" :value="old('email')" 
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-[#161E54] font-semibold" />
            <x-text-input id="password" 
                class="block mt-1 w-full border-gray-300 focus:border-[#161E54] focus:ring-[#161E54]"
                type="password"
                name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Link Registrasi -->
        <div class="mt-4">
            <a class="text-sm text-[#161E54] hover:text-[#F16D34] font-medium transition duration-200" href="{{ route('register') }}">
                 {{ __('Belum punya akun? Daftar di sini') }}
            </a>
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" 
                    class="rounded border-gray-300 text-[#F16D34] shadow-sm focus:ring-[#F16D34]" 
                    name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-8">
            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 hover:text-[#161E54] underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#161E54]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <!-- Button Login Custom -->
            <button type="submit" class="ms-3 inline-flex items-center px-6 py-2.5 bg-[#F16D34] border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-[#d65a29] focus:bg-[#d65a29] active:bg-[#b04a22] focus:outline-none focus:ring-2 focus:ring-[#F16D34] focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</x-guest-layout>