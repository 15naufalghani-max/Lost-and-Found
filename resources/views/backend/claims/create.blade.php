{{--
    Form Klaim (Figma: "09 — Klaim", frame "Form Klaim — Desktop 1366").
    Pemilik: Vrista. Data dari ClaimController@create: $item.
    Nama input sesuai kontrak: answer (wajib), notes (opsional), proof_image (file, opsional).
--}}
@extends('layouts.app')

@section('title', 'Ajukan Klaim — ' . $item->title)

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
            <form class="klaim-kartu" method="POST" action="{{ route('claims.store', $item) }}" enctype="multipart/form-data">
                @csrf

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
                        <textarea class="klaim-field__input" id="answer" name="answer" rows="4" required maxlength="1000"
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
                        <label class="klaim-field__label" for="proof_image">Foto bukti <span class="klaim-field__opsional">(opsional)</span></label>
                        <div class="klaim-unggah">
                            <span class="klaim-unggah__ikon" aria-hidden="true">
                                <svg class="icon icon--small"><use href="#icon-kamera" /></svg>
                                Tambah foto
                            </span>
                            <input id="proof_image" type="file" name="proof_image" accept="image/jpeg,image/png,image/webp"
                                aria-describedby="foto-bantuan @error('proof_image') foto-error @enderror">
                        </div>
                        <p class="klaim-field__bantuan" id="foto-bantuan">Mis. foto lamamu bersama barang ini, nota pembelian, atau kotak kemasan. JPG/PNG/WEBP, maks. 2 MB.</p>
                        @error('proof_image')
                            <p class="klaim-field__error" id="foto-error">{{ $message }}</p>
                        @enderror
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

                {{-- Pernyataan. Hanya dicek browser, tidak dikirim ke server. --}}
                <label class="klaim-cek">
                    <input type="checkbox" required>
                    <span>Saya menyatakan barang ini milik saya dan data yang saya isi benar. <span class="klaim-wajib" aria-hidden="true">*</span></span>
                </label>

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
                        <li>Status klaim berubah menjadi disetujui atau ditolak.</li>
                        <li>Kalau disetujui, ambil barangnya di PJ dengan membawa KTM dan kode klaim.</li>
                    </ol>
                </section>
            </aside>
        </div>
    </div>
@endsection
