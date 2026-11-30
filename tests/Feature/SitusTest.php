<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SitusTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['nama' => 'Admin', 'email' => 'a@x.test', 'password' => 'rahasia123', 'peran' => 'admin']);
    }

    private function pengunjung(): User
    {
        return User::create(['nama' => 'Budi', 'email' => 'b@x.test', 'password' => 'rahasia123', 'peran' => 'pengunjung']);
    }

    private function produk(User $u, string $judul = 'After The Bell'): Produk
    {
        $k = Kategori::firstOrCreate(['nama' => 'Horor']);

        return Produk::create([
            'pengguna_id' => $u->id, 'kategori_id' => $k->id, 'judul' => $judul,
            'deskripsi_singkat' => 'singkat', 'deskripsi' => 'lengkap', 'link_itch' => 'https://x.itch.io/g',
        ]);
    }

    public function test_halaman_umum_bisa_dibuka_tanpa_login(): void
    {
        $p = $this->produk($this->admin());
        $this->get('/')->assertOk()->assertSee('After The Bell');
        $this->get('/katalog')->assertOk()->assertSee('After The Bell');
        $this->get(route('produk.detail', $p))->assertOk()->assertSee('Mainkan di itch.io');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_produk_tanpa_link_itch_tetap_bisa_disimpan(): void
    {
        $a = $this->admin();
        $k = Kategori::create(['nama' => 'Survival']);
        $this->actingAs($a)->post('/admin/produk', [
            'kategori_id' => $k->id, 'judul' => 'Subnautica', 'deskripsi_singkat' => 's', 'deskripsi' => 'd', 'status' => 'rilis',
        ])->assertRedirect(route('admin.produk.index'));
        $p = Produk::where('judul', 'Subnautica')->firstOrFail();
        $this->assertNull($p->link_itch);
        $this->get(route('produk.detail', $p))->assertOk()->assertSee('belum tersedia');
    }

    public function test_pencarian_dan_filter_kategori(): void
    {
        $a = $this->admin();
        $this->produk($a, 'After The Bell');
        $this->produk($a, 'Kebun Ajaib');
        $this->get('/katalog?cari=bell')->assertOk()->assertSee('After The Bell')->assertDontSee('Kebun Ajaib');
        $this->get('/katalog?cari=zzz')->assertOk()->assertSee('Game tidak ditemukan');
    }

    public function test_registrasi_membuat_pengunjung_lalu_masuk_katalog(): void
    {
        $r = $this->post('/register', ['nama' => 'Sinta', 'email' => 's@x.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123']);
        $r->assertRedirect('/dashboard');
        $this->assertDatabaseHas('pengguna', ['email' => 's@x.test', 'peran' => 'pengunjung']);
        $this->get('/dashboard')->assertRedirect(route('katalog'));
    }

    public function test_login_admin_diarahkan_ke_kelola_produk(): void
    {
        $this->admin();
        $this->post('/login', ['email' => 'a@x.test', 'password' => 'rahasia123'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('admin.produk.index'));
    }

    public function test_tamu_dan_pengunjung_tidak_boleh_masuk_halaman_admin(): void
    {
        $this->get('/admin/produk')->assertRedirect('/login');
        $this->actingAs($this->pengunjung())->get('/admin/produk')->assertForbidden();
        $this->actingAs($this->pengunjung())->get('/admin/kategori')->assertForbidden();
    }

    public function test_admin_tambah_ubah_hapus_produk(): void
    {
        Storage::fake('public');
        $a = $this->admin();
        $k = Kategori::create(['nama' => 'Horor']);

        $this->actingAs($a)->get('/admin/produk/create')->assertOk();

        $this->actingAs($a)->post('/admin/produk', [
            'kategori_id' => $k->id, 'judul' => 'Game Baru', 'deskripsi_singkat' => 's', 'deskripsi' => 'd',
            'status' => 'rilis', 'link_itch' => 'https://x.itch.io/g',
            'sampul' => UploadedFile::fake()->image('s.jpg'),
            'galeri' => [UploadedFile::fake()->image('g1.png'), UploadedFile::fake()->image('g2.png')],
        ])->assertRedirect(route('admin.produk.index'));

        $p = Produk::where('judul', 'Game Baru')->firstOrFail();
        $this->assertSame('1.0.0', $p->versi);
        $this->assertCount(2, $p->galeri);
        Storage::disk('public')->assertExists($p->gambar_sampul);

        $this->actingAs($a)->get(route('admin.produk.edit', $p))->assertOk()->assertSee('Game Baru');
        $this->actingAs($a)->put(route('admin.produk.update', $p), [
            'kategori_id' => $k->id, 'judul' => 'Game Diubah', 'deskripsi_singkat' => 's', 'deskripsi' => 'd',
            'status' => 'segera', 'link_itch' => 'https://x.itch.io/g',
        ])->assertRedirect(route('admin.produk.index'));
        $this->assertDatabaseHas('produk', ['id' => $p->id, 'judul' => 'Game Diubah', 'status' => 'segera']);

        $g = $p->galeri()->first();
        $this->actingAs($a)->delete(route('admin.galeri.hapus', $g))->assertRedirect();
        $this->assertDatabaseMissing('galeri_produk', ['id' => $g->id]);

        $this->actingAs($a)->delete(route('admin.produk.destroy', $p))->assertRedirect(route('admin.produk.index'));
        $this->assertDatabaseMissing('produk', ['id' => $p->id]);
    }

    public function test_validasi_produk_pesan_indonesia(): void
    {
        $a = $this->admin();
        $this->actingAs($a)->post('/admin/produk', ['judul' => ''])
            ->assertSessionHasErrors(['judul', 'kategori_id']);
        $this->actingAs($a)->from('/admin/produk/create')->post('/admin/produk', ['judul' => ''])
            ->assertRedirect('/admin/produk/create');
        $this->actingAs($a)->followingRedirects()->from('/admin/produk/create')->post('/admin/produk', ['judul' => ''])
            ->assertSee('Judul wajib diisi.');
    }

    public function test_admin_kelola_kategori_dan_tidak_bisa_hapus_yang_dipakai(): void
    {
        $a = $this->admin();
        $this->actingAs($a)->post('/admin/kategori', ['nama' => 'Aksi'])->assertRedirect(route('admin.kategori.index'));
        $k = Kategori::where('nama', 'Aksi')->firstOrFail();
        $this->actingAs($a)->get(route('admin.kategori.edit', $k))->assertOk();
        $this->actingAs($a)->put(route('admin.kategori.update', $k), ['nama' => 'Aksi Seru'])->assertRedirect();
        $this->assertDatabaseHas('kategori', ['nama' => 'Aksi Seru']);

        $p = $this->produk($a);
        $dipakai = $p->kategori;
        $this->actingAs($a)->delete(route('admin.kategori.destroy', $dipakai))->assertSessionHas('galat');
        $this->assertDatabaseHas('kategori', ['id' => $dipakai->id]);

        $this->actingAs($a)->delete(route('admin.kategori.destroy', $k))->assertSessionHas('sukses');
        $this->assertDatabaseMissing('kategori', ['id' => $k->id]);
    }
}
