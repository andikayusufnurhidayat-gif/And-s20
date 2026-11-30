@extends('layouts.situs')
@section('judul', 'Kelola Produk')

@section('isi')
<div class="max-w-6xl mx-auto px-4 pt-10">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold text-white">Kelola Produk</h1>
            <p class="text-sm text-gray-400 mt-1">Atur katalog dan perbarui informasi game.</p>
        </div>
        <a href="{{ route('admin.produk.create') }}" class="bg-aksen text-black text-sm font-semibold px-4 py-2 rounded-md hover:brightness-110">+ Tambah Produk</a>
    </div>

    <div class="mt-6 bg-kartu border border-garis rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-left text-gray-400 border-b border-garis">
                <tr>
                    <th class="px-4 py-3 font-medium">Judul</th>
                    <th class="px-4 py-3 font-medium">Kategori</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis">
                @forelse ($produk as $p)
                    <tr>
                        <td class="px-4 py-3 text-white">
                            <a href="{{ route('produk.detail', $p) }}" class="hover:text-aksen">{{ $p->judul }}</a>
                        </td>
                        <td class="px-4 py-3 text-gray-400">{{ $p->kategori->nama }}</td>
                        <td class="px-4 py-3"><span class="text-[11px] px-2 py-0.5 rounded {{ $p->status === 'rilis' ? 'bg-aksen/20 text-aksen' : 'bg-gray-700 text-gray-300' }}">{{ $p->label_status }}</span></td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end items-center gap-4">
                                <a href="{{ route('admin.produk.edit', $p) }}" class="text-aksen hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" onsubmit="return confirm('Hapus produk {{ addslashes($p->judul) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada produk. Klik "Tambah Produk".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($produk->hasPages())
        <div class="mt-6 flex items-center justify-between text-sm">
            @if ($produk->previousPageUrl())
                <a href="{{ $produk->previousPageUrl() }}" class="px-4 py-2 border border-garis rounded-lg hover:border-aksen">&laquo; Sebelumnya</a>
            @else <span></span> @endif
            <span class="text-gray-400">Halaman {{ $produk->currentPage() }} dari {{ $produk->lastPage() }}</span>
            @if ($produk->nextPageUrl())
                <a href="{{ $produk->nextPageUrl() }}" class="px-4 py-2 border border-garis rounded-lg hover:border-aksen">Berikutnya &raquo;</a>
            @else <span></span> @endif
        </div>
    @endif
</div>
@endsection
