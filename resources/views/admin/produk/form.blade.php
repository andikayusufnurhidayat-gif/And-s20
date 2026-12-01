@extends('layouts.situs')
@section('judul', $produk->exists ? 'Ubah Produk' : 'Tambah Produk')

@php
    $input = 'block mt-1 w-full bg-latar border-garis text-gray-100 placeholder-gray-500 text-sm focus:border-aksen focus:ring-aksen rounded-md';
    $lbl = 'block text-[11px] text-gray-400';
@endphp

@section('isi')
<div class="max-w-3xl mx-auto px-6 pt-12">
    <div class="rounded-xl border border-garis bg-kartu p-6 md:p-8">
        <div class="flex items-start justify-between gap-3">
            <h1 class="text-2xl font-bold text-white">{{ $produk->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h1>
            <span class="rounded px-2 py-0.5 text-[10px] font-semibold {{ $produk->status === 'rilis' ? 'bg-aksen/20 text-aksen' : 'bg-gray-700 text-gray-300' }}">{{ $produk->label_status }}</span>
        </div>
        <p class="text-base text-gray-300 mt-1">Informasi utama, media, dan tautan distribusi.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-red-700 bg-red-900/30 text-red-300 px-4 py-3 text-sm">
                Ada isian yang belum benar. Periksa tanda merah di bawah.
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data" class="mt-6 space-y-4"
              action="{{ $produk->exists ? route('admin.produk.update', $produk) : route('admin.produk.store') }}">
            @csrf
            @if ($produk->exists) @method('PUT') @endif

            <div class="grid gap-4 sm:grid-cols-[2fr_1fr]">
                <div>
                    <label for="judul" class="{{ $lbl }}">Judul</label>
                    <input id="judul" name="judul" type="text" value="{{ old('judul', $produk->judul) }}" placeholder="Masukkan judul" class="{{ $input }}" required>
                    <x-input-error :messages="$errors->get('judul')" class="mt-1" />
                </div>
                <div>
                    <label for="kategori_id" class="{{ $lbl }}">Kategori</label>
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
                <label for="deskripsi_singkat" class="{{ $lbl }}">Deskripsi singkat</label>
                <input id="deskripsi_singkat" name="deskripsi_singkat" type="text" value="{{ old('deskripsi_singkat', $produk->deskripsi_singkat) }}" placeholder="Tulis kalimat pendek untuk kartu katalog" class="{{ $input }}" required>
                <x-input-error :messages="$errors->get('deskripsi_singkat')" class="mt-1" />
            </div>

            <div>
                <label for="deskripsi" class="{{ $lbl }}">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Tulis penjelasan lengkap" class="{{ $input }}" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                <x-input-error :messages="$errors->get('deskripsi')" class="mt-1" />
            </div>

            <div class="grid gap-4 md:grid-cols-[220px_1fr]">
                <div class="rounded-lg border border-garis bg-latar p-3">
                    <label for="sampul" class="{{ $lbl }}">Gambar sampul</label>
                    @if ($produk->url_sampul)
                        <img src="{{ $produk->url_sampul }}" alt="Sampul saat ini" class="mt-2 aspect-video w-full rounded-md object-cover">
                    @else
                        <div class="mt-2 flex aspect-video items-center justify-center rounded-md border border-dashed border-garis text-[10px] text-gray-500">PNG / JPG / WEBP</div>
                    @endif
                    <input id="sampul" name="sampul" type="file" accept="image/*" class="sr-only" onchange="document.getElementById('nama-sampul').textContent = this.files[0] ? this.files[0].name : 'PNG / JPG'">
                    <p id="nama-sampul" class="mt-2 truncate text-[10px] text-gray-300">{{ $produk->gambar_sampul ? basename($produk->gambar_sampul) : 'PNG / JPG' }}</p>
                    <label for="sampul" class="mt-2 block cursor-pointer rounded-md border border-garis bg-kartu px-3 py-2 text-center text-[11px] font-semibold text-white hover:border-aksen">Unggah gambar sampul</label>
                    <p class="mt-1 text-[10px] text-gray-500">Maksimal 4 MB.{{ $produk->url_sampul ? ' Pilih file baru hanya untuk mengganti.' : '' }}</p>
                    <x-input-error :messages="$errors->get('sampul')" class="mt-1" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="versi" class="{{ $lbl }}">Versi</label>
                        <input id="versi" name="versi" type="text" value="{{ old('versi', $produk->versi) }}" placeholder="Contoh: 1.0" class="{{ $input }}">
                        <x-input-error :messages="$errors->get('versi')" class="mt-1" />
                    </div>
                    <div>
                        <label for="engine" class="{{ $lbl }}">Engine</label>
                        <input id="engine" name="engine" type="text" value="{{ old('engine', $produk->engine) }}" placeholder="Contoh: Godot 4.7" class="{{ $input }}">
                        <x-input-error :messages="$errors->get('engine')" class="mt-1" />
                    </div>
                    <div>
                        <label for="platform" class="{{ $lbl }}">Platform</label>
                        <input id="platform" name="platform" type="text" value="{{ old('platform', $produk->platform) }}" placeholder="Contoh: Windows PC" class="{{ $input }}">
                        <x-input-error :messages="$errors->get('platform')" class="mt-1" />
                    </div>
                    <div>
                        <label for="status" class="{{ $lbl }}">Status</label>
                        <select id="status" name="status" class="{{ $input }}">
                            <option value="rilis" @selected(old('status', $produk->status) === 'rilis')>Tersedia</option>
                            <option value="segera" @selected(old('status', $produk->status) === 'segera')>Segera Hadir</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1" />
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="tanggal_rilis" class="{{ $lbl }}">Tanggal rilis</label>
                    <input id="tanggal_rilis" name="tanggal_rilis" type="date" value="{{ old('tanggal_rilis', $produk->tanggal_rilis?->format('Y-m-d')) }}" class="{{ $input }}">
                    <x-input-error :messages="$errors->get('tanggal_rilis')" class="mt-1" />
                </div>
                <div>
                    <label for="link_itch" class="{{ $lbl }}">Link itch.io</label>
                    <input id="link_itch" name="link_itch" type="url" value="{{ old('link_itch', $produk->link_itch) }}" placeholder="https://" class="{{ $input }}">
                    <x-input-error :messages="$errors->get('link_itch')" class="mt-1" />
                </div>
                <div>
                    <label for="link_github" class="{{ $lbl }}">Link GitHub</label>
                    <input id="link_github" name="link_github" type="url" value="{{ old('link_github', $produk->link_github) }}" placeholder="https://" class="{{ $input }}">
                    <x-input-error :messages="$errors->get('link_github')" class="mt-1" />
                </div>
            </div>
            <p class="text-[10px] text-gray-500">Tautan belum diisi. Lengkapi sebelum dipublikasikan.</p>

            <div>
                <label for="galeri" class="{{ $lbl }}">Tambah gambar galeri (boleh pilih beberapa)</label>
                <input id="galeri" name="galeri[]" type="file" accept="image/*" multiple class="mt-1 block w-full text-[11px] text-gray-400 file:mr-2 file:rounded-md file:border-0 file:bg-garis file:px-3 file:py-1.5 file:text-gray-200">
                <x-input-error :messages="$errors->get('galeri')" class="mt-1" />
                <x-input-error :messages="$errors->get('galeri.*')" class="mt-1" />
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-aksen text-black text-xs font-semibold px-7 py-2.5 rounded-md hover:brightness-110">Simpan</button>
                <a href="{{ route('admin.produk.index') }}" class="px-6 py-2.5 border border-garis rounded-md text-xs text-gray-300 hover:border-aksen">Batal</a>
            </div>
            <p class="text-[10px] text-gray-500">* Periksa kembali seluruh informasi produk.</p>
        </form>
    </div>

    @if ($produk->exists && $produk->galeri->isNotEmpty())
        <div class="mt-6 rounded-xl border border-garis bg-kartu p-6">
            <h2 class="text-sm font-semibold text-white mb-3">Galeri saat ini</h2>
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
