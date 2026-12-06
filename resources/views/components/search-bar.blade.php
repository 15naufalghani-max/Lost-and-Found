@props([
    'action' => url()->current(),
    'placeholder' => 'Cari nama barang...',
])

<form action="{{ $action }}" method="GET" class="sf-search-form">
    {{-- tetap bawa parameter filter agar tidak hilang saat search --}}
    @foreach (['type', 'category', 'location', 'date_from', 'date_to', 'sort'] as $param)
        @if (request()->filled($param))
            <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
        @endif
    @endforeach

    <div class="sf-search-box">
        <span class="sf-search-icon" aria-hidden="true">
            <svg class="sf-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="20" y1="20" x2="16.65" y2="16.65"></line>
            </svg>
        </span>
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="{{ $placeholder }}"
            class="sf-search-input"
            autocomplete="off"
        >
        <button type="submit" class="sf-search-btn">Cari</button>
    </div>
</form>