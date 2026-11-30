<x-guest-layout>
    <div class="w-full max-w-md">
        <h1 class="text-2xl md:text-3xl font-bold text-white text-center">Satu akun, banyak petualangan.</h1>
        <p class="text-gray-400 text-center mt-2 text-sm">Bergabung untuk mulai menjelajahi dunia game independen.</p>

        <div class="bg-kartu border border-garis rounded-xl p-6 mt-8">
            <h2 class="font-semibold text-white">Buat akun baru</h2>

            <form method="POST" action="{{ route('register') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <x-input-label for="nama" value="Nama" />
                    <x-text-input id="nama" class="block mt-1 w-full" type="text" name="nama" :value="old('nama')" placeholder="Nama lengkap" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Kata sandi" />
                    <x-password-input id="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
                    <x-password-input id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang kata sandi" autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <x-primary-button class="w-full">Daftar</x-primary-button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-400 mt-5">Sudah punya akun?
            <a href="{{ route('login') }}" class="text-aksen hover:underline">Masuk</a>
        </p>
    </div>
</x-guest-layout>
