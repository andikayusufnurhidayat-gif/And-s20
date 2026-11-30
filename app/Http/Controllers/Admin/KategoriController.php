<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view('admin.kategori.index', [
            'kategori' => Kategori::withCount('produk')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Kategori::create($this->aturan($request));

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', ['kategori' => $kategori]);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->aturan($request));

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil diubah.');
    }

    public function destroy(Kategori $kategori)
    {
        // Kategori yang masih dipakai produk tidak boleh dihapus
        if ($kategori->produk()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('galat', 'Kategori "'.$kategori->nama.'" masih dipakai produk, jadi tidak bisa dihapus.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil dihapus.');
    }

    private function aturan(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori terlalu panjang (maksimal 100).',
        ]);
    }
}
