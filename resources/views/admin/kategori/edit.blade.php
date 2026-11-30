@extends('layouts.situs')
@section('judul', 'Ubah Kategori')

@section('isi')
<div class="max-w-xl mx-auto px-4 pt-10">
    <a href="{{ route('admin.kategori.index') }}" class="text-sm text-gray-400 hover:text-aksen">&larr; Kembali</a>
    <h1 class="text-3xl font-bold text-white mt-3">Ubah Kategori</h1>

    <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" class="mt-6 bg-kartu border border-garis rounded-xl p-6 space-y-4">
        @csrf @method('PUT')
        <div>
            <x-input-label for="nama" value="Nama kategori" />
            <x-text-input id="nama" name="nama" type="text" class="block mt-1 w-full" :value="old('nama', $kategori->nama)" required />
            <x-input-error :messages="$errors->get('nama')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="deskripsi" value="Deskripsi (boleh kosong)" />
            <x-text-input id="deskripsi" name="deskripsi" type="text" class="block mt-1 w-full" :value="old('deskripsi', $kategori->deskripsi)" />
        </div>
        <div class="flex gap-3">
            <x-primary-button>Simpan</x-primary-button>
            <a href="{{ route('admin.kategori.index') }}" class="px-5 py-2.5 border border-garis rounded-md text-sm text-gray-300 hover:border-aksen">Batal</a>
        </div>
    </form>
</div>
@endsection
