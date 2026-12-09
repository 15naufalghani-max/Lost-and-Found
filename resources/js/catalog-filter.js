// Modal Filter katalog (komponen Tracy: resources/views/components/catalog-filter.blade.php).
// Dipindah dari <script> inline supaya sesuai aturan tim.
const backdrop = document.getElementById('sfBackdrop');
const openBtn = document.getElementById('sfOpenModalBtn');

if (backdrop && openBtn) {
    const closeBtn = document.getElementById('sfCloseModalBtn');
    const resetBtn = document.getElementById('sfResetBtn');
    const form = document.getElementById('sfModalForm');

    const openModal = () => {
        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('sf-terkunci');
    };

    const closeModal = () => {
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('sf-terkunci');
        openBtn.focus();
    };

    openBtn.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && backdrop.classList.contains('is-open')) closeModal();
    });

    // Klik ulang chip yang aktif untuk membatalkan pilihan (kategori dan status).
    form?.querySelectorAll('.sf-chip-label').forEach((label) => {
        const radio = label.querySelector('input[type="radio"]');
        if (!radio) return;

        label.addEventListener('click', (e) => {
            e.preventDefault();
            radio.checked = !radio.checked;
        });
    });

    // Tombol Reset mengosongkan kategori, status, lokasi, dan tanggal.
    resetBtn?.addEventListener('click', () => {
        form.querySelectorAll('input[type="radio"]').forEach((rb) => {
            rb.checked = false;
        });
        form.querySelectorAll('select, input[type="date"]').forEach((el) => {
            el.value = '';
        });
    });
}
