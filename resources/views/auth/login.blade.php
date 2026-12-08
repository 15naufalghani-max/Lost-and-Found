{{--
    Halaman Masuk SEEKLY (Figma: "02 — Login", desktop 1366).
    Dua langkah tanpa JavaScript:
        1. "Masuk"       -> tombol "Masuk dengan akun UPNVJ" membuka #pilih-akun
        2. "Pilih akun"  -> tombol "Lanjutkan dengan email UPNVJ" menuju login Google

    Login Google memakai route bernama 'auth.google' (dibuat terpisah, lihat panduan).
    Selama route itu belum ada, tombol Google belum bisa diklik dan form email + password
    lama ditampilkan sebagai cadangan, supaya tim tetap bisa masuk untuk mencoba.
    Nama input form cadangan tetap: email, password, remember (sesuai LoginRequest).
--}}
@php
    $urlGoogle = Route::has('auth.google') ? route('auth.google') : null;
    $pakaiCadangan = $urlGoogle === null;

    // Pesan error dari login Google (session 'error') atau dari form cadangan.
    $pesanError = session('error') ?? $errors->first('email') ?: $errors->first('password');

    // Kalau form cadangan gagal, langsung tampilkan langkah 2 supaya form dan pesannya terlihat.
    $bukaLangkah2 = $pakaiCadangan && $errors->any();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke SEEKLY dengan akun UPNVJ.">
    <title>Masuk | SEEKLY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap">

    @vite(['resources/css/app.css'])
</head>
<body class="site-body">
    @include('partials.landing-icons')

    <a class="skip-link" href="#konten">Langsung ke konten</a>

    <div class="login {{ $bukaLangkah2 ? 'login--langkah-2' : '' }}">
        {{-- Stiker dekorasi --}}
        <svg class="login__stiker login__stiker--kunci" aria-hidden="true"><use href="#art-kunci" /></svg>
        <svg class="login__stiker login__stiker--earphone" aria-hidden="true"><use href="#art-earphone" /></svg>
        <svg class="login__stiker login__stiker--payung" aria-hidden="true"><use href="#art-payung" /></svg>
        <svg class="login__stiker login__stiker--bintang-1" aria-hidden="true"><use href="#art-kilau" /></svg>
        <svg class="login__stiker login__stiker--bintang-2" aria-hidden="true"><use href="#art-kilau" /></svg>

        <div class="login__atas">
            <a class="login__kembali login__kembali--langkah-1" href="{{ route('home') }}">
                <svg class="icon icon--small" aria-hidden="true"><use href="#icon-panah-kanan" /></svg>
                Kembali ke beranda
            </a>
            <a class="login__kembali login__kembali--langkah-2" href="{{ route('login') }}">
                <svg class="icon icon--small" aria-hidden="true"><use href="#icon-panah-kanan" /></svg>
                Kembali
            </a>
        </div>

        <main class="login__tengah" id="konten">
            <a class="brand login__logo" href="{{ route('home') }}">
                <span class="brand__mark" aria-hidden="true">
                    <svg class="icon"><use href="#icon-logo" /></svg>
                </span>
                <span>SEEKLY</span>
            </a>

            <div class="login-kartu">
                @if (session('status'))
                    <div class="login-alert" role="status">
                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-info" /></svg>
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                @if ($pesanError)
                    <div class="login-alert login-alert--error" role="alert">
                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-info" /></svg>
                        <div>
                            <p class="login-alert__judul">Belum bisa masuk</p>
                            <p>{{ $pesanError }}</p>
                        </div>
                    </div>
                @endif

                {{-- LANGKAH 2: Pilih akun email UPNVJ. Ditulis sebelum langkah 1 supaya CSS bisa menyembunyikan langkah 1. --}}
                <section class="login-langkah login-langkah--2" id="pilih-akun" aria-labelledby="judul-pilih-akun">
                    <ol class="login-stepper" aria-label="Langkah masuk">
                        <li class="login-stepper__langkah login-stepper__langkah--selesai">
                            <span class="login-stepper__titik" aria-hidden="true"><svg class="icon"><use href="#icon-cek" /></svg></span>
                            Masuk <span class="visually-hidden">(selesai)</span>
                        </li>
                        <li class="login-stepper__garis login-stepper__garis--selesai" aria-hidden="true"></li>
                        <li class="login-stepper__langkah" aria-current="step">
                            <span class="login-stepper__titik" aria-hidden="true">2</span>
                            Pilih akun
                        </li>
                    </ol>

                    <h1 class="login-kartu__judul" id="judul-pilih-akun">Pilih akun email UPNVJ</h1>
                    <p class="login-kartu__teks">Gunakan email institusi UPNVJ-mu, misalnya nama@mahasiswa.upnvj.ac.id. Email pribadi tidak bisa dipakai.</p>

                    <a class="btn btn--primary"
                        @if ($urlGoogle) href="{{ $urlGoogle }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>
                        <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="M3 7l9 6 9-6" />
                        </svg>
                        Lanjutkan dengan email UPNVJ
                    </a>

                    <p class="login-info">
                        <svg class="icon" aria-hidden="true"><use href="#icon-gembok" /></svg>
                        Proses masuk ditangani akun Google UPNVJ. SEEKLY hanya menerima nama dan alamat email-mu.
                    </p>

                    @if ($pakaiCadangan)
                        {{-- CADANGAN: hapus blok ini setelah login Google (route 'auth.google') terpasang. --}}
                        <form class="login-cadangan" method="POST" action="{{ route('login') }}">
                            @csrf
                            <p class="login-cadangan__judul">Sementara, masuk dengan email &amp; kata sandi</p>

                            <div>
                                <label for="email">Email UPNVJ</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                                    placeholder="nama@mahasiswa.upnvj.ac.id"
                                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                                @error('email')
                                    <p class="login-cadangan__error" id="email-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password">Kata sandi</label>
                                <input id="password" name="password" type="password" required autocomplete="current-password"
                                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                                @error('password')
                                    <p class="login-cadangan__error" id="password-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <label class="login-cadangan__ingat">
                                <input type="checkbox" name="remember" value="1">
                                Ingat saya
                            </label>

                            <button class="btn btn--plain btn--small" type="submit">Masuk</button>
                        </form>
                    @endif

                    <p class="login-kartu__bantuan">Akun bermasalah? Hubungi PJ di Ruang TU, Gedung FIK.</p>
                </section>

                {{-- LANGKAH 1: Masuk --}}
                <section class="login-langkah login-langkah--1" id="langkah-masuk" aria-labelledby="judul-masuk">
                    <ol class="login-stepper" aria-label="Langkah masuk">
                        <li class="login-stepper__langkah" aria-current="step">
                            <span class="login-stepper__titik" aria-hidden="true">1</span>
                            Masuk
                        </li>
                        <li class="login-stepper__garis" aria-hidden="true"></li>
                        <li class="login-stepper__langkah">
                            <span class="login-stepper__titik" aria-hidden="true">2</span>
                            Pilih akun
                        </li>
                    </ol>

                    <h1 class="login-kartu__judul" id="judul-masuk">Masuk</h1>
                    <p class="login-kartu__teks">Pakai akun UPNVJ-mu untuk mencari, melapor, dan mengklaim barang di FIK.</p>

                    <a class="btn btn--primary" href="#pilih-akun">
                        <svg class="icon icon--small" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                            <path d="M10 17l5-5-5-5M15 12H3" />
                        </svg>
                        Masuk dengan akun UPNVJ
                    </a>

                    <p class="login-info">
                        <svg class="icon" aria-hidden="true"><use href="#icon-gembok" /></svg>
                        Berikutnya, kamu memilih akun email UPNVJ-mu. Password tetap diurus oleh akun UPNVJ, bukan oleh SEEKLY.
                    </p>

                    <p class="login-kartu__bantuan">Akun bermasalah? Hubungi PJ di Ruang TU, Gedung FIK.</p>
                </section>
            </div>
        </main>

        <footer class="login__bawah">
            <a href="{{ route('home') }}#layanan-pj">Bantuan</a>
            <span>© {{ date('Y') }} SEEKLY</span>
        </footer>
    </div>
</body>
</html>
