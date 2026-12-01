@php
    $jenis = session()->pull('sambutan');
@endphp
@if ($jenis && auth()->check())
    @php
        $jumlahGame = \App\Models\Produk::count();
        $jumlahKategori = \App\Models\Kategori::count();
        $pengguna = auth()->user();
        $waktu = \App\Support\Sapaan::waktu();
        $judul = $jenis === 'baru'
            ? 'Akun berhasil dibuat, '.$pengguna->namaTampil().'!'
            : 'Selamat '.$waktu.', '.$pengguna->namaTampil().'!';
        if ($pengguna->isAdmin()) {
            $isi = 'Katalog punya '.$jumlahGame.' game dalam '.$jumlahKategori.' kategori. Siap dikelola.';
        } elseif ($jenis === 'baru') {
            $isi = 'Selamat datang di AndGames. Yuk temukan game favoritmu.';
        } else {
            $isi = 'Senang melihatmu lagi. Ada '.$jumlahGame.' game menunggu untuk dijelajahi.';
        }
    @endphp
    <div data-toast role="status" class="fixed top-20 right-4 z-50 w-[min(92vw,22rem)] cursor-pointer overflow-hidden rounded-2xl border border-aksen/40 bg-kartu/95 shadow-2xl shadow-black/60 backdrop-blur">
        <div class="flex gap-3 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-aksen text-lg font-bold text-black">{{ mb_strtoupper(mb_substr($pengguna->namaTampil(), 0, 1)) }}</div>
            <div class="min-w-0">
                <p class="font-semibold text-white">{{ $judul }}</p>
                <p class="mt-0.5 text-sm text-gray-400">{{ $isi }}</p>
            </div>
        </div>
        <div data-toast-bar class="h-1 origin-left bg-aksen"></div>
    </div>
@endif
