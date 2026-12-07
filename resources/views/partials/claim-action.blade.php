{{-- Dipanggil di items/show: @include('partials.claim-action', ['item' => $item]) --}}
@auth
    @if (auth()->id() !== $item->user_id
        && $item->type === \App\Models\Item::TYPE_FOUND
        && $item->status === \App\Models\Item::STATUS_OPEN
        && ! $item->isExpired())
        @php($mine = $item->claims->where('user_id', auth()->id())->sortByDesc('id')->first())
        @if ($mine && $mine->status === \App\Models\Claim::STATUS_PENDING)
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                <a href="{{ route('claims.show', $mine) }}" class="btn btn--olive btn--small">
                    Lihat Status Klaim
                </a>
                <form method="POST" action="{{ route('claims.cancel', $mine) }}" onsubmit="return confirm('Batalkan pengajuan klaim ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--secondary btn--small">Batalkan Klaim</button>
                </form>
            </div>
        @else
            <a href="{{ route('claims.create', $item) }}" class="btn btn--primary">Ajukan Klaim</a>
        @endif
    @endif
@endauth