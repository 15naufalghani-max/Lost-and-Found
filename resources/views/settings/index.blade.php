{{--
    Halaman Pengaturan (Figma: "11 — Pengaturan", desktop 1366 dan mobile 360).
    Data dari SettingsController@index: $user.
    - Notifikasi: 3 sakelar bisa diubah, "Status klaim" selalu aktif. Disimpan lewat PATCH settings.update.
    - Akun: tombol "Keluar akun" membuka dialog konfirmasi (#konfirmasi-keluar) tanpa JavaScript.
    resources/js/settings.js hanya membuat tombol Simpan aktif setelah ada perubahan.
--}}
@extends('layouts.app')

@section('title', 'Pengaturan')

@php
    $notifikasi = [
        [
            'kunci' => 'barang_ditemukan',
            'judul' => 'Ada yang menemukan barangmu',
            'teks' => 'Saat ada respons Found di pengumuman kehilanganmu.',
            'ikon' => 'alert',
        ],
        [
            'kunci' => null,
            'judul' => 'Status klaim',
            'teks' => 'Saat klaimmu disetujui atau ditolak Admin. Selalu aktif karena berisi info pengambilan barang di PJ.',
            'ikon' => 'cek',
        ],
        [
            'kunci' => 'laporan_diarsipkan',
            'judul' => 'Pengumuman diarsipkan',
            'teks' => 'Saat pengumumanmu otomatis diarsipkan setelah 30 hari.',
            'ikon' => 'arsip',
        ],
        [
            'kunci' => 'komentar_baru',
            'judul' => 'Komentar baru di laporanmu',
            'teks' => 'Saat ada yang berkomentar di laporan kehilangan atau temuanmu.',
            'ikon' => 'info',
        ],
    ];
@endphp

@section('content')
    <div class="site-container pengaturan">
        @if (session('settings_saved'))
            <div class="pengaturan-toast" role="status">
                <svg class="icon" aria-hidden="true"><use href="#icon-cek" /></svg>
                <div>
                    <p class="pengaturan-toast__judul">Pengaturan tersimpan</p>
                    <p>{{ session('settings_saved') }}</p>
                </div>
            </div>
        @endif

        <header class="pengaturan__kepala">
            <h1 class="pengaturan__judul">Pengaturan</h1>
            <p class="pengaturan__lead">Atur notifikasi dan akunmu.</p>
        </header>

        {{-- KARTU NOTIFIKASI --}}
        <form class="pengaturan-kartu" method="POST" action="{{ route('settings.update') }}" data-form-pengaturan>
            @csrf
            @method('PATCH')

            <div class="pengaturan-kartu__kepala">
                <h2 class="pengaturan-kartu__judul">Notifikasi</h2>
                <p class="pengaturan-kartu__teks">Pilih kabar apa saja yang muncul di lonceng notifikasi.</p>
            </div>

            <ul class="pengaturan-daftar">
                @foreach ($notifikasi as $notif)
                    @php $idInput = 'notif-' . ($notif['kunci'] ?? 'status-klaim'); @endphp
                    <li class="pengaturan-notif">
                        <span class="pengaturan-notif__ikon" aria-hidden="true">
                            @switch($notif['ikon'])
                                @case('alert')
                                    <svg class="icon icon--small" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 8v4.5M12 16h.01" /></svg>
                                    @break
                                @case('cek')
                                    <svg class="icon icon--small"><use href="#icon-cek" /></svg>
                                    @break
                                @case('arsip')
                                    <svg class="icon icon--small" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="5" rx="1.5" /><path d="M5 9v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9M10 13h4" /></svg>
                                    @break
                                @default
                                    <svg class="icon icon--small"><use href="#icon-info" /></svg>
                            @endswitch
                        </span>

                        <div class="pengaturan-notif__teks">
                            <label class="pengaturan-notif__judul" for="{{ $idInput }}">
                                {{ $notif['judul'] }}
                                @unless ($notif['kunci'])
                                    <span class="chip chip--putih">Selalu aktif</span>
                                @endunless
                            </label>
                            <p class="pengaturan-notif__keterangan" id="{{ $idInput }}-teks">{{ $notif['teks'] }}</p>
                        </div>

                        @if ($notif['kunci'])
                            <input class="sakelar" type="checkbox" role="switch" id="{{ $idInput }}" name="{{ $notif['kunci'] }}" value="1"
                                aria-describedby="{{ $idInput }}-teks" @checked($user->wantsNotification($notif['kunci']))>
                        @else
                            <input class="sakelar" type="checkbox" role="switch" id="{{ $idInput }}" checked disabled
                                aria-describedby="{{ $idInput }}-teks">
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="pengaturan-kartu__aksi">
                <p class="pengaturan-kartu__status" data-status-pengaturan aria-live="polite">
                    {{ session('settings_saved') ? 'Perubahan tersimpan' : 'Belum ada perubahan' }}
                </p>
                <button class="btn btn--primary" type="submit" data-simpan-pengaturan>Simpan</button>
            </div>
        </form>

        {{-- KARTU AKUN --}}
        <section class="pengaturan-kartu" aria-labelledby="judul-akun">
            <div class="pengaturan-kartu__kepala">
                <h2 class="pengaturan-kartu__judul" id="judul-akun">Akun</h2>
                <p class="pengaturan-kartu__teks">Kamu masuk dengan akun UPNVJ: <strong>{{ $user->email }}</strong></p>
            </div>

            <div class="pengaturan-keluar">
                <div>
                    <p class="pengaturan-keluar__judul">Keluar akun</p>
                    <p class="pengaturan-notif__keterangan">Kamu perlu masuk lagi dengan akun UPNVJ untuk memakai SEEKLY.</p>
                </div>
                <a class="tombol-keluar" href="#konfirmasi-keluar">
                    <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <path d="M10 17l5-5-5-5M15 12H3" />
                    </svg>
                    Keluar akun
                </a>
            </div>
        </section>
    </div>

    {{-- Dialog konfirmasi keluar. Tampil saat alamat berakhiran #konfirmasi-keluar. --}}
    <div class="konfirmasi" id="konfirmasi-keluar">
        <a class="konfirmasi__latar" href="#" aria-label="Tutup"></a>
        <div class="konfirmasi__kotak" role="alertdialog" aria-modal="true" aria-labelledby="judul-keluar" aria-describedby="teks-keluar">
            <span class="konfirmasi__ikon" aria-hidden="true">
                <svg class="icon" viewBox="0 0 24 24">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                    <path d="M10 17l5-5-5-5M15 12H3" />
                </svg>
            </span>
            <h2 class="konfirmasi__judul" id="judul-keluar">Keluar dari SEEKLY?</h2>
            <p class="konfirmasi__teks" id="teks-keluar">Kamu perlu masuk lagi dengan akun UPNVJ untuk melapor atau mengecek klaimmu.</p>
            <div class="konfirmasi__tombol">
                <a class="btn btn--plain" href="#">Batal</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="tombol-keluar tombol-keluar--penuh" type="submit">Ya, keluar</button>
                </form>
            </div>
        </div>
    </div>
@endsection
