{{-- Navbar setelah login (Beranda, Katalog, Laporan Saya). Versi desktop. --}}
@php
    // Nama diambil dari akun yang sedang masuk. "Kenzia" hanya contoh bila belum login.
    $namaPengguna = auth()->user()?->name ?? 'Kenzia';
    $namaDepan = Str::before($namaPengguna, ' ');
    $inisial = Str::upper(Str::substr($namaPengguna, 0, 1));

    // TODO tim backend: route 'beranda' dan halaman Laporan Saya, Pengaturan, Notifikasi belum ada.
    // Selama route belum ada (null), link tampil tetapi belum bisa diklik.
    $url = [
        'beranda' => Route::has('beranda') ? route('beranda') : null,
        'katalog' => Route::has('items.index') ? route('items.index') : null,
        'laporan_saya' => null,
        'lapor_kehilangan' => Route::has('items.create') ? route('items.create', ['type' => 'lost']) : null,
        'lapor_temuan' => Route::has('items.create') ? route('items.create', ['type' => 'found']) : null,
        'notifikasi' => null,
        'profil' => Route::has('profile.index') ? route('profile.index') : null,
        'pengaturan' => null,
        'keluar' => Route::has('logout') ? route('logout') : null,
    ];

    $menu = [
        ['label' => 'Beranda', 'url' => $url['beranda'], 'aktif' => request()->routeIs('beranda')],
        ['label' => 'Katalog', 'url' => $url['katalog'], 'aktif' => request()->routeIs('items.index')],
        ['label' => 'Laporan Saya', 'url' => $url['laporan_saya'], 'aktif' => false],
    ];
@endphp
<header class="site-header">
    <div class="site-container site-nav">
        <div class="app-nav__left">
            <a class="brand" href="{{ $url['beranda'] ?? url('/') }}">
                <span class="brand__mark" aria-hidden="true">
                    <svg class="icon"><use href="#icon-logo" /></svg>
                </span>
                <span>SEEKLY</span>
            </a>

            <nav aria-label="Menu utama">
                <ul class="site-nav__links">
                    @foreach ($menu as $item)
                        <li>
                            <a class="site-nav__link"
                                @if ($item['url']) href="{{ $item['url'] }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif
                                @if ($item['aktif']) aria-current="page" @endif>{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="app-nav__right">
            {{-- Tombol lapor dengan menu pilihan --}}
            <details class="dropdown">
                <summary class="btn btn--primary btn--small">
                    <svg class="icon icon--small" aria-hidden="true"><use href="#icon-plus" /></svg>
                    Lapor barang
                </summary>
                <div class="dropdown__menu">
                    <a class="dropdown__item"
                        @if ($url['lapor_kehilangan']) href="{{ $url['lapor_kehilangan'] }}" @else role="link" aria-disabled="true" @endif>
                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-lapor" /></svg>
                        Lapor Kehilangan
                    </a>
                    <a class="dropdown__item"
                        @if ($url['lapor_temuan']) href="{{ $url['lapor_temuan'] }}" @else role="link" aria-disabled="true" @endif>
                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-kamera" /></svg>
                        Lapor Temuan
                    </a>
                </div>
            </details>

            {{-- Notifikasi. Titik oranye = ada yang belum dibaca (contoh). --}}
            <a class="icon-btn"
                @if ($url['notifikasi']) href="{{ $url['notifikasi'] }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>
                <svg class="icon" aria-hidden="true"><use href="#icon-lonceng" /></svg>
                <span class="icon-btn__dot" aria-hidden="true"></span>
                <span class="visually-hidden">Notifikasi, ada yang belum dibaca</span>
            </a>

            {{-- Menu akun --}}
            <details class="dropdown">
                <summary class="account-btn">
                    <span class="avatar" aria-hidden="true">{{ $inisial }}</span>
                    <span><span class="visually-hidden">Menu akun </span>{{ $namaDepan }}</span>
                    <svg class="icon icon--small dropdown__chevron" aria-hidden="true"><use href="#icon-panah-bawah" /></svg>
                </summary>
                <div class="dropdown__menu">
                    <a class="dropdown__item"
                        @if ($url['profil']) href="{{ $url['profil'] }}" @else role="link" aria-disabled="true" @endif>
                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-profil" /></svg>
                        Profil
                    </a>
                    <a class="dropdown__item"
                        @if ($url['pengaturan']) href="{{ $url['pengaturan'] }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>
                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-pengaturan" /></svg>
                        Pengaturan
                    </a>
                    @if ($url['keluar'])
                        <div class="dropdown__divider" aria-hidden="true"></div>
                        {{-- Logout wajib lewat POST + token CSRF, bukan link biasa. --}}
                        <form method="POST" action="{{ $url['keluar'] }}">
                            @csrf
                            <button class="dropdown__item dropdown__item--danger" type="submit">
                                <svg class="icon icon--small" aria-hidden="true"><use href="#icon-keluar" /></svg>
                                Keluar akun
                            </button>
                        </form>
                    @endif
                </div>
            </details>
        </div>
    </div>
</header>
