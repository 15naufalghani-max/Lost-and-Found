// 1. Kotak Filter: Esc, klik di luar, atau tombol × buat nutup.
const filter = document.querySelector('.it-filter');

if (filter) {
    const close = () => {
        filter.open = false;
        filter.querySelector('summary')?.focus();
    };

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && filter.open) close();
    });

    document.addEventListener('click', (event) => {
        if (filter.open && !filter.contains(event.target)) filter.open = false;
    });

    filter.querySelector('[data-filter-close]')?.addEventListener('click', close);
}

// 2. Hitung karakter deskripsi (angka 0/1000 di bawah kolom).
document.querySelectorAll('[data-counter]').forEach((counter) => {
    const field = document.getElementById(counter.dataset.counter);
    if (!field) return;

    const update = () => {
        counter.textContent = `${field.value.length}/${field.maxLength}`;
    };

    field.addEventListener('input', update);
    update();
});

// 3. Upload foto: tampilkan berapa foto yang dipilih (maks. 3).
document.querySelectorAll('input[data-upload]').forEach((input) => {
    const label = input.closest('label')?.querySelector('[data-upload-label]');
    if (!label) return;

    input.addEventListener('change', () => {
        const total = input.files.length;
        label.textContent = total === 0 ? 'Tambah foto' : `${total} foto dipilih`;
    });
});

// 4. Galeri foto di halaman detail: klik thumbnail buat ganti foto utama.
const mainPhoto = document.querySelector('[data-gallery-main]');

if (mainPhoto) {
    const thumbs = document.querySelectorAll('[data-gallery-src]');

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            mainPhoto.src = thumb.dataset.gallerySrc;
            thumbs.forEach((t) => t.classList.remove('is-active'));
            thumb.classList.add('is-active');
        });
    });
}