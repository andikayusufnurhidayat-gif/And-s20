<div data-reveal class="relative mt-6 overflow-hidden rounded-2xl border border-garis bg-gradient-to-r from-aksen/15 via-kartu to-kartu p-6">
    <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-aksen/20 blur-3xl"></div>
    <p class="text-sm font-semibold text-aksen">Selamat {{ \App\Support\Sapaan::waktu() }}, {{ auth()->user()->namaTampil() }}</p>
    <p class="mt-1 text-lg font-bold text-white">Ringkasan katalog AndGames</p>
    <p class="text-sm text-gray-400">Pantau jumlah game dan kategori di satu tempat.</p>
</div>

<div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach ([['Total game', $statistik['game'], route('admin.produk.index')], ['Tersedia', $statistik['tersedia'], route('katalog', ['status' => 'rilis'])], ['Segera hadir', $statistik['segera'], route('katalog', ['status' => 'segera'])], ['Kategori', $statistik['kategori'], route('admin.kategori.index')]] as $i => [$label, $angka, $tujuan])
        <a href="{{ $tujuan }}" data-reveal data-delay="{{ 0.08 * $i }}" class="kilau-kartu relative block overflow-hidden rounded-xl border border-garis bg-kartu p-5 transition-colors hover:border-aksen">
            <p class="text-3xl font-bold text-aksen" data-hitung="{{ $angka }}">{{ $angka }}</p>
            <p class="mt-1 text-sm text-gray-400">{{ $label }}</p>
        </a>
    @endforeach
</div>
