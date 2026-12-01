<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProdukRequest;
use App\Models\GaleriProduk;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        return view('admin.produk.index', [
            'cari' => $cari,
            'produk' => Produk::with('kategori')
                ->when($cari !== '', fn ($q) => $q->whereRaw('LOWER(judul) LIKE ?', ['%'.mb_strtolower($cari).'%']))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.produk.form', [
            'produk' => new Produk(['status' => 'rilis']),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(ProdukRequest $request)
    {
        $data = $this->dataProduk($request);
        $data['pengguna_id'] = $request->user()->id;

        if ($request->hasFile('sampul')) {
            $data['gambar_sampul'] = $request->file('sampul')->store('sampul', 'public');
        }

        $produk = Produk::create($data);
        $this->simpanGaleri($request, $produk);

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.form', [
            'produk' => $produk->load('galeri'),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(ProdukRequest $request, Produk $produk)
    {
        $data = $this->dataProduk($request);

        if ($request->hasFile('sampul')) {
            $this->hapusFileSampul($produk);
            $data['gambar_sampul'] = $request->file('sampul')->store('sampul', 'public');
        }

        $produk->update($data);
        $this->simpanGaleri($request, $produk);

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk berhasil diubah.');
    }

    public function destroy(Produk $produk)
    {
        $this->hapusFileSampul($produk);
        foreach ($produk->galeri as $g) {
            Storage::disk('public')->delete($g->path_gambar);
        }
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk berhasil dihapus.');
    }

    public function hapusGaleri(GaleriProduk $galeri)
    {
        Storage::disk('public')->delete($galeri->path_gambar);
        $produkId = $galeri->produk_id;
        $galeri->delete();

        return redirect()->route('admin.produk.edit', $produkId)->with('sukses', 'Gambar galeri dihapus.');
    }

    // Ambil kolom teks dari form, isi nilai bawaan kalau kosong
    private function dataProduk(ProdukRequest $request): array
    {
        $data = $request->safe()->except(['sampul', 'galeri']);
        $data['versi'] = $data['versi'] ?? '1.0.0';
        $data['engine'] = $data['engine'] ?? 'Godot';
        $data['platform'] = $data['platform'] ?? 'Windows';

        return $data;
    }

    private function simpanGaleri(ProdukRequest $request, Produk $produk): void
    {
        $urutan = (int) $produk->galeri()->max('urutan');
        foreach ($request->file('galeri', []) as $file) {
            $produk->galeri()->create([
                'path_gambar' => $file->store('galeri', 'public'),
                'urutan' => ++$urutan,
            ]);
        }
    }

    private function hapusFileSampul(Produk $produk): void
    {
        // Gambar bawaan di public/images tidak ikut dihapus
        if ($produk->gambar_sampul && ! str_starts_with($produk->gambar_sampul, 'images/')) {
            Storage::disk('public')->delete($produk->gambar_sampul);
        }
    }
}
