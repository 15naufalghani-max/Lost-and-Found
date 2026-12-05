<!--Search ditaruh di page seeker/pencari barang hilang-->

@php
    // Menggunakan data dari ItemController jika tersedia, atau fallback sesuai desain Figma
    $categoryList = $categories ?? [
        'Elektronik',
        'Earphone & aksesori',
        'Dompet & kartu',
        'Kunci',
        'Botol & tumbler',
        'Tas',
        'Buku & alat tulis',
        'Payung',
        'Lainnya',
    ];

    $locationList = $locations ?? [
        'Parkiran (semua area)',
        'Gedung FIK (Lobi & Koridor)',
        'Ruang Kelas FIK',
        'Lab Komputer FIK',
        'Masjid Kampus',
        'KI Hajar Dewantara',
        'Dewi Sartika',
    ];

    $selectedCategories = (string) request('category', '');
    $selectedType       = request('type', 'found');
@endphp

<div class="sf-seeker-root">
    {{-- 1. SEARCH BUTTON --}}
    <div class="sf-trigger-group">
        <button type="button" class="sf-trigger-btn" id="openSearchModalBtn">
            <svg class="sf-icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
            </svg>
            <span>Cari &amp; Filter</span>
        </button>
        <span class="sf-shortcut-hint">
            <kbd class="sf-kbd">/</kbd> untuk mencari
        </span>
    </div>

    {{-- 2. POP-UP MODAL OVERLAY --}}
    <div class="sf-backdrop" id="searchModalBackdrop" aria-hidden="true">
        <div class="sf-modal" role="dialog" aria-modal="true" aria-labelledby="sfModalTitle">
            {{-- Header Modal --}}
            <div class="sf-modal-header">
                <div>
                    <h2 class="sf-modal-title" id="sfModalTitle">Cari &amp; Filter</h2>
                    <p class="sf-modal-subtitle">Tutup dengan Esc atau tombol &times;</p>
                </div>
                <button type="button" class="sf-close-btn" id="closeSearchModalBtn" aria-label="Tutup pencarian">
                    &times;
                </button>
            </div>

            {{-- Form Filter (Mengarah ke halaman Katalog) --}}
            <form action="{{ route('items.index') }}" method="GET" class="sf-form" id="seekerFilterForm">
                {{-- Kata Kunci --}}
                <div class="sf-field">
                    <label for="sfKeyword" class="sf-label">Kata kunci</label>
                    <div class="sf-input-wrap">
                        <svg class="sf-icon sf-input-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            id="sfKeyword"
                            maxlength="100"
                            value="{{ request('search') }}"
                            class="sf-input"
                            placeholder="Mis. kunci motor, dompet hitam, charger"
                        >
                    </div>
                    <p class="sf-helper">Maks. 100 karakter.</p>
                </div>

                {{-- Jenis Laporan (Segmented Toggle) --}}
                <div class="sf-field">
                    <span class="sf-label">Jenis laporan</span>
                    <div class="sf-segmented">
                        <label class="sf-segmented-option">
                            <input type="radio" name="type" value="found" {{ $selectedType === 'found' ? 'checked' : '' }}>
                            <span>Barang Temuan</span>
                        </label>
                        <label class="sf-segmented-option">
                            <input type="radio" name="type" value="lost" {{ $selectedType === 'lost' ? 'checked' : '' }}>
                            <span>Pengumuman Kehilangan</span>
                        </label>
                    </div>
                </div>

                {{-- Kategori (Multi-select Filter Chips) --}}
                <div class="">
                    <div class="sf-label-row">
                        <span class="sf-label">Kategori</span>
                        <span class="sf-label-note">Opsional</span>
                    </div>
                    <div class="sf-chips">
                        @foreach ($categoryList as $key => $cat)
                            @php
                                $catLabel = is_object($cat) ? ($cat->name ?? '') : $cat;
                                $catValue = is_string($key) ? $key : $catLabel;
                                $isChecked = $selectedCategories === (string) $catValue;
                            @endphp
                            <label class="sf-chip-label">
                                <input type="radio" name="category" value="{{ $catValue }}" {{ $isChecked ? 'checked' : '' }}>
                                <span class="sf-chip">
                                    <span class="sf-chip-check" aria-hidden="true">&#10003;</span>
                                    <span>{{ $catLabel }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Lokasi --}}
                <div class="sf-field">
                    <label for="sfLocation" class="sf-label">Lokasi</label>
                    <select name="location" id="sfLocation" class="sf-select">
                        <option value="">Semua lokasi</option>
                        @foreach ($locationList as $key => $loc)
                            @php
                                $locLabel = is_object($loc) ? ($loc->name ?? '') : $loc;
                                $locValue = is_string($key) ? $key : $locLabel;
                            @endphp
                            <option value="{{ $locValue }}" {{ request('location') === (string) $locValue ? 'selected' : '' }}>
                                {{ $locLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Kejadian --}}
                <div class="sf-field">
                    <div class="sf-label-row">
                        <span class="sf-label">Tanggal kejadian</span>
                        <span class="sf-label-note">Opsional</span>
                    </div>
                    <div class="sf-date-grid">
                        <div>
                            <label for="sfDateFrom" class="sf-sublabel">Dari</label>
                            <input type="date" name="date_from" id="sfDateFrom" value="{{ request('date_from') }}" class="sf-date-input">
                        </div>
                        <div>
                            <label for="sfDateTo" class="sf-sublabel">Sampai</label>
                            <input type="date" name="date_to" id="sfDateTo" value="{{ request('date_to') }}" class="sf-date-input">
                        </div>
                    </div>
                </div>

                {{-- Footer Modal --}}
                <div class="sf-modal-footer">
                    <button type="button" class="sf-reset-btn" id="resetSearchModalBtn">Reset</button>
                    <button type="submit" class="sf-submit-btn">
                        <svg class="sf-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="20" y1="20" x2="16.2" y2="16.2"></line>
                        </svg>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const backdrop  = document.getElementById('searchModalBackdrop');
        const openBtn   = document.getElementById('openSearchModalBtn');
        const closeBtn  = document.getElementById('closeSearchModalBtn');
        const resetBtn  = document.getElementById('resetSearchModalBtn');
        const form      = document.getElementById('seekerFilterForm');
        const keyword   = document.getElementById('sfKeyword');

        if (!backdrop || !openBtn) return;

        const openModal = () => {
            backdrop.classList.add('is-open');
            backdrop.setAttribute('aria-hidden', 'false');
            setTimeout(() => keyword?.focus(), 50);
        };

        const closeModal = () => {
            backdrop.classList.remove('is-open');
            backdrop.setAttribute('aria-hidden', 'true');
        };

        openBtn.addEventListener('click', openModal);
        closeBtn?.addEventListener('click', closeModal);

        // Tutup saat klik area gelap di luar kotak modal
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) closeModal();
        });

        // Shortcut keyboard: '/' untuk buka, 'Esc' untuk tutup
        document.addEventListener('keydown', (e) => {
            const tag = document.activeElement?.tagName;
            const isTyping = ['INPUT', 'TEXTAREA', 'SELECT'].includes(tag);

            if (e.key === '/' && !isTyping && !backdrop.classList.contains('is-open')) {
                e.preventDefault();
                openModal();
            } else if (e.key === 'Escape' && backdrop.classList.contains('is-open')) {
                closeModal();
            }
        });

        // Izinkan batal pilih saat chip kategori yang sudah aktif diklik ulang
        form?.querySelectorAll('.sf-chip-label').forEach((label) => {
            const radio = label.querySelector('input[name="category"]');
            if (!radio) return;

            label.addEventListener('click', (e) => {
                e.preventDefault();
                radio.checked = !radio.checked;
            });
        });

        // Tombol Reset mengosongkan semua pilihan di dalam form
        resetBtn?.addEventListener('click', () => {
            if (!form) return;
            form.querySelector('input[name="search"]').value = '';
            form.querySelector('select[name="location"]').value = '';
            form.querySelector('input[name="date_from"]').value = '';
            form.querySelector('input[name="date_to"]').value = '';
            form.querySelectorAll('input[name="category"]').forEach(rb => rb.checked = false);
            const defaultRadio = form.querySelector('input[name="type"][value="found"]');
            if (defaultRadio) defaultRadio.checked = true;
        });
    });
</script>