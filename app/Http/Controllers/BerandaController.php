<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class BerandaController extends Controller
{
    public function index()
    {
        $semua = Produk::with('kategori')->latest()->take(10)->get();

        return view('beranda', [
            'unggulan' => $semua->take(4),
            'kategori' => Kategori::orderBy('nama')->get(),
            // Game yang bergantian di bagian Sorotan: semua game terbaru (otomatis ikut bertambah)
            'sorotanList' => $semua,
            // Poster yang bergantian di latar hero: game yang punya sampul
            'latar' => $semua->filter(fn ($p) => $p->url_sampul)->take(6)->values(),
            'statistik' => [
                'game' => Produk::count(),
                'tersedia' => Produk::where('status', 'rilis')->count(),
                'segera' => Produk::where('status', '!=', 'rilis')->count(),
                'kategori' => Kategori::count(),
            ],
        ]);
    }
}
