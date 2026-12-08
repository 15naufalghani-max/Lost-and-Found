{{--
    Status / Pelacakan Klaim (Figma: "09 — Klaim", frame "Status Klaim — Desktop 1366").
    Pemilik: Vrista. Data dari ClaimController@show: $claim (beserta item dan user), $isSecretMatch.
    Empat keadaan: menunggu, disetujui, ditolak, selesai (sudah diambil di PJ).
--}}
@extends('layouts.app')

@section('title', 'Status Klaim — ' . $claim->item->title)

@php
    $wib = fn ($tanggal, $format = 'j M Y') => $tanggal?->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat($format);

    $keadaan = match (true) {
        $claim->status === 'approved' && $claim->picked_up_at !== null => 'selesai',
        $claim->status === 'approved' => 'disetujui',
        $claim->status === 'rejected' => 'ditolak',
        default => 'menunggu',
    };

    $label = [
        'menunggu' => ['chip' => 'Menunggu verifikasi', 'kelas' => 'chip--amber', 'barang' => 'Sedang diverifikasi'],
        'disetujui' => ['chip' => 'Disetujui — siap diambil', 'kelas' => 'chip--olive', 'barang' => 'Menunggu pengambilan'],
        'ditolak' => ['chip' => 'Ditolak', 'kelas' => 'chip--merah', 'barang' => 'Klaim ditolak'],
        'selesai' => ['chip' => 'Selesai', 'kelas' => 'chip--olive', 'barang' => 'Sudah diambil'],
    ][$keadaan];

    // Empat langkah pelacak. Status tiap langkah: selesai, aktif, gagal, atau kosong (belum).
    $langkah = [
        ['judul' => 'Diajukan', 'status' => 'selesai'],
        ['judul' => 'Diverifikasi Admin', 'status' => $keadaan === 'menunggu' ? 'aktif' : 'selesai'],
        ['judul' => $keadaan === 'ditolak' ? 'Ditolak' : 'Disetujui', 'status' => match ($keadaan) {
            'disetujui', 'selesai' => 'selesai',
            'ditolak' => 'gagal',
            default => '',
        }],
        ['judul' => 'Diambil di PJ', 'status' => match ($keadaan) {
            'selesai' => 'selesai',
            'disetujui' => 'aktif',
            default => '',
        }],
    ];

    $ikonPesan = ['menunggu' => 'icon-jam', 'ditolak' => 'icon-info'][$keadaan] ?? 'icon-cek';

    // Yang membuka halaman ini bisa pengklaim sendiri atau Admin/PJ.
    $pengklaimSendiri = auth()->id() === $claim->user_id;

    // Contoh, sama dengan footer. Jam dan lokasi resepsionis yang benar belum dikonfirmasi.
    $layananPj = ['lokasi' => 'Resepsionis, Gedung Ki Hadjar', 'jam' => 'Senin–Jumat, 08.00–16.00'];
@endphp

@section('content')
    <div class="site-container klaim">
        <a class="klaim__kembali" href="{{ route('items.show', $claim->item) }}">
            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-panah-kanan" /></svg>
            Kembali ke detail barang
        </a>

        @if (session('status'))
            <p class="klaim-notif" role="status">{{ session('status') }}</p>
        @endif

        <header class="klaim__kepala">
            <span class="chip {{ $label['kelas'] }}">{{ $label['chip'] }}</span>
            <h1 class="klaim__judul">Klaim: {{ $claim->item->title }}</h1>
            <p class="klaim__lead">Diajukan {{ $wib($claim->created_at) }}</p>
        </header>

        <div class="klaim__isi">
            <div class="klaim__utama">
                {{-- Pelacak 4 langkah --}}
                <ol class="klaim-pelacak" aria-label="Tahap klaim">
                    @foreach ($langkah as $nomor => $tahap)
                        <li class="klaim-pelacak__langkah {{ $tahap['status'] ? 'klaim-pelacak__langkah--' . $tahap['status'] : '' }}"
                            @if ($tahap['status'] === 'aktif') aria-current="step" @endif>
                            <span class="klaim-pelacak__titik" aria-hidden="true">
                                @if ($tahap['status'] === 'selesai')
                                    <svg class="icon icon--small"><use href="#icon-cek" /></svg>
                                @elseif ($tahap['status'] === 'gagal')
                                    <svg class="icon icon--small"><use href="#icon-minus" /></svg>
                                @else
                                    {{ $nomor + 1 }}
                                @endif
                            </span>
                            {{ $tahap['judul'] }}
                            @if ($tahap['status'] === 'selesai')
                                <span class="visually-hidden">(selesai)</span>
                            @elseif ($tahap['status'] === 'gagal')
                                <span class="visually-hidden">(tidak lolos)</span>
                            @endif
                        </li>
                    @endforeach
                </ol>

                {{-- Pesan sesuai keadaan --}}
                <section class="klaim-pesan klaim-pesan--{{ $keadaan }}" aria-labelledby="judul-pesan">
                    <span class="klaim-pesan__ikon" aria-hidden="true">
                        <svg class="icon">
                            <use href="#{{ $ikonPesan }}" />
                        </svg>
                    </span>
                    <div class="klaim-pesan__isi">
                        @switch($keadaan)
                            @case('menunggu')
                                <h2 class="klaim-pesan__judul" id="judul-pesan">Klaimmu sedang diperiksa Admin.</h2>
                                <p class="klaim-pesan__teks">Admin membandingkan jawaban dan buktimu dengan data dari penemu. Cek halaman ini lagi untuk melihat hasilnya.</p>
                                @break

                            @case('disetujui')
                                <h2 class="klaim-pesan__judul" id="judul-pesan">Klaim disetujui! Ambil barangmu di PJ.</h2>
                                <p class="klaim-pesan__teks">Datang ke {{ $layananPj['lokasi'] }} ({{ $layananPj['jam'] }}). Bawa KTM dan tunjukkan kode klaim ini ke PJ.</p>
                                @if ($claim->claim_code)
                                    <p class="klaim-kode">
                                        <span class="klaim-kode__label">Kode klaim</span>
                                        <span class="klaim-kode__nilai">{{ $claim->claim_code }}</span>
                                    </p>
                                @endif
                                @break

                            @case('ditolak')
                                <h2 class="klaim-pesan__judul" id="judul-pesan">Klaim ditolak.</h2>
                                <p class="klaim-pesan__teks">
                                    {{ $claim->rejection_reason ?: 'Jawaban atau bukti belum cukup meyakinkan bahwa barang ini milikmu.' }}
                                </p>
                                @break

                            @case('selesai')
                                <h2 class="klaim-pesan__judul" id="judul-pesan">Barang sudah diambil.</h2>
                                <p class="klaim-pesan__teks">Serah terima tercatat pada {{ $wib($claim->picked_up_at, 'j M Y, H.i') }} WIB. Terima kasih sudah memakai SEEKLY.</p>
                                @break
                        @endswitch
                    </div>
                </section>

                {{-- Ringkasan klaim --}}
                <section class="klaim-kartu" aria-labelledby="judul-ringkasan">
                    <h2 class="klaim-bagian__judul" id="judul-ringkasan">
                        {{ $pengklaimSendiri ? 'Ringkasan klaimmu' : 'Ringkasan klaim' }}
                        <span class="klaim-privat">Privat</span>
                    </h2>

                    <dl class="klaim-ringkasan">
                        @unless ($pengklaimSendiri)
                            <div>
                                <dt>Pengklaim</dt>
                                <dd>{{ $claim->user->name }} ({{ $claim->user->nim ?? $claim->user->email }})</dd>
                            </div>
                        @endunless

                        @if ($claim->item->verification_question)
                            <div>
                                <dt>Pertanyaan</dt>
                                <dd>{{ $claim->item->verification_question }}</dd>
                            </div>
                        @endif

                        <div>
                            <dt>{{ $pengklaimSendiri ? 'Jawabanmu' : 'Jawaban pengklaim' }}</dt>
                            <dd>{{ $claim->answer }}</dd>
                        </div>

                        @if ($claim->notes)
                            <div>
                                <dt>Keterangan tambahan</dt>
                                <dd>{{ $claim->notes }}</dd>
                            </div>
                        @endif

                        @if ($claim->proof_image)
                            <div>
                                <dt>Foto bukti</dt>
                                <dd>
                                    <a class="klaim-bukti" href="{{ route('claims.proof', $claim) }}">
                                        <img src="{{ route('claims.proof', $claim) }}" alt="Foto bukti kepemilikan">
                                        <span class="visually-hidden">Unduh foto bukti</span>
                                    </a>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </section>
            </div>

            <aside class="klaim__samping" aria-label="Ringkasan barang">
                @include('claims._barang', [
                    'item' => $claim->item,
                    'chipStatus' => ['label' => $label['barang'], 'kelas' => 'chip--putih'],
                ])

                <section class="klaim-kartu klaim-kartu--kecil" aria-labelledby="judul-ambil">
                    <h2 class="klaim-kartu__judul-kecil" id="judul-ambil">Ambil di PJ</h2>
                    <ul class="klaim-info">
                        <li>
                            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-lokasi" /></svg>
                            {{ $layananPj['lokasi'] }}
                        </li>
                        <li>
                            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-jam" /></svg>
                            {{ $layananPj['jam'] }}
                        </li>
                        <li>
                            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-gembok" /></svg>
                            Bawa KTM untuk dicocokkan
                        </li>
                    </ul>
                </section>
            </aside>
        </div>
    </div>
@endsection
