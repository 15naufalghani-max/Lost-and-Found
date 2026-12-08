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
        // Hanya memakai route dari kontrak: home, items.index, items.create, summary.index,
        // profile.index, admin.claims.index, login, register, logout.
        // Route yang belum ada bernilai null: link tetap tampil, tetapi belum bisa diklik.
        View::composer([
            'layouts.navbar-tamu',
            'layouts.navbar-app',
            'layouts.footer-tamu',
            'layouts.footer-app',
        ], function ($view) {
            $rute = fn (string $nama, array $parameter = []) => Route::has($nama) ? route($nama, $parameter) : null;

            $home = $rute('home') ?? url('/');
            $section = rtrim($home, '/').'/#'; // contoh: http://.../#cara-kerja
            $user = auth()->user();

            $nav = [
                'home' => $home,
                'katalog' => $rute('items.index'),
                'lapor_kehilangan' => $rute('items.create', ['type' => 'lost']),
                'lapor_temuan' => $rute('items.create', ['type' => 'found']),
                'laporan_saya' => $rute('summary.index'), // TODO: route summary.index belum dibuat.
                'profil' => $rute('profile.index'),
                'panel_verifikasi' => $rute('admin.claims.index'),
                'masuk' => $rute('login'),
                'daftar' => $rute('register'),
                'keluar' => $rute('logout'),
                // Belum ada di kontrak route, jadi belum bisa diklik.
                'notifikasi' => null,
                'pengaturan' => null,
            ];

            // Landing page: link menuju section di halaman yang sama.
            $menuTamu = [
                ['label' => 'Cara Kerja', 'url' => $section.'cara-kerja'],
                ['label' => 'Katalog', 'url' => $section.'kategori'],
                ['label' => 'Smart Matching', 'url' => $section.'smart-matching'],
                ['label' => 'Privasi', 'url' => $section.'privasi'],
                ['label' => 'Layanan PJ', 'url' => $section.'layanan-pj'],
            ];

            // Setelah login. Panel Verifikasi hanya untuk akun dengan role admin.
            $menuApp = [
                ['label' => 'Beranda', 'url' => $nav['home'], 'aktif' => request()->routeIs('home')],
                ['label' => 'Katalog', 'url' => $nav['katalog'], 'aktif' => request()->routeIs('items.index')],
                ['label' => 'Laporan Saya', 'url' => $nav['laporan_saya'], 'aktif' => request()->routeIs('summary.*')],
            ];
            if (($user?->role ?? null) === 'admin') {
                $menuApp[] = ['label' => 'Panel Verifikasi', 'url' => $nav['panel_verifikasi'], 'aktif' => request()->routeIs('admin.claims.*')];
            }

            $footerTamu = [
                'Jelajahi' => [
                    ['label' => 'Cara Kerja', 'url' => $section.'cara-kerja'],
                    ['label' => 'Kategori', 'url' => $section.'kategori'],
                    ['label' => 'Smart Matching', 'url' => $section.'smart-matching'],
                    ['label' => 'Layanan PJ', 'url' => $section.'layanan-pj'],
                ],
                'Akun' => [
                    ['label' => 'Masuk', 'url' => $nav['masuk']],
                    ['label' => 'Daftar', 'url' => $nav['daftar']],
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