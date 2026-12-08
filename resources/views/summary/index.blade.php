{{--
    Halaman Laporan Saya & Ringkasan Statistik (Figma: "07 — Laporan Saya", desktop 1366 dan mobile 360).
    Data dari SummaryController@index:
        $daftar  : laporan milik user (sudah disaring tab dan diurutkan)
        $jumlah  : ['semua' => n, 'lost' => n, 'found' => n]
        $tipe    : 'semua' | 'lost' | 'found'
        $urut    : 'terbaru' | 'terlama'
        + Agregat Eloquent ($totalItems, $avgEstimatedValue, $minEstimatedValue, $maxEstimatedValue, $byCategory, dll.)
    Tab dan urutan memakai link biasa (?tipe=...&urut=...), jadi tanpa JavaScript.
--}}
@extends('layouts.app')

@section('title', 'Laporan Saya')

@php
    $tab = [
        'semua' => ['label' => 'Semua', 'tipe' => null],
        'lost' => ['label' => 'Kehilangan', 'tipe' => 'lost'],
        'found' => ['label' => 'Temuan', 'tipe' => 'found'],
    ];

    $urlTab = fn ($tipeTab) => route('summary.index', array_filter(['tipe' => $tipeTab, 'urut' => $urut === 'terlama' ? 'terlama' : null]));
    $urlUrut = fn ($urutan) => route('summary.index', array_filter(['tipe' => $tipe === 'semua' ? null : $tipe, 'urut' => $urutan === 'terlama' ? 'terlama' : null]));

    $tanggal = fn ($waktu) => $waktu?->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y');
    $formatRp = fn ($value) => $value === null ? '–' : 'Rp ' . number_format((float) $value, 0, ',', '.');

    // Stiker pengganti kalau laporan belum punya foto.
    $stikerKategori = [
        'Kunci' => 'art-kunci',
        'Elektronik' => 'art-earphone',
        'Dompet & Tas' => 'art-dompet',
        'Dokumen & KTM' => 'art-kartu',
        'Aksesoris' => 'art-payung',
    ];

    // Chip status + kalimat penjelas, mengikuti status asli di database.
    $statusLaporan = function ($item) use ($tanggal) {
        $temuan = $item->type === 'found';

        return match ($item->status) {
            'open' => $temuan
                ? ($item->klaim_menunggu_count > 0
                    ? ['label' => 'Ada klaim masuk', 'kelas' => 'chip--amber', 'teks' => $item->klaim_menunggu_count . ' klaim menunggu verifikasi.']
                    : ['label' => 'Di PJ · Bisa diklaim', 'kelas' => 'chip--olive', 'teks' => 'Menunggu pemiliknya mengajukan klaim.'])
                : ($item->comments_count > 0
                    ? ['label' => 'Ada respons', 'kelas' => 'chip--peach', 'teks' => $item->comments_count . ' respons dari pengguna lain. Cek responsnya.']
                    : ['label' => 'Masih dicari', 'kelas' => 'chip--peach', 'teks' => 'Belum ada yang menemukan. Pantau terus, ya.']),
            'pending_pickup' => ['label' => 'Menunggu diambil di PJ', 'kelas' => 'chip--amber', 'teks' => 'Klaim disetujui. Pemilik tinggal mengambil barangnya di PJ.'],
            'resolved' => ['label' => 'Sudah dikembalikan', 'kelas' => 'chip--olive', 'teks' => 'Diserahkan ke pemiliknya pada ' . $tanggal($item->updated_at) . '.'],
            'closed' => ['label' => 'Ditutup', 'kelas' => 'chip--putih', 'teks' => 'Laporan ini sudah ditutup.'],
            'expired' => ['label' => 'Diarsipkan', 'kelas' => 'chip--putih', 'teks' => 'Lewat 30 hari tanpa ditemukan.'],
            default => ['label' => ucfirst(str_replace('_', ' ', $item->status)), 'kelas' => 'chip--putih', 'teks' => ''],
        };
    };
@endphp

@push('styles')
<style>
    .sum-stats {
        display: grid;
        gap: 16px;
        margin-top: 12px;
        padding-top: 24px;
        border-top: 1.5px solid var(--border);
    }
    .sum-stats__head h2 {
        font-family: var(--font-display);
        font-size: clamp(22px, 3vw, 28px);
        margin: 0 0 4px;
    }
    .sum-stats__head p {
        color: var(--text-soft);
        font-size: 14px;
        margin: 0;
    }
    .sum-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
    }
    .sum-card {
        background: var(--white);
        border: var(--border-default);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-chunky-sm);
        padding: 16px 18px;
    }
    .sum-card--accent {
        background: var(--peach-50);
    }
    .sum-card__label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-soft);
        margin: 0 0 6px;
    }
    .sum-card__value {
        font-family: var(--font-display);
        font-size: clamp(20px, 2.5vw, 26px);
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 4px;
    }
    .sum-card__hint {
        font-size: 12px;
        color: var(--text-muted);
        margin: 0;
    }
    .sum-subgrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 10px;
    }
    .sum-mini {
        background: var(--white);
        border: var(--border-default);
        border-radius: var(--radius-md);
        padding: 12px 14px;
    }
    .sum-mini__label {
        font-size: 12px;
        color: var(--text-muted);
        margin: 0 0 2px;
    }
    .sum-mini__num {
        font-family: var(--font-display);
        font-size: 20px;
        font-weight: 700;
        margin: 0;
        color: var(--ink);
    }
    .sum-table-card {
        background: var(--white);
        border: var(--border-default);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-chunky-sm);
        padding: 18px 20px;
    }
    .sum-table-card h3 {
        font-family: var(--font-display);
        font-size: 19px;
        margin: 0 0 12px;
    }
    .sum-table-wrap {
        overflow-x: auto;
    }
    .sum-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .sum-table th,
    .sum-table td {
        padding: 9px 12px;
        text-align: left;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    .sum-table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-soft);
        border-bottom: 2px solid var(--ink);
    }
    .sum-table td.num,
    .sum-table th.num {
        text-align: right;
    }
</style>
@endpush

@section('content')
    <div class="site-container laporan">
        <header class="laporan__kepala">
            <h1 class="laporan__judul">Laporan Saya</h1>
            <p class="laporan__lead">Riwayat barang hilang dan temuan yang pernah kamu laporkan.</p>
        </header>

        <div class="laporan__toolbar">
            <nav aria-label="Saring jenis laporan">
                <ul class="laporan-tab">
                    @foreach ($tab as $kunci => $isi)
                        <li>
                            <a class="laporan-tab__link" href="{{ $urlTab($isi['tipe']) }}"
                                @if ($tipe === $kunci) aria-current="page" @endif>
                                {{ $isi['label'] }}
                                <span class="laporan-tab__jumlah">{{ $jumlah[$kunci] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <details class="laporan-urut">
                <summary class="laporan-urut__tombol">
                    Urutkan: {{ $urut === 'terlama' ? 'Terlama' : 'Terbaru' }}
                    <svg class="icon icon--small" aria-hidden="true"><use href="#icon-panah-bawah" /></svg>
                </summary>
                <ul class="laporan-urut__menu">
                    <li><a href="{{ $urlUrut('terbaru') }}" @if ($urut === 'terbaru') aria-current="true" @endif>Terbaru</a></li>
                    <li><a href="{{ $urlUrut('terlama') }}" @if ($urut === 'terlama') aria-current="true" @endif>Terlama</a></li>
                </ul>
            </details>
        </div>

        @if ($daftar->isEmpty())
            <section class="laporan-kosong" aria-labelledby="judul-kosong">
                <svg class="laporan-kosong__stiker" aria-hidden="true"><use href="#art-tas" /></svg>
                @if ($jumlah['semua'] === 0)
                    <h2 class="laporan-kosong__judul" id="judul-kosong">Kamu belum pernah melapor.</h2>
                    <p class="laporan-kosong__teks">Kehilangan sesuatu atau menemukan barang di sekitar FIK? Buat laporan lewat tombol Lapor barang di kanan bawah.</p>
                @else
                    <h2 class="laporan-kosong__judul" id="judul-kosong">Belum ada laporan {{ strtolower($tab[$tipe]['label']) }}.</h2>
                    <p class="laporan-kosong__teks">Coba buka tab lain, atau buat laporan baru lewat tombol Lapor barang di kanan bawah.</p>
                @endif
            </section>
        @else
            <ul class="laporan-daftar">
                @foreach ($daftar as $item)
                    @php
                        $status = $statusLaporan($item);
                        $temuan = $item->type === 'found';
                    @endphp
                    <li class="laporan-baris {{ $item->status === 'expired' ? 'laporan-baris--arsip' : '' }}">
                        <div class="laporan-baris__foto">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="" loading="lazy">
                            @else
                                <svg aria-hidden="true"><use href="#{{ $stikerKategori[$item->category] ?? 'art-tas' }}" /></svg>
                            @endif
                        </div>

                        <div class="laporan-baris__info">
                            <span class="chip {{ $temuan ? 'chip--amber' : 'chip--peach' }}">{{ $temuan ? 'Temuan' : 'Kehilangan' }}</span>
                            <h2 class="laporan-baris__judul">{{ $item->title }}</h2>
                            <p class="laporan-baris__meta">{{ $item->category }} · {{ $item->location }} · {{ $tanggal($item->event_at ?? $item->created_at) }}</p>
                        </div>

                        <div class="laporan-baris__status">
                            <span class="chip {{ $status['kelas'] }}">{{ $status['label'] }}</span>
                            @if ($status['teks'])
                                <p class="laporan-baris__keterangan">{{ $status['teks'] }}</p>
                            @endif
                        </div>

                        <a class="laporan-baris__detail" href="{{ route('items.show', $item) }}">
                            Lihat detail<span class="visually-hidden"> {{ $item->title }}</span>
                            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-panah-kanan" /></svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- Ringkasan Statistik Katalog (Agregat Eloquent: count, avg, min, max) --}}
        <section class="sum-stats" aria-labelledby="judul-statistik-katalog">
            <div class="sum-stats__head">
                <h2 id="judul-statistik-katalog">Ringkasan Statistik Katalog</h2>
                <p>Rekap keseluruhan barang hilang/temuan dan perkiraan nilai barang menggunakan fungsi agregat Eloquent (<code>count</code>, <code>avg</code>, <code>min</code>, <code>max</code>).</p>
            </div>

            <div class="sum-grid">
                <article class="sum-card sum-card--accent">
                    <p class="sum-card__label">Total Laporan Barang (Count)</p>
                    <p class="sum-card__value">{{ number_format($totalItems, 0, ',', '.') }}</p>
                    <p class="sum-card__hint"><code>Item::count()</code></p>
                </article>

                <article class="sum-card">
                    <p class="sum-card__label">Rata-rata Perkiraan Nilai (Avg)</p>
                    <p class="sum-card__value">{{ $formatRp($avgEstimatedValue) }}</p>
                    <p class="sum-card__hint"><code>Item::avg('estimated_value')</code></p>
                </article>

                <article class="sum-card">
                    <p class="sum-card__label">Nilai Terendah (Min)</p>
                    <p class="sum-card__value">{{ $formatRp($minEstimatedValue) }}</p>
                    <p class="sum-card__hint"><code>Item::min('estimated_value')</code></p>
                </article>

                <article class="sum-card">
                    <p class="sum-card__label">Nilai Tertinggi (Max)</p>
                    <p class="sum-card__value">{{ $formatRp($maxEstimatedValue) }}</p>
                    <p class="sum-card__hint"><code>Item::max('estimated_value')</code></p>
                </article>
            </div>

            <div class="sum-subgrid">
                <div class="sum-mini">
                    <p class="sum-mini__label">Barang Hilang</p>
                    <p class="sum-mini__num">{{ $lostCount }}</p>
                </div>
                <div class="sum-mini">
                    <p class="sum-mini__label">Barang Temuan</p>
                    <p class="sum-mini__num">{{ $foundCount }}</p>
                </div>
                <div class="sum-mini">
                    <p class="sum-mini__label">Masih Aktif (Open)</p>
                    <p class="sum-mini__num">{{ $openCount }}</p>
                </div>
                <div class="sum-mini">
                    <p class="sum-mini__label">Sudah Selesai</p>
                    <p class="sum-mini__num">{{ $resolvedCount }}</p>
                </div>
                <div class="sum-mini">
                    <p class="sum-mini__label">Pengguna Terdaftar</p>
                    <p class="sum-mini__num">{{ $totalUsers }}</p>
                </div>
                <div class="sum-mini">
                    <p class="sum-mini__label">Total Klaim</p>
                    <p class="sum-mini__num">{{ $totalClaims }}</p>
                </div>
                <div class="sum-mini">
                    <p class="sum-mini__label">Total Komentar</p>
                    <p class="sum-mini__num">{{ $totalComments }}</p>
                </div>
            </div>

            @if ($byCategory->isNotEmpty())
                <div class="sum-table-card">
                    <h3>Ringkasan per Kategori</h3>
                    <div class="sum-table-wrap">
                        <table class="sum-table">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th class="num">Jumlah (Count)</th>
                                    <th class="num">Rata-rata Nilai (Avg)</th>
                                    <th class="num">Minimum (Min)</th>
                                    <th class="num">Maksimum (Max)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($byCategory as $row)
                                    <tr>
                                        <td>{{ $row->category }}</td>
                                        <td class="num">{{ $row->total }}</td>
                                        <td class="num">{{ $formatRp($row->avg_value) }}</td>
                                        <td class="num">{{ $formatRp($row->min_value) }}</td>
                                        <td class="num">{{ $formatRp($row->max_value) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>

        <p class="laporan__catatan">
            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-info" /></svg>
            Pengumuman kehilangan otomatis diarsipkan setelah 30 hari. Arsip tetap bisa kamu buka di sini.
        </p>
    </div>

    {{-- Tombol mengambang "Lapor barang" (di halaman ini menggantikan tombol di navbar). --}}
    <details class="lapor-fab">
        <summary class="btn btn--primary lapor-fab__tombol">
            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-plus" /></svg>
            <span class="lapor-fab__teks">Lapor barang</span>
        </summary>
        <div class="lapor-fab__menu">
            <a class="lapor-fab__item" href="{{ route('items.create', ['type' => 'lost']) }}">
                <span class="lapor-fab__ikon bg-peach-100" aria-hidden="true"><svg class="icon icon--small"><use href="#icon-lapor" /></svg></span>
                <span>
                    <strong>Lapor Kehilangan</strong>
                    <small>Umumkan barangmu yang hilang</small>
                </span>
            </a>
            <a class="lapor-fab__item" href="{{ route('items.create', ['type' => 'found']) }}">
                <span class="lapor-fab__ikon bg-amber-100" aria-hidden="true"><svg class="icon icon--small"><use href="#icon-kamera" /></svg></span>
                <span>
                    <strong>Lapor Temuan</strong>
                    <small>Barang yang kamu temukan dititipkan ke PJ</small>
                </span>
            </a>
        </div>
    </details>
@endsection
