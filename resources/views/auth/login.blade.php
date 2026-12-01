<x-guest-layout>
    <div class="w-full max-w-md">
        <h1 class="text-2xl md:text-3xl font-bold text-white text-center">Selamat datang kembali</h1>
        <p class="text-gray-400 text-center mt-2 text-sm">Masuk untuk melanjutkan petualanganmu.</p>

        <div class="bg-kartu border border-garis rounded-xl p-6 mt-8">
            <h2 class="font-semibold text-white">Masuk ke akun</h2>

            <x-auth-session-status class="mt-3" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Kata sandi" />
                    <x-password-input id="password" name="password" placeholder="Kata sandi kamu" autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-gray-400">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded bg-latar border-garis text-aksen focus:ring-aksen">
                        Ingat saya
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-aksen hover:underline">Lupa kata sandi?</a>
                </div>

                <x-primary-button class="w-full">Masuk</x-primary-button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-400 mt-5">Belum punya akun?
            <a href="{{ route('register') }}" class="text-aksen hover:underline">Daftar sekarang</a>
        </p>
    </div>
</x-guest-layout>
