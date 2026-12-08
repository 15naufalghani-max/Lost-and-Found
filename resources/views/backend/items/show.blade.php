@extends('layouts.app')

@section('title', $item->name . ' — SEEKLY')

@section('content')
@vite(['resources/css/items.css', 'resources/js/items.js'])

@php
    $isFound = ($item->type ?? 'found') === 'found';

    // Ambil foto barang dari kolom photos (maks 3). Kalau belum ada, coba pakai image_path.
    $photos = collect($item->photos ?? [])->filter()->values();
    if ($photos->isEmpty() && ! empty($item->image_path)) { $photos = collect([$item->image_path]); }

    $fmt = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y') : '–';

    $location = trim(($item->location ?? '') . (! empty($item->location_detail) ? ', ' . $item->location_detail : ''));

    // Pengumuman kehilangan aktif 30 hari. Kolom expires_at dipakai kalau ada.
    $expires = $item->expires_at ?? ($item->created_at ? \Illuminate\Support\Carbon::parse($item->created_at)->addDays(30) : null);

    $isOwner  = auth()->check() && auth()->id() === ($item->user_id ?? null);
    $canClaim = $isFound && in_array((string) ($item->status ?? ''), ['open', 'active', 'available', ''], true);

    // Cek dulu apakah route-nya sudah tersedia supaya halaman tetap bisa dibuka.
    $has      = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $claimUrl = $has('claims.create') ? route('claims.create', $item) : null;
    $closeUrl = $has('items.close') ? route('items.close', $item) : null;
@endphp

<div class="it-page">
    <main class="it-container it-main">
        <a class="it-back" href="{{ route('items.index', ['tab' => $isFound ? 'found' : 'lost']) }}">← Kembali ke Katalog</a>

        <div class="it-detail">
            {{-- Bagian foto utama dan foto-foto lainnya. --}}
            <section class="it-gallery" aria-label="Foto barang">
                <div class="it-gallery__main it-card__thumb it-card__thumb--{{ $isFound ? 'found' : 'lost' }}">
                    @if ($photos->isNotEmpty())
                        <img src="{{ asset('storage/' . $photos->first()) }}" alt="Foto {{ $item->name }}" data-gallery-main>
                    @else
                        <span class="it-sticker it-sticker--xl">@include('items.partials.icon', ['category' => $item->category, 'class' => 'it-icon it-icon--xl'])</span>
                        <span class="it-card__nophoto">Tanpa foto</span>
                    @endif
                </div>

                @if ($photos->count() > 1)
                    <div class="it-gallery__thumbs">
                        @foreach ($photos as $i => $path)
                            <button class="it-gallery__thumb {{ $i === 0 ? 'is-active' : '' }}" type="button" data-gallery-src="{{ asset('storage/' . $path) }}" aria-label="Lihat foto {{ $i + 1 }}">
                                <img src="{{ asset('storage/' . $path) }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif

                @if ($photos->isNotEmpty())
                    <p class="it-fineprint">Foto dari {{ $isFound ? 'penemu' : 'pembuat pengumuman' }} · {{ $photos->count() }} foto</p>
                @endif
            </section>

            {{-- Info barang --}}
            <article class="it-detail__info">
                <div class="it-card__badges">
                    <span class="it-badge it-badge--{{ $isFound ? 'found' : 'lost' }}">{{ $isFound ? 'Temuan' : 'Kehilangan' }}</span>
                    @include('items.partials.status-badge', ['item' => $item])
                </div>

                <h1 class="it-title it-title--sm">{{ $item->name }}</h1>

                <div class="it-infocards">
                    <div class="it-infocard">
                        <p class="it-eyebrow">Kategori</p>
                        <p class="it-infocard__value">@include('items.partials.icon', ['category' => $item->category, 'class' => 'it-icon it-icon--sm']) {{ $item->category }}</p>
                    </div>
                    <div class="it-infocard">
                        <p class="it-eyebrow">{{ $isFound ? 'Tanggal ditemukan' : 'Tanggal hilang' }}</p>
                        <p class="it-infocard__value">@include('items.partials.icon', ['name' => 'calendar', 'class' => 'it-icon it-icon--sm']) {{ $fmt($item->occurred_at) }}</p>
                    </div>
                    <div class="it-infocard it-infocard--wide">
                        <p class="it-eyebrow">{{ $isFound ? 'Lokasi ditemukan' : 'Lokasi terakhir' }}</p>
                        <p class="it-infocard__value">@include('items.partials.icon', ['name' => 'pin', 'class' => 'it-icon it-icon--sm']) {{ $location ?: '–' }}</p>
                    </div>
                </div>

                <p class="it-eyebrow it-eyebrow--space">Deskripsi publik</p>
                <p class="it-text">{{ $item->description ?: 'Tidak ada deskripsi tambahan.' }}</p>

                @if ($isOwner)
                    {{-- Panel buat pemilik laporan --}}
                    <section class="it-claim">
                        <h2 class="it-claim__title">Laporan milikmu</h2>
                        @unless ($isFound)
                            <p>Barangnya sudah kembali lewat cara lain? Tutup laporan supaya tidak dicari orang lagi.</p>
                        @endunless
                        <div class="it-detail__actions">
                            <a class="it-btn it-btn--ghost" href="{{ route('items.edit', $item) }}">Ubah laporan</a>
                            @unless ($isFound)
                                @if ($closeUrl)
                                    <form method="POST" action="{{ $closeUrl }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="it-btn it-btn--ghost" type="submit">Tutup laporan</button>
                                    </form>
                                @else
                                    <button class="it-btn it-btn--ghost" type="button" disabled>Tutup laporan</button>
                                @endif
                            @endunless
                        </div>
                        @unless ($isFound)
                            <p class="it-fineprint">Pengumuman aktif sampai {{ $fmt($expires) }}, lalu otomatis diarsipkan.</p>
                            <p class="it-fineprint">Respons Found dan riwayat status hanya terlihat olehmu.</p>
                        @endunless

                        <details class="it-danger">
                            <summary>Hapus laporan ini</summary>
                            <p>Laporan yang dihapus tidak bisa dikembalikan.</p>
                            <form method="POST" action="{{ route('items.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button class="it-btn it-btn--danger" type="submit">Ya, hapus</button>
                            </form>
                        </details>
                    </section>
                @elseif ($isFound)
                    {{-- Kalau barangnya temuan, pengguna bisa ajukan klaim. --}}
                    <section class="it-claim">
                        <h2 class="it-claim__title">Ini barangmu?</h2>
                        <p>Ajukan klaim dengan menjawab pertanyaan verifikasi dan melampirkan bukti kepemilikan. Admin memeriksa klaimmu, lalu kamu mengambil barangnya di PJ.</p>
                        @if ($canClaim)
                            @if ($claimUrl)
                                <a class="it-btn it-btn--primary" href="{{ $claimUrl }}">Ajukan Klaim</a>
                            @else
                                <button class="it-btn it-btn--primary" type="button" disabled>Ajukan Klaim</button>
                            @endif
                        @endif
                        @include('items.partials.pj-box', ['title' => 'Barang disimpan di PJ'])
                    </section>
                    <p class="it-fineprint">Nama dan kontak pelapor tidak ditampilkan.</p>
                @else
                    {{-- Kalau barangnya hilang, pengguna lain bisa ngasih tahu jika nemuin. --}}
                    <section class="it-claim">
                        <h2 class="it-claim__title">Kamu menemukan barang ini?</h2>
                        <p>Kirim info secara privat ke pembuat pengumuman, lalu titipkan barangnya ke PJ. Info ini tidak tampil sebagai komentar publik.</p>
                        <div class="it-detail__actions">
                            {{-- Tombol "Found" part Tracy. Kalau partial-nya udah ada, otomatis dipakai. --}}
                            @if (view()->exists('partials.found-button'))
                                @include('partials.found-button', ['item' => $item])
                            @else
                                <button class="it-btn it-btn--primary" type="button" disabled>Saya Menemukan Barang Ini</button>
                            @endif
                            <a class="it-btn it-btn--ghost" href="#komentar">Tulis komentar</a>
                        </div>
                        @include('items.partials.pj-box', ['title' => 'Titipkan barangnya ke PJ'])
                        <p class="it-fineprint">Pengumuman aktif sampai {{ $fmt($expires) }}, lalu otomatis diarsipkan.</p>
                    </section>
                    <p class="it-fineprint">Nama dan kontak pembuat pengumuman tidak ditampilkan.</p>
                @endif
            </article>
        </div>

        {{-- Bagian komentar part Tracy. Tampilkan kalau komponennya sudah tersedia. --}}
        <section class="it-comments" id="komentar">
            @includeIf('partials.comments', ['item' => $item])
        </section>
    </main>
</div>
@endsection
