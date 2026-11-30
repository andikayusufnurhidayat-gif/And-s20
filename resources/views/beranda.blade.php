@extends('layouts.situs')
@section('judul', 'Beranda')

@section('isi')
    <section class="relative">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero.jpg') }}" alt="" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-latar via-latar/70 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-latar to-transparent"></div>
        </div>
        <div class="relative max-w-6xl mx-auto px-4 py-24 md:py-36">
            <p class="text-aksen text-sm font-semibold mb-3">Toko game independen</p>
            <h1 class="text-3xl md:text-5xl font-bold text-white max-w-xl leading-tight">Temukan game buatan kami, lalu mainkan.</h1>
            <p class="text-gray-300 mt-4 max-w-lg">Katalog game yang selalu terawat, lengkap dengan detail, galeri, dan tautan untuk memainkannya.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('katalog') }}" class="bg-aksen text-black font-semibold px-6 py-2.5 rounded-md hover:brightness-110">Jelajahi Game</a>
                @guest
                    <a href="{{ route('register') }}" class="border border-garis text-gray-200 px-6 py-2.5 rounded-md hover:border-aksen">Buat Akun</a>
                @endguest
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 mt-4">
        <div class="flex items-end justify-between mb-5">
            <h2 class="text-xl font-bold text-white">Game Terbaru</h2>
            <a href="{{ route('katalog') }}" class="text-sm text-aksen hover:underline">Lihat semua</a>
        </div>
        @if ($unggulan->isEmpty())
            <p class="text-gray-400">Belum ada game di katalog.</p>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($unggulan as $produk)
                    @include('partials.produk-kartu', ['produk' => $produk])
                @endforeach
            </div>
        @endif
    </section>

    @if ($kategori->isNotEmpty())
        <section class="max-w-6xl mx-auto px-4 mt-12">
            <h2 class="text-xl font-bold text-white mb-4">Kategori</h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($kategori as $k)
                    <a href="{{ route('katalog', ['kategori' => $k->id]) }}" class="px-4 py-1.5 rounded-full border border-garis bg-kartu text-sm text-gray-300 hover:border-aksen hover:text-aksen">{{ $k->nama }}</a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
