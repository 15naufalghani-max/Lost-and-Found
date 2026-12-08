{{--
    Layout utama SEEKLY (FIK Lost & Found).

    Cara pakai di halaman lain:
        @extends('layouts.app')                        -> otomatis: versi tamu bila belum login,
                                                          versi app bila sudah login
        @extends('layouts.app', ['navbar' => 'tamu'])  -> paksa versi tamu (atau 'app')
        @section('title', 'Judul Halaman')
        @section('content') ... @endsection

    Navbar dan footer ada di resources/views/partials:
        navbar-tamu, navbar-app, footer-tamu, footer-app.
    Data menunya dikirim dari app/Providers/AppServiceProvider.php (View::composer).
--}}
@php
    // Hanya dua pilihan. Tanpa parameter, dipilih dari status login.
    $jenisNavbar = $navbar ?? (auth()->check() ? 'app' : 'tamu');
    $jenisNavbar = $jenisNavbar === 'app' ? 'app' : 'tamu';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'SEEKLY, platform lost & found untuk warga Fakultas Ilmu Komputer UPNVJ.')">
    <title>@yield('title', 'Beranda') | SEEKLY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap">

    @vite(['resources/css/app.css'])
</head>
<body class="site-body">
    {{-- Ikon SVG dipanggil sekali di sini supaya bisa dipakai semua halaman. --}}
    @include('partials.landing-icons')

    <a class="skip-link" href="#konten">Langsung ke konten</a>

    @include('layouts.navbar-' . $jenisNavbar)

    <main id="konten">
        @yield('content')
    </main>

    @include('layouts.footer-' . $jenisNavbar)
</body>
</html>
