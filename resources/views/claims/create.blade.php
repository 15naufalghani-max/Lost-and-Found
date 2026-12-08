{{--
    Form Klaim (Figma: "09 — Klaim", frame "Form Klaim — Desktop 1366" dan "Mobile 360").
    Dasar tampilan dari Vrista (claims.css), field disesuaikan dengan StoreClaimRequest:
    answer (wajib), proof_images[] (opsional, maks. 3), notes (opsional),
    contact_type + contact_value (wajib), agreement (wajib dicentang).
    Data dari ClaimController@create: $item, $defaultWhatsapp, $defaultLine.
--}}
@extends('layouts.app')

@section('title', 'Ajukan Klaim — ' . $item->title)

@php
    $jenisKontak = old('contact_type', 'whatsapp') === 'line' ? 'line' : 'whatsapp';
    $nilaiKontak = old('contact_value', $jenisKontak === 'line' ? $defaultLine : $defaultWhatsapp);
@endphp

@section('content')
    <div class="site-container klaim">
        <a class="klaim__kembali" href="{{ route('items.show', $item) }}">
            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-panah-kanan" /></svg>
            Kembali ke detail barang
        </a>

        @if (session('error'))
            <p class="klaim-notif klaim-notif--error" role="alert">{{ session('error') }}</p>
        @endif

        <header class="klaim__kepala">
            <span class="chip chip--amber">Ajukan Klaim</span>
            <h1 class="klaim__judul">Buktikan barang ini milikmu.</h1>
            <p class="klaim__lead">Jawab pertanyaan dari penemu dan lampirkan bukti. Admin memeriksa klaimmu, lalu kamu mengambil barangnya di PJ.</p>
        </header>

        <div class="klaim__isi">
            <form class="klaim-kartu" method="POST" action="{{ route('claims.store', $item) }}" enctype="multipart/form-data" novalidate>
                @csrf

                @if ($errors->any())
                    <p class="klaim-notif klaim-notif--error" role="alert">
                        Ada {{ $errors->count() }} isian yang perlu diperbaiki. Periksa bagian yang ditandai merah.
                    </p>
                @endif

                {{-- 1. Jawab pertanyaan verifikasi --}}
                <section class="klaim-bagian" aria-labelledby="bagian-jawaban">
                    <h2 class="klaim-bagian__judul" id="bagian-jawaban">
                        <span class="klaim-nomor" aria-hidden="true">1</span>
                        Jawab pertanyaan verifikasi
                        <span class="klaim-privat">Privat</span>
                    </h2>

                    <div class="klaim-pertanyaan">
                        @if ($item->verification_question)
                            <p class="klaim-pertanyaan__label">Pertanyaan dari penemu</p>
                            <p class="klaim-pertanyaan__teks">{{ $item->verification_question }}</p>
                        @else
                            <p class="klaim-pertanyaan__label">Petunjuk</p>
                            <p class="klaim-pertanyaan__teks">Sebutkan ciri khusus yang hanya diketahui pemilik, misalnya isi barang, stiker, goresan, atau wallpaper.</p>
                        @endif
                    </div>

                    <div class="klaim-field">
                        <label class="klaim-field__label" for="answer">Jawabanmu <span class="klaim-wajib" aria-hidden="true">*</span></label>
                        <textarea class="klaim-field__input" id="answer" name="answer" rows="3" required maxlength="1000"
                            placeholder="Jawab sejelas mungkin. Jawaban ini hanya dilihat Admin."
                            aria-describedby="answer-bantuan @error('answer') answer-error @enderror"
                            @error('answer') aria-invalid="true" @enderror>{{ old('answer') }}</textarea>
                        <p class="klaim-field__bantuan" id="answer-bantuan">Admin membandingkan jawabanmu dengan jawaban dari penemu.</p>
                        @error('answer')
                            <p class="klaim-field__error" id="answer-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- 2. Bukti kepemilikan --}}
                <section class="klaim-bagian" aria-labelledby="bagian-bukti">
                    <h2 class="klaim-bagian__judul" id="bagian-bukti">
                        <span class="klaim-nomor" aria-hidden="true">2</span>
                        Bukti kepemilikan
                        <span class="klaim-privat">Privat</span>
                    </h2>

                    <div class="klaim-field">
                        <span class="klaim-field__label" id="proof-label">Foto bukti <span class="klaim-field__opsional">(opsional)</span></span>
                        @include('partials.unggah-foto', [
                            'nama' => 'proof_images',
                            'id' => 'proof_images',
                            'label' => 'proof-label',
                            'galat' => $errors->first('proof_images') ?: collect($errors->get('proof_images.*'))->flatten()->first(),
                            'info' => 'Mis. foto lamamu bersama barang ini, nota pembelian, atau kotak kemasan. JPG/PNG, maks. 2 MB, hingga 3 foto.',
                        ])
                    </div>

                    <div class="klaim-field">
                        <label class="klaim-field__label" for="notes">Keterangan tambahan <span class="klaim-field__opsional">(opsional)</span></label>
                        <textarea class="klaim-field__input" id="notes" name="notes" rows="3" maxlength="1000"
                            placeholder="Mis. kapan dan di mana terakhir kamu memakainya, ciri lain yang belum disebut."
                            @error('notes') aria-invalid="true" aria-describedby="notes-error" @enderror>{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="klaim-field__error" id="notes-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- 3. Kontak yang bisa dihubungi --}}
                <section class="klaim-bagian" aria-labelledby="bagian-kontak">
                    <h2 class="klaim-bagian__judul" id="bagian-kontak">
                        <span class="klaim-nomor" aria-hidden="true">3</span>
                        Kontak yang bisa dihubungi
                        <span class="klaim-privat">Privat</span>
                    </h2>

                    <div class="klaim-field">
                        <span class="klaim-field__label" id="kontak-label">WhatsApp atau ID LINE <span class="klaim-wajib" aria-hidden="true">*</span></span>
                        <div class="klaim-kontak" data-klaim-kontak
                            data-wa="{{ $defaultWhatsapp }}" data-line="{{ $defaultLine }}">
                            <div class="klaim-segmen" role="radiogroup" aria-labelledby="kontak-label">
                                <input type="radio" id="kontak-wa" name="contact_type" value="whatsapp" @checked($jenisKontak === 'whatsapp')>
                                <label for="kontak-wa">WhatsApp</label>
                                <input type="radio" id="kontak-line" name="contact_type" value="line" @checked($jenisKontak === 'line')>
                                <label for="kontak-line">ID LINE</label>
                            </div>
                            <input class="klaim-field__input" id="contact_value" name="contact_value" type="text" required maxlength="100"
                                value="{{ $nilaiKontak }}"
                                placeholder="{{ $jenisKontak === 'line' ? 'ID LINE kamu' : '0812-3456-7890' }}"
                                aria-labelledby="kontak-label"
                                aria-describedby="kontak-bantuan @error('contact_value') kontak-error @enderror"
                                @error('contact_value') aria-invalid="true" @enderror>
                        </div>
                        <p class="klaim-field__bantuan" id="kontak-bantuan">Terisi dari Profil. Dipakai Admin kalau perlu menanyakan klaimmu.</p>
                        @error('contact_type')
                            <p class="klaim-field__error">{{ $message }}</p>
                        @enderror
                        @error('contact_value')
                            <p class="klaim-field__error" id="kontak-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Pernyataan --}}
                <div class="klaim-field">
                    <label class="klaim-cek">
                        <input type="checkbox" name="agreement" value="1" required @checked(old('agreement'))
                            @error('agreement') aria-invalid="true" aria-describedby="agreement-error" @enderror>
                        <span>Saya menyatakan barang ini milik saya dan data yang saya isi benar. <span class="klaim-wajib" aria-hidden="true">*</span></span>
                    </label>
                    @error('agreement')
                        <p class="klaim-field__error" id="agreement-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="klaim-aksi">
                    <p class="klaim-aksi__catatan">* wajib diisi</p>
                    <div class="klaim-aksi__tombol">
                        <a class="btn btn--plain" href="{{ route('items.show', $item) }}">Batal</a>
                        <button class="btn btn--primary" type="submit">
                            <svg class="icon icon--small" aria-hidden="true"><use href="#icon-lapor" /></svg>
                            Kirim klaim
                        </button>
                    </div>
                </div>
            </form>

            <aside class="klaim__samping" aria-label="Ringkasan barang">
                @include('claims._barang', [
                    'item' => $item,
                    'chipStatus' => ['label' => 'Bisa diklaim', 'kelas' => 'chip--olive'],
                ])

                <section class="klaim-kartu klaim-kartu--kecil klaim-kartu--olive" aria-labelledby="judul-setelah-dikirim">
                    <h2 class="klaim-kartu__judul-kecil" id="judul-setelah-dikirim">Setelah dikirim</h2>
                    <ol class="klaim-langkah">
                        <li>Admin memeriksa jawaban dan buktimu.</li>
                        <li>Kamu dapat notifikasi: disetujui atau ditolak.</li>
                        <li>Kalau disetujui, ambil barangnya di PJ (Resepsionis, Gedung Ki Hadjar) dengan membawa KTM.</li>
                    </ol>
                </section>
            </aside>
        </div>
    </div>
@endsection
