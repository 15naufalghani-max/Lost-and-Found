// Halaman Pengaturan: tombol Simpan baru aktif setelah ada sakelar yang diubah.
// Tanpa JavaScript, tombol tetap bisa dipakai seperti biasa.
const form = document.querySelector('[data-form-pengaturan]');

if (form) {
    const tombol = form.querySelector('[data-simpan-pengaturan]');
    const status = form.querySelector('[data-status-pengaturan]');
    const sakelar = [...form.querySelectorAll('input[type="checkbox"]:not(:disabled)')];
    const awal = sakelar.map((input) => input.checked);
    const teksAwal = status.textContent.trim();

    const perbarui = () => {
        const berubah = sakelar.some((input, i) => input.checked !== awal[i]);
        tombol.disabled = !berubah;
        status.textContent = berubah ? 'Ada perubahan yang belum disimpan' : teksAwal;
    };

    sakelar.forEach((input) => input.addEventListener('change', perbarui));
    perbarui();
}
