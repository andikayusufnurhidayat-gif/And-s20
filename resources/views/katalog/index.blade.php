@extends('layouts.situs')
@section('judul', 'Katalog')

@section('isi')
<div class="max-w-6xl mx-auto px-4 pt-10">
    <h1 class="text-3xl font-bold text-white">Katalog Game</h1>
    <p class="text-gray-400 mt-1 text-sm">Pilih game yang ingin kamu lihat.</p>

    <form action="{{ route('katalog') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul game..."
               class="flex-1 bg-kartu border border-garis rounded-lg text-gray-200 placeholder-gray-500 focus:border-aksen focus:ring-aksen">
        <select name="kategori" class="bg-kartu border border-garis rounded-lg text-gray-200 focus:border-aksen focus:ring-aksen">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected($kategoriId == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <button class="bg-aksen text-black font-semibold px-6 rounded-lg hover:brightness-110">Cari</button>
    </form>

    <div class="mt-8">
        @if ($produk->isEmpty())
            <div class="border border-dashed border-garis rounded-xl p-10 text-center text-gray-400">
                Game tidak ditemukan. Coba kata lain atau
                <a href="{{ route('katalog') }}" class="text-aksen hover:underline">tampilkan semua</a>.
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($produk as $p)
                    @include('partials.produk-kartu', ['produk' => $p])
                @endforeach
            </div>

            @if ($produk->hasPages())
                <div class="mt-8 flex items-center justify-between text-sm">
                    @if ($produk->previousPageUrl())
                        <a href="{{ $produk->previousPageUrl() }}" class="px-4 py-2 border border-garis rounded-lg hover:border-aksen">&laquo; Sebelumnya</a>
                    @else <span></span> @endif
                    <span class="text-gray-400">Halaman {{ $produk->currentPage() }} dari {{ $produk->lastPage() }}</span>
                    @if ($produk->nextPageUrl())
                        <a href="{{ $produk->nextPageUrl() }}" class="px-4 py-2 border border-garis rounded-lg hover:border-aksen">Berikutnya &raquo;</a>
                    @else <span></span> @endif
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
