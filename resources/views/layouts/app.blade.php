<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Platform lost & found untuk warga Fakultas Ilmu Komputer UPNVJ.')">
    <title>@yield('title', 'Beranda') | FIK Lost &amp; Found</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="site-body">
    <a class="skip-link" href="#konten">Langsung ke konten</a>

    <header class="site-header">
        @auth
            @php
                $authUser = auth()->user();
                $firstName = \Illuminate\Support\Str::before(trim($authUser->name), ' ') ?: $authUser->name;
                $userInitial = mb_strtoupper(mb_substr(trim($authUser->name), 0, 1)) ?: 'U';
            @endphp
            <div class="site-container site-nav site-nav--auth">
                <div class="site-nav__left">
                    {{-- Menu tablet dan mobile (kiri bersama brand sesuai desain) --}}
                    <details class="mobile-menu mobile-menu--auth">
                        <summary class="mobile-menu__toggle" aria-label="Buka atau tutup menu">
                            <span class="visually-hidden">Buka atau tutup menu</span>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 6h18M3 12h18M3 18h18" />
                            </svg>
                        </summary>
                        <nav class="mobile-menu__panel" aria-label="Menu mobile">
                            <ul class="mobile-menu__links">
                                <li><a class="mobile-menu__link" href="{{ route('home') }}">Beranda</a></li>
                                <li><a class="mobile-menu__link" href="{{ route('items.index') }}">Katalog</a></li>
                                <li><a class="mobile-menu__link" href="{{ route('profile.index') }}#laporan-saya">Laporan Saya</a></li>
                                <li><a class="mobile-menu__link" href="{{ route('profile.index') }}">Profil Saya</a></li>
                            </ul>
                            <div class="mobile-menu__actions">
                                <a class="btn btn--primary" href="{{ route('items.create') }}">
                                    <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 5v14M5 12h14" />
                                    </svg>
                                    Lapor barang
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn--plain mobile-menu__logout">Keluar</button>
                                </form>
                            </div>
                        </nav>
                    </details>

                    <a class="brand" href="{{ route('home') }}">
                        <span class="brand__mark" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24">
                                <circle cx="10" cy="10" r="6.5" />
                                <path d="M15 15l6 6M7.5 10h5" />
                            </svg>
                        </span>
                        <span>SEEKLY</span>
                    </a>
                </div>

                {{-- Menu desktop --}}
                <nav class="site-nav__main" aria-label="Menu utama">
                    <ul class="site-nav__links">
                        <li><a class="site-nav__link" href="{{ route('home') }}">Beranda</a></li>
                        <li><a class="site-nav__link" href="{{ route('items.index') }}">Katalog</a></li>
                        <li><a class="site-nav__link" href="{{ route('profile.index') }}#laporan-saya">Laporan Saya</a></li>
                    </ul>
                </nav>

                {{-- Aksi kanan --}}
                <div class="site-nav__actions">
                    <a class="btn btn--primary btn--small site-nav__cta" href="{{ route('items.create') }}">
                        <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Lapor barang
                    </a>

                    <details class="nav-notif">
                        <summary class="nav-icon-btn" aria-label="Notifikasi">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                            </svg>
                            <span class="nav-notif__dot" aria-hidden="true"></span>
                        </summary>
                        <div class="nav-popover" role="region" aria-label="Daftar notifikasi">
                            <p class="nav-popover__title">Notifikasi</p>
                            <p class="nav-popover__empty">Belum ada notifikasi baru saat ini.</p>
                        </div>
                    </details>

                    <details class="nav-user">
                        <summary class="nav-user__pill">
                            <span class="nav-user__avatar" data-nav-avatar>
                                <span data-nav-avatar-initial>{{ $userInitial }}</span>
                                <img src="" alt="" data-nav-avatar-img hidden>
                            </span>
                            <span class="nav-user__name" data-nav-first-name>{{ $firstName }}</span>
                            <svg class="icon icon--small nav-user__chevron" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </summary>
                        <div class="nav-user__menu">
                            <a class="nav-user__item" href="{{ route('profile.index') }}">Profil Saya</a>
                            <a class="nav-user__item" href="{{ route('items.index') }}">Katalog Barang</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-user__item nav-user__item--danger">Keluar</button>
                            </form>
                        </div>
                    </details>
                </div>
            </div>
        @else
            <div class="site-container site-nav">
                <a class="brand" href="{{ url('/') }}">
                    <span class="brand__mark" aria-hidden="true">
                        <svg class="icon" viewBox="0 0 24 24">
                            <circle cx="10" cy="10" r="6.5" />
                            <path d="M15 15l6 6M7.5 10h5" />
                        </svg>
                    </span>
                    <span>SEEKLY</span>
                </a>

                {{-- Menu desktop --}}
                <nav class="site-nav__main" aria-label="Menu utama">
                    <ul class="site-nav__links">
                        @foreach ($menu as $item)
                            <li><a class="site-nav__link" href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <a class="btn btn--primary btn--small site-nav__cta"
                    @if ($halaman['masuk']) href="{{ $halaman['masuk'] }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>Masuk</a>

                {{-- Menu tablet dan mobile --}}
                <details class="mobile-menu">
                    <summary class="mobile-menu__toggle">
                        <span class="visually-hidden">Buka atau tutup menu</span>
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 6h18M3 12h18M3 18h18" />
                        </svg>
                    </summary>
                    <nav class="mobile-menu__panel" aria-label="Menu mobile">
                        <ul class="mobile-menu__links">
                            @foreach ($menu as $item)
                                <li><a class="mobile-menu__link" href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                            @endforeach
                        </ul>
                        <a class="btn btn--primary"
                            @if ($halaman['masuk']) href="{{ $halaman['masuk'] }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>Masuk</a>
                    </nav>
                </details>
            </div>
        @endauth
    </header>

    <main id="konten">
        @yield('content')
    </main>

    @hasSection('footer')
        @yield('footer')
    @else
        <footer class="site-footer">
            <div class="site-container">
                <div class="site-footer__top">
                    <div class="site-footer__about">
                        <p class="site-footer__brand">SEEKLY</p>
                        <p class="site-footer__desc">Platform lost &amp; found untuk warga Fakultas Ilmu Komputer, Universitas Pembangunan Nasional “Veteran” Jakarta.</p>
                    </div>

                    <nav class="site-footer__nav" aria-label="Menu footer">
                        @foreach ($footer as $judul => $links)
                            <div>
                                <h2 class="site-footer__heading">{{ $judul }}</h2>
                                <ul class="site-footer__links">
                                    @foreach ($links as $link)
                                        <li>
                                            <a @if ($link['url']) href="{{ $link['url'] }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>{{ $link['label'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </nav>
                </div>

                <div class="site-footer__bottom">
                    <p>© {{ date('Y') }} FIK Lost &amp; Found · Fakultas Ilmu Komputer UPNVJ</p>
                    <p>Waktu ditampilkan dalam WIB</p>
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
