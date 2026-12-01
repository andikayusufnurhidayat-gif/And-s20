@extends('layouts.situs')
@section('judul', 'Kelola Kategori')

@section('isi')
<div class="max-w-4xl mx-auto px-4 pt-10">
    <h1 class="text-3xl font-bold text-white">Kelola Kategori</h1>
    <p class="text-sm text-gray-400 mt-1">Kelompokkan game agar mudah dicari.</p>

    @include('partials.statistik')

    <form method="POST" action="{{ route('admin.kategori.store') }}" class="mt-6 bg-kartu border border-garis rounded-xl p-6 grid gap-4 sm:grid-cols-3">
        @csrf
        <div>
            <x-input-label for="nama" value="Nama kategori" />
            <x-text-input id="nama" name="nama" type="text" class="block mt-1 w-full" :value="old('nama')" required />
            <x-input-error :messages="$errors->get('nama')" class="mt-1" />
        </div>
        <div class="sm:col-span-2">
            <x-input-label for="deskripsi" value="Deskripsi (boleh kosong)" />
            <x-text-input id="deskripsi" name="deskripsi" type="text" class="block mt-1 w-full" :value="old('deskripsi')" />
        </div>
        <div class="sm:col-span-3"><x-primary-button>+ Tambah Kategori</x-primary-button></div>
    </form>

    <div class="mt-6 bg-kartu border border-garis rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-left text-gray-400 border-b border-garis">
                <tr>
                    <th class="px-4 py-3 font-medium">Nama</th>
                    <th class="px-4 py-3 font-medium">Deskripsi</th>
                    <th class="px-4 py-3 font-medium">Jumlah game</th>
                    <th class="px-4 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody data-baris class="divide-y divide-garis">
                @forelse ($kategori as $k)
                    <tr>
                        <td class="px-4 py-3 text-white">{{ $k->nama }}</td>
                        <td class="px-4 py-3 text-gray-400">{{ $k->deskripsi }}</td>
                        <td class="px-4 py-3 text-gray-400">{{ $k->produk_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end items-center gap-4">
                                <a href="{{ route('admin.kategori.edit', $k) }}" class="text-aksen hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($k->nama) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
