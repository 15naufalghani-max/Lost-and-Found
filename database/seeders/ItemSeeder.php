<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Seed 40 realistic Lost & Found items around UPNVJ FIK.
     *
     * Aman dijalankan berkali-kali: setiap baris dicari dengan kombinasi
     * judul + pemilik (firstOrCreate), jadi seeding ulang tidak menambah duplikat.
     */
    public function run(): void
    {
        $users = User::orderBy('id')->get();
        if ($users->isEmpty()) {
            return;
        }

        $userAt = fn (int $index): int => $users[$index % $users->count()]->id;

        // 6 item awal (dipertahankan apa adanya supaya data lama tetap cocok).
        $items = [
            [
                'user_id' => $userAt(0),
                'title' => 'Dompet Kulit Hitam Polos',
                'type' => Item::TYPE_LOST,
                'category' => 'Dompet & Tas',
                'location' => 'Lab Komputer FIK',
                'description' => 'Dompet kulit warna hitam merk Eiger berisi KTM FIK dan uang tunai secukupnya. Hilang setelah praktikum Basis Data.',
                'estimated_value' => 250000,
                'status' => Item::STATUS_OPEN,
                'event_at' => now()->subDays(2),
                'expires_at' => now()->addDays(28),
                'verification_question' => null,
            ],
            [
                'user_id' => $userAt(1),
                'title' => 'Tumbler Corkcicle Biru Dongker',
                'type' => Item::TYPE_FOUND,
                'category' => 'Lainnya',
                'location' => 'Perpustakaan',
                'description' => 'Ditemukan tumbler biru dongker di meja baca lantai 2 Perpustakaan UPNVJ dengan beberapa stiker di bagian bawah.',
                'estimated_value' => 450000,
                'status' => Item::STATUS_OPEN,
                'event_at' => now()->subDay(),
                'expires_at' => now()->addDays(29),
                'verification_question' => 'Sebutkan gambar stiker yang menempel di bagian bawah tumbler?',
                'verification_answer' => 'logo FIK UPNVJ',
            ],
            [
                'user_id' => $userAt(2),
                'title' => 'Charger Laptop Lenovo Type-C 65W',
                'type' => Item::TYPE_LOST,
                'category' => 'Elektronik',
                'location' => 'Ruang Kelas',
                'description' => 'Tertinggal di Ruang FIK 302 setelah jam kuliah Pemrograman Web. Ada selotip kecil warna kuning di dekat konektor.',
                'estimated_value' => 350000,
                'status' => Item::STATUS_OPEN,
                'event_at' => now()->subHours(18),
                'expires_at' => now()->addDays(29),
                'verification_question' => null,
            ],
            [
                'user_id' => $userAt(3),
                'title' => 'Kunci Motor Honda Vario + Gantungan Bebek',
                'type' => Item::TYPE_FOUND,
                'category' => 'Kunci',
                'location' => 'Parkiran',
                'description' => 'Ditemukan kunci motor Honda lengkap dengan remote dan gantungan boneka bebek di area parkiran motor dekat pos satpam.',
                'estimated_value' => 150000,
                'status' => Item::STATUS_OPEN,
                'event_at' => now()->subHours(8),
                'expires_at' => now()->addDays(30),
                'verification_question' => 'Apa warna gantungan kunci atau tulisan pada tag kuncinya?',
                'verification_answer' => 'kuning',
            ],
            [
                'user_id' => $userAt(4),
                'title' => 'KTM Mahasiswa Sistem Informasi 2025',
                'type' => Item::TYPE_FOUND,
                'category' => 'Dokumen & KTM',
                'location' => 'Kantin',
                'description' => 'Ditemukan kartu tanda mahasiswa di meja kantin dekat penjual soto. Diamankan sementara di ruang BEM FIK.',
                'estimated_value' => 50000,
                'status' => Item::STATUS_OPEN,
                'event_at' => now()->subDays(3),
                'expires_at' => now()->addDays(27),
                'verification_question' => 'Sebutkan 4 digit terakhir NIM yang tertera pada KTM?',
            ],
            [
                'user_id' => $userAt(5),
                'title' => 'Earphone TWS Putih Baseus',
                'type' => Item::TYPE_FOUND,
                'category' => 'Elektronik',
                'location' => 'Masjid',
                'description' => 'Casing TWS warna putih dengan goresan halus di tutupnya. Sudah berhasil dikembalikan kepada pemiliknya.',
                'estimated_value' => 300000,
                'status' => Item::STATUS_RESOLVED,
                'event_at' => now()->subDays(6),
                'expires_at' => now()->addDays(24),
                'verification_question' => null,
            ],
        ];

        // 34 item tambahan: [judul, tipe, kategori, lokasi, deskripsi, nilai (Rp), status, hari lalu].
        $extra = [
            ['Laptop Asus Vivobook 14 Abu-abu', 'lost', 'Elektronik', 'Lab Komputer FIK', 'Laptop Asus Vivobook warna abu-abu dengan stiker NASA di bagian belakang layar. Tertinggal setelah praktikum Jaringan Komputer.', 7500000, 'open', 1],
            ['Flashdisk Sandisk 64GB Merah', 'found', 'Elektronik', 'Lab Komputer', 'Flashdisk Sandisk warna merah masih tertancap di PC nomor 17 lab komputer lantai 3.', 90000, 'open', 2],
            ['Power Bank Xiaomi 10000mAh Hitam', 'lost', 'Elektronik', 'Perpustakaan', 'Power bank Xiaomi hitam dengan kabel USB-C terlilit karet. Hilang di area colokan ruang diskusi perpustakaan.', 200000, 'open', 4],
            ['Mouse Wireless Logitech M331', 'found', 'Elektronik', 'Ruang Kelas', 'Mouse wireless Logitech warna biru tanpa receiver, ditemukan di laci meja Ruang FIK 205.', 180000, 'open', 3],
            ['Kalkulator Casio fx-991ID Plus', 'found', 'Buku & alat tulis', 'Ruang Kelas', 'Kalkulator ilmiah Casio dengan nama yang ditulis spidol di bagian belakang. Ditemukan setelah UTS Statistika.', 250000, 'resolved', 9],
            ['Smartwatch Amazfit Bip Hitam', 'lost', 'Aksesoris', 'Lapangan', 'Smartwatch Amazfit tali silikon hitam, terlepas saat olahraga sore di lapangan kampus.', 650000, 'open', 2],
            ['Kacamata Minus Frame Bulat Coklat', 'found', 'Aksesoris', 'Musala', 'Kacamata minus frame bulat warna coklat dalam kotak hitam, tertinggal di rak musala lantai 1.', 400000, 'open', 1],
            ['Jam Tangan Casio Silver', 'lost', 'Aksesoris', 'Masjid kampus', 'Jam tangan Casio analog warna silver, dilepas saat wudu dan lupa diambil kembali.', 550000, 'closed', 15],
            ['Tas Ransel Eiger Hijau Army', 'lost', 'Tas', 'Kantin FIK', 'Ransel Eiger hijau army berisi buku catatan dan jas hujan. Tertinggal di kursi kantin saat jam makan siang.', 600000, 'open', 1],
            ['Tote Bag Kanvas Motif Kucing', 'found', 'Tas', 'Taman depan', 'Tote bag kanvas krem bergambar kucing berisi binder dan botol minum, ditemukan di bangku taman depan FIK.', 75000, 'open', 2],
            ['Dompet Lipat Biru Navy', 'found', 'Dompet & kartu', 'Parkiran', 'Dompet lipat biru navy berisi SIM C dan beberapa kartu e-money. Ditemukan di parkiran mobil dosen.', 120000, 'open', 0],
            ['Kartu E-Money Mandiri Gambar Kereta', 'lost', 'Dompet & kartu', 'Gedung FIK', 'Kartu e-money Mandiri edisi KRL dengan saldo sekitar 80 ribu, hilang di sekitar lobi Gedung FIK.', 100000, 'open', 5],
            ['KTP atas nama Mahasiswa Informatika', 'found', 'Dokumen & KTM', 'Gedung FIK', 'KTP ditemukan di lantai lobi dekat lift Gedung FIK. Sudah dititipkan ke resepsionis.', 0, 'open', 1],
            ['Map Plastik Berisi Berkas Magang', 'lost', 'Dokumen & KTM', 'Ruang Kelas', 'Map plastik biru berisi CV, transkrip, dan surat pengantar magang. Tertinggal di Ruang FIK 301.', 20000, 'open', 3],
            ['Buku Catatan Kalkulus Bersampul Kuning', 'found', 'Buku & alat tulis', 'Perpustakaan', 'Buku tulis A5 sampul kuning berisi catatan Kalkulus 1, ditemukan di meja baca lantai 3.', 25000, 'open', 6],
            ['Buku Pemrograman Web Laravel', 'lost', 'Buku & alat tulis', 'Lab Komputer FIK', 'Buku cetak "Belajar Laravel dari Nol" dengan pembatas buku warna merah. Dipinjam dari teman dan hilang di lab.', 135000, 'open', 7],
            ['Pensil Mekanik Rotring 0.5', 'found', 'Buku & alat tulis', 'Ruang Kelas', 'Pensil mekanik Rotring 600 warna hitam, ditemukan di lantai ruang ujian setelah UAS.', 300000, 'expired', 40],
            ['Payung Lipat Hitam Polos', 'found', 'Payung', 'Gedung FIK', 'Payung lipat hitam ditinggal di tempat payung pintu masuk Gedung FIK sejak minggu lalu.', 60000, 'open', 8],
            ['Payung Panjang Transparan', 'lost', 'Payung', 'Kantin', 'Payung panjang transparan gagang kayu, tertinggal saat hujan deras sore hari di kantin.', 85000, 'open', 4],
            ['Botol Minum Tupperware Ungu', 'found', 'Botol & tumbler', 'Lapangan', 'Botol Tupperware ungu 1 liter dengan nama inisial "R" di tutupnya. Ditemukan di pinggir lapangan.', 95000, 'open', 2],
            ['Tumbler Starbucks Hijau', 'lost', 'Botol & tumbler', 'Perpustakaan', 'Tumbler Starbucks hijau edisi Ramadan, tertinggal di loker perpustakaan.', 500000, 'resolved', 12],
            ['Kunci Kos dengan Gantungan Doraemon', 'found', 'Kunci', 'Musala', 'Dua kunci kos dengan gantungan Doraemon biru, ditemukan di rak sepatu musala.', 30000, 'open', 1],
            ['Kunci Loker Lab Nomor 12', 'lost', 'Kunci', 'Lab Komputer', 'Kunci loker lab nomor 12 dengan tali merah. Hilang di sekitar lorong lab komputer.', 25000, 'open', 2],
            ['Earphone Kabel Samsung AKG', 'lost', 'Earphone & aksesori', 'Kantin FIK', 'Earphone kabel Samsung AKG putih, terjatuh dari saku jaket di area kantin FIK.', 150000, 'open', 3],
            ['Headphone Sony WH-CH520 Biru', 'found', 'Earphone & aksesori', 'Perpustakaan', 'Headphone bluetooth Sony warna biru ditemukan di sofa ruang baca santai perpustakaan.', 700000, 'open', 1],
            ['Case AirPods Pro Silikon Pink', 'found', 'Earphone & aksesori', 'Ruang Kelas', 'Case AirPods Pro silikon pink tanpa earbud, ditemukan di bawah kursi Ruang FIK 204.', 80000, 'open', 5],
            ['Jaket Hoodie Himpunan SI', 'lost', 'Lainnya', 'Lapangan', 'Hoodie abu-abu bertuliskan HIMASIF di punggung, ukuran L. Tertinggal di tribun lapangan.', 180000, 'open', 6],
            ['Jas Almamater UPNVJ Ukuran M', 'found', 'Lainnya', 'Masjid', 'Jas almamater UPNVJ ukuran M tertinggal di gantungan masjid setelah salat Jumat.', 250000, 'open', 4],
            ['Helm Bogo Coklat Retro', 'lost', 'Lainnya', 'Parkiran', 'Helm bogo coklat retro dengan kaca datar, hilang dari spion motor di parkiran motor mahasiswa.', 275000, 'closed', 20],
            ['Gelang Manik-manik Warna Pelangi', 'found', 'Aksesoris', 'Taman depan', 'Gelang manik-manik buatan tangan warna pelangi ditemukan di jalur pejalan kaki taman depan.', 15000, 'open', 3],
            ['Tablet Samsung Galaxy Tab A8', 'found', 'Elektronik', 'Lab Komputer FIK', 'Tablet Samsung dengan casing flip hitam, ditemukan di meja asisten lab dan sudah diamankan PJ.', 2800000, 'open', 0],
            ['HP Redmi Note 12 Biru', 'lost', 'Elektronik', 'Kantin', 'HP Redmi Note 12 warna biru dengan softcase bening dan stiker bunga. Hilang saat antre di kantin.', 2500000, 'open', 1],
            ['Kabel HDMI 2 Meter', 'found', 'Elektronik', 'Ruang Kelas', 'Kabel HDMI hitam 2 meter tertinggal tersambung ke proyektor Ruang FIK 303.', 60000, 'resolved', 10],
            ['Totebag Seminar Nasional FIK', 'lost', 'Tas', 'Gedung FIK', 'Totebag putih seminar nasional FIK berisi sertifikat dan snack box, tertinggal di auditorium.', 40000, 'expired', 45],
        ];

        foreach ($extra as $offset => [$title, $type, $category, $location, $description, $value, $status, $daysAgo]) {
            $index = count($items);
            $isFound = $type === Item::TYPE_FOUND;

            $items[] = [
                'user_id' => $userAt($index),
                'title' => $title,
                'type' => $type,
                'category' => $category,
                'location' => $location,
                'description' => $description,
                'estimated_value' => $value,
                'status' => $status,
                'event_at' => now()->subDays($daysAgo)->subHours($offset % 9),
                'expires_at' => $status === Item::STATUS_EXPIRED
                    ? now()->subDays($daysAgo - 30)
                    : now()->subDays($daysAgo)->addDays(30),
                'verification_question' => $isFound ? 'Sebutkan ciri khusus yang hanya diketahui pemilik barang ini.' : null,
            ];
        }

        foreach ($items as $data) {
            Item::firstOrCreate(
                ['title' => $data['title'], 'user_id' => $data['user_id']],
                $data
            );
        }
    }
}
