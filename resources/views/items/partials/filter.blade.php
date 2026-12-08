{{-- Bagian filter untuk memilih kategori, lokasi, dan tanggal barang. Filter ini bisa dibuka dan ditutup tanpa perlu JavaScript.
    Nama field-nya pakai category[], location, date_from, dan date_to. Kata kunci pencarian (q) dan tab tetap ikut dikirim lewat hidden input.
    Untuk pencarian, samakan nama field-nya dulu dengan punya Tracy. --}}

@php
    $categories = $categories ?? ['Elektronik', 'Dompet & kartu', 'Earphone & aksesori', 'Kunci', 'Botol & tumbler', 'Tas', 'Buku & alat tulis', 'Payung', 'Lainnya'];
    $locations  = $locations ?? ['Gedung FIK', 'Parkiran (semua area)', 'Perpustakaan', 'Kantin FIK', 'Masjid kampus', 'Musala', 'Lab Komputer', 'Lapangan', 'Taman depan'];
    $selectedCategories = (array) request('category', []);
@endphp
<details class="it-filter" @if ($errors->has('date_to')) open @endif>
    <summary class="it-btn it-btn--ghost">
        @include('items.partials.icon', ['name' => 'filter', 'class' => 'it-icon it-icon--sm'])
        Filter
        @if ($activeCount > 0)<span class="it-count" aria-label="{{ $activeCount }} filter aktif">{{ $activeCount }}</span>@endif
    </summary>

    <form class="it-filter__panel" method="GET" action="{{ route('items.index') }}">
        <div class="it-filter__head">
            <div>
                <h2 class="it-filter__title">Filter</h2>
                <span class="it-filter__hint">Tutup dengan Esc atau tombol ×</span>
            </div>
            <button class="it-filter__close" type="button" data-filter-close aria-label="Tutup filter">×</button>
        </div>

        <input type="hidden" name="tab" value="{{ $tab }}">
        @if (filled(request('q')))
            <input type="hidden" name="q" value="{{ request('q') }}">
        @endif

        <fieldset class="it-field">
            <legend class="it-label">Kategori <span class="it-optional">Boleh pilih lebih dari satu</span></legend>
            <div class="it-chips">
                @foreach ($categories as $cat)
                    <label class="it-chip">
                        <input type="checkbox" name="category[]" value="{{ $cat }}" @checked(in_array($cat, $selectedCategories, true))>
                        <span>{{ $cat }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="it-field">
            <label class="it-label" for="f-loc">Lokasi</label>
            <select class="it-input" id="f-loc" name="location">
                <option value="">Semua lokasi</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>
                @endforeach
            </select>
            <p class="it-help">Memilih gedung atau area juga mencakup ruang di dalamnya.</p>
        </div>

        <fieldset class="it-field">
            <legend class="it-label">Tanggal kejadian <span class="it-optional">Opsional</span></legend>
            <div class="it-dates">
                <div>
                    <label class="it-sublabel" for="f-from">Dari</label>
                    <input class="it-input" id="f-from" type="date" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div>
                    <label class="it-sublabel" for="f-to">Sampai</label>
                    <input class="it-input @error('date_to') is-invalid @enderror" id="f-to" type="date" name="date_to" value="{{ request('date_to') }}" min="{{ request('date_from') }}">
                </div>
            </div>
            @error('date_to')
                <p class="it-error" role="alert">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="it-filter__actions">
            <a class="it-btn it-btn--ghost" href="{{ route('items.index', array_filter(['tab' => $tab, 'q' => request('q')])) }}">Reset</a>
            <button class="it-btn it-btn--primary" type="submit">Terapkan filter</button>
        </div>
    </form>
</details>