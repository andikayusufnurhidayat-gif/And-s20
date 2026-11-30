<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 4 akun admin (kombinasi dari user)
        $admin = User::create([
            'nama' => 'Admin 1',
            'email' => 'admin1@gmail.com',
            'password' => Hash::make('admin123'),
            'peran' => 'admin',
        ]);

        User::create([
            'nama' => 'Admin 2',
            'email' => 'admin2@gmail.com',
            'password' => Hash::make('Admin@777_'),
            'peran' => 'admin',
        ]);

        User::create([
            'nama' => 'Admin 3',
            'email' => 'admin3@gmail.com',
            'password' => Hash::make('Admin*853@_'),
            'peran' => 'admin',
        ]);

        User::create([
            'nama' => 'Admin 4',
            'email' => 'admin4@gmail.com',
            'password' => Hash::make('Admin!@899_*'),
            'peran' => 'admin',
        ]);

        // Akun pengunjung untuk uji
        User::create([
            'nama' => 'User Uji',
            'email' => 'user@andgames.test',
            'password' => Hash::make('user12345'),
            'peran' => 'pengunjung',
        ]);

        $horor = Kategori::create([
            'nama' => 'Horor',
            'deskripsi' => 'Game menegangkan dan penuh misteri',
        ]);

        Kategori::create([
            'nama' => 'Aksi',
            'deskripsi' => 'Game penuh aksi dan reflek',
        ]);

        $petualangan = Kategori::create([
            'nama' => 'Petualangan',
            'deskripsi' => 'Game eksplorasi dan cerita',
        ]);

        Produk::create([
            'pengguna_id' => $admin->id,
            'kategori_id' => $horor->id,
            'judul' => 'After The Bell',
            'deskripsi_singkat' => 'Bel pulang sudah berbunyi. Mengapa kamu masih di sini?',
            'deskripsi' => "Bel pulang telah berbunyi, tetapi ada sesuatu yang menahanmu di sekolah. Telusuri lorong sunyi, kumpulkan item, hindari guru, dan temukan jalan keluar.",
            'gambar_sampul' => 'images/sampul-after-the-bell.jpg',
            'versi' => '1.0.0',
            'engine' => 'Godot',
            'platform' => 'Windows',
            'status' => 'rilis',
            'tanggal_rilis' => '2026-11-26',
            'link_itch' => 'https://username.itch.io/game-1',
            'link_github' => 'https://github.com/username/game-1',
        ]);

        Produk::create([
            'pengguna_id' => $admin->id,
            'kategori_id' => $petualangan->id,
            'judul' => 'Judul Game 2',
            'deskripsi_singkat' => 'Deskripsi singkat game kedua.',
            'deskripsi' => 'Deskripsi lengkap game kedua.',
            'status' => 'segera',
            'link_itch' => 'https://username.itch.io/game-2',
        ]);
    }
}