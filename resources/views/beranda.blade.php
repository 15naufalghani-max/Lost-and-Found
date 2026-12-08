{{--
    Isi halaman Beranda setelah login (Figma: "04 — Beranda (setelah login)", desktop 1366).
    File ini tidak punya route sendiri. home.blade.php memanggilnya dengan @include
    bila pengunjung sudah login, jadi alamatnya tetap "/" (route home).
    Semua angka dan barang di bawah masih DATA CONTOH, belum dari database.
    TODO tim backend: kirim data asli dari controller, lalu hapus data contoh di bawah.
--}}
@php
    $namaPengguna = auth()->user()?->name ?? 'Pengguna';
    $namaDepan = Str::before($namaPengguna, ' ');

    // Sapaan sesuai jam di Jakarta (WIB).
    $jam = now('Asia/Jakarta')->hour;
    $sapaan = match (true) {
        $jam < 11 => 'Selamat pagi',
        $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };

    $statistik = [
        ['label' => 'Laporan kehilanganku', 'angka' => 1, 'keterangan' => '1 masih dicari', 'ikon' => 'icon-lapor', 'warna' => 'bg-peach-100'],
        ['label' => 'Laporan temuanku', 'angka' => 2, 'keterangan' => 'Semua sudah dititipkan ke PJ', 'ikon' => 'icon-kamera', 'warna' => 'bg-amber-100'],
        ['label' => 'Klaim aktif', 'angka' => 1, 'keterangan' => 'Menunggu verifikasi Admin', 'ikon' => 'icon-catatan', 'warna' => 'bg-amber-100'],
        ['label' => 'Berhasil dikembalikan', 'angka' => 1, 'keterangan' => 'Barangmu yang sudah kembali', 'ikon' => 'icon-cek', 'warna' => 'bg-olive-100'],
    ];

    // jenis: 'temuan' atau 'hilang'. Dipakai juga untuk tab filter.
    $barangTerbaru = [
        ['nama' => 'Kunci motor + gantungan bintang', 'jenis' => 'temuan', 'status' => 'Bisa diklaim', 'kategori' => 'Kunci', 'lokasi' => 'Parkiran motor', 'waktu' => '2 Des 2026, 11.38', 'foto' => 'images/contoh/kunci.jpg'],
        ['nama' => 'Dompet kulit hitam polos', 'jenis' => 'hilang', 'status' => 'Masih dicari', 'kategori' => 'Dompet & kartu', 'lokasi' => 'Lab Komputer', 'waktu' => '30 Nov 2026, 19.38', 'foto' => 'images/contoh/dompet.jpg'],
        ['nama' => 'Earphone TWS putih', 'jenis' => 'temuan', 'status' => 'Bisa diklaim', 'kategori' => 'Earphone & aksesori', 'lokasi' => 'Masjid kampus', 'waktu' => '1 Des 2026, 13.10', 'foto' => 'images/contoh/earphone.jpg'],
        ['nama' => 'Tumbler biru dongker', 'jenis' => 'temuan', 'status' => 'Bisa diklaim', 'kategori' => 'Botol & tumbler', 'lokasi' => 'Perpustakaan, lt. 2', 'waktu' => '1 Des 2026, 09.20', 'foto' => 'images/contoh/tumbler.jpg'],
    ];

    // Tandai barang temuan supaya warna kartu dan label mudah dipilih.
    foreach ($barangTerbaru as $i => $barang) {
        $barangTerbaru[$i]['temuan'] = $barang['jenis'] === 'temuan';
    }

    $jumlahKatalog = ['temuan' => 18, 'hilang' => 9];

    $urlKatalog = Route::has('items.index') ? route('items.index') : null;
@endphp

    <div class="beranda">
        <div class="site-container beranda__container">
            {{-- SAPAAN --}}
            <header>
                <h1 class="beranda__title">{{ $sapaan }}, {{ $namaDepan }}!</h1>
                <p class="beranda__lead">Ini kabar terbaru soal laporan dan klaimmu.</p>
            </header>

            {{-- STATISTIK --}}
            <section aria-label="Ringkasan aktivitasmu">
                <ul class="stats">
                    @foreach ($statistik as $stat)
                        <li class="stat-card">
                            <div class="stat-card__top">
                                <p class="stat-card__label">{{ $stat['label'] }}</p>
                                <span class="stat-card__icon {{ $stat['warna'] }}" aria-hidden="true">
                                    <svg class="icon icon--small"><use href="#{{ $stat['ikon'] }}" /></svg>
                                </span>
                            </div>
                            <p class="stat-card__value">{{ $stat['angka'] }}</p>
                            <p class="stat-card__caption">{{ $stat['keterangan'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- BARANG TERBARU --}}
            <section class="panel" aria-labelledby="judul-terbaru">
                <h2 class="panel__title" id="judul-terbaru">Barang terbaru</h2>

                {{-- Tab tanpa JavaScript: radio tersembunyi + label. Urutannya harus sebelum .tabs dan .item-row. --}}
                <input class="visually-hidden" type="radio" name="filter-barang" id="filter-semua" checked>
                <input class="visually-hidden" type="radio" name="filter-barang" id="filter-hilang">
                <input class="visually-hidden" type="radio" name="filter-barang" id="filter-temuan">

                <div class="tabs" role="group" aria-label="Saring barang">
                    <label class="tabs__tab" for="filter-semua">Semua Barang</label>
                    <label class="tabs__tab" for="filter-hilang">Barang Hilang</label>
                    <label class="tabs__tab" for="filter-temuan">Barang Temuan</label>
                </div>

                <div class="item-row">
                    @foreach ($barangTerbaru as $barang)
                        <article class="item-card item-card--{{ $barang['jenis'] }}">
                            <div class="item-card__thumb {{ $barang['temuan'] ? 'bg-amber-100' : 'bg-peach-100' }}">
                                <img src="{{ asset($barang['foto']) }}" alt="Foto {{ $barang['nama'] }}" width="231" height="168" loading="lazy">
                            </div>
                            <div class="item-card__body">
                                <div class="item-card__chips">
                                    <span class="chip {{ $barang['temuan'] ? 'chip--amber' : 'chip--peach' }}">{{ $barang['temuan'] ? 'Temuan' : 'Kehilangan' }}</span>
                                    <span class="chip chip--olive">{{ $barang['status'] }}</span>
                                </div>
                                <h3 class="item-card__title">{{ $barang['nama'] }}</h3>
                                <ul class="item-card__meta">
                                    <li>
                                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-catatan" /></svg>
                                        <span><span class="visually-hidden">Kategori: </span>{{ $barang['kategori'] }}</span>
                                    </li>
                                    <li>
                                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-lokasi" /></svg>
                                        <span><span class="visually-hidden">Lokasi: </span>{{ $barang['lokasi'] }}</span>
                                    </li>
                                    <li>
                                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-jam" /></svg>
                                        <span><span class="visually-hidden">Waktu: </span>{{ $barang['waktu'] }}</span>
                                    </li>
                                </ul>
                                <div class="item-card__footer">
                                    {{-- TODO tim backend: ganti dengan route('items.show', $barang) setelah datanya dari database. --}}
                                    <a class="text-link" role="link" aria-disabled="true" title="Segera hadir">
                                        Lihat detail<span class="visually-hidden"> {{ $barang['nama'] }}</span>
                                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-panah-kanan" /></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <a class="see-all" @if ($urlKatalog) href="{{ $urlKatalog }}" @else role="link" aria-disabled="true" title="Segera hadir" @endif>
                        <span class="see-all__circle" aria-hidden="true">
                            <svg class="icon"><use href="#icon-panah-kanan" /></svg>
                        </span>
                        <span class="see-all__label">Lihat semua<br>di Katalog</span>
                        <span class="see-all__caption">{{ $jumlahKatalog['temuan'] }} temuan · {{ $jumlahKatalog['hilang'] }} kehilangan</span>
                    </a>
                </div>
            </section>
        </div>
    </div>
