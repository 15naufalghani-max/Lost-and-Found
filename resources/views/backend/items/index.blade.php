@extends('layouts.app')

@section('title', 'Katalog — SEEKLY')

@section('content')
@vite(['resources/css/items.css', 'resources/js/items.js'])

@php
    // Ambil data barang dan tab yang sedang dipilih dari controller atau URL.
    // Kalau belum ada pilihan, tampilkan tab barang temuan.
    $tab      = $tab ?? (in_array(request('tab'), ['found', 'lost'], true) ? request('tab') : (in_array(request('type'), ['found', 'lost'], true) ? request('type') : 'found'));
    $counts   = $counts ?? [];
    $tabLabel = $tab === 'lost' ? 'pengumuman kehilangan' : 'barang temuan';

    // Ambil kata kunci pencarian dan filter yang sedang dipakai.
    $keyword        = trim((string) (request('q') ?? request('search') ?? ''));
    $categoryFilter = array_filter((array) request('category', []));
    $hasDates       = filled(request('date_from')) || filled(request('date_to'));

    // Hitung jumlah filter yang aktif, tanpa menghitung kata kunci pencarian.
    $activeCount = (count($categoryFilter) ? 1 : 0)
                 + (filled(request('location')) ? 1 : 0)
                 + ($hasDates ? 1 : 0)
                 + (filled(request('status')) ? 1 : 0);

    $tabUrl = fn (string $t) => route('items.index', array_merge(request()->except(['page', 'tab', 'type']), ['tab' => $t]));
    $fmt    = fn ($d) => \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y');

    // Kalimat penjelas kalau hasilnya kosong
    $emptyFor = $keyword !== '' && $activeCount > 0 ? "dengan pencarian “{$keyword}” dan filter ini"
              : ($keyword !== '' ? "dengan pencarian “{$keyword}”" : 'dengan filter ini');
@endphp

<div class="it-page">
    {{-- Bagian atas halaman isinya judul + search bar --}}
    <header class="it-hero">
        <div class="it-container it-hero__inner">
            <div class="it-hero__text">
                <span class="it-pill">Katalog</span>
                <h1 class="it-hero__title">Barang hilang &amp; temuan di sekitar FIK.</h1>
                <p class="it-hero__desc">Cek dulu di sini sebelum melapor. Detail rahasia barang dan kontak pelapor tidak pernah ditampilkan di katalog.</p>

                <x-search-bar placeholder="Cari nama barang, lokasi, atau kategori…" />
            </div>
            <div class="it-hero__art" aria-hidden="true">
                <span class="it-sticker it-sticker--xl it-sticker--amber">@include('items.partials.icon', ['name' => 'headphones', 'class' => 'it-icon it-icon--xl'])</span>
                <span class="it-sticker it-sticker--xl it-sticker--olive">@include('items.partials.icon', ['name' => 'umbrella', 'class' => 'it-icon it-icon--xl'])</span>
                <span class="it-spark">@include('items.partials.icon', ['name' => 'sparkle', 'class' => 'it-icon it-icon--md'])</span>
            </div>
        </div>
    </header>

    <main class="it-container it-main" id="katalog">
        {{-- Tab Temuan/Kehilangan + tombol filter --}}
        <div class="it-toolbar">
            <div class="it-tabs" role="tablist" aria-label="Jenis laporan">
                <a class="it-tab {{ $tab === 'found' ? 'is-active' : '' }}" href="{{ $tabUrl('found') }}" role="tab" aria-selected="{{ $tab === 'found' ? 'true' : 'false' }}">
                    Barang Temuan @isset($counts['found'])<span class="it-count">{{ $counts['found'] }}</span>@endisset
                </a>
                <a class="it-tab {{ $tab === 'lost' ? 'is-active' : '' }}" href="{{ $tabUrl('lost') }}" role="tab" aria-selected="{{ $tab === 'lost' ? 'true' : 'false' }}">
                    Pengumuman Kehilangan @isset($counts['lost'])<span class="it-count">{{ $counts['lost'] }}</span>@endisset
                </a>
            </div>

            <div class="it-toolbar__right">
                {{-- Filter buatan Tracy (resources/views/components/catalog-filter.blade.php).
                     Tab-nya disembunyikan karena katalog memakai tab Temuan/Kehilangan di atas. --}}
                <x-catalog-filter :tabs="false" bagian="tombol" />
            </div>
        </div>

        {{-- Bar "Filter aktif" Tracy diletakkan di bawah tab, selebar halaman. --}}
        <x-catalog-filter bagian="aktif" />

        <div class="it-summary">
            @if ($items->isEmpty() && ($keyword !== '' || $activeCount > 0))
                <p>0 {{ $tabLabel }} cocok {{ $emptyFor }}</p>
            @else
                <p>Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} {{ $tabLabel }}</p>
            @endif
            <p>Urut: terbaru</p>
        </div>

        {{-- Tampilkan kartu barang kalau ada hasil, atau pesan kalau belum ada yang cocok. --}}
        @if ($items->isEmpty())
            <section class="it-empty">
                <span class="it-sticker it-sticker--lg it-sticker--amber">@include('items.partials.icon', ['name' => 'key', 'class' => 'it-icon it-icon--lg'])</span>
                <h2 class="it-empty__title">Belum ada {{ $tabLabel }} yang cocok.</h2>
                <p class="it-empty__text">Coba ganti kata kunci atau kurangi filter. Kalau barangmu memang hilang, buat pengumuman kehilangan supaya penemu bisa mengirim info dan Smart Matching mencarikan barang temuan yang mirip.</p>
                <div class="it-empty__cta">
                    <a class="it-btn it-btn--primary" href="{{ route('items.create', ['type' => 'lost']) }}">Buat Laporan Kehilangan</a>
                    <a class="it-btn it-btn--ghost" href="{{ route('items.index', ['tab' => $tab]) }}">Reset filter</a>
                </div>
            </section>
        @else
            <section class="it-grid" aria-label="Daftar {{ $tabLabel }}">
                @foreach ($items as $item)
                    @include('items.partials.card', ['item' => $item])
                @endforeach
            </section>

            {{ $items->withQueryString()->links('paginations.catalogue') }}
        @endif

        {{-- Info tambahan cuma muncul saat pengguna membuka tab kehilangan. --}}
        @if ($tab === 'lost')
            <aside class="it-note">
                @include('items.partials.icon', ['name' => 'archive', 'class' => 'it-icon'])
                <div>
                    <strong>Pengumuman kehilangan aktif selama 30 hari</strong>
                    <p>Setelah 30 hari, pengumuman otomatis diarsipkan dan tidak tampil lagi di katalog maupun pencarian. Pengumuman yang sedang punya respons Found, klaim, atau serah terima aktif tidak diarsipkan dulu. Arsip masih bisa dibuka pemiliknya, lalu dihapus permanen setelah 1 tahun.</p>
                </div>
            </aside>
        @endif
    </main>
</div>
@endsection