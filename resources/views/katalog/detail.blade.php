@extends('layouts.situs')
@section('judul', $produk->judul)

@section('isi')
<div class="relative max-w-6xl mx-auto px-4 pt-8">
    {{-- Cahaya latar yang diambil dari sampul game --}}
    @if ($produk->url_sampul)
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[560px] overflow-hidden" aria-hidden="true">
            <img src="{{ $produk->url_sampul }}" alt="" class="h-full w-full scale-125 object-cover opacity-30 blur-3xl">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-latar/60 to-latar"></div>
        </div>
    @endif
    <a href="{{ route('katalog') }}" class="text-sm text-gray-400 hover:text-aksen">&larr; Kembali ke katalog</a>

    <div class="mt-4 grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div data-reveal class="aspect-video rounded-xl overflow-hidden bg-black border border-garis shadow-2xl shadow-black/60">
                @if ($produk->url_sampul)
                    <img src="{{ $produk->url_sampul }}" alt="Sampul {{ $produk->judul }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-600">Belum ada gambar</div>
                @endif
            </div>

            <h2 data-reveal class="text-lg font-bold text-white mt-8 mb-2">Tentang game ini</h2>
            <p data-reveal class="text-gray-300 whitespace-pre-line leading-relaxed">{{ $produk->deskripsi }}</p>

            @if ($produk->galeri->isNotEmpty())
                <h2 data-reveal class="text-lg font-bold text-white mt-8 mb-3">Galeri</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach ($produk->galeri as $g)
                        <a href="{{ $g->url }}" target="_blank" data-kartu class="block aspect-video rounded-lg overflow-hidden border border-garis hover:border-aksen">
                            <img src="{{ $g->url }}" alt="{{ $g->keterangan ?? 'Galeri '.$produk->judul }}" class="w-full h-full object-cover">
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <aside>
            <div data-reveal data-delay="0.15" class="border-putar bg-kartu border border-garis rounded-xl p-6">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs text-gray-400">{{ $produk->kategori->nama }}</span>
                    <span class="text-[11px] px-2 py-0.5 rounded {{ $produk->status === 'rilis' ? 'bg-aksen/20 text-aksen' : 'bg-gray-700 text-gray-300' }}">{{ $produk->label_status }}</span>
                </div>
                <h1 class="text-2xl font-bold text-white">{{ $produk->judul }}</h1>
                <p class="text-sm text-gray-400 mt-2">{{ $produk->deskripsi_singkat }}</p>

                @if ($produk->link_itch)
                    <a href="{{ $produk->link_itch }}" target="_blank" rel="noopener"
                       class="mt-5 block text-center bg-aksen text-black font-semibold py-2.5 rounded-md hover:brightness-110">Mainkan di itch.io</a>
                @else
                    <span class="mt-5 block text-center bg-garis text-gray-500 py-2.5 rounded-md cursor-not-allowed">Link itch.io belum tersedia</span>
                @endif
                @if ($produk->link_github)
                    <a href="{{ $produk->link_github }}" target="_blank" rel="noopener"
                       class="mt-2 block text-center border border-garis text-gray-200 py-2.5 rounded-md hover:border-aksen">Lihat di GitHub</a>
                @endif

                @php
                    $daftarPlatform = preg_split('/\s*[,\/]\s*/', (string) $produk->platform, -1, PREG_SPLIT_NO_EMPTY);
                @endphp
                <dl class="mt-6 text-sm divide-y divide-garis">
                    <div class="flex items-center justify-between gap-6 py-3"><dt class="text-gray-400">Versi</dt><dd class="text-right text-gray-100">{{ $produk->versi ?: '-' }}</dd></div>
                    <div class="flex items-center justify-between gap-6 py-3"><dt class="text-gray-400">Engine</dt><dd class="text-right text-gray-100">{{ $produk->engine ?: '-' }}</dd></div>
                    <div class="py-3">
                        <dt class="mb-2 text-gray-400">Platform</dt>
                        <dd class="flex flex-wrap gap-1.5">
                            @forelse ($daftarPlatform as $platform)
                                <span class="rounded-full border border-garis bg-latar px-2.5 py-0.5 text-xs text-gray-200">{{ $platform }}</span>
                            @empty
                                <span class="text-gray-100">-</span>
                            @endforelse
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-6 py-3"><dt class="text-gray-400">Tanggal rilis</dt><dd class="text-right text-gray-100">{{ $produk->tanggal_rilis ? $produk->tanggal_rilis->format('d-m-Y') : 'Belum ditentukan' }}</dd></div>
                </dl>
            </div>
        </aside>
    </div>
</div>
@endsection
