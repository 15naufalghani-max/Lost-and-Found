{{-- Dipanggil di items/show: @include('partials.claim-review', ['item' => $item]) --}}
@auth
    @php
        $isStaffVerifier = in_array(mb_strtolower((string) (auth()->user()->role ?? '')), ['admin', 'pj'], true);
        $canReviewItem = auth()->id() === $item->user_id || $isStaffVerifier;
    @endphp

    @if ($canReviewItem && $item->claims->isNotEmpty())
        <section class="card space-y-4" aria-labelledby="judul-daftar-klaim"
            style="padding: var(--space-6); margin-top: var(--space-6); background: var(--peach-50); box-shadow: var(--shadow-card);">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="tag tag--olive">Panel Verifikasi Klaim</span>
                    <h2 id="judul-daftar-klaim" style="margin-top: 0.4rem; font-family: var(--font-display); font-size: 1.45rem; font-weight: 700;">
                        Daftar Klaim Masuk ({{ $item->claims->count() }})
                    </h2>
                </div>

                @if ($item->verification_answer)
                    <div class="text-xs rounded-xl px-3 py-2" style="background: var(--white); border: var(--border-default);">
                        <span style="color: var(--text-muted);">Kunci Jawaban Penemu:</span>
                        <strong>{{ $item->verification_answer }}</strong>
                    </div>
                @endif
            </div>

            <div class="space-y-3">
                @foreach ($item->claims as $claim)
                    <article class="rounded-xl p-4 space-y-3" style="background: var(--white); border: var(--border-default);">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-sm">{{ $claim->user->name }}</span>
                                <span class="eyebrow">NIM {{ $claim->user->nim ?? '-' }}</span>
                                @if ($claim->claim_code)
                                    <span class="tag tag--olive" style="font-size: 11px; line-height: 18px;">{{ $claim->claim_code }}</span>
                                @endif
                            </div>

                            <span class="status {{ in_array($claim->status, [\App\Models\Claim::STATUS_APPROVED, \App\Models\Claim::STATUS_PICKED_UP], true) ? 'status--high' : ($claim->status === \App\Models\Claim::STATUS_REJECTED ? 'status--medium' : 'status--open') }}">
                                {{ strtoupper($claim->status) }}
                            </span>
                        </div>

                        <div class="text-xs space-y-1" style="line-height: 1.55;">
                            <p><strong>Jawaban Pengklaim:</strong> {{ $claim->answer }}</p>
                            @if ($claim->notes)
                                <p style="color: var(--text-soft);"><strong>Keterangan:</strong> {{ $claim->notes }}</p>
                            @endif
                            <p>
                                <strong>Kontak:</strong>
                                {{ ($claim->contact_type ?? 'whatsapp') === 'line' ? 'ID LINE' : 'WhatsApp' }} &bull;
                                {{ $claim->contact_value ?: ($claim->user->whatsapp ?? '-') }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            @if (\App\Models\Claim::matchesSecretAnswer($claim->answer, $item->verification_answer))
                                <span class="status status--high">Jawaban cocok dengan kunci penemu</span>
                            @endif

                            @foreach ($claim->all_proof_images as $idx => $path)
                                <a href="{{ route('claims.proof', [$claim, $idx]) }}" target="_blank"
                                    style="font-weight: 600; color: var(--chocolate-700); text-decoration: underline;">
                                    Lihat Bukti #{{ $idx + 1 }}
                                </a>
                            @endforeach

                            <a href="{{ route('claims.show', $claim) }}"
                                style="font-weight: 600; text-decoration: underline;">
                                Halaman status
                            </a>
                        </div>

                        @can('review', $claim)
                            @if ($claim->status === \App\Models\Claim::STATUS_PENDING && $item->status === \App\Models\Item::STATUS_OPEN)
                                <div class="pt-3 flex flex-wrap items-center gap-2" style="border-top: var(--border-dashed);">
                                    <form method="POST" action="{{ route('claims.approve', $claim) }}">
                                        @csrf
                                        <button type="submit" class="btn btn--olive btn--small cursor-pointer">
                                            Setujui Klaim
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('claims.reject', $claim) }}" class="flex flex-wrap items-center gap-2 flex-1 min-w-[240px]">
                                        @csrf
                                        <input type="text" name="rejection_reason" placeholder="Alasan penolakan (opsional)"
                                            style="flex: 1; min-width: 180px; min-height: 40px; background: var(--white); border: var(--border-default); border-radius: var(--radius-pill); padding: 0.35rem 0.9rem; font-size: 0.82rem;">
                                        <button type="submit" class="btn btn--secondary btn--small cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @elseif ($claim->status === \App\Models\Claim::STATUS_APPROVED && ! $claim->picked_up_at)
                                <div class="pt-3" style="border-top: var(--border-dashed);">
                                    <form method="POST" action="{{ route('claims.pickup', $claim) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn--primary btn--small cursor-pointer">
                                            Konfirmasi Sudah Diambil ({{ $claim->claim_code }})
                                        </button>
                                    </form>
                                </div>
                            @elseif ($claim->picked_up_at)
                                <div class="pt-2" style="border-top: var(--border-dashed);">
                                    <span class="status status--open">
                                        Diserahkan pada {{ $claim->picked_up_at->translatedFormat('j M Y, H.i') }} WIB
                                    </span>
                                </div>
                            @endif
                        @endcan
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endauth