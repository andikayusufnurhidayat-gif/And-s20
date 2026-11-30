@extends('layouts.situs')
@section('judul', $produk->exists ? 'Ubah Produk' : 'Tambah Produk')

@php
    $input = 'block mt-1 w-full bg-latar border-garis text-gray-100 placeholder-gray-500 focus:border-aksen focus:ring-aksen rounded-lg';
@endphp

@section('isi')
<div class="max-w-4xl mx-auto px-4 pt-10">
    <a href="{{ route('admin.produk.index') }}" class="text-sm text-gray-400 hover:text-aksen">&larr; Kembali ke daftar produk</a>
    <h1 class="text-3xl font-bold text-white mt-3">{{ $produk->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h1>
    <p class="text-sm text-gray-400 mt-1">Informasi utama, gambar, dan tautan distribusi.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-700 bg-red-900/30 text-red-300 px-4 py-3 text-sm">
            Ada isian yang belum benar. Periksa tanda merah di bawah.
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" class="mt-6 bg-kartu border border-garis rounded-xl p-6 space-y-5"
          action="{{ $produk->exists ? route('admin.produk.update', $produk) : route('admin.produk.store') }}">
        @csrf
        @if ($produk->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="judul" value="Judul" />
                <input id="judul" name="judul" type="text" value="{{ old('judul', $produk->judul) }}" class="{{ $input }}" required>
                <x-input-error :messages="$errors->get('judul')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="kategori_id" value="Kategori" />
                <select id="kategori_id" name="kategori_id" class="{{ $input }}" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" @selected(old('kategori_id', $produk->kategori_id) == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('kategori_id')" class="mt-1" />
            </div>
        </div>

        <div>
            <x-input-label for="deskripsi_singkat" value="Deskripsi singkat" />
            <input id="deskripsi_singkat" name="deskripsi_singkat" type="text" value="{{ old('deskripsi_singkat', $produk->deskripsi_singkat) }}" class="{{ $input }}" required>
            <x-input-error :messages="$errors->get('deskripsi_singkat')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="deskripsi" value="Deskripsi" />
            <textarea id="deskripsi" name="deskripsi" rows="5" class="{{ $input }}" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            <x-input-error :messages="$errors->get('deskripsi')" class="mt-1" />
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <x-input-label for="versi" value="Versi" />
                <input id="versi" name="versi" type="text" value="{{ old('versi', $produk->versi) }}" placeholder="1.0.0" class="{{ $input }}">
                <x-input-error :messages="$errors->get('versi')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="engine" value="Engine" />
                <input id="engine" name="engine" type="text" value="{{ old('engine', $produk->engine) }}" placeholder="Godot" class="{{ $input }}">
                <x-input-error :messages="$errors->get('engine')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="platform" value="Platform" />
                <input id="platform" name="platform" type="text" value="{{ old('platform', $produk->platform) }}" placeholder="Windows" class="{{ $input }}">
                <x-input-error :messages="$errors->get('platform')" class="mt-1" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" class="{{ $input }}">
                    <option value="rilis" @selected(old('status', $produk->status) === 'rilis')>Tersedia</option>
                    <option value="segera" @selected(old('status', $produk->status) === 'segera')>Segera Hadir</option>
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="tanggal_rilis" value="Tanggal rilis" />
                <input id="tanggal_rilis" name="tanggal_rilis" type="date" value="{{ old('tanggal_rilis', $produk->tanggal_rilis?->format('Y-m-d')) }}" class="{{ $input }}">
                <x-input-error :messages="$errors->get('tanggal_rilis')" class="mt-1" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="link_itch" value="Link itch.io (boleh kosong)" />
                <input id="link_itch" name="link_itch" type="url" value="{{ old('link_itch', $produk->link_itch) }}" placeholder="https://namamu.itch.io/game" class="{{ $input }}">
                <x-input-error :messages="$errors->get('link_itch')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="link_github" value="Link GitHub (boleh kosong)" />
                <input id="link_github" name="link_github" type="url" value="{{ old('link_github', $produk->link_github) }}" placeholder="https://github.com/..." class="{{ $input }}">
                <x-input-error :messages="$errors->get('link_github')" class="mt-1" />
            </div>
        </div>

        <div>
            <x-input-label for="sampul" value="Gambar sampul (JPG / PNG / WEBP, maksimal 4 MB)" />
            @if ($produk->url_sampul)
                <img src="{{ $produk->url_sampul }}" alt="Sampul saat ini" class="mt-2 h-28 rounded-lg border border-garis">
                <p class="text-xs text-gray-500 mt-1">Pilih file baru hanya kalau ingin mengganti sampul.</p>
            @endif
            <input id="sampul" name="sampul" type="file" accept="image/*" class="block mt-2 w-full text-sm text-gray-400 file:mr-3 file:rounded-md file:border-0 file:bg-garis file:px-4 file:py-2 file:text-gray-200">
            <x-input-error :messages="$errors->get('sampul')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="galeri" value="Tambah gambar galeri (boleh pilih beberapa)" />
            <input id="galeri" name="galeri[]" type="file" accept="image/*" multiple class="block mt-2 w-full text-sm text-gray-400 file:mr-3 file:rounded-md file:border-0 file:bg-garis file:px-4 file:py-2 file:text-gray-200">
            <x-input-error :messages="$errors->get('galeri')" class="mt-1" />
            <x-input-error :messages="$errors->get('galeri.*')" class="mt-1" />
        </div>

        <div class="flex gap-3 pt-2">
            <x-primary-button>Simpan</x-primary-button>
            <a href="{{ route('admin.produk.index') }}" class="px-5 py-2.5 border border-garis rounded-md text-sm text-gray-300 hover:border-aksen">Batal</a>
        </div>
    </form>

    {{-- Daftar galeri yang sudah ada (form hapus dibuat di luar form utama) --}}
    @if ($produk->exists && $produk->galeri->isNotEmpty())
        <div class="mt-6 bg-kartu border border-garis rounded-xl p-6">
            <h2 class="font-semibold text-white mb-3">Galeri saat ini</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach ($produk->galeri as $g)
                    <div>
                        <img src="{{ $g->url }}" alt="Galeri" class="aspect-video w-full object-cover rounded-lg border border-garis">
                        <form method="POST" action="{{ route('admin.galeri.hapus', $g) }}" onsubmit="return confirm('Hapus gambar ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-400 hover:underline mt-1">Hapus gambar</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
