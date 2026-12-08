{{-- Footer setelah login. --}}
@php
    // TODO tim backend: route 'beranda' dan halaman Laporan Saya belum ada.
    $jelajahi = [
        ['label' => 'Beranda', 'url' => Route::has('beranda') ? route('beranda') : null],
        ['label' => 'Katalog', 'url' => Route::has('items.index') ? route('items.index') : null],
        ['label' => 'Laporan Saya', 'url' => null],
    ];

    // Contoh. Jam dan lokasi resepsionis yang benar belum dikonfirmasi (lihat point.md).
    $layananPj = [
        'lokasi' => 'Resepsionis, Gedung Ki Hadjar',
        'jam' => 'Senin–Jumat, 08.00–16.00',
    ];
@endphp
<footer class="app-footer">
    <div class="site-container">
        <div class="app-footer__top">
            <div>
                <p class="brand app-footer__brand">
                    <span class="brand__mark" aria-hidden="true">
                        <svg class="icon"><use href="#icon-logo" /></svg>
                    </span>
                    <span>SEEKLY</span>
                </p>
                <p class="app-footer__desc">Lost &amp; found untuk warga Fakultas Ilmu Komputer UPNVJ.</p>
            </div>

            <nav aria-labelledby="footer-jelajahi">
                <h2 class="app-footer__heading" id="footer-jelajahi">Jelajahi</h2>
                <ul class="app-footer__list">
                    @foreach ($jelajahi as $link)
                        <li>
                            <a @if ($link['url']) href="{{ $link['url'] }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <h2 class="app-footer__heading">Layanan PJ</h2>
                <ul class="app-footer__list">
                    <li class="app-footer__info">
                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-lokasi" /></svg>
                        {{ $layananPj['lokasi'] }}
                    </li>
                    <li class="app-footer__info">
                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-jam" /></svg>
                        {{ $layananPj['jam'] }}
                    </li>
                </ul>
                <p class="app-footer__note">Serahkan barang temuan ke PJ, dan ambil barangmu di sini setelah klaim disetujui.</p>
            </div>
        </div>

        <div class="app-footer__bottom">
            <p>© {{ date('Y') }} SEEKLY · Fakultas Ilmu Komputer UPNVJ</p>
        </div>
    </div>
</footer>
