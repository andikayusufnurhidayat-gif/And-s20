<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // Katalog + pencarian + filter kategori
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $kategoriId = $request->query('kategori');

        $produk = Produk::with('kategori')
            ->when($cari !== '', function ($q) use ($cari) {
                $kata = '%'.mb_strtolower($cari).'%';
                $q->where(function ($w) use ($kata) {
                    $w->whereRaw('LOWER(judul) LIKE ?', [$kata])
                      ->orWhereRaw('LOWER(deskripsi_singkat) LIKE ?', [$kata]);
                });
            })
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('katalog.index', [
            'produk' => $produk,
            'kategori' => Kategori::orderBy('nama')->get(),
            'cari' => $cari,
            'kategoriId' => $kategoriId,
        ]);
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori', 'galeri');

        return view('katalog.detail', ['produk' => $produk]);
    }
}
