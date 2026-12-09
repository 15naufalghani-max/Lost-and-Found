{{--
    Isi halaman Beranda setelah login (Figma: "04 — Beranda (setelah login)", desktop 1366).
    File ini tidak punya route sendiri. home.blade.php memanggilnya dengan @include
    bila pengunjung sudah login, jadi alamatnya tetap "/" (route home).
--}}
@php
    $user = auth()->user();
    $namaPengguna = $user?->name ?? 'Pengguna';
    $namaDepan = Str::before($namaPengguna, ' ');

    // Sapaan sesuai jam di Jakarta (WIB).
    $jam = now('Asia/Jakarta')->hour;
    $sapaan = match (true) {
        $jam < 11 => 'Selamat pagi',
        $jam < 15 => 'Selamat siang',
        $jam < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };

    $lostCount = $user ? \App\Models\Item::where('user_id', $user->id)->where('type', \App\Models\Item::TYPE_LOST)->count() : 0;
    $lostOpenCount = $user ? \App\Models\Item::where('user_id', $user->id)->where('type', \App\Models\Item::TYPE_LOST)->where('status', \App\Models\Item::STATUS_OPEN)->count() : 0;
    $foundCount = $user ? \App\Models\Item::where('user_id', $user->id)->where('type', \App\Models\Item::TYPE_FOUND)->count() : 0;
    $activeClaimsCount = $user ? \App\Models\Claim::where('user_id', $user->id)->whereIn('status', [\App\Models\Claim::STATUS_PENDING, \App\Models\Claim::STATUS_APPROVED])->count() : 0;
    $resolvedCount = $user ? \App\Models\Item::where('user_id', $user->id)->where('status', \App\Models\Item::STATUS_RESOLVED)->count() : 0;

    $statistik = [
        ['label' => 'Laporan kehilanganku', 'angka' => $lostCount, 'keterangan' => "{$lostOpenCount} masih dicari", 'ikon' => 'icon-lapor', 'warna' => 'bg-peach-100'],
        ['label' => 'Laporan temuanku', 'angka' => $foundCount, 'keterangan' => 'Diteruskan ke katalog & PJ', 'ikon' => 'icon-kamera', 'warna' => 'bg-amber-100'],
        ['label' => 'Klaim aktif', 'angka' => $activeClaimsCount, 'keterangan' => 'Menunggu verifikasi Admin / pengambilan', 'ikon' => 'icon-catatan', 'warna' => 'bg-amber-100'],
        ['label' => 'Berhasil dikembalikan', 'angka' => $resolvedCount, 'keterangan' => 'Laporan yang sudah selesai', 'ikon' => 'icon-cek', 'warna' => 'bg-olive-100'],
    ];

    $recentItems = \App\Models\Item::query()->latest()->limit(4)->get();
    $jumlahKatalog = [
        'temuan' => \App\Models\Item::where('type', \App\Models\Item::TYPE_FOUND)->where('status', \App\Models\Item::STATUS_OPEN)->count(),
        'hilang' => \App\Models\Item::where('type', \App\Models\Item::TYPE_LOST)->where('status', \App\Models\Item::STATUS_OPEN)->count(),
    ];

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
                    @foreach ($recentItems as $item)
                        @php
                            $isTemuan = $item->type === \App\Models\Item::TYPE_FOUND;
                            $jenisClass = $isTemuan ? 'temuan' : 'hilang';
                            $statusText = match ($item->status) {
                                \App\Models\Item::STATUS_PENDING_PICKUP => 'Menunggu pengambilan',
                                \App\Models\Item::STATUS_RESOLVED => 'Sudah kembali',
                                \App\Models\Item::STATUS_EXPIRED => 'Diarsipkan',
                                default => $isTemuan ? 'Bisa diklaim' : 'Masih dicari',
                            };

                            // Foto sampul: ambil foto pertama dari kolom photos.
                            // Kalau kosong, coba kolom image (data lama).
                            $cover = collect($item->photos ?? [])->filter()->first() ?? $item->image;
                        @endphp
                        <article class="item-card item-card--{{ $jenisClass }}">
                            <div class="item-card__thumb {{ $isTemuan ? 'bg-amber-100' : 'bg-peach-100' }} flex flex-col items-center justify-center gap-2">
                                @if ($cover)
                                    <img src="{{ asset('storage/' . $cover) }}" alt="Foto {{ $item->title }}" width="231" height="168" loading="lazy">
                                @else
                                    <span class="item-card__sticker">
                                        @include('items.partials.icon', ['category' => $item->category, 'class' => 'item-card__emoji'])
                                    </span>
                                    <span class="item-card__nophoto">Tanpa foto</span>
                                @endif
                            </div>
                            <div class="item-card__body">
                                <div class="item-card__chips">
                                    <span class="chip {{ $isTemuan ? 'chip--amber' : 'chip--peach' }}">{{ $isTemuan ? 'Temuan' : 'Kehilangan' }}</span>
                                    <span class="chip chip--olive">{{ $statusText }}</span>
                                </div>
                                <h3 class="item-card__title">{{ $item->title }}</h3>
                                <ul class="item-card__meta">
                                    <li>
                                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-catatan" /></svg>
                                        <span><span class="visually-hidden">Kategori: </span>{{ $item->category }}</span>
                                    </li>
                                    <li>
                                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-lokasi" /></svg>
                                        <span><span class="visually-hidden">Lokasi: </span>{{ $item->location }}</span>
                                    </li>
                                    <li>
                                        <svg class="icon icon--small" aria-hidden="true"><use href="#icon-jam" /></svg>
                                        <span><span class="visually-hidden">Waktu: </span>{{ optional($item->event_at ?? $item->created_at)->locale('id')->translatedFormat('j M Y, H.i') }}</span>
                                    </li>
                                </ul>
                                <div class="item-card__footer">
                                    <a class="text-link" href="{{ route('items.show', $item) }}">
                                        Lihat detail<span class="visually-hidden"> {{ $item->title }}</span>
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
