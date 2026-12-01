<?php

namespace App\Providers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Angka ringkasan untuk kartu statistik dan sambutan
        View::composer('partials.statistik', function ($view) {
            $view->with('statistik', [
                'game' => Produk::count(),
                'tersedia' => Produk::where('status', 'rilis')->count(),
                'segera' => Produk::where('status', '!=', 'rilis')->count(),
                'kategori' => Kategori::count(),
            ]);
        });
    }
}
