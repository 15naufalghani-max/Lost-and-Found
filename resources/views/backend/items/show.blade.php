@extends('layouts.app')

@php
    $itemTitle = $item->title ?? $item->name ?? 'Detail Barang';
    $itemDate  = $item->event_at ?? $item->occurred_at ?? null;
    $isFound   = ($item->type ?? 'found') === 'found';

    // Ambil foto barang dari photos, image, atau image_path agar kompatibel dengan seluruh modul tim.
    $photos = collect($item->photos ?? [])->filter()->values();
    if ($photos->isEmpty() && ! empty($item->image)) {
        $photos = collect([$item->image]);
    } elseif ($photos->isEmpty() && ! empty($item->image_path)) {
        $photos = collect([$item->image_path]);
    }

    $fmt = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y') : '–';

    $location = trim(($item->location ?? '') . (! empty($item->location_detail) ? ', ' . $item->location_detail : ''));

    // Pengumuman kehilangan aktif 30 hari. Kolom expires_at dipakai kalau ada.
    $expires = $item->expires_at ?? ($item->created_at ? \Illuminate\Support\Carbon::parse($item->created_at)->addDays(30) : null);

    $isOwner  = auth()->check() && auth()->id() === ($item->user_id ?? null);

    // Cek dulu apakah route-nya sudah tersedia supaya halaman tetap bisa dibuka.
    $has      = fn (string $name) => \Illuminate\Support\Facades\Route::has($name);
    $closeUrl = $has('items.close') ? route('items.close', $item) : null;

    if (auth()->check()) {
        $item->loadMissing(['claims.user']);
    }
@endphp

@section('title', $itemTitle . ' — SEEKLY')

@section('content')
@vite(['resources/css/items.css', 'resources/js/items.js'])

<div class="it-page">
    <main class="it-container it-main">
        <a class="it-back" href="{{ route('items.index', ['tab' => $isFound ? 'found' : 'lost']) }}">← Kembali ke Katalog</a>

        @if (session('status'))
            <div class="notice" style="margin-bottom: 1rem;">
                <p>{{ session('status') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="notice" style="margin-bottom: 1rem; border-color: var(--error); background: #fef2f2; color: #991b1b;">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="it-detail">
            {{-- Bagian foto utama dan foto-foto lainnya. --}}
            <section class="it-gallery" aria-label="Foto barang">
                <div class="it-gallery__main it-card__thumb it-card__thumb--{{ $isFound ? 'found' : 'lost' }}">
                    @if ($photos->isNotEmpty())
                        <img src="{{ asset('storage/' . $photos->first()) }}" alt="Foto {{ $itemTitle }}" data-gallery-main>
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

                <h1 class="it-title it-title--sm">{{ $itemTitle }}</h1>

                <div class="it-infocards">
                    <div class="it-infocard">
                        <p class="it-eyebrow">Kategori</p>
                        <p class="it-infocard__value">@include('items.partials.icon', ['category' => $item->category, 'class' => 'it-icon it-icon--sm']) {{ $item->category }}</p>
                    </div>
                    <div class="it-infocard">
                        <p class="it-eyebrow">{{ $isFound ? 'Tanggal ditemukan' : 'Tanggal hilang' }}</p>
                        <p class="it-infocard__value">@include('items.partials.icon', ['name' => 'calendar', 'class' => 'it-icon it-icon--sm']) {{ $fmt($itemDate) }}</p>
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
                    {{-- Kalau barangnya temuan, tampilkan aksi klaim dinamis (ajukan / status / batalkan / kode klaim). --}}
                    @auth
                        @include('partials.claim-action', ['item' => $item])
                    @else
                        <section class="it-claim">
                            <h2 class="it-claim__title">Ini barangmu?</h2>
                            <p>Masuk dengan akun UPNVJ untuk menjawab pertanyaan verifikasi dan melampirkan bukti kepemilikan.</p>
                            <a class="it-btn it-btn--primary" href="{{ route('login') }}">Masuk untuk Ajukan Klaim</a>
                            @include('items.partials.pj-box', ['title' => 'Barang disimpan di PJ'])
                        </section>
                    @endauth
                    <p class="it-fineprint">Nama dan kontak pelapor tidak ditampilkan.</p>
                @else
                    {{-- Kalau barangnya hilang, pengguna lain bisa ngasih tahu jika nemuin. --}}
                    <section class="it-claim">
                        <h2 class="it-claim__title">Kamu menemukan barang ini?</h2>
                        <p>Kirim info secara privat ke pembuat pengumuman, lalu titipkan barangnya ke PJ. Info ini tidak tampil sebagai komentar publik.</p>
                        <div class="it-detail__actions">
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

        {{-- Panel Verifikasi Klaim Masuk (tampil untuk pemilik laporan temuan atau Admin/PJ) --}}
        @if ($isFound)
            @include('partials.claim-review', ['item' => $item])
        @endif

        {{-- Bagian komentar part Tracy. Tampilkan kalau komponennya sudah tersedia. --}}
        <section class="it-comments" id="komentar">
            @includeIf('partials.comments', ['item' => $item])
        </section>
    </main>
</div>
@endsection