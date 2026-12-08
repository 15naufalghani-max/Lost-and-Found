@auth
    @if (in_array(mb_strtolower((string) (auth()->user()->role ?? '')), ['admin', 'pj'], true) && $item->claims->isNotEmpty())
        <section class="rounded-2xl border-2 border-slate-900 bg-[#FDEBD6] p-6 mt-6 space-y-4" style="box-shadow: 4px 4px 0 #1E293B;">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#A8C677] border border-slate-900 text-xs font-semibold">Panel Admin / PJ</span>
                    <h2 class="text-xl font-bold text-slate-900 mt-1.5">
                        Daftar Klaim Masuk ({{ $item->claims->count() }})
                    </h2>
                </div>
                <div class="text-xs bg-white border border-slate-900 rounded-xl px-3 py-2">
                    <span class="text-slate-500">Kunci Jawaban Penemu:</span>
                    <strong class="text-slate-900">{{ $item->verification_answer }}</strong>
                </div>
            </div>

            <div class="space-y-3">
                @foreach ($item->claims as $claim)
                    <article class="rounded-xl border-2 border-slate-900 bg-white p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-sm text-slate-900">{{ $claim->user->name }}</span>
                                <span class="text-xs text-slate-500">NIM {{ $claim->user->nim ?? '-' }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 border border-slate-900 text-[11px] font-bold">{{ $claim->claim_code }}</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full border border-slate-900 text-xs font-semibold
                                {{ $claim->isPickedUp() || $claim->status === 'approved' ? 'bg-[#A8C677]' : ($claim->status === 'rejected' ? 'bg-red-200 text-red-900' : 'bg-[#FDE08D]') }}">
                                {{ strtoupper($claim->status) }}
                            </span>
                        </div>

                        <div class="text-xs space-y-1 text-slate-700">
                            <p><strong>Jawaban Pengklaim:</strong> {{ $claim->answer }}</p>
                            @if ($claim->notes)
                                <p><strong>Keterangan:</strong> {{ $claim->notes }}</p>
                            @endif
                            <p><strong>Kontak:</strong> {{ $claim->contact_type === 'line' ? 'ID LINE' : 'WhatsApp' }} &bull; {{ $claim->contact_value ?: ($claim->user->whatsapp ?? '-') }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            @if (\App\Models\Claim::matchesSecretAnswer($claim->answer, $item->verification_answer))
                                <span class="px-2.5 py-0.5 rounded-full bg-[#A8C677] border border-slate-900 font-semibold">
                                    Jawaban cocok dengan kunci penemu
                                </span>
                            @endif

                            @foreach ($claim->all_proof_images as $idx => $path)
                                <a href="{{ route('claims.proof', [$claim, $idx]) }}" target="_blank" class="font-semibold underline text-[#C86D2D]">
                                    Lihat Bukti #{{ $idx + 1 }}
                                </a>
                            @endforeach

                            <a href="{{ route('claims.show', $claim) }}" class="font-semibold underline text-slate-800">
                                Halaman status
                            </a>
                        </div>

                        @can('review', $claim)
                            @if ($claim->status === \App\Models\Claim::STATUS_PENDING)
                                <div class="pt-3 border-t border-dashed border-slate-400 flex flex-wrap items-center gap-2">
                                    <form method="POST" action="{{ route('claims.approve', $claim) }}">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 rounded-full bg-[#A8C677] border-2 border-slate-900 text-xs font-bold cursor-pointer">
                                            Setujui Klaim
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('claims.reject', $claim) }}" class="flex flex-wrap items-center gap-2 flex-1 min-w-[240px]">
                                        @csrf
                                        <input type="text" name="rejection_reason" placeholder="Alasan penolakan (opsional)"
                                            class="flex-1 min-w-[180px] rounded-full border-2 border-slate-900 px-3.5 py-1.5 text-xs">
                                        <button type="submit" class="px-4 py-2 rounded-full bg-white border-2 border-slate-900 text-xs font-bold cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @elseif ($claim->status === \App\Models\Claim::STATUS_APPROVED && ! $claim->picked_up_at)
                                <div class="pt-3 border-t border-dashed border-slate-400">
                                    <form method="POST" action="{{ route('claims.pickup', $claim) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-4 py-2 rounded-full bg-[#C86D2D] text-white border-2 border-slate-900 text-xs font-bold cursor-pointer">
                                            Konfirmasi Diambil di PJ ({{ $claim->claim_code }})
                                        </button>
                                    </form>
                                </div>
                            @elseif ($claim->picked_up_at)
                                <div class="pt-2 border-t border-dashed border-slate-400 text-xs font-semibold text-emerald-800">
                                    Diserahkan PJ pada {{ $claim->picked_up_at->translatedFormat('j M Y, H.i') }} WIB
                                </div>
                            @endif
                        @endcan
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endauth