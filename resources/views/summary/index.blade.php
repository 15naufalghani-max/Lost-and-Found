{{--
    Halaman Laporan Saya (Figma: "07 — Laporan Saya", desktop 1366 dan mobile 360).
    Data dari SummaryController@index:
        $daftar  : laporan milik user (sudah disaring tab dan diurutkan)
        $jumlah  : ['semua' => n, 'lost' => n, 'found' => n]
        $tipe    : 'semua' | 'lost' | 'found'
        $urut    : 'terbaru' | 'terlama'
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
                    ? ['label' => 'Ada klaim masuk', 'kelas' => 'chip--amber', 'teks' => $item->klaim_menunggu_count . ' klaim menunggu verifikasi Admin.']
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
