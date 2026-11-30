<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'unggulan' => Produk::with('kategori')->latest()->take(4)->get(),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }
}
