// Komponen unggah foto (form lapor barang dan form klaim).
// - Foto yang dipilih langsung tampil sebagai kotak pratinjau, bisa dihapus satu per satu.
// - Bisa menambah foto sedikit demi sedikit sampai batas (data-maks, default 3).
// - Foto di atas data-maks-mb (default 2 MB) atau bukan JPG/PNG/WEBP ditolak di sini,
//   supaya form tidak gagal terkirim karena foto dari HP terlalu besar.
// Tanpa JavaScript, input file tetap bekerja seperti biasa.

const formatMb = (byte) => (byte / 1024 / 1024).toLocaleString('id-ID', { maximumFractionDigits: 1 });
const TIPE_BOLEH = ['image/jpeg', 'image/png', 'image/webp'];

document.querySelectorAll('[data-unggah-foto]').forEach((wadah) => {
    const input = wadah.querySelector('input[type="file"]');
    const daftar = wadah.querySelector('[data-unggah-daftar]');
    const tombolTambah = wadah.querySelector('[data-unggah-tambah]');
    const galat = wadah.querySelector('[data-unggah-galat]');
    if (!input || !daftar || !tombolTambah || !galat) return;

    const maks = Number(wadah.dataset.maks || 3);
    const maksByte = Number(wadah.dataset.maksMb || 2) * 1024 * 1024;
    let dipilih = [];

    const tampilkanGalat = (pesan) => {
        galat.textContent = pesan;
        wadah.classList.toggle('is-invalid', pesan !== '');
    };

    // Salin daftar file pilihan ke input asli, supaya ikut terkirim bersama form.
    const simpanKeInput = () => {
        const dt = new DataTransfer();
        dipilih.forEach((file) => dt.items.add(file));
        input.files = dt.files;
    };

    const gambar = () => {
        daftar.querySelectorAll('[data-unggah-baru]').forEach((el) => el.remove());

        dipilih.forEach((file, i) => {
            const item = document.createElement('li');
            item.className = 'unggah-foto__item';
            item.dataset.unggahBaru = '';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = `Pratinjau ${file.name}`;
            img.addEventListener('load', () => URL.revokeObjectURL(img.src), { once: true });

            const nama = document.createElement('span');
            nama.className = 'unggah-foto__nama';
            nama.textContent = file.name;

            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.className = 'unggah-foto__hapus';
            hapus.setAttribute('aria-label', `Hapus foto ${file.name}`);
            hapus.textContent = '×';
            hapus.addEventListener('click', () => {
                dipilih.splice(i, 1);
                simpanKeInput();
                tampilkanGalat('');
                gambar();
                input.focus();
            });

            item.append(img, nama, hapus);
            daftar.insertBefore(item, tombolTambah);
        });

        tombolTambah.hidden = dipilih.length >= maks;
    };

    input.addEventListener('change', () => {
        const baru = [...input.files];
        const ditolak = [];

        baru.forEach((file) => {
            if (!TIPE_BOLEH.includes(file.type)) {
                ditolak.push(`${file.name} bukan foto JPG/PNG.`);
            } else if (file.size > maksByte) {
                ditolak.push(`${file.name} berukuran ${formatMb(file.size)} MB, maksimal ${formatMb(maksByte)} MB. Kecilkan dulu atau pilih foto lain.`);
            } else if (dipilih.length >= maks) {
                ditolak.push(`Maksimal ${maks} foto. ${file.name} tidak ditambahkan.`);
            } else {
                dipilih.push(file);
            }
        });

        simpanKeInput();
        tampilkanGalat(ditolak.join(' '));
        gambar();
    });
});
