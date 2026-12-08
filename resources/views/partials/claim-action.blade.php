@auth
    @if (auth()->id() !== $item->user_id && $item->type === \App\Models\Item::TYPE_FOUND)
        @php
            $mine = $item->claims->where('user_id', auth()->id())->sortByDesc('id')->first();
            $approvedOther = $item->claims
                ->where('user_id', '!=', auth()->id())
                ->whereIn('status', [\App\Models\Claim::STATUS_APPROVED, \App\Models\Claim::STATUS_PICKED_UP])
                ->first();
        @endphp

        <div class="rounded-2xl border-2 border-slate-900 bg-white p-5 space-y-3" style="box-shadow: 4px 4px 0 #1E293B;">
            @if ($mine && $mine->status === \App\Models\Claim::STATUS_PENDING)
                <h3 class="font-bold text-base text-slate-900">Kamu sudah mengajukan klaim</h3>
                <span class="inline-block px-3 py-0.5 rounded-full bg-[#FDE08D] border border-slate-900 text-xs font-semibold">
                    Menunggu verifikasi Admin
                </span>
                <p class="text-xs text-slate-600">
                    Diajukan {{ $mine->created_at->translatedFormat('j M Y') }}. Kamu akan dapat notifikasi begitu Admin memutuskan.
                </p>
                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a href="{{ route('claims.show', $mine) }}" class="inline-flex items-center px-4 py-2 rounded-full bg-[#C86D2D] text-white border-2 border-slate-900 text-xs font-semibold">
                        &rarr; Lihat status klaim
                    </a>
                    <form method="POST" action="{{ route('claims.cancel', $mine) }}" onsubmit="return confirm('Batalkan pengajuan klaim ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3.5 py-2 rounded-full bg-white border-2 border-slate-900 text-xs font-semibold cursor-pointer">
                            Batalkan
                        </button>
                    </form>
                </div>
            @elseif ($mine && in_array($mine->status, [\App\Models\Claim::STATUS_APPROVED, \App\Models\Claim::STATUS_PICKED_UP], true))
                <h3 class="font-bold text-base text-slate-900">
                    {{ $mine->isPickedUp() ? 'Barang sudah kamu ambil' : 'Klaimmu disetujui!' }}
                </h3>
                <span class="inline-block px-3 py-0.5 rounded-full bg-[#A8C677] border border-slate-900 text-xs font-semibold">
                    Kode Klaim: {{ $mine->claim_code }}
                </span>
                <div>
                    <a href="{{ route('claims.show', $mine) }}" class="inline-flex items-center px-4 py-2 rounded-full bg-[#C86D2D] text-white border-2 border-slate-900 text-xs font-semibold">
                        &rarr; Lihat detail pengambilan
                    </a>
                </div>
            @elseif ($approvedOther || $item->status !== \App\Models\Item::STATUS_OPEN)
                <h3 class="font-bold text-base text-slate-900">Menunggu pengambilan</h3>
                <p class="text-xs text-slate-600">
                    Klaim ditutup &mdash; barang sedang dalam proses serah terima kepada pemilik sah di PJ.
                </p>
            @else
                <h3 class="font-bold text-base text-slate-900">Ini barangmu?</h3>
                <p class="text-xs text-slate-600">
                    Ajukan klaim dengan menjawab pertanyaan verifikasi dan melampirkan bukti kepemilikan. Admin memeriksa klaimmu, lalu kamu mengambil barangnya di PJ.
                </p>
                @if ($mine && $mine->status === \App\Models\Claim::STATUS_REJECTED)
                    <p class="text-xs font-medium text-red-700">
                        Klaimmu sebelumnya ditolak. Kamu dapat mengajukan klaim ulang dengan bukti lebih kuat.
                    </p>
                @endif
                <div>
                    <a href="{{ route('claims.create', $item) }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#C86D2D] text-white border-2 border-slate-900 text-sm font-semibold" style="box-shadow: 3px 3px 0 #1E293B;">
                        {{ ($mine && $mine->status === \App\Models\Claim::STATUS_REJECTED) ? 'Ajukan Klaim Lagi' : 'Ajukan Klaim' }}
                    </a>
                </div>
            @endif

            <div class="rounded-xl border-2 border-dashed border-slate-900 bg-[#FAF6E8] p-3 text-xs text-slate-700">
                <p class="font-semibold text-slate-900">Barang disimpan di PJ</p>
                <p>Resepsionis, Gedung Ki Hadjar &bull; Senin&ndash;Jumat, 08.00&ndash;16.00</p>
            </div>
        </div>
    @endif
@endauth