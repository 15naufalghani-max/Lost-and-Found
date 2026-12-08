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
        View::composer([
            'layouts.navbar-tamu',
            'layouts.navbar-app',
            'layouts.footer-tamu',
            'layouts.footer-app',
        ], function ($view) {
            $rute = fn (string $nama, array $parameter = []) => Route::has($nama) ? route($nama, $parameter) : null;

            $home = $rute('home') ?? url('/');
            $section = rtrim($home, '/').'/#';
            $user = auth()->user();

            $nav = [
                'home' => $home,
                'katalog' => $rute('items.index'),
                'lapor_kehilangan' => $rute('items.create', ['type' => 'lost']),
                'lapor_temuan' => $rute('items.create', ['type' => 'found']),
                'laporan_saya' => $rute('profile.index') ? $rute('profile.index').'#laporan-saya' : null,
                'profil' => $rute('profile.index'),
                'panel_verifikasi' => $rute('admin.claims.index'),
                'masuk' => $rute('login'),
                'daftar' => $rute('register'),
                'keluar' => $rute('logout'),
                'notifikasi' => null,
                'pengaturan' => null,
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
                ['label' => 'Laporan Saya', 'url' => $nav['laporan_saya'], 'aktif' => request()->routeIs('profile.*')],
            ];
            if (in_array(mb_strtolower((string) ($user?->role ?? '')), ['admin', 'pj'], true)) {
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