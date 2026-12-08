{{-- Dipanggil di items/show: @include('partials.claim-action', ['item' => $item]) --}}
@auth
    @if (auth()->id() !== $item->user_id && $item->type === \App\Models\Item::TYPE_FOUND)
        @php
            $userClaims = $item->claims->where('user_id', auth()->id());
            $mine = $userClaims->sortByDesc('id')->first();
            $attemptsExhausted = $userClaims->count() >= \App\Models\Claim::MAX_ATTEMPTS;
            $approvedOther = $item->claims
                ->where('user_id', '!=', auth()->id())
                ->whereIn('status', [\App\Models\Claim::STATUS_APPROVED, \App\Models\Claim::STATUS_PICKED_UP])
                ->first();
        @endphp

        <div class="card space-y-3" style="padding: 1.25rem; box-shadow: var(--shadow-subtle); width: 100%;">
            @if ($mine && $mine->status === \App\Models\Claim::STATUS_PENDING)
                <h3 class="font-bold text-base">Kamu sudah mengajukan klaim</h3>
                <span class="status status--open">Menunggu verifikasi</span>
                <p class="text-xs" style="color: var(--text-soft);">
                    Diajukan {{ $mine->created_at->translatedFormat('j M Y') }}. Pemilik laporan akan segera memeriksa klaimmu.
                </p>
                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a href="{{ route('claims.show', $mine) }}" class="btn btn--primary btn--small">
                        Lihat Status Klaim
                    </a>
                    <form method="POST" action="{{ route('claims.cancel', $mine) }}" onsubmit="return confirm('Batalkan pengajuan klaim ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn--plain btn--small cursor-pointer">
                            Batalkan klaim
                        </button>
                    </form>
                </div>
            @elseif ($mine && in_array($mine->status, [\App\Models\Claim::STATUS_APPROVED, \App\Models\Claim::STATUS_PICKED_UP], true))
                <h3 class="font-bold text-base">
                    {{ $mine->isPickedUp() ? 'Barang sudah kamu ambil' : 'Klaimmu disetujui!' }}
                </h3>
                <span class="tag tag--olive">Kode Klaim: {{ $mine->claim_code }}</span>
                <div>
                    <a href="{{ route('claims.show', $mine) }}" class="btn btn--primary btn--small">
                        Lihat Detail Pengambilan
                    </a>
                </div>
            @elseif ($approvedOther || $item->status !== \App\Models\Item::STATUS_OPEN || $item->isExpired())
                <h3 class="font-bold text-base">
                    {{ $item->status === \App\Models\Item::STATUS_RESOLVED ? 'Barang sudah dikembalikan' : 'Klaim ditutup' }}
                </h3>
                <p class="text-xs" style="color: var(--text-soft);">
                    Barang ini sudah tidak menerima pengajuan klaim baru.
                </p>
            @elseif ($attemptsExhausted)
                <h3 class="font-bold text-base">Batas pengajuan klaim tercapai</h3>
                <p class="text-xs" style="color: var(--text-soft);">
                    Kamu sudah mencapai batas maksimal {{ \App\Models\Claim::MAX_ATTEMPTS }} kali pengajuan klaim untuk barang ini.
                </p>
            @else
                <h3 class="font-bold text-base">Ini barangmu?</h3>
                <p class="text-xs" style="color: var(--text-soft);">
                    Ajukan klaim dengan menjawab pertanyaan verifikasi dan melampirkan bukti kepemilikan.
                </p>
                @if ($mine && $mine->status === \App\Models\Claim::STATUS_REJECTED)
                    <p class="text-xs font-semibold" style="color: var(--error);">
                        Klaimmu sebelumnya ditolak. Kamu dapat mengajukan klaim ulang dengan bukti yang lebih kuat.
                    </p>
                @endif
                <div>
                    <a href="{{ route('claims.create', $item) }}" class="claim-btn">
                        {{ ($mine && $mine->status === \App\Models\Claim::STATUS_REJECTED) ? 'Ajukan Klaim Lagi' : 'Ajukan Klaim' }}
                    </a>
                </div>
            @endif

            <div class="rounded-xl p-3 text-xs" style="border: var(--border-dashed); background: var(--beige-500);">
                <p class="font-semibold">Titip / Ambil di PJ</p>
                <p style="color: var(--text-soft);">Resepsionis, Gedung Ki Hadjar &bull; Senin–Jumat, 08.00–16.00 WIB</p>
            </div>
        </div>
    @endif
@endauth