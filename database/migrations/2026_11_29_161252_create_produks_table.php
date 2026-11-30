<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->string('judul', 150);
            $table->string('deskripsi_singkat', 200);
            $table->text('deskripsi');
            $table->string('gambar_sampul', 255)->nullable();
            $table->string('versi', 20)->default('1.0.0');
            $table->string('engine', 50)->default('Godot');
            $table->string('platform', 50)->default('Windows');
            $table->string('status', 20)->default('rilis');
            $table->date('tanggal_rilis')->nullable();
            $table->string('link_itch', 255);
            $table->string('link_github', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};