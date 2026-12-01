<a href="{{ route('produk.detail', $produk) }}" data-kartu class="group relative block overflow-hidden rounded-xl border border-garis bg-kartu transition-colors hover:border-aksen">
    <div class="aspect-[16/10] overflow-hidden bg-black">
        @if ($produk->url_sampul)
            <img src="{{ $produk->url_sampul }}" alt="Sampul {{ $produk->judul }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full w-full items-center justify-center text-sm text-gray-600">Belum ada gambar</div>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-start justify-between gap-2">
            <h3 class="text-sm font-semibold text-white">{{ $produk->judul }}</h3>
            @if ($produk->status !== 'rilis')
                <span class="shrink-0 rounded bg-gray-700 px-2 py-0.5 text-[10px] text-gray-300">{{ $produk->label_status }}</span>
            @endif
        </div>
        <p class="mt-1 text-[11px] text-gray-500">{{ $produk->kategori->nama }} &middot; {{ $produk->platform }}</p>
        <span class="mt-3 inline-block text-[11px] font-semibold text-aksen">Jelajahi gim &#8599;</span>
    </div>
</a>
