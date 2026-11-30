<nav x-data="{ buka: false }" class="bg-latar border-b border-garis sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-8">
            <a href="{{ route('beranda') }}" class="text-aksen font-bold text-xl">{{ config('app.name') }}</a>

            <div class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'text-aksen' : 'text-gray-300 hover:text-white' }}">Beranda</a>
                <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog', 'produk.detail') ? 'text-aksen' : 'text-gray-300 hover:text-white' }}">Katalog</a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*', 'admin.galeri.*') ? 'text-aksen' : 'text-gray-300 hover:text-white' }}">Kelola Produk</a>
                        <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'text-aksen' : 'text-gray-300 hover:text-white' }}">Kategori</a>
                    @endif
                @endauth
            </div>
        </div>

        <div class="hidden md:flex items-center gap-3">
            <form action="{{ route('katalog') }}" method="GET">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari game favoritmu..."
                       class="w-56 bg-kartu border border-garis rounded-lg text-sm text-gray-200 placeholder-gray-500 py-1.5 focus:border-aksen focus:ring-aksen">
            </form>

            @auth
                <span class="text-sm text-gray-400">{{ auth()->user()->nama }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-aksen text-black text-sm font-semibold px-4 py-1.5 rounded-md hover:brightness-110">Keluar</button>
                </form>
            @else
                <a href="{{ route('register') }}" class="text-sm text-gray-300 hover:text-white">Daftar</a>
                <a href="{{ route('login') }}" class="bg-aksen text-black text-sm font-semibold px-4 py-1.5 rounded-md hover:brightness-110">Login</a>
            @endauth
        </div>

        <button @click="buka = !buka" class="md:hidden text-gray-300 p-2" aria-label="Menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div x-show="buka" x-cloak class="md:hidden border-t border-garis px-4 py-3 space-y-3 text-sm">
        <form action="{{ route('katalog') }}" method="GET">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari game favoritmu..."
                   class="w-full bg-kartu border border-garis rounded-lg text-sm text-gray-200 placeholder-gray-500 focus:border-aksen focus:ring-aksen">
        </form>
        <a href="{{ route('beranda') }}" class="block text-gray-300">Beranda</a>
        <a href="{{ route('katalog') }}" class="block text-gray-300">Katalog</a>
        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.produk.index') }}" class="block text-gray-300">Kelola Produk</a>
                <a href="{{ route('admin.kategori.index') }}" class="block text-gray-300">Kategori</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="bg-aksen text-black font-semibold px-4 py-1.5 rounded-md">Keluar ({{ auth()->user()->nama }})</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block text-aksen font-semibold">Login</a>
            <a href="{{ route('register') }}" class="block text-gray-300">Daftar</a>
        @endauth
    </div>
</nav>
