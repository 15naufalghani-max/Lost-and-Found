{{-- Dipanggil di items/show: @include('partials.claim-review', ['item' => $item]) --}}
@auth
    @if ((auth()->id() === $item->user_id || (auth()->user()->role ?? 'student') === 'admin') && $item->claims->isNotEmpty())
        <section class="card" style="padding: 1.5rem; margin-top: 1.5rem;">
            <h2 style="font-size: 1.15rem; font-weight: 700;">Daftar Klaim Masuk ({{ $item->claims->count() }})</h2>
            <div style="margin-top: 1rem; display: grid; gap: 1rem;">
                @foreach ($item->claims as $claim)
                    <div style="border-top: 1px solid rgba(0,0,0,0.12); padding-top: 0.85rem; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem;">
                        <div>
                            <p style="font-weight: 600; font-size: 0.95rem;">
                                {{ $claim->user->name }}
                                <span class="eyebrow">(NIM {{ $claim->user->nim ?? '-' }} · {{ strtoupper($claim->status) }})</span>
                                @if ($claim->claim_code)
                                    <span class="tag tag--olive" style="margin-left: 0.35rem;">{{ $claim->claim_code }}</span>
                                @endif
                            </p>
                            <p style="margin-top: 0.35rem; font-size: 0.9rem;">{{ $claim->answer }}</p>
                            @if ($claim->notes)
                                <p style="margin-top: 0.25rem; font-size: 0.85rem; opacity: 0.85;">Catatan: {{ $claim->notes }}</p>
                            @endif
                            <div style="margin-top: 0.4rem; display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.82rem;">
                                @if (\App\Models\Claim::matchesSecretAnswer($claim->answer, $item->verification_answer))
                                    <span class="status status--high">Jawaban cocok dengan ciri rahasia</span>
                                @endif
                                @if ($claim->proof_image)
                                    <a href="{{ route('claims.proof', $claim) }}" style="text-decoration: underline;">Unduh bukti privat</a>
                                @endif
                                <a href="{{ route('claims.show', $claim) }}" style="text-decoration: underline;">Detail &amp; pelacakan</a>
                            </div>
                        </div>

                        @can('review', $claim)
                            @if ($claim->status === \App\Models\Claim::STATUS_PENDING && $item->status === \App\Models\Item::STATUS_OPEN)
                                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                                    <form method="POST" action="{{ route('claims.approve', $claim) }}">
                                        @csrf
                                        <button type="submit" class="btn btn--olive btn--small">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('claims.reject', $claim) }}" style="display: flex; flex-wrap: wrap; gap: 0.35rem;">
                                        @csrf
                                        <input type="text" name="rejection_reason" placeholder="Alasan tolak (opsional)"
                                            style="border: 1px solid #1c1917; border-radius: 999px; padding: 0.3rem 0.75rem; font-size: 0.8rem;">
                                        <button type="submit" class="btn btn--secondary btn--small">Tolak</button>
                                    </form>
                                </div>
                            @elseif ($claim->status === \App\Models\Claim::STATUS_APPROVED && ! $claim->picked_up_at)
                                <form method="POST" action="{{ route('claims.pickup', $claim) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn--primary btn--small">Konfirmasi Diambil di PJ</button>
                                </form>
                            @endif
                        @endcan
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endauth