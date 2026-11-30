<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Link itch.io boleh kosong (untuk game yang tidak punya halaman itch.io)
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->string('link_itch', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->string('link_itch', 255)->nullable(false)->change();
        });
    }
};
