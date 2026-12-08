{{--
    Kotak unggah foto (Figma: "08 — Form Lapor" bagian 3, "09 — Klaim" bagian 2).
    Dipakai: @include('partials.unggah-foto', [...])
    - $nama    : nama field, mis. 'photos' atau 'proof_images' (dikirim sebagai nama[])
    - $id      : id input, dipakai oleh label di luar
    - $info    : teks bantuan di bawah kotak
    - $galat   : pesan error dari Laravel (boleh kosong)
    - $foto    : daftar path foto yang sudah tersimpan (saat edit), opsional
    - $maks    : jumlah foto maksimal, default 3
    - $label   : id elemen label, untuk aria-labelledby
    Pratinjau, hapus foto, dan cek ukuran ada di resources/js/unggah-foto.js.
--}}
@php
    $maks  = $maks ?? 3;
    $foto  = collect($foto ?? [])->filter()->values();
    $galat = $galat ?? null;
    $infoId = $id . '-info';
    $galatId = $id . '-galat';
@endphp

<div class="unggah-foto @if ($galat) is-invalid @endif" data-unggah-foto data-maks="{{ $maks }}" data-maks-mb="2">
    <ul class="unggah-foto__daftar" data-unggah-daftar>
        @foreach ($foto as $path)
            <li class="unggah-foto__item">
                <img src="{{ asset('storage/' . $path) }}" alt="Foto yang sudah diunggah">
            </li>
        @endforeach

        <li class="unggah-foto__tambah" data-unggah-tambah>
            <input class="unggah-foto__input" id="{{ $id }}" type="file" name="{{ $nama }}[]" multiple
                accept="image/jpeg,image/png,image/webp"
                aria-describedby="{{ $infoId }} {{ $galatId }}"
                @isset($label) aria-labelledby="{{ $label }}" @endisset
                @if ($galat) aria-invalid="true" @endif>
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            <span>Tambah foto</span>
        </li>
    </ul>

    <p class="unggah-foto__info" id="{{ $infoId }}">{{ $info }}</p>
    <p class="unggah-foto__galat" id="{{ $galatId }}" role="alert" data-unggah-galat>{{ $galat }}</p>
</div>
