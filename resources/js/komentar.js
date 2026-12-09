// Komentar (komponen Tracy: resources/views/components/comments.blade.php).
// Dipindah dari JS inline supaya sesuai aturan tim.

// 1. Penghitung karakter: maksimal 150 huruf/angka/tanda baca, spasi tidak dihitung.
const textarea = document.getElementById('comment_body');
const counter = document.getElementById('commentCharCounter');

if (textarea && counter) {
    const maks = Number(textarea.dataset.maksHuruf) || 150;

    // Hitung karakter selain spasi, enter, dan tab.
    const hitung = (teks) => teks.replace(/\s/g, '').length;

    // Potong teks tepat setelah karakter non-spasi ke-`maks`.
    const potong = (teks) => {
        let jumlah = 0;
        for (let i = 0; i < teks.length; i++) {
            if (!/\s/.test(teks[i])) jumlah++;
            if (jumlah > maks) return teks.slice(0, i);
        }
        return teks;
    };

    const perbarui = () => {
        if (hitung(textarea.value) > maks) {
            const posisi = textarea.selectionStart;
            textarea.value = potong(textarea.value);
            textarea.setSelectionRange(Math.min(posisi, textarea.value.length), Math.min(posisi, textarea.value.length));
        }

        const jumlah = hitung(textarea.value);
        counter.textContent = `${jumlah}/${maks}`;
        counter.classList.toggle('comment-char-counter--penuh', jumlah >= maks);
    };

    textarea.addEventListener('input', perbarui);
    perbarui();
}

// 2. Konfirmasi sebelum menghapus komentar.
document.querySelectorAll('form[data-konfirmasi]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.konfirmasi)) {
            event.preventDefault();
        }
    });
});
