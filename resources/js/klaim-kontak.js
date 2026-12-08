// Form Klaim: saat memilih WhatsApp atau ID LINE, kolom kontak terisi dari Profil.
// Kalau kolomnya sudah diketik sendiri, isinya tidak ditimpa.
const kontak = document.querySelector('[data-klaim-kontak]');

if (kontak) {
    const kolom = kontak.querySelector('#contact_value');
    const bawaan = { whatsapp: kontak.dataset.wa || '', line: kontak.dataset.line || '' };

    kontak.querySelectorAll('input[name="contact_type"]').forEach((pilihan) => {
        pilihan.addEventListener('change', () => {
            const isiLama = kolom.value.trim();
            if (isiLama === '' || isiLama === bawaan.whatsapp || isiLama === bawaan.line) {
                kolom.value = bawaan[pilihan.value];
            }
            kolom.placeholder = pilihan.value === 'line' ? 'ID LINE kamu' : '0812-3456-7890';
        });
    });
}
