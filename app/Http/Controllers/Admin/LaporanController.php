<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;

class LaporanController extends Controller
{
    // Rekap seluruh produk untuk dipantau dan dicetak
    public function index()
    {
        return view('admin.laporan.index', [
            'produk' => Produk::with('kategori')->orderBy('judul')->get(),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }
}
