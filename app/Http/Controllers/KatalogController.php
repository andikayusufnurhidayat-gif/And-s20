<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // Katalog + pencarian + filter kategori/platform
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $kategoriId = $request->query('kategori');
        $platform = $request->query('platform');
        $status = $request->query('status'); // rilis | segera

        $produk = Produk::with('kategori')
            ->when($cari !== '', function ($q) use ($cari) {
                $kata = '%'.mb_strtolower($cari).'%';
                $q->where(function ($w) use ($kata) {
                    $w->whereRaw('LOWER(judul) LIKE ?', [$kata])
                      ->orWhereRaw('LOWER(deskripsi_singkat) LIKE ?', [$kata]);
                });
            })
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->when($platform, fn ($q) => $q->where('platform', $platform))
            ->when($status === 'rilis', fn ($q) => $q->where('status', 'rilis'))
            ->when($status === 'segera', fn ($q) => $q->where('status', '!=', 'rilis'))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('katalog.index', [
            'produk' => $produk,
            'kategori' => Kategori::withCount('produk')->orderBy('nama')->get(),
            'platformList' => Produk::whereNotNull('platform')->distinct()->orderBy('platform')->pluck('platform'),
            'totalGame' => Produk::count(),
            'cari' => $cari,
            'kategoriId' => $kategoriId,
            'platform' => $platform,
            'status' => $status,
        ]);
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori', 'galeri');

        return view('katalog.detail', ['produk' => $produk]);
    }
}
