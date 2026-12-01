@extends('layouts.situs')
@section('judul', 'Katalog')

@section('isi')
@php
    $tautan = fn (array $ubah) => route('katalog', array_filter(array_merge(
        ['cari' => $cari, 'kategori' => $kategoriId, 'platform' => $platform, 'status' => $status], $ubah)));
    $baris = 'flex items-center justify-between rounded-md px-3 py-2 text-[11px] transition-colors';
@endphp
<div class="max-w-[1360px] mx-auto px-6 md:px-10 pt-12">
    <h1 class="text-3xl font-bold text-white">Jelajahi Katalog</h1>
    <p class="text-xs text-gray-400 mt-2">Temukan game independen untuk petualangan berikutnya.</p>

    <form action="{{ route('katalog') }}" method="GET" class="mt-6 flex gap-3">
        @foreach (['kategori' => $kategoriId, 'platform' => $platform, 'status' => $status] as $nama => $nilai)
            @if ($nilai) <input type="hidden" name="{{ $nama }}" value="{{ $nilai }}"> @endif
        @endforeach
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul game atau deskripsi..."
               class="flex-1 bg-latar border border-garis rounded-md text-xs text-gray-200 placeholder-gray-500 py-2.5 focus:border-aksen focus:ring-aksen">
        <button class="bg-aksen text-black text-xs font-semibold px-8 rounded-md hover:brightness-110">Cari Game</button>
    </form>

    <div class="mt-8 grid gap-6 lg:grid-cols-[240px_1fr]">
        <aside class="self-start rounded-xl border border-garis bg-kartu p-4">
            <h2 class="text-xs font-semibold text-white mb-3">Filter Kategori</h2>
            <a href="{{ $tautan(['kategori' => null]) }}" class="{{ $baris }} {{ ! $kategoriId ? 'bg-latar text-aksen font-semibold' : 'text-gray-400 hover:text-white' }}">
                <span>Semua Game</span><span>{{ $totalGame }}</span>
            </a>
            @foreach ($kategori as $k)
                <a href="{{ $tautan(['kategori' => $k->id]) }}" class="{{ $baris }} {{ $kategoriId == $k->id ? 'bg-latar text-aksen font-semibold' : 'text-gray-400 hover:text-white' }}">
                    <span>{{ $k->nama }}</span><span>{{ $k->produk_count }}</span>
                </a>
            @endforeach

            @if ($platformList->isNotEmpty())
                <h2 class="text-[10px] font-semibold text-gray-500 mt-6 mb-2 px-3">PLATFORM</h2>
                @foreach ($platformList as $pf)
                    <a href="{{ $tautan(['platform' => $platform === $pf ? null : $pf]) }}" class="{{ $baris }} {{ $platform === $pf ? 'bg-latar text-aksen font-semibold' : 'text-gray-400 hover:text-white' }}">{{ $pf }}</a>
                @endforeach
            @endif

            <p class="mt-8 px-3 text-[10px] text-gray-500">Gim independen, pengalaman tak terlupakan.</p>
        </aside>

        <section>
            <div class="mb-3 flex items-center justify-between text-[11px] text-gray-400">
                <span>{{ $produk->total() }} game ditemukan</span>
                <span>Urutkan: Terbaru &darr;</span>
            </div>

            @if ($produk->isEmpty())
                <div class="border border-dashed border-garis rounded-xl p-10 text-center text-sm text-gray-400">
                    Game tidak ditemukan. Coba kata lain atau
                    <a href="{{ route('katalog') }}" class="text-aksen hover:underline">tampilkan semua</a>.
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($produk as $p)
                        @include('partials.produk-kartu', ['produk' => $p])
                    @endforeach
                </div>

                @if ($produk->hasPages())
                    <div class="mt-8 flex items-center justify-between text-xs">
                        @if ($produk->previousPageUrl())
                            <a href="{{ $produk->previousPageUrl() }}" class="px-4 py-2 border border-garis rounded-md hover:border-aksen">&laquo; Sebelumnya</a>
                        @else <span></span> @endif
                        <span class="text-gray-400">Halaman {{ $produk->currentPage() }} dari {{ $produk->lastPage() }}</span>
                        @if ($produk->nextPageUrl())
                            <a href="{{ $produk->nextPageUrl() }}" class="px-4 py-2 border border-garis rounded-md hover:border-aksen">Berikutnya &raquo;</a>
                        @else <span></span> @endif
                    </div>
                @endif
            @endif
        </section>
    </div>
</div>
@endsection
