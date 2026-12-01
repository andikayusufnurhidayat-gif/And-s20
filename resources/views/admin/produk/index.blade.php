@extends('layouts.situs')
@section('judul', 'Kelola Produk')

@section('isi')
<div class="max-w-[1360px] mx-auto px-6 md:px-10 pt-12">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold text-white">Kelola Produk</h1>
            <p class="text-sm text-gray-400 mt-2">Atur katalog dan perbarui informasi game.</p>
        </div>
        <a href="{{ route('admin.produk.create') }}" class="bg-aksen text-black text-xs font-semibold px-5 py-2.5 rounded-md hover:brightness-110">+ Tambah Produk</a>
    </div>

    <section class="mt-8 rounded-xl border border-garis bg-kartu p-6">
        <h2 class="text-xl font-bold text-white">Daftar Produk</h2>
        <p class="text-xs text-gray-400 mt-1">
            Menampilkan {{ $produk->count() }} dari {{ $produk->total() }} produk
            @if ($cari)
                untuk &ldquo;{{ $cari }}&rdquo; &middot; <a href="{{ route('admin.produk.index') }}" class="text-aksen hover:underline">hapus pencarian</a>
            @endif
        </p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[640px] text-sm">
                <thead>
                    <tr class="bg-latar text-left text-gray-300">
                        <th class="rounded-l-lg px-4 py-3 font-semibold">Judul</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Ubah</th>
                        <th class="rounded-r-lg px-4 py-3 font-semibold text-right">Hapus</th>
                    </tr>
                </thead>
                <tbody data-baris class="divide-y divide-garis">
                    @forelse ($produk as $p)
                        <tr>
                            <td class="px-4 py-4"><a href="{{ route('produk.detail', $p) }}" class="font-semibold text-aksen hover:brightness-125">{{ $p->judul }}</a></td>
                            <td class="px-4 py-4 text-gray-400">{{ $p->kategori->nama }}</td>
                            <td class="px-4 py-4 {{ $p->status === 'rilis' ? 'text-aksen' : 'text-gray-400' }}">{{ $p->label_status }}</td>
                            <td class="px-4 py-4"><a href="{{ route('admin.produk.edit', $p) }}" class="font-semibold text-aksen hover:underline">Ubah</a></td>
                            <td class="px-4 py-4 text-right">
                                <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" onsubmit="return confirm('Hapus produk {{ addslashes($p->judul) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500">{{ $cari ? 'Tidak ada produk yang cocok.' : 'Belum ada produk. Klik "Tambah Produk".' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($produk->hasPages())
            <div class="mt-6 flex items-center justify-between text-xs">
                @if ($produk->previousPageUrl())
                    <a href="{{ $produk->previousPageUrl() }}" class="px-4 py-2 border border-garis rounded-md hover:border-aksen">&laquo; Sebelumnya</a>
                @else <span></span> @endif
                <span class="text-gray-400">Halaman {{ $produk->currentPage() }} dari {{ $produk->lastPage() }}</span>
                @if ($produk->nextPageUrl())
                    <a href="{{ $produk->nextPageUrl() }}" class="px-4 py-2 border border-garis rounded-md hover:border-aksen">Berikutnya &raquo;</a>
                @else <span></span> @endif
            </div>
        @endif
    </section>

    <section class="mt-6 rounded-xl border border-garis bg-kartu p-6">
        <h2 class="text-sm font-semibold text-white">Katalog yang selalu terawat</h2>
        <p class="mt-2 max-w-xl text-sm leading-relaxed text-gray-400">Lengkapi informasi, sampul, dan tautan tujuan sebelum menerbitkan produk. Produk berstatus Segera Hadir tetap tampil di katalog dengan label khusus.</p>
        <a href="{{ route('admin.kategori.index') }}" class="mt-3 inline-block text-xs font-semibold text-aksen hover:underline">Kelola kategori</a>
    </section>
</div>
@endsection
