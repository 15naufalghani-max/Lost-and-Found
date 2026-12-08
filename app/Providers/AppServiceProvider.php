<?php

namespace App\Providers;

use App\Services\Matching\GeminiMatchProvider;
use App\Services\Matching\MatchProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MatchProvider::class, GeminiMatchProvider::class);
    }

    public function boot(): void
    {
        // Data navigasi untuk navbar dan footer (milik Kenzia, lihat tabel pembagian tugas).
        // Route yang belum ada bernilai null: link tetap tampil, tetapi belum bisa diklik.
        View::composer([
            'layouts.navbar-tamu',
            'layouts.navbar-app',
            'layouts.footer-tamu',
            'layouts.footer-app',
        ], function ($view) {
            $rute = fn (string $nama, array $parameter = []) => Route::has($nama) ? route($nama, $parameter) : null;

            $home = $rute('home') ?? url('/');
            $section = rtrim($home, '/').'/#';

            $nav = [
                'home' => $home,
                'katalog' => $rute('items.index'),
                'lapor_kehilangan' => $rute('items.create', ['type' => 'lost']),
                'lapor_temuan' => $rute('items.create', ['type' => 'found']),
                'laporan_saya' => $rute('summary.index'),
                'profil' => $rute('profile.index'),
                'pengaturan' => $rute('settings.index'),
                'masuk' => $rute('login'),
                'keluar' => $rute('logout'),
                'notifikasi' => null,
            ];

            $menuTamu = [
                ['label' => 'Cara Kerja', 'url' => $section.'cara-kerja'],
                ['label' => 'Katalog', 'url' => $section.'kategori'],
                ['label' => 'Smart Matching', 'url' => $section.'smart-matching'],
                ['label' => 'Privasi', 'url' => $section.'privasi'],
                ['label' => 'Layanan PJ', 'url' => $section.'layanan-pj'],
            ];

            $menuApp = [
                ['label' => 'Beranda', 'url' => $nav['home'], 'aktif' => request()->routeIs('home')],
                ['label' => 'Katalog', 'url' => $nav['katalog'], 'aktif' => request()->routeIs('items.index')],
                ['label' => 'Laporan Saya', 'url' => $nav['laporan_saya'], 'aktif' => request()->routeIs('summary.*')],
            ];

            $footerTamu = [
                'Jelajahi' => [
                    ['label' => 'Cara Kerja', 'url' => $section.'cara-kerja'],
                    ['label' => 'Kategori', 'url' => $section.'kategori'],
                    ['label' => 'Smart Matching', 'url' => $section.'smart-matching'],
                    ['label' => 'Layanan PJ', 'url' => $section.'layanan-pj'],
                ],
                'Akun' => [
                    ['label' => 'Masuk', 'url' => $nav['masuk']],
                ],
            ];

            $footerApp = [
                ['label' => 'Beranda', 'url' => $nav['home']],
                ['label' => 'Katalog', 'url' => $nav['katalog']],
                ['label' => 'Laporan Saya', 'url' => $nav['laporan_saya']],
            ];

            $view->with(compact('nav', 'menuTamu', 'menuApp', 'footerTamu', 'footerApp'));
        });
    }
}
