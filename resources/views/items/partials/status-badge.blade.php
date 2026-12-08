{{-- Tampilan status barang beserta ikonnya, seperti Bisa diklaim atau Menunggu pengambilan.
     Nama statusnya masih perlu dicocokkan lagi dengan migration tabel items. --}}
     
@php
    $isFound = ($item->type ?? 'found') === 'found';
    $open    = $isFound ? ['Bisa diklaim', 'info', 'check'] : ['Masih dicari', 'warning', 'search'];
    $pending = ['Menunggu pengambilan', 'warning', 'clock'];
    $done    = ['Sudah kembali', 'success', 'check'];
    $closed  = ['Diarsipkan', 'muted', 'archive'];

    $statusMap = [
        'open' => $open, 'active' => $open, 'available' => $open, 'searching' => $open,
        'pending_pickup' => $pending, 'claim_closed' => $pending, 'handover' => $pending,
        'resolved' => $done, 'returned' => $done, 'done' => $done, 'completed' => $done,
        'closed' => $closed, 'archived' => $closed, 'expired' => $closed,
    ];

    $raw = (string) ($item->status ?? '');
    [$statusLabel, $statusTone, $statusIcon] = $statusMap[$raw] ?? [ucfirst(str_replace('_', ' ', $raw ?: 'aktif')), 'muted', 'info'];
@endphp
<span class="it-badge it-badge--{{ $statusTone }}">
    @include('items.partials.icon', ['name' => $statusIcon, 'class' => 'it-icon it-icon--xs'])
    <span>{{ $statusLabel }}</span>
</span>