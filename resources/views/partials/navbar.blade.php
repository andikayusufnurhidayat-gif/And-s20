@php
    $admin = auth()->check() && auth()->user()->isAdmin();
    $tautan = $admin
        ? [['Produk', route('admin.produk.index'), ['admin.produk.*', 'admin.galeri.*', 'admin.kategori.*']], ['Pelaporan', route('admin.laporan'), ['admin.laporan']]]
        : [['Beranda', route('beranda'), ['beranda']], ['Katalog', route('katalog'), ['katalog', 'produk.detail']]];
    $aksiCari = $admin ? route('admin.produk.index') : route('katalog');
    $teksCari = $admin ? 'Cari produk...' : 'Cari game favoritmu...';
@endphp
<nav data-navbar x-data="{ buka: false }" class="bg-latar border-b border-garis sticky top-0 z-30">
    <div class="max-w-[1360px] mx-auto px-6 md:px-10 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('beranda') }}" class="text-aksen font-bold text-lg">{{ config('app.name') }}</a>

        <div class="hidden md:flex flex-1 items-center justify-center gap-20 text-xs">
            @foreach ($tautan as [$label, $url, $rute])
                <a href="{{ $url }}" class="{{ request()->routeIs(...$rute) ? 'text-aksen' : 'text-white hover:text-aksen' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="hidden md:flex items-center gap-4">
            <form action="{{ $aksiCari }}" method="GET">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="{{ $teksCari }}"
                       class="w-56 bg-latar border border-garis rounded-md text-xs text-gray-200 placeholder-gray-500 py-1.5 focus:border-aksen focus:ring-aksen">
            </form>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-aksen text-black text-xs font-semibold px-4 py-2 rounded-md hover:brightness-110">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-aksen text-black text-xs font-semibold px-4 py-2 rounded-md hover:brightness-110">Login</a>
            @endauth
        </div>

        <button @click="buka = !buka" class="md:hidden text-gray-300 p-2" aria-label="Menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div x-show="buka" x-cloak class="md:hidden border-t border-garis px-6 py-3 space-y-3 text-sm">
        <form action="{{ $aksiCari }}" method="GET">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="{{ $teksCari }}" class="w-full bg-latar border border-garis rounded-md text-sm text-gray-200 placeholder-gray-500 focus:border-aksen focus:ring-aksen">
        </form>
        @foreach ($tautan as [$label, $url])
            <a href="{{ $url }}" class="block text-gray-300">{{ $label }}</a>
        @endforeach
        @auth
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="bg-aksen text-black font-semibold px-4 py-1.5 rounded-md">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block text-aksen font-semibold">Login</a>
            <a href="{{ route('register') }}" class="block text-gray-300">Daftar</a>
        @endauth
    </div>
</nav>
