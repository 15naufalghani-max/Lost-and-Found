@php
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
        'Gedung FIK',
        'Lab Komputer, Gedung FIK',
        'Masjid kampus',
        'Perpustakaan',
        'Kantin',
        'Gedung Ki Hadjar',
        'Lainnya',
    ];

    // Dukung kategori tunggal (string) maupun banyak (array)
    $rawCategories = request('category', []);
    if (!is_array($rawCategories)) {
        $rawCategories = $rawCategories !== '' ? [$rawCategories] : [];
    }
    $selectedCategories = array_values(array_filter($rawCategories, fn ($v) => $v !== ''));

    $selectedLocation = (string) request('location', '');
    $dateFrom         = (string) request('date_from', '');
    $dateTo           = (string) request('date_to', '');
    $selectedSort     = (string) request('sort', 'latest');

    // Hitung total filter aktif (tiap kategori + lokasi + tanggal)
    $activeFilterCount = count($selectedCategories);
    if ($selectedLocation !== '') $activeFilterCount++;
    if ($dateFrom !== '' || $dateTo !== '') $activeFilterCount++;

    // Format label tanggal untuk chip Filter aktif
    $dateLabel = '';
    if ($dateFrom !== '' && $dateTo !== '') {
        $dateLabel = date('j M Y', strtotime($dateFrom)) . ' – ' . date('j M Y', strtotime($dateTo));
    } elseif ($dateFrom !== '') {
        $dateLabel = 'Sejak ' . date('j M Y', strtotime($dateFrom));
    } elseif ($dateTo !== '') {
        $dateLabel = 'Sampai ' . date('j M Y', strtotime($dateTo));
    }
@endphp

<form id="seekerFilterForm" method="GET" action="{{ route('items.index') }}" class="sf-wrapper">
    {{-- Pertahankan tab aktif (Temuan / Kehilangan) jika ada di URL --}}
    @if (request()->filled('type'))
        <input type="hidden" name="type" value="{{ request('type') }}">
    @endif

    {{-- Bar Pencarian Utama --}}
    <div class="sf-bar">
        <div class="sf-search-box">
            <span class="sf-search-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </span>
            <input
                type="text"
                id="sfKeyword"
                name="search"
                value="{{ request('search', request('q', '')) }}"
                placeholder="Cari nama barang, lokasi, atau kategori..."
                class="sf-search-input"
                autocomplete="off"
            >
            <button type="submit" class="sf-search-btn">Cari</button>
        </div>

        <div class="sf-bar-actions">
            {{-- Tombol Trigger Overlay Filter + Badge Notifikasi --}}
            <button
                type="button"
                id="openSearchModalBtn"
                class="sf-filter-trigger {{ $activeFilterCount > 0 ? 'has-active' : '' }}"
                aria-haspopup="dialog"
                aria-controls="searchModalBackdrop"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" y1="6" x2="20" y2="6"></line>
                    <line x1="7" y1="12" x2="17" y2="12"></line>
                    <line x1="10" y1="18" x2="14" y2="18"></line>
                </svg>
                <span>Filter</span>
                <span
                    id="sfFilterBadge"
                    class="sf-filter-badge {{ $activeFilterCount > 0 ? 'is-visible' : '' }}"
                    aria-label="{{ $activeFilterCount }} filter aktif"
                >{{ $activeFilterCount }}</span>
            </button>

            {{-- Dropdown Urutkan --}}
            <div class="sf-sort-wrap">
                <select name="sort" id="sfSortSelect" class="sf-sort-select" aria-label="Urutkan barang">
                    <option value="latest" {{ $selectedSort === 'latest' ? 'selected' : '' }}>Urut: terbaru</option>
                    <option value="oldest" {{ $selectedSort === 'oldest' ? 'selected' : '' }}>Urut: terlama</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Bar Filter Aktif (muncul hanya jika ada filter yang dipilih) --}}
    @if ($activeFilterCount > 0)
        <div class="sf-active-bar" aria-label="Filter yang sedang aktif">
            <span class="sf-active-label">Filter aktif:</span>

            <div class="sf-active-chips">
                {{-- Chip per Kategori --}}
                @foreach ($selectedCategories as $cat)
                    @php
                        $queryWithoutCat = request()->except('page');
                        $remainingCats   = array_values(array_diff($selectedCategories, [$cat]));
                        if (count($remainingCats) > 0) {
                            $queryWithoutCat['category'] = $remainingCats;
                        } else {
                            unset($queryWithoutCat['category']);
                        }
                    @endphp
                    <span class="sf-active-chip">
                        <span>Kategori: {{ $cat }}</span>
                        <a href="{{ route('items.index', $queryWithoutCat) }}" class="sf-active-remove" aria-label="Hapus filter kategori {{ $cat }}">&times;</a>
                    </span>
                @endforeach

                {{-- Chip Lokasi --}}
                @if ($selectedLocation !== '')
                    <span class="sf-active-chip">
                        <span>Lokasi: {{ $selectedLocation }}</span>
                        <a href="{{ route('items.index', request()->except(['location', 'page'])) }}" class="sf-active-remove" aria-label="Hapus filter lokasi">&times;</a>
                    </span>
                @endif

                {{-- Chip Tanggal --}}
                @if ($dateLabel !== '')
                    <span class="sf-active-chip">
                        <span>{{ $dateLabel }}</span>
                        <a href="{{ route('items.index', request()->except(['date_from', 'date_to', 'page'])) }}" class="sf-active-remove" aria-label="Hapus filter tanggal">&times;</a>
                    </span>
                @endif
            </div>

            <a
                href="{{ route('items.index', request()->except(['category', 'location', 'date_from', 'date_to', 'page'])) }}"
                class="sf-clear-all"
            >Hapus semua</a>
        </div>
    @endif

    {{-- Overlay Filter Modal --}}
    <div id="searchModalBackdrop" class="sf-backdrop" aria-hidden="true">
        <div class="sf-modal" role="dialog" aria-modal="true" aria-labelledby="sfModalTitle">
            <div class="sf-header">
                <div>
                    <h2 id="sfModalTitle" class="sf-title">Filter</h2>
                    <p class="sf-subtitle">Tutup dengan Esc atau tombol &times;</p>
                </div>
                <button type="button" id="closeSearchModalBtn" class="sf-close-btn" aria-label="Tutup filter">&times;</button>
            </div>

            <div class="sf-body">
                {{-- Kategori (Multi-pilih) --}}
                <div class="sf-field">
                    <div class="sf-label-row">
                        <span class="sf-label">Kategori</span>
                        <span class="sf-label-note">Boleh pilih lebih dari satu</span>
                    </div>
                    <div class="sf-chips">
                        @foreach ($categoryList as $key => $cat)
                            @php
                                $catLabel  = is_object($cat) ? ($cat->name ?? '') : $cat;
                                $catValue  = is_string($key) ? $key : $catLabel;
                                $isChecked = in_array((string) $catValue, $selectedCategories, true);
                            @endphp
                            <label class="sf-chip-label">
                                <input type="checkbox" name="category[]" value="{{ $catValue }}" {{ $isChecked ? 'checked' : '' }}>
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
                    <div class="sf-label-row">
                        <label for="sfLocation" class="sf-label">Lokasi</label>
                    </div>
                    <select id="sfLocation" name="location" class="sf-select">
                        <option value="">Semua lokasi</option>
                        @foreach ($locationList as $loc)
                            @php $locValue = is_object($loc) ? ($loc->name ?? '') : $loc; @endphp
                            <option value="{{ $locValue }}" {{ $selectedLocation === (string) $locValue ? 'selected' : '' }}>
                                {{ $locValue }}
                            </option>
                        @endforeach
                    </select>
                    <p class="sf-helper">Memilih gedung atau area juga mencakup ruang di dalamnya</p>
                </div>

                {{-- Tanggal Kejadian --}}
                <div class="sf-field">
                    <div class="sf-label-row">
                        <span class="sf-label">Tanggal kejadian</span>
                        <span class="sf-label-note">Opsional</span>
                    </div>
                    <div class="sf-date-grid">
                        <div class="sf-date-col">
                            <label for="sfDateFrom" class="sf-sub-label">Dari</label>
                            <input type="date" id="sfDateFrom" name="date_from" value="{{ $dateFrom }}" class="sf-input">
                        </div>
                        <div class="sf-date-col">
                            <label for="sfDateTo" class="sf-sub-label">Sampai</label>
                            <input type="date" id="sfDateTo" name="date_to" value="{{ $dateTo }}" class="sf-input">
                        </div>
                    </div>
                </div>
            </div>

            <div class="sf-footer">
                <button type="button" id="resetSearchModalBtn" class="sf-btn-reset">Reset</button>
                <button type="submit" class="sf-btn-apply">Terapkan filter</button>
            </div>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const backdrop   = document.getElementById('searchModalBackdrop');
        const openBtn    = document.getElementById('openSearchModalBtn');
        const closeBtn   = document.getElementById('closeSearchModalBtn');
        const resetBtn   = document.getElementById('resetSearchModalBtn');
        const form       = document.getElementById('seekerFilterForm');
        const keyword    = document.getElementById('sfKeyword');
        const sortSelect = document.getElementById('sfSortSelect');
        const badge      = document.getElementById('sfFilterBadge');

        if (!backdrop || !openBtn) return;

        const openModal = () => {
            backdrop.classList.add('is-open');
            backdrop.setAttribute('aria-hidden', 'false');
        };

        const closeModal = () => {
            backdrop.classList.remove('is-open');
            backdrop.setAttribute('aria-hidden', 'true');
        };

        // Update angka badge secara langsung saat checkbox/select/tanggal diubah
        const updateBadge = () => {
            if (!form || !badge) return;
            let count = form.querySelectorAll('input[name="category[]"]:checked').length;
            if (form.querySelector('select[name="location"]')?.value) count++;
            if (form.querySelector('input[name="date_from"]')?.value || form.querySelector('input[name="date_to"]')?.value) count++;

            badge.textContent = count;
            badge.classList.toggle('is-visible', count > 0);
            openBtn.classList.toggle('has-active', count > 0);
        };

        openBtn.addEventListener('click', openModal);
        closeBtn?.addEventListener('click', closeModal);

        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            const tag = document.activeElement?.tagName;
            const isTyping = ['INPUT', 'TEXTAREA', 'SELECT'].includes(tag);

            if (e.key === '/' && !isTyping) {
                e.preventDefault();
                keyword?.focus();
            } else if (e.key === 'Escape' && backdrop.classList.contains('is-open')) {
                closeModal();
            }
        });

        sortSelect?.addEventListener('change', () => form?.submit());

        form?.querySelectorAll('input[name="category[]"]').forEach((cb) => {
            cb.addEventListener('change', updateBadge);
        });
        form?.querySelector('select[name="location"]')?.addEventListener('change', updateBadge);
        form?.querySelector('input[name="date_from"]')?.addEventListener('change', updateBadge);
        form?.querySelector('input[name="date_to"]')?.addEventListener('change', updateBadge);

        resetBtn?.addEventListener('click', () => {
            if (!form) return;
            form.querySelectorAll('input[name="category[]"]').forEach(cb => cb.checked = false);
            form.querySelector('select[name="location"]').value = '';
            form.querySelector('input[name="date_from"]').value = '';
            form.querySelector('input[name="date_to"]').value = '';
            updateBadge();
        });
    });
</script>