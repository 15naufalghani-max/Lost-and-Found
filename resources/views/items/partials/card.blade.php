{{-- Tampilan satu kartu barang di katalog. Di sini pakai data dari $item.
    Kalau mau mengambil data relasi seperti user, pastikan sudah disiapkan di controller
    supaya query database nggak berjalan berulang-ulang (N+1). --}}
     
@php
    $isFound = ($item->type ?? 'found') === 'found';

    // Ambil foto pertama untuk sampul. Kalau belum ada, pakai image_path.
    $cover = collect($item->photos ?? [])->filter()->first() ?? ($item->image_path ?? null);

// Ambil tanggal kejadian. Kalau waktunya cuma 00.00, tampilkan tanggalnya saja.   
    $raw      = $item->occurred_at ? \Illuminate\Support\Carbon::parse($item->occurred_at) : null;
    $hasTime  = $raw && $raw->format('H:i') !== '00:00';
    $occurred = $raw
        ? ($hasTime ? $raw->copy()->timezone('Asia/Jakarta') : $raw)->locale('id')->translatedFormat($hasTime ? 'j M Y, H.i' : 'j M Y')
        : '–';

    $isPending = in_array((string) ($item->status ?? ''), ['pending_pickup', 'claim_closed', 'handover'], true);
@endphp
<article class="it-card">
    <div class="it-card__thumb it-card__thumb--{{ $isFound ? 'found' : 'lost' }}">
        @if ($cover)
            <img src="{{ asset('storage/' . $cover) }}" alt="Foto {{ $item->name }}" loading="lazy">
        @else
            <span class="it-sticker">
                @include('items.partials.icon', ['category' => $item->category, 'class' => 'it-icon it-icon--lg'])
            </span>
            <span class="it-card__nophoto">Tanpa foto</span>
        @endif
    </div>

    <div class="it-card__body">
        <div class="it-card__badges">
            <span class="it-badge it-badge--{{ $isFound ? 'found' : 'lost' }}">{{ $isFound ? 'Temuan' : 'Kehilangan' }}</span>
            @include('items.partials.status-badge', ['item' => $item])
        </div>

        <h3 class="it-card__title">{{ $item->name }}</h3>

        <ul class="it-meta">
            <li>@include('items.partials.icon', ['category' => $item->category, 'class' => 'it-icon it-icon--sm']) {{ $item->category }}</li>
            <li>@include('items.partials.icon', ['name' => 'pin', 'class' => 'it-icon it-icon--sm']) {{ $item->location }}</li>
            <li>@include('items.partials.icon', ['name' => 'clock', 'class' => 'it-icon it-icon--sm']) {{ $occurred }}</li>
        </ul>

        @if ($isPending)
            <p class="it-card__note">Klaim ditutup, barang sedang diserahkan.</p>
        @endif

        <a class="it-card__link" href="{{ route('items.show', $item) }}">
            Lihat detail @include('items.partials.icon', ['name' => 'arrow', 'class' => 'it-icon it-icon--sm'])
        </a>
    </div>
</article>