@extends('layouts.situs')
@section('judul', 'Pelaporan Produk')

@section('isi')
@php $tersedia = $produk->where('status', 'rilis')->count(); @endphp
<div class="laporan max-w-[1360px] mx-auto px-6 md:px-10 pt-12">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold text-white">Pelaporan Produk</h1>
            <p class="text-xs text-gray-400 mt-2">Ringkasan katalog untuk pemantauan dan dokumentasi.</p>
        </div>
        <button type="button" onclick="window.print()" class="tanpa-cetak bg-aksen text-black text-xs font-semibold px-8 py-2.5 rounded-md hover:brightness-110">Cetak</button>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <div class="rounded-xl border border-garis bg-kartu p-5">
            <p class="text-[11px] text-gray-400">Jumlah Produk</p>
            <div class="mt-2 flex items-end gap-6">
                <span class="text-4xl font-bold text-aksen">{{ $produk->count() }}</span>
                <span class="pb-1 text-[11px] text-gray-400">Seluruh game dalam katalog</span>
            </div>
        </div>
        <div class="rounded-xl border border-garis bg-kartu p-5">
            <p class="text-[11px] text-gray-400">Jumlah Kategori</p>
            <div class="mt-2 flex items-end gap-6">
                <span class="text-4xl font-bold text-aksen">{{ $kategori->count() }}</span>
                <span class="pb-1 text-[11px] text-gray-400">{{ $kategori->pluck('nama')->join(', ') ?: 'Belum ada kategori' }}</span>
            </div>
        </div>
    </div>

    <section class="mt-6 rounded-xl border border-garis bg-kartu p-6">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-white">Rekap Produk</h2>
                <p class="text-[11px] text-gray-400 mt-1">Menampilkan {{ $produk->count() }} produk &middot; {{ $tersedia }} tersedia, {{ $produk->count() - $tersedia }} segera hadir</p>
            </div>
            <span class="text-[11px] text-gray-400">Urutan: Judul &darr;</span>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[560px] text-xs">
                <thead>
                    <tr class="bg-latar text-left text-gray-300">
                        <th class="rounded-l-lg px-4 py-3 font-semibold">Judul</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="rounded-r-lg px-4 py-3 font-semibold">Tanggal rilis</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis">
                    @forelse ($produk as $p)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-white">{{ $p->judul }}</td>
                            <td class="px-4 py-3 text-gray-400">{{ $p->kategori->nama }}</td>
                            <td class="px-4 py-3"><span class="rounded px-2 py-0.5 text-[10px] font-semibold {{ $p->status === 'rilis' ? 'bg-aksen/20 text-aksen' : 'bg-gray-700 text-gray-300' }}">{{ $p->label_status }}</span></td>
                            <td class="px-4 py-3 text-gray-400">{{ $p->tanggal_rilis?->translatedFormat('d F Y') ?? 'Belum ditentukan' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-4 flex items-center justify-between text-[11px] text-gray-500">
        <span>Laporan mencakup seluruh produk dalam katalog.</span>
        <span>{{ config('app.name') }} / Administrasi</span>
    </div>
</div>
@endsection
