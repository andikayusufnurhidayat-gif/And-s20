<x-guest-layout>
    <div class="w-full max-w-md">
        <h1 class="text-2xl md:text-3xl font-bold text-white text-center">Buat kata sandi baru</h1>
        <p class="text-gray-400 text-center mt-2 text-sm">Pilih kata sandi baru untuk akunmu.</p>

        <div class="bg-kartu border border-garis rounded-xl p-6 mt-8">
            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Kata sandi baru" />
                    <x-password-input id="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Ulangi kata sandi baru" />
                    <x-password-input id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang kata sandi" autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <x-primary-button class="w-full">Simpan kata sandi</x-primary-button>
            </form>
        </div>
    </div>
</x-guest-layout>
