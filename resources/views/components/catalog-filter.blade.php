@props([
    'action' => \Illuminate\Support\Facades\Route::has('items.index') ? route('items.index') : url()->current(),
    'counts' => [], //untuk menampilkan jumlah item di tab (Semua, Hilang, Ditemukan)
    'categories' => null,
    'locations' => null,
    'statuses' => null,
])

@php
    $rawCategories = $categories
        ?? (defined('\App\Models\Item::CATEGORIES') ? \App\Models\Item::CATEGORIES : [
            'Elektronik',
            'Earphone & aksesori',
            'Dompet & kartu',
            'Kunci',
            'Botol & tumbler',
            'Tas',
            'Buku & alat tulis',
            'Payung',
            'Lainnya',
        ]);

    $rawLocations = $locations
        ?? (defined('\App\Models\Item::LOCATIONS') ? \App\Models\Item::LOCATIONS : [
            'Parkiran (semua area)',
            'Gedung FIK',
            'Lab Komputer, Gedung FIK',
            'Masjid kampus',
            'Perpustakaan',
            'Kantin',
            'Gedung Ki Hadjar',
            'Lainnya',
        ]);

    $rawStatuses = $statuses
        ?? (defined('\App\Models\Item::STATUSES') ? \App\Models\Item::STATUSES : [
            'open' => 'Masih Aktif',
            'resolved' => 'Selesai / Diklaim',
            'expired' => 'Kedaluwarsa',
        ]);

    // Normalisasi array (mendukung format indexed maupun associative dari Backend)
    $normalizeOptions = function (array $items, array $labelMap = []) {
        $result = [];
        foreach ($items as $key => $val) {
            $optValue = is_int($key) ? (string) $val : (string) $key;
            $optLabel = is_int($key)
                ? ($labelMap[$optValue] ?? ucfirst((string) $val))
                : (string) $val;
            $result[$optValue] = $optLabel;
        }
        return $result;
    };

    $categoryOptions = $normalizeOptions($rawCategories);
    $locationOptions = $normalizeOptions($rawLocations);
    $statusOptions   = $normalizeOptions($rawStatuses, [
        'open'     => 'Masih Aktif',
        'resolved' => 'Selesai / Diklaim',
        'expired'  => 'Kedaluwarsa',
    ]);

    $currentType     = (string) request('type', '');
    $currentCategory = (string) request('category', '');
    $currentLocation = (string) request('location', '');
    $currentStatus   = (string) request('status', '');
    $currentDateFrom = (string) request('date_from', '');
    $currentDateTo   = (string) request('date_to', '');
    $currentSort     = (string) request('sort', 'latest');

    // Hitung jumlah filter aktif (hanya Kategori, Lokasi, dan Tanggal)
    $activeModalCount = collect([
        $currentCategory,
        $currentLocation,
        ($currentDateFrom !== '' || $currentDateTo !== '') ? 'date' : null,
    ])->filter()->count();

    // Format label tanggal untuk chip Filter aktif
    $dateLabel = '';
    if ($currentDateFrom !== '' && $currentDateTo !== '') {
        $dateLabel = date('j M Y', strtotime($currentDateFrom)) . ' – ' . date('j M Y', strtotime($currentDateTo));
    } elseif ($currentDateFrom !== '') {
        $dateLabel = 'Sejak ' . date('j M Y', strtotime($currentDateFrom));
    } elseif ($currentDateTo !== '') {
        $dateLabel = 'Sampai ' . date('j M Y', strtotime($currentDateTo));
    }

    // Helper untuk menghapus parameter tertentu di URL sambil mempertahankan yang lain
    $removeParam = fn(array $keys) => request()->fullUrlWithQuery(
        collect($keys)->mapWithKeys(fn($k) => [$k => null])->all()
    );
@endphp

<div class="sf-wrapper" id="sfCatalogFilter">
    {{-- BARIS UTAMA: Tab (Kiri) + Filter & Sort (Kanan) --}}
    <div class="sf-toolbar">
        {{-- Tab Jenis Laporan --}}
        <div class="sf-tabs" role="tablist">
            @foreach (['' => 'Semua', 'lost' => 'Hilang', 'found' => 'Ditemukan'] as $val => $label)
                <a
                    href="{{ request()->fullUrlWithQuery(['type' => $val ?: null, 'page' => null]) }}"
                    class="sf-tab {{ $currentType === $val ? 'is-active' : '' }}"
                >
                    <span>{{ $label }}</span>
                    @if (isset($counts[$val]))
                        <span class="sf-tab-count">{{ $counts[$val] }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- Tombol Filter & Urutkan --}}
        <div class="sf-bar-actions">
            <button
                type="button"
                class="sf-filter-trigger {{ $activeModalCount > 0 ? 'has-active' : '' }}"
                id="sfOpenModalBtn"
            >
                <svg class="sf-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="4" y1="6" x2="20" y2="6"></line>
                    <line x1="7" y1="12" x2="17" y2="12"></line>
                    <line x1="10" y1="18" x2="14" y2="18"></line>
                </svg>
                <span>Filter</span>
                <span class="sf-filter-badge {{ $activeModalCount > 0 ? 'is-visible' : '' }}">
                    {{ $activeModalCount }}
                </span>
            </button>

            {{-- Form Sort Dropdown (Terbaru / Terlama): OPSIONAL --}}
            <!-- <form action="{{ $action }}" method="GET" class="sf-sort-wrap">
                @foreach (['search', 'type', 'category', 'location', 'status', 'date_from', 'date_to'] as $param)
                    @if (request()->filled($param))
                        <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                    @endif
                @endforeach

                <select name="sort" class="sf-sort-select" onchange="this.form.submit()" aria-label="Urutkan">
                    <option value="latest" @selected($currentSort === 'latest')>Terbaru</option>
                    <option value="oldest" @selected($currentSort === 'oldest')>Terlama</option>
                </select>
            </form> -->
        </div>
    </div>

    {{-- BAR FILTER AKTIF (Hanya Kategori, Lokasi, dan Waktu) --}}
    @if ($activeModalCount > 0)
        <div class="sf-active-bar">
            <span class="sf-active-label">Filter aktif:</span>
            <div class="sf-active-chips">
                @if ($currentCategory !== '')
                    <span class="sf-active-chip">
                        Kategori: {{ $currentCategory }}
                        <a href="{{ $removeParam(['category', 'page']) }}" class="sf-active-remove" aria-label="Hapus kategori">&times;</a>
                    </span>
                @endif

                @if ($currentLocation !== '')
                    <span class="sf-active-chip">
                        Lokasi: {{ $currentLocation }}
                        <a href="{{ $removeParam(['location', 'page']) }}" class="sf-active-remove" aria-label="Hapus lokasi">&times;</a>
                    </span>
                @endif

                @if ($dateLabel !== '')
                    <span class="sf-active-chip">
                        {{ $dateLabel }}
                        <a href="{{ $removeParam(['date_from', 'date_to', 'page']) }}" class="sf-active-remove" aria-label="Hapus tanggal">&times;</a>
                    </span>
                @endif
            </div>

            <a href="{{ $removeParam(['category', 'location', 'date_from', 'date_to', 'page']) }}" class="sf-clear-all">Hapus semua</a>
        </div>
    @endif

    {{-- MODAL OVERLAY FILTER --}}
    <div class="sf-backdrop" id="sfBackdrop" aria-hidden="true">
        <div class="sf-modal" role="dialog" aria-modal="true" aria-labelledby="sfModalTitle">
            <div class="sf-header">
                <div>
                    <h2 class="sf-title" id="sfModalTitle">Filter</h2>
                    <p class="sf-subtitle">Tutup dengan Esc atau tombol &times;</p>
                </div>
                <button type="button" class="sf-close-btn" id="sfCloseModalBtn" aria-label="Tutup">&times;</button>
            </div>

            <form action="{{ $action }}" method="GET" id="sfModalForm">
                {{-- Pertahankan search, type, dan sort --}}
                @foreach (['search', 'type', 'sort'] as $param)
                    @if (request()->filled($param))
                        <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                    @endif
                @endforeach

                <div class="sf-body">
                    {{-- Kategori (Single-Select only/ String) --}}
                    <div class="sf-field">
                        <div class="sf-label-row">
                            <span class="sf-label">Kategori</span>
                            <span class="sf-label-note">Opsional</span>
                        </div>
                        <div class="sf-chips">
                            @foreach ($categoryOptions as $catVal => $catLabel)
                                <label class="sf-chip-label">
                                    <input type="radio" name="category" value="{{ $catVal }}" @checked($currentCategory === $catVal)>
                                    <span class="sf-chip">
                                        <span class="sf-chip-check" aria-hidden="true">&#10003;</span>
                                        {{ $catLabel }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Lokasi (Dropdown) --}}
                    <div class="sf-field">
                        <label for="sfLocation" class="sf-label">Lokasi</label>
                        <select name="location" id="sfLocation" class="sf-select">
                            <option value="">Semua lokasi</option>
                            @foreach ($locationOptions as $locVal => $locLabel)
                                <option value="{{ $locVal }}" @selected($currentLocation === (string) $locVal)>{{ $locLabel }}</option>
                            @endforeach
                        </select>
                        <p class="sf-helper">Memilih gedung atau area juga mencakup ruang di dalamnya.</p>
                    </div>

                    {{-- Status Laporan --}}
                    <div class="sf-field">
                        <div class="sf-label-row">
                            <span class="sf-label">Status laporan</span>
                            <span class="sf-label-note">Opsional</span>
                        </div>
                        <div class="sf-chips">
                            @foreach ($statusOptions as $stVal => $stLabel)
                                <label class="sf-chip-label">
                                    <input type="radio" name="status" value="{{ $stVal }}" @checked($currentStatus === (string) $stVal)>
                                    <span class="sf-chip">
                                        <span class="sf-chip-check" aria-hidden="true">&#10003;</span>
                                        {{ $stLabel }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Tanggal Kejadian --}}
                    <div class="sf-field">
                        <div class="sf-label-row">
                            <span class="sf-label">Tanggal kejadian</span>
                            <span class="sf-label-note">Opsional</span>
                        </div>
                        <div class="sf-date-grid">
                            <div>
                                <label for="sfDateFrom" class="sf-sub-label">Dari</label>
                                <input type="date" name="date_from" id="sfDateFrom" value="{{ $currentDateFrom }}" class="sf-input">
                            </div>
                            <div>
                                <label for="sfDateTo" class="sf-sub-label">Sampai</label>
                                <input type="date" name="date_to" id="sfDateTo" value="{{ $currentDateTo }}" class="sf-input">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sf-footer">
                    <button type="button" class="sf-btn-reset" id="sfResetBtn">Reset</button>
                    <button type="submit" class="sf-btn-apply">Terapkan filter</button>
                </div>
            </form>
        </div>
    </div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', () => {
    const backdrop = document.getElementById('sfBackdrop');
    const openBtn  = document.getElementById('sfOpenModalBtn');
    const closeBtn = document.getElementById('sfCloseModalBtn');
    const resetBtn = document.getElementById('sfResetBtn');
    const form     = document.getElementById('sfModalForm');

    if (!backdrop || !openBtn) return;

    const openModal = () => {
        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    openBtn.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && backdrop.classList.contains('is-open')) closeModal();
    });

    // Klik ulang chip kategori yang aktif untuk membatalkan pilihan
    form?.querySelectorAll('.sf-chip-label').forEach((label) => {
        const radio = label.querySelector('input[name="category"]');
        if (!radio) return;

        label.addEventListener('click', (e) => {
            e.preventDefault();
            radio.checked = !radio.checked;
        });
    });

    // Tombol Reset mengosongkan kategori, statuslokasi, dan tanggal
    resetBtn?.addEventListener('click', () => {
        form.querySelectorAll('input[type="radio"]').forEach(rb => rb.checked = false);
        form.querySelectorAll('select, input[type="date"]').forEach(el => {
            el.value = '';
        });
    });
});
</script>
@endonce