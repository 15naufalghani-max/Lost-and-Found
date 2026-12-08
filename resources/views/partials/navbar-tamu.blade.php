{{-- Navbar untuk pengunjung yang belum masuk (landing page). --}}
@php
    $menu = [
        ['label' => 'Cara Kerja', 'url' => url('/#cara-kerja')],
        ['label' => 'Katalog', 'url' => url('/#kategori')],
        ['label' => 'Smart Matching', 'url' => url('/#smart-matching')],
        ['label' => 'Privasi', 'url' => url('/#privasi')],
        ['label' => 'Layanan PJ', 'url' => url('/#layanan-pj')],
    ];

    // Selama route belum ada, link tampil tetapi belum bisa diklik.
    $urlMasuk = Route::has('login') ? route('login') : null;
@endphp
<header class="site-header">
    <div class="site-container site-nav site-nav--tamu">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand__mark" aria-hidden="true">
                <svg class="icon"><use href="#icon-logo" /></svg>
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
            @if ($urlMasuk) href="{{ $urlMasuk }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>Masuk</a>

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
                    @if ($urlMasuk) href="{{ $urlMasuk }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>Masuk</a>
            </nav>
        </details>
    </div>
</header>
