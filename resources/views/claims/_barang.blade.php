{{--
    Kartu "Barang yang diklaim" (dipakai di Form Klaim dan Status Klaim).
    Variabel:
        $item        model Item
        $chipStatus  ['label' => '...', 'kelas' => 'chip--olive'] (opsional)
--}}
@php
    $tanggalBarang = $item->event_at
        ? $item->event_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y')
        : null;
    $barangTemuan = $item->type === \App\Models\Item::TYPE_FOUND;
@endphp
<section class="klaim-kartu klaim-kartu--kecil" aria-labelledby="judul-barang-diklaim">
    <h2 class="klaim-kartu__label" id="judul-barang-diklaim">Barang yang diklaim</h2>

    @if ($item->image)
        <img class="klaim-barang__foto" src="{{ asset('storage/' . $item->image) }}" alt="Foto {{ $item->title }}">
    @else
        <div class="klaim-barang__foto klaim-barang__foto--kosong" role="img" aria-label="Belum ada foto barang">
            <svg class="icon" aria-hidden="true"><use href="#icon-kamera" /></svg>
        </div>
    @endif

    <div class="klaim-barang__chip">
        <span class="chip {{ $barangTemuan ? 'chip--amber' : 'chip--peach' }}">{{ $barangTemuan ? 'Temuan' : 'Kehilangan' }}</span>
        @isset($chipStatus)
            <span class="chip {{ $chipStatus['kelas'] }}">{{ $chipStatus['label'] }}</span>
        @endisset
    </div>

    <p class="klaim-barang__nama">{{ $item->title }}</p>

    <ul class="klaim-info">
        <li>
            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-catatan" /></svg>
            {{ $item->category }}
        </li>
        <li>
            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-lokasi" /></svg>
            {{ $item->location }}
        </li>
        @if ($tanggalBarang)
            <li>
                <svg class="icon icon--small" aria-hidden="true"><use href="#icon-jam" /></svg>
                {{ $barangTemuan ? 'Ditemukan' : 'Hilang' }} {{ $tanggalBarang }}
            </li>
        @endif
    </ul>
</section>
