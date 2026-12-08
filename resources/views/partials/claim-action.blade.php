<<<<<<< HEAD
{{-- Dipanggil di items/show: @include('partials.claim-action', ['item' => $item]) --}}
@auth
    @if (auth()->id() !== $item->user_id
        && $item->type === \App\Models\Item::TYPE_FOUND
        && $item->status === \App\Models\Item::STATUS_OPEN
        && ! $item->isExpired())
        @php($mine = $item->claims->where('user_id', auth()->id())->sortByDesc('id')->first())
        @if ($mine && $mine->status === \App\Models\Claim::STATUS_PENDING)
            <div class="claim-btn-wrapper" style="display: inline-flex; flex-wrap: wrap; align-items: center; gap: var(--space-2);">
                <button type="button" class="claim-btn claim-btn-pending" disabled aria-disabled="true">
                    Klaim Sedang Diproses
                </button>
                <a href="{{ route('claims.show', $mine) }}" class="btn btn--olive btn--small">
                    Lihat Status Klaim
                </a>
                <form method="POST" action="{{ route('claims.cancel', $mine) }}" onsubmit="return confirm('Batalkan pengajuan klaim ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--secondary btn--small cursor-pointer">Batalkan Klaim</button>
                </form>
            </div>
        @elseif ($mine && $mine->status === \App\Models\Claim::STATUS_APPROVED)
            <div class="claim-btn-wrapper">
                <a href="{{ route('claims.show', $mine) }}" class="btn btn--olive btn--small">
                    Klaim Disetujui · Lihat Kode
                </a>
            </div>
        @else
            <div class="claim-btn-wrapper">
                <a href="{{ route('claims.create', $item) }}" class="claim-btn">Ajukan Klaim</a>
            </div>
=======
{{-- Input: $item (relasi claims dimuat). Untuk non-pemilik pada barang temuan yang masih open. --}}
@auth
    @if (auth()->id() !== $item->user_id
        && $item->type === \App\Models\Item::TYPE_FOUND
        && $item->status === \App\Models\Item::STATUS_OPEN)
        @php($mine = $item->claims->firstWhere('user_id', auth()->id()))
        @if ($mine && $mine->status === \App\Models\Claim::STATUS_PENDING)
            <p class="text-sm text-slate-600">Klaim Anda sedang menunggu verifikasi pemilik.</p>
            <form method="POST" action="{{ route('claims.cancel', $mine) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium">Batalkan klaim</button>
            </form>
        @else
            <a href="{{ route('claims.create', $item) }}" class="rounded-lg bg-sky-600 text-white px-4 py-2 text-sm font-medium">Ajukan Klaim</a>
>>>>>>> abe5959 (Mengembalikan folder resources/views/partials)
        @endif
    @endif
@endauth