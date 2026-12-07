{{-- Footer untuk pengunjung yang belum masuk (landing page). --}}
@php
    $footer = [
        'Jelajahi' => [
            ['label' => 'Cara Kerja', 'url' => url('/#cara-kerja')],
            ['label' => 'Kategori', 'url' => url('/#kategori')],
            ['label' => 'Smart Matching', 'url' => url('/#smart-matching')],
            ['label' => 'Layanan PJ', 'url' => url('/#layanan-pj')],
        ],
        'Akun' => [
            ['label' => 'Masuk', 'url' => Route::has('login') ? route('login') : null],
        ],
    ];
@endphp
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
            <p>© {{ date('Y') }} SEEKLY · Fakultas Ilmu Komputer UPNVJ</p>
            <p>Waktu ditampilkan dalam WIB</p>
        </div>
    </div>
</footer>
