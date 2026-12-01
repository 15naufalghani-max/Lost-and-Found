@php
    $categories = $categories ?? ['Semua', 'Elektronik', 'Dokumen & KTM', 'Dompet & Kunci', 'Aksesoris', 'Lainnya'];
@endphp


<section class="search-wrapper">
    <form action="{{ route('items.index') }}" method="GET" class="search-card">
    <!-- Search bar-->   
        <div class="search-bar">
                <input 
                type="text" 
                name="search" 
                id="search" 
                value="{{ request('search') }}"
                class="search-input" 
                placeholder="Cari barang hilang atau ditemukan...">
                <button type="submit" class="search-btn">Cari</button>
        </div>

    <!-- Filter kategori-->
        <div class="filter-bar">
                <label for="category" class="filter-label">Kategori:</label>
                <select name="category" id="category" class="filter-select" onchange="this.form.submit()">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat === 'Semua' ? '' : strtolower($cat) }}" 
                            {{ request('category') === strtolower($cat) ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
        </div>        
    </form>
</section>