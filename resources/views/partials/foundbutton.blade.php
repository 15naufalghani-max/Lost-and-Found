<!--Found Button-->

@php
    $status = $item->status ?? 'OPEN' 
@endphp

<div class="found-wrapper">
    @if ($status === 'OPEN')
        <form action="#" method="POST" onsubmit="return confirm(Apakah barang sudah kembali ke pemilik?);">
            @csrf
            @method('PATCH')
            <button type="submit" class="found-btn">
                Telah kembali ke pemilik
            </button>
        </form>
    @else
        <div class="found-badge">Barang sudah ketemu</div>
    @endif
</div>