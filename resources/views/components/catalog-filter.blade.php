@props([
    'action' => \Illuminate\Support\Facades\Route::has('items.index') ? route('items.index') : url()->current(),
    'counts' => [], //untuk menampilkan jumlah item di tab (Semua, Hilang, Ditemukan)
    'categories' => null,
    'locations' => null,
    'statuses' => null,
    'tabs' => true, // false = sembunyikan tab Semua/Hilang/Ditemukan (katalog memakai tab sendiri)
    // Bagian yang ditampilkan: 'semua' (default), 'tombol' (tombol Filter + pop-up saja),
    // atau 'aktif' (bar "Filter aktif" saja, supaya bisa diletakkan di bawah tab).
    'bagian' => 'semua',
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
        'open'           => 'Masih Aktif',
        'pending_pickup' => 'Menunggu pengambilan',
        'resolved'       => 'Selesai / Diklaim',
        'closed'         => 'Ditutup',
        'expired'        => 'Kedaluwarsa',
    ]);

    $currentType     = (string) request('type', '');
    // Kategori bisa datang sebagai array (category[]) dari link lama, jadi ambil yang pertama.
    $currentCategory = (string) (is_array(request('category')) ? (array_values(array_filter(request('category')))[0] ?? '') : request('category', ''));
    $currentLocation = (string) request('location', '');
    $currentStatus   = (string) request('status', '');
    $currentDateFrom = (string) request('date_from', '');
    $currentDateTo   = (string) request('date_to', '');
    $currentSort     = (string) request('sort', 'latest');

    // Hitung jumlah filter aktif (Kategori, Lokasi, Status, dan Tanggal)
    $activeModalCount = collect([
        $currentCategory,
        $currentLocation,
        $currentStatus,
        ($currentDateFrom !== '' || $currentDateTo !== '') ? 'date' : null,
    ])->filter()->count();

    $tampilTombol = $bagian !== 'aktif';
    $tampilAktif  = $bagian !== 'tombol';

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

<div class="sf-wrapper {{ $bagian === 'aktif' ? 'sf-wrapper--aktif' : '' }}" @if ($tampilTombol) id="sfCatalogFilter" @endif>
    @if ($tampilTombol)
    {{-- BARIS UTAMA: Tab (Kiri) + Filter & Sort (Kanan) --}}
    <div class="sf-toolbar">
        {{-- Tab Jenis Laporan --}}
        @if ($tabs)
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
        @endif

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
    @endif

    {{-- BAR FILTER AKTIF (Kategori, Lokasi, Status, dan Waktu) --}}
    @if ($tampilAktif && $activeModalCount > 0)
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

                @if ($currentStatus !== '')
                    <span class="sf-active-chip">
                        Status: {{ $statusOptions[$currentStatus] ?? $currentStatus }}
                        <a href="{{ $removeParam(['status', 'page']) }}" class="sf-active-remove" aria-label="Hapus status">&times;</a>
                    </span>
                @endif

                @if ($dateLabel !== '')
                    <span class="sf-active-chip">
                        {{ $dateLabel }}
                        <a href="{{ $removeParam(['date_from', 'date_to', 'page']) }}" class="sf-active-remove" aria-label="Hapus tanggal">&times;</a>
                    </span>
                @endif
            </div>

            <a href="{{ $removeParam(['category', 'location', 'status', 'date_from', 'date_to', 'page']) }}" class="sf-clear-all">Hapus semua</a>
        </div>
    @endif

    @if ($tampilTombol)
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
                {{-- Pertahankan search, tab/type, dan sort --}}
                @foreach (['search', 'q', 'tab', 'type', 'sort'] as $param)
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
    @endif
</div>

{{-- Interaksi modal ada di resources/js/catalog-filter.js (aturan tim: tanpa JS inline). --}}