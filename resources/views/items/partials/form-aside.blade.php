{{-- Bagian samping form yang berisi tips dan info tentang data yang bisa dilihat orang lain.
     Di sini butuh variabel $type untuk membedakan laporan barang hilang atau temuan. --}}
     
@php $isFound = ($type ?? 'lost') === 'found'; @endphp
<aside class="it-aside" aria-label="Panduan mengisi laporan">
    <section class="it-aside__card">
        <h2>Tips laporan yang mudah dikenali</h2>
        <ul>
            @if ($isFound)
                <li>Foto barang dari jarak cukup dekat, tanpa memperlihatkan isi dompet atau kartu identitas.</li>
                <li>Buat pertanyaan verifikasi yang hanya bisa dijawab pemilik asli.</li>
                <li>Titipkan barang ke PJ secepatnya supaya tidak hilang lagi.</li>
            @else
                <li>Sebutkan ciri umum yang mudah dikenali: warna, merek, stiker, gantungan.</li>
                <li>Pilih lokasi dan tanggal terakhir kamu yakin barangnya masih ada.</li>
                <li>Simpan ciri paling rahasia untuk menjawab pertanyaan verifikasi saat klaim.</li>
            @endif
        </ul>
    </section>

    <section class="it-aside__card">
        <h2>Yang tampil publik</h2>
        <ul>
            <li>Nama barang, kategori, lokasi, tanggal, deskripsi, foto, dan status.</li>
            <li>Nama dan kontakmu tidak tampil di katalog.</li>
            @if ($isFound)
                <li>Jawaban verifikasi hanya terlihat olehmu dan Admin.</li>
            @else
                <li>Penemu bisa mengirim info secara privat lewat tombol Saya Menemukan Barang Ini.</li>
            @endif
        </ul>
    </section>
</aside>