<x-guest-layout>
    <div class="w-full max-w-md">
        <h1 class="text-2xl md:text-3xl font-bold text-white text-center">Lupa kata sandi?</h1>
        <p class="text-gray-400 text-center mt-2 text-sm">Masukkan email akunmu, kami kirim tautan untuk membuat kata sandi baru.</p>

        <div class="bg-kartu border border-garis rounded-xl p-6 mt-8">
            <h2 class="font-semibold text-white">Atur ulang kata sandi</h2>

            <x-auth-session-status class="mt-3" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <x-primary-button class="w-full">Kirim tautan reset</x-primary-button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-400 mt-5">Ingat kata sandimu?
            <a href="{{ route('login') }}" class="text-aksen hover:underline">Kembali masuk</a>
        </p>
    </div>
</x-guest-layout>
