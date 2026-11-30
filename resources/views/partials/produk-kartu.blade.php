<a href="{{ route('produk.detail', $produk) }}" class="group block bg-kartu border border-garis rounded-xl overflow-hidden hover:border-aksen transition">
    <div class="aspect-video bg-black overflow-hidden">
        @if ($produk->url_sampul)
            <img src="{{ $produk->url_sampul }}" alt="Sampul {{ $produk->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-600 text-sm bg-gradient-to-br from-kartu to-black">Belum ada gambar</div>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-center justify-between gap-2 mb-1">
            <span class="text-xs text-gray-400">{{ $produk->kategori->nama }}</span>
            <span class="text-[11px] px-2 py-0.5 rounded {{ $produk->status === 'rilis' ? 'bg-aksen/20 text-aksen' : 'bg-gray-700 text-gray-300' }}">{{ $produk->label_status }}</span>
        </div>
        <h3 class="font-semibold text-white">{{ $produk->judul }}</h3>
        <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ $produk->deskripsi_singkat }}</p>
    </div>
</a>
