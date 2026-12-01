@extends('layouts.situs')
@section('judul', 'Beranda')

@section('isi')
    {{-- HERO --}}
    <section class="relative flex min-h-[85vh] items-center overflow-hidden">
        <div class="absolute inset-0">
            {{-- Poster bergantian dengan transisi seperti air mengalir --}}
            <div data-parallax data-latar class="absolute inset-0 overflow-hidden bg-black">
                @forelse ($latar as $i => $g)
                    <div data-latar-slide data-judul="{{ $g->judul }}" data-kategori="{{ $g->kategori->nama }}" data-url="{{ route('produk.detail', $g) }}" class="absolute inset-0 {{ $i === 0 ? '' : 'invisible' }}">
                        @include('partials.latar-slide', ['gambar' => $g->url_sampul])
                    </div>
                @empty
                    <div data-latar-slide class="absolute inset-0">
                        @include('partials.latar-slide', ['gambar' => asset('images/hero.jpg')])
                    </div>
                @endforelse
            </div>
            <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-latar to-transparent"></div>
            <div data-kedip class="pointer-events-none absolute inset-0 bg-black opacity-0"></div>
        </div>
        <div class="relative mx-auto w-full max-w-6xl px-4 py-24">
            <p data-reveal class="mb-4 inline-flex items-center gap-2 rounded-full border border-aksen/30 bg-aksen/10 px-3 py-1 text-xs font-semibold text-aksen">
                <svg data-lonceng class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a1.5 1.5 0 011.5 1.5v.6A6.5 6.5 0 0118.5 10.5v3.2l1.7 2.6a1 1 0 01-.84 1.55H4.64a1 1 0 01-.84-1.55l1.7-2.6v-3.2A6.5 6.5 0 0110.5 4.1v-.6A1.5 1.5 0 0112 2zm-2.5 17h5a2.5 2.5 0 01-5 0z"/></svg>
                @auth
                    Selamat {{ \App\Support\Sapaan::waktu() }}, {{ auth()->user()->namaTampil() }}
                @else
                    Toko game independen
                @endauth
            </p>
            <h1 data-pecah-kata class="max-w-xl text-4xl font-bold leading-tight text-white md:text-6xl">Temukan game buatan kami, lalu mainkan.</h1>
            <p data-reveal data-delay="0.4" class="mt-5 max-w-lg text-lg text-gray-300">Katalog game yang selalu terawat, lengkap dengan detail, galeri, dan tautan untuk memainkannya.</p>
            <div data-reveal data-delay="0.6" class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('katalog') }}" data-magnet class="rounded-md bg-aksen px-7 py-3 font-semibold text-black shadow-lg shadow-aksen/20 hover:brightness-110">Jelajahi Game</a>
                @guest
                    <a href="{{ route('register') }}" data-magnet class="rounded-md border border-garis bg-latar/40 px-7 py-3 text-gray-200 backdrop-blur hover:border-aksen">Buat Akun</a>
                @endguest
            </div>
        </div>
        <a href="#statistik" data-gulir-ke="#statistik" aria-label="Gulir ke bawah" class="absolute bottom-6 left-1/2 z-10 -translate-x-1/2 rounded-full border border-garis bg-latar/50 p-2 text-gray-300 backdrop-blur transition-colors hover:border-aksen hover:text-aksen">
            <svg class="h-6 w-6 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </a>
        @if ($latar->count() > 0)
            <a data-latar-info href="{{ route('produk.detail', $latar->first()) }}" class="absolute bottom-6 right-4 z-10 hidden max-w-xs rounded-xl border border-garis bg-latar/60 px-4 py-2 text-right text-xs backdrop-blur transition-colors hover:border-aksen sm:block md:right-8">
                <span class="block text-gray-400">Sedang disorot</span>
                <span data-latar-judul class="block truncate text-sm font-semibold text-white">{{ $latar->first()->judul }}</span>
                <span data-latar-kategori class="block text-aksen">{{ $latar->first()->kategori->nama }}</span>
            </a>
        @endif
    </section>

    {{-- ANGKA RINGKAS --}}
    <section id="statistik" class="mx-auto -mt-2 max-w-6xl scroll-mt-24 px-4">
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ([
                ['Game di katalog', $statistik['game'], route('katalog'), null],
                ['Sudah tersedia', $statistik['tersedia'], route('katalog', ['status' => 'rilis']), null],
                ['Segera hadir', $statistik['segera'], route('katalog', ['status' => 'segera']), null],
                ['Kategori', $statistik['kategori'], '#kategori', '#kategori'],
            ] as $i => [$label, $angka, $tujuan, $gulir])
                <a href="{{ $tujuan }}" @if ($gulir) data-gulir-ke="{{ $gulir }}" @endif data-reveal data-delay="{{ 0.08 * $i }}" class="kilau-kartu relative block overflow-hidden rounded-xl border border-garis bg-kartu/80 p-5 text-center backdrop-blur transition-colors hover:border-aksen">
                    <p class="text-4xl font-bold text-aksen" data-hitung="{{ $angka }}">{{ $angka }}</p>
                    <p class="mt-1 text-sm text-gray-400">{{ $label }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- KATEGORI BERJALAN --}}
    @if ($kategori->isNotEmpty())
        @php
            $baris = collect(range(1, max(1, (int) ceil(10 / $kategori->count()))))->flatMap(fn ($n) => $kategori);
        @endphp
        <section id="kategori" class="mt-12 scroll-mt-24">
            <div class="marquee" aria-label="Kategori game">
                <div class="marquee-isi">
                    @foreach ([1, 2] as $salinan)
                        @foreach ($baris as $k)
                            <a href="{{ route('katalog', ['kategori' => $k->id]) }}" @if ($salinan === 2) aria-hidden="true" tabindex="-1" @endif
                               class="whitespace-nowrap rounded-full border border-garis bg-kartu px-5 py-2 text-sm text-gray-300 transition-colors hover:border-aksen hover:text-aksen">{{ $k->nama }}</a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- TEKS BESAR BERGESER --}}
    <section class="mt-16 select-none overflow-hidden" aria-hidden="true">
        <div data-geser="-1" class="teks-besar">{{ str_repeat('ANDGAMES ✦ GAME INDIE ✦ HOKAGO SOFT ✦ AFTER THE BELL ✦ ', 4) }}</div>
        <div data-geser="1" class="teks-besar teks-besar-isi">{{ str_repeat('MAINKAN ✦ JELAJAHI ✦ TEMUKAN ✦ BERTAHAN ✦ ', 5) }}</div>
    </section>

    {{-- GAME TERBARU --}}
    <section class="mx-auto mt-14 max-w-6xl px-4">
        <div data-reveal class="mb-5 flex items-end justify-between">
            <div>
                <p class="text-sm font-semibold text-aksen">Baru ditambahkan</p>
                <h2 class="text-2xl font-bold text-white">Game Terbaru</h2>
            </div>
            <a href="{{ route('katalog') }}" class="text-sm text-aksen hover:underline">Lihat semua &rarr;</a>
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

    {{-- SOROTAN: bergantian otomatis ke semua game di katalog --}}
    @if ($sorotanList->isNotEmpty())
        <section class="mx-auto mt-20 max-w-6xl px-4" aria-label="Sorotan game">
            <div data-reveal class="mb-5 flex items-end justify-between">
                <div>
                    <p class="text-sm font-semibold text-aksen">Sorotan</p>
                    <h2 class="text-2xl font-bold text-white">Jangan sampai terlewat</h2>
                </div>
                @if ($sorotanList->count() > 1)
                    <div class="flex items-center gap-2">
                        <button type="button" data-sorotan-sebelum aria-label="Sebelumnya" class="flex h-10 w-10 items-center justify-center rounded-full border border-garis bg-kartu text-gray-300 transition-colors hover:border-aksen hover:text-aksen">&larr;</button>
                        <button type="button" data-sorotan-berikut aria-label="Berikutnya" class="flex h-10 w-10 items-center justify-center rounded-full border border-garis bg-kartu text-gray-300 transition-colors hover:border-aksen hover:text-aksen">&rarr;</button>
                    </div>
                @endif
            </div>

            <div data-reveal data-sorotan class="border-putar relative overflow-hidden rounded-3xl border border-garis bg-kartu">
                <div class="grid">
                    @foreach ($sorotanList as $i => $g)
                        <article data-sorotan-slide style="grid-area: 1 / 1" class="grid md:grid-cols-2 {{ $i === 0 ? '' : 'invisible' }}">
                            <div class="relative min-h-[260px] overflow-hidden bg-black">
                                @if ($g->url_sampul)
                                    <img data-sorotan-gambar src="{{ $g->url_sampul }}" alt="Sampul {{ $g->judul }}" class="absolute inset-0 h-full w-full object-cover">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-kartu to-black text-sm text-gray-600">Belum ada gambar</div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-kartu via-transparent to-transparent md:bg-gradient-to-r"></div>
                            </div>
                            <div class="relative p-8 md:p-10">
                                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-aksen/10 blur-3xl"></div>
                                <div data-sorotan-teks class="relative">
                                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-500">{{ $i + 1 }} / {{ $sorotanList->count() }}</p>
                                    <h3 class="mt-2 text-3xl font-bold text-white">{{ $g->judul }}</h3>
                                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                                        <span class="rounded-full border border-garis px-3 py-1 text-gray-300">{{ $g->kategori->nama }}</span>
                                        <span class="rounded-full px-3 py-1 {{ $g->status === 'rilis' ? 'bg-aksen/20 text-aksen' : 'bg-gray-700 text-gray-300' }}">{{ $g->label_status }}</span>
                                    </div>
                                    <p class="mt-4 text-gray-400">{{ $g->deskripsi_singkat }}</p>
                                    <div class="mt-7 flex flex-wrap gap-3">
                                        <a href="{{ route('produk.detail', $g) }}" data-magnet class="rounded-md bg-aksen px-6 py-2.5 font-semibold text-black hover:brightness-110">Lihat Detail</a>
                                        @if ($g->link_itch)
                                            <a href="{{ $g->link_itch }}" target="_blank" rel="noopener" data-magnet class="rounded-md border border-garis px-6 py-2.5 text-gray-200 hover:border-aksen">Mainkan di itch.io</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($sorotanList->count() > 1)
                    <div class="absolute bottom-4 right-6 z-10 flex gap-2" role="tablist" aria-label="Pilih sorotan">
                        @foreach ($sorotanList as $i => $g)
                            <button type="button" data-sorotan-titik="{{ $i }}" aria-label="Sorotan {{ $i + 1 }}: {{ $g->judul }}" class="h-2 rounded-full bg-gray-600 transition-all hover:bg-aksen"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- KENAPA ANDGAMES --}}
    <section class="mx-auto mt-20 max-w-6xl px-4">
        <div data-reveal class="mb-8 text-center">
            <p class="text-sm font-semibold text-aksen">Kenapa {{ config('app.name') }}</p>
            <h2 class="mt-1 text-2xl font-bold text-white md:text-3xl">Semua yang kamu butuhkan untuk memilih game</h2>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @php
                $fitur = [
                    ['Katalog terawat', 'Daftar game rapi per kategori, mudah dicari dan disaring.', route('katalog'), 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                    ['Detail lengkap', 'Versi, engine, platform, tanggal rilis, deskripsi, dan galeri tiap game.', $sorotanList->isNotEmpty() ? route('produk.detail', $sorotanList->first()) : route('katalog'), 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['Langsung main', 'Satu klik menuju itch.io atau GitHub untuk memainkan dan melihat kodenya.', route('katalog', ['status' => 'rilis']), 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664zM21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ];
            @endphp
            @foreach ($fitur as $i => [$judul, $isi, $tujuan, $ikon])
                <a href="{{ $tujuan }}" data-reveal data-delay="{{ 0.1 * $i }}" class="kilau-kartu group relative block overflow-hidden rounded-2xl border border-garis bg-kartu p-6 transition-colors hover:border-aksen">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-aksen/15 text-aksen">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $ikon }}"/></svg>
                    </div>
                    <h3 class="font-semibold text-white">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-gray-400">{{ $isi }}</p>
                    <span class="mt-4 inline-block text-sm font-semibold text-aksen transition-transform group-hover:translate-x-1">Lihat &rarr;</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- AJAKAN --}}
    <section class="mx-auto mt-20 max-w-6xl px-4">
        <div data-reveal class="border-putar relative overflow-hidden rounded-3xl border border-aksen/30 bg-gradient-to-br from-aksen/20 via-kartu to-kartu p-10 text-center">
            <div class="pointer-events-none absolute -left-10 -bottom-16 h-52 w-52 rounded-full bg-aksen/20 blur-3xl"></div>
            @auth
                @if (auth()->user()->isAdmin())
                    <h2 class="text-2xl font-bold text-white md:text-3xl">Ada game baru untuk dipamerkan?</h2>
                    <p class="mx-auto mt-2 max-w-md text-gray-400">Tambahkan ke katalog supaya bisa langsung ditemukan pengunjung.</p>
                    <a href="{{ route('admin.produk.create') }}" data-magnet class="mt-6 inline-block rounded-md bg-aksen px-7 py-3 font-semibold text-black hover:brightness-110">+ Tambah Produk</a>
                @else
                    <h2 class="text-2xl font-bold text-white md:text-3xl">Belum menemukan yang cocok?</h2>
                    <p class="mx-auto mt-2 max-w-md text-gray-400">Gunakan pencarian dan filter kategori di katalog.</p>
                    <a href="{{ route('katalog') }}" data-magnet class="mt-6 inline-block rounded-md bg-aksen px-7 py-3 font-semibold text-black hover:brightness-110">Buka Katalog</a>
                @endif
            @else
                <h2 class="text-2xl font-bold text-white md:text-3xl">Siap memulai petualangan?</h2>
                <p class="mx-auto mt-2 max-w-md text-gray-400">Buat akun gratis dan jelajahi semua game di katalog kami.</p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('register') }}" data-magnet class="rounded-md bg-aksen px-7 py-3 font-semibold text-black hover:brightness-110">Buat Akun</a>
                    <a href="{{ route('login') }}" data-magnet class="rounded-md border border-garis px-7 py-3 text-gray-200 hover:border-aksen">Login</a>
                </div>
            @endauth
        </div>
    </section>
@endsection
