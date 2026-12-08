@extends('layouts.app')

@section('title', 'Profil')
@section('description', 'Atur nama, foto, dan kontakmu di SEEKLY FIK UPNVJ.')

@php
    $userInitial = mb_strtoupper(mb_substr(trim($user->name), 0, 1)) ?: 'U';
    $emailLower = mb_strtolower((string) $user->email);

    if (str_ends_with($emailLower, '@dosen.upnvj.ac.id')) {
        $derivedRole = 'Dosen';
    } elseif (str_ends_with($emailLower, '@mahasiswa.upnvj.ac.id')) {
        $derivedRole = 'Mahasiswa';
    } else {
        $derivedRole = 'Civitas UPNVJ';
    }

    $roleLabel = (string) ($user->role ?? $derivedRole);
    $usernameRaw = trim((string) ($user->username ?? ''));
    $usernameHandle = ltrim($usernameRaw, '@');
    $usernameInputValue = $usernameHandle !== '' ? '@' . $usernameHandle : '';
    $usernameSidebarText = $usernameHandle !== '' ? '@' . $usernameHandle : '@username belum diatur';

    $whatsappValue = (string) ($user->whatsapp ?? '');
    $lineIdValue = (string) ($user->line_id ?? '');
    $studyProgramValue = (string) ($user->program_studi ?? '');
    $hasContact = trim($whatsappValue) !== '' || trim($lineIdValue) !== '';

    $totalReports = $items->count();
    $activeReports = $items->where('status', \App\Models\Item::STATUS_OPEN)->count();
    $resolvedReports = $items->where('status', \App\Models\Item::STATUS_RESOLVED)->count();
@endphp

@section('content')
    @include('partials.landing-icons')

    <section class="profile-page" aria-labelledby="judul-profil">
        <div class="site-container">
            {{-- Header Halaman & Toast Simpan --}}
            <div class="profile-header">
                <div>
                    <h1 class="profile-title" id="judul-profil">Profil</h1>
                    <p class="profile-subtitle">Atur nama, foto, dan kontakmu. Data kampus diambil dari akun UPNVJ.</p>
                </div>

                <div class="profile-toast" role="status" aria-live="polite" data-profile-toast hidden>
                    <svg class="icon profile-toast__icon" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M8.5 12.5l2.5 2.5 4.5-5" />
                    </svg>
                    <div>
                        <p class="profile-toast__title">Profil tersimpan</p>
                        <p class="profile-toast__text">Kontakmu akan dipakai untuk mengisi form laporan dan klaim.</p>
                        <p class="profile-toast__note">Mode pratinjau frontend — belum tersimpan ke database.</p>
                    </div>
                    <button type="button" class="profile-toast__close" aria-label="Tutup notifikasi" data-toast-close>&times;</button>
                </div>
            </div>

            {{-- Banner Pengingat Kontak Kosong --}}
            <div class="profile-reminder" role="note" data-contact-reminder @if ($hasContact) hidden @endif>
                <svg class="icon profile-reminder__icon" viewBox="0 0 24 24" aria-hidden="true">
                    <use href="#icon-info" />
                </svg>
                <p>Lengkapi kontakmu (WhatsApp atau ID LINE) supaya form laporan dan klaim terisi otomatis.</p>
            </div>

            {{-- Kartu Utama Profil --}}
            <div class="card profile-card">
                <div class="profile-grid">
                    {{-- Kolom Kiri: Avatar & Identitas Singkat --}}
                    <aside class="profile-sidebar" aria-label="Ringkasan profil">
                        <div class="profile-avatar">
                            <div class="profile-avatar__circle">
                                <span class="profile-avatar__initial" data-avatar-initial>{{ $userInitial }}</span>
                                <img class="profile-avatar__img" src="" alt="Foto profil {{ $user->name }}" data-avatar-img hidden>
                            </div>
                            <button type="button" class="profile-avatar__cam" aria-label="Ubah foto profil" data-avatar-trigger>
                                <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                                    <use href="#icon-kamera" />
                                </svg>
                            </button>
                        </div>

                        <p class="profile-sidebar__name" data-sidebar-name>{{ $user->name }}</p>
                        <p class="profile-sidebar__username" data-sidebar-username>{{ $usernameSidebarText }}</p>
                        <span class="profile-role-badge">{{ $roleLabel }}</span>

                        <input id="profile-avatar-input" type="file" accept="image/jpeg,image/png" class="visually-hidden">
                        <button type="button" class="profile-photo-btn" data-avatar-trigger>
                            <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                                <use href="#icon-kamera" />
                            </svg>
                            Ganti foto
                        </button>
                        <p class="profile-photo-hint">JPG/PNG, maks. 2 MB.</p>
                        <p class="profile-photo-error" role="alert" data-photo-error hidden></p>
                    </aside>

                    {{-- Kolom Kanan: Form Profil (Frontend-Only Demo) --}}
                    <form class="profile-form" data-profile-form novalidate>
                        {{-- Seksi Nama --}}
                        <section class="profile-section" aria-labelledby="seksi-nama">
                            <h2 class="profile-section__title" id="seksi-nama">Nama</h2>

                            <div class="profile-fields">
                                <div class="profile-field">
                                    <label class="profile-label" for="profile-name">Nama lengkap</label>
                                    <input
                                        id="profile-name"
                                        name="name"
                                        type="text"
                                        class="profile-input"
                                        value="{{ $user->name }}"
                                        placeholder="Nama lengkap kamu"
                                        required
                                    >
                                    <p class="profile-helper">Bisa disesuaikan, mis. tanpa gelar.</p>
                                </div>

                                <div class="profile-field">
                                    <label class="profile-label" for="profile-username">Username</label>
                                    <input
                                        id="profile-username"
                                        name="username"
                                        type="text"
                                        class="profile-input"
                                        value="{{ $usernameInputValue }}"
                                        placeholder="@username"
                                        autocomplete="off"
                                    >
                                    <p class="profile-helper" data-username-helper>Tampil di komentar. Harus unik.</p>
                                </div>
                            </div>
                        </section>

                        {{-- Seksi Kontak --}}
                        <section class="profile-section" aria-labelledby="seksi-kontak">
                            <h2 class="profile-section__title" id="seksi-kontak">Kontak</h2>
                            <p class="profile-section__desc">Tidak tampil publik. Dipakai untuk mengisi form laporan dan klaim secara otomatis.</p>

                            <div class="profile-fields">
                                <div class="profile-field">
                                    <label class="profile-label" for="profile-whatsapp">WhatsApp</label>
                                    <input
                                        id="profile-whatsapp"
                                        name="whatsapp"
                                        type="tel"
                                        class="profile-input"
                                        value="{{ $whatsappValue }}"
                                        placeholder="08xxxxxxxxxx"
                                    >
                                    <p class="profile-helper" data-whatsapp-helper>Diawali 08 atau 62.</p>
                                </div>

                                <div class="profile-field">
                                    <label class="profile-label" for="profile-line">
                                        ID LINE <span class="profile-label__optional">(opsional)</span>
                                    </label>
                                    <input
                                        id="profile-line"
                                        name="line_id"
                                        type="text"
                                        class="profile-input"
                                        value="{{ $lineIdValue }}"
                                        placeholder="ID LINE kamu"
                                    >
                                    <p class="profile-helper" data-line-helper>Tanpa spasi.</p>
                                </div>
                            </div>
                        </section>

                        {{-- Seksi Data Kampus (Read-Only) --}}
                        <section class="profile-section" aria-labelledby="seksi-kampus">
                            <h2 class="profile-section__title" id="seksi-kampus">Data kampus</h2>
                            <p class="profile-section__desc">Diambil dari akun UPNVJ dan tidak bisa diubah di sini.</p>

                            <div class="profile-fields">
                                <div class="profile-field">
                                    <label class="profile-label" for="campus-email">Email UPNVJ</label>
                                    <div class="profile-input-wrap">
                                        <input
                                            id="campus-email"
                                            type="email"
                                            class="profile-input profile-input--readonly"
                                            value="{{ $user->email }}"
                                            readonly
                                            disabled
                                        >
                                        <svg class="icon icon--small profile-input__lock" viewBox="0 0 24 24" aria-hidden="true">
                                            <use href="#icon-gembok" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="profile-field">
                                    <label class="profile-label" for="campus-nim">NIM</label>
                                    <div class="profile-input-wrap">
                                        <input
                                            id="campus-nim"
                                            type="text"
                                            class="profile-input profile-input--readonly"
                                            value="{{ $user->nim ?? '' }}"
                                            placeholder="Tidak tersedia"
                                            readonly
                                            disabled
                                        >
                                        <svg class="icon icon--small profile-input__lock" viewBox="0 0 24 24" aria-hidden="true">
                                            <use href="#icon-gembok" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="profile-field">
                                    <label class="profile-label" for="campus-prodi">Program studi</label>
                                    <div class="profile-input-wrap">
                                        <input
                                            id="campus-prodi"
                                            type="text"
                                            class="profile-input profile-input--readonly"
                                            value="{{ $studyProgramValue }}"
                                            placeholder="Belum tersedia di database"
                                            readonly
                                            disabled
                                        >
                                        <svg class="icon icon--small profile-input__lock" viewBox="0 0 24 24" aria-hidden="true">
                                            <use href="#icon-gembok" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="profile-field">
                                    <label class="profile-label" for="campus-role">Peran</label>
                                    <div class="profile-input-wrap">
                                        <input
                                            id="campus-role"
                                            type="text"
                                            class="profile-input profile-input--readonly"
                                            value="{{ $roleLabel }}"
                                            readonly
                                            disabled
                                        >
                                        <svg class="icon icon--small profile-input__lock" viewBox="0 0 24 24" aria-hidden="true">
                                            <use href="#icon-gembok" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- Bar Aksi Simpan & Batal --}}
                        <div class="profile-actions">
                            <span class="profile-status-text" data-profile-status>Belum ada perubahan</span>
                            <button type="button" class="profile-btn-cancel" data-profile-cancel hidden>Batal</button>
                            <button type="submit" class="profile-btn-save" data-profile-save disabled>Simpan perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Kartu Statistik & Riwayat Laporan --}}
            <section class="card profile-stats-card" id="laporan-saya" aria-labelledby="judul-statistik">
                <h2 id="judul-statistik" class="visually-hidden">Ringkasan laporan saya</h2>
                <div class="profile-stats-row">
                    <div class="profile-stats-list">
                        <div class="profile-stat">
                            <span class="profile-stat__value">{{ $totalReports }}</span>
                            <span class="profile-stat__label">laporan dibuat</span>
                        </div>
                        <div class="profile-stat">
                            <span class="profile-stat__value">{{ $activeReports }}</span>
                            <span class="profile-stat__label">masih aktif</span>
                        </div>
                        <div class="profile-stat">
                            <span class="profile-stat__value">{{ $resolvedReports }}</span>
                            <span class="profile-stat__label">berhasil dikembalikan</span>
                        </div>
                    </div>

                    <button type="button" class="profile-stats-link" data-open-reports>
                        Lihat Laporan Saya
                        <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </div>

                {{-- Daftar Riwayat Laporan & Klaim (Collapsible agar tetap rapi dan kompatibel) --}}
                <details class="profile-history" id="riwayat-laporan">
                    <summary class="profile-history__summary">
                        Lihat daftar laporan ({{ $items->count() }}) &amp; klaim ({{ $claims->count() }})
                    </summary>

                    <div class="profile-history__grid">
                        <div>
                            <h3 class="profile-history__heading">Riwayat Laporan Saya ({{ $items->count() }})</h3>
                            <div class="profile-history__list">
                                @forelse ($items as $item)
                                    <a href="{{ route('items.show', $item) }}" class="profile-history__item">
                                        <span>{{ $item->title }} ({{ strtoupper($item->type) }})</span>
                                        <span class="profile-history__badge">{{ $item->status }}</span>
                                    </a>
                                @empty
                                    <p class="profile-history__empty">Belum ada laporan.</p>
                                @endforelse
                            </div>
                        </div>

                        <div>
                            <h3 class="profile-history__heading">Riwayat Klaim Saya ({{ $claims->count() }})</h3>
                            <div class="profile-history__list">
                                @forelse ($claims as $claim)
                                    <a href="{{ route('items.show', $claim->item) }}" class="profile-history__item">
                                        <span>{{ $claim->item->title }}</span>
                                        <span class="profile-history__badge">{{ $claim->status }}</span>
                                    </a>
                                @empty
                                    <p class="profile-history__empty">Belum ada klaim yang diajukan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </details>
            </section>
        </div>
    </section>
@endsection

@section('footer')
    <footer class="site-footer site-footer--profile">
        <div class="site-container">
            <div class="site-footer__top">
                <div class="site-footer__about">
                    <div class="site-footer__brand-row">
                        <span class="brand__mark" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24">
                                <circle cx="10" cy="10" r="6.5" />
                                <path d="M15 15l6 6M7.5 10h5" />
                            </svg>
                        </span>
                        <p class="site-footer__brand">SEEKLY</p>
                    </div>
                    <p class="site-footer__desc">Lost &amp; found untuk warga Fakultas Ilmu Komputer UPNVJ.</p>
                </div>

                <nav class="site-footer__nav" aria-label="Menu footer">
                    <div>
                        <h2 class="site-footer__heading">Jelajahi</h2>
                        <ul class="site-footer__links">
                            <li><a href="{{ route('home') }}">Beranda</a></li>
                            <li><a href="{{ route('items.index') }}">Katalog</a></li>
                            <li><a href="#laporan-saya">Laporan Saya</a></li>
                        </ul>
                    </div>

                    <div>
                        <h2 class="site-footer__heading">Layanan PJ</h2>
                        <ul class="site-footer__service-list">
                            <li class="site-footer__service-item">
                                <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                                    <use href="#icon-lokasi" />
                                </svg>
                                <span>Resepsionis, Gedung Ki Hadjar</span>
                            </li>
                            <li class="site-footer__service-item">
                                <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                                    <use href="#icon-jam" />
                                </svg>
                                <span>Senin–Jumat, 08.00–16.00</span>
                            </li>
                        </ul>
                        <p class="site-footer__service-note">Serahkan barang temuan ke PJ, dan ambil barangmu di sini setelah klaim disetujui.</p>
                    </div>
                </nav>
            </div>

            <div class="site-footer__bottom">
                <p>&copy; {{ date('Y') }} SEEKLY &middot; Fakultas Ilmu Komputer UPNVJ</p>
            </div>
        </div>
    </footer>
@endsection
