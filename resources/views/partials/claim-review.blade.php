<<<<<<< HEAD
{{-- Dipanggil di items/show: @include('partials.claim-review', ['item' => $item]) --}}
@auth
    @if ((auth()->id() === $item->user_id || (auth()->user()->role ?? 'student') === 'admin') && $item->claims->isNotEmpty())
        <section class="card" aria-labelledby="judul-daftar-klaim" style="padding: var(--space-6); margin-top: var(--space-6); background: var(--peach-50); box-shadow: var(--shadow-card); font-family: var(--font-ui); color: var(--ink);">
            <div>
                <span class="tag tag--olive">Verifikasi Kepemilikan</span>
                <h2 id="judul-daftar-klaim" style="margin-top: var(--space-3); font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; line-height: 1.15; color: var(--ink);">
                    Daftar Klaim Masuk ({{ $item->claims->count() }})
                </h2>
            </div>

            <div style="margin-top: var(--space-4); display: grid; gap: var(--space-3);">
                @foreach ($item->claims as $claim)
                    <article style="background: var(--white); border: var(--border-default); border-radius: var(--radius-md); padding: var(--space-4);">
                        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: var(--space-2);">
                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: var(--space-2);">
                                <span style="font-weight: 700; font-size: var(--text-body); color: var(--ink);">
                                    {{ $claim->user->name }}
                                </span>
                                <span class="eyebrow">NIM {{ $claim->user->nim ?? '-' }}</span>
                                @if ($claim->claim_code)
                                    <span class="tag tag--olive">{{ $claim->claim_code }}</span>
                                @endif
                            </div>

                            <span class="status {{ $claim->status === \App\Models\Claim::STATUS_APPROVED ? 'status--high' : ($claim->status === 'rejected' ? 'status--medium' : 'status--open') }}">
                                {{ strtoupper($claim->status) }}
                            </span>
                        </div>

                        <div style="margin-top: var(--space-3); font-size: var(--text-small); line-height: 1.55;">
                            <p><strong>Jawaban Verifikasi:</strong> {{ $claim->answer }}</p>
                            @if ($claim->notes)
                                <p style="margin-top: var(--space-1); color: var(--text-soft);">
                                    <strong>Catatan:</strong> {{ $claim->notes }}
                                </p>
                            @endif
                        </div>

                        <div style="margin-top: var(--space-3); display: flex; flex-wrap: wrap; align-items: center; gap: var(--space-3); font-size: var(--text-caption);">
                            @if (\App\Models\Claim::matchesSecretAnswer($claim->answer, $item->verification_answer))
                                <span class="status status--high">Jawaban cocok dengan ciri rahasia</span>
                            @endif
                            @if ($claim->proof_image)
                                <a href="{{ route('claims.proof', $claim) }}" style="font-weight: 600; color: var(--chocolate-700); text-decoration: underline; text-underline-offset: 3px;">
                                    Unduh bukti privat
                                </a>
                            @endif
                            <a href="{{ route('claims.show', $claim) }}" style="font-weight: 600; color: var(--chocolate-700); text-decoration: underline; text-underline-offset: 3px;">
                                Detail &amp; pelacakan
                            </a>
                        </div>

                        @can('review', $claim)
                            @if ($claim->status === \App\Models\Claim::STATUS_PENDING && $item->status === \App\Models\Item::STATUS_OPEN)
                                <div style="margin-top: var(--space-4); padding-top: var(--space-3); border-top: var(--border-dashed); display: flex; flex-wrap: wrap; align-items: center; gap: var(--space-2);">
                                    <form method="POST" action="{{ route('claims.approve', $claim) }}">
                                        @csrf
                                        <button type="submit" class="btn btn--olive btn--small cursor-pointer">Setujui Klaim</button>
                                    </form>
                                    <form method="POST" action="{{ route('claims.reject', $claim) }}" style="display: flex; flex-wrap: wrap; align-items: center; gap: var(--space-2); flex: 1; min-width: 240px;">
                                        @csrf
                                        <input type="text" name="rejection_reason" placeholder="Alasan penolakan (opsional)"
                                            style="flex: 1; min-width: 180px; min-height: 44px; background: var(--white); border: var(--border-default); border-radius: var(--radius-pill); padding: var(--space-2) var(--space-4); font-family: inherit; font-size: var(--text-small); color: var(--ink);">
                                        <button type="submit" class="btn btn--secondary btn--small cursor-pointer">Tolak</button>
                                    </form>
                                </div>
                            @elseif ($claim->status === \App\Models\Claim::STATUS_APPROVED && ! $claim->picked_up_at)
                                <div style="margin-top: var(--space-4); padding-top: var(--space-3); border-top: var(--border-dashed);">
                                    <form method="POST" action="{{ route('claims.pickup', $claim) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn--primary btn--small cursor-pointer">Konfirmasi Diambil di PJ</button>
                                    </form>
                                </div>
                            @elseif ($claim->picked_up_at)
                                <div style="margin-top: var(--space-3); padding-top: var(--space-3); border-top: var(--border-dashed);">
                                    <span class="status status--open">Diambil pada {{ $claim->picked_up_at->format('d M Y, H:i') }} WIB</span>
                                </div>
                            @endif
                        @endcan
                    </article>
                @endforeach
            </div>
        </section>
=======
{{-- Input: $item (relasi claims.user dimuat). Hanya untuk pemilik barang. --}}
@auth
    @if (auth()->id() === $item->user_id && $item->claims->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold text-slate-900">Daftar Klaim Masuk ({{ $item->claims->count() }})</h2>
            <div class="mt-3 space-y-3">
                @foreach ($item->claims as $claim)
                    <div class="border-t border-slate-100 pt-3 flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium">
                                {{ $claim->user->name }}
                                <span class="text-xs text-slate-500">(NIM {{ $claim->user->nim ?? '-' }} · {{ $claim->status }})</span>
                            </p>
                            <p class="text-sm text-slate-700 mt-1">{{ $claim->answer }}</p>
                            @if (\App\Models\Claim::matchesSecretAnswer($claim->answer, $item->verification_answer))
                                <span class="text-xs text-emerald-700">Jawaban cocok dengan jawaban rahasia</span>
                            @endif
                            @if ($claim->proof_image)
                                <a href="{{ route('claims.proof', $claim) }}" class="text-xs text-sky-700 underline ml-2">Unduh bukti</a>
                            @endif
                        </div>
                        @if ($claim->status === \App\Models\Claim::STATUS_PENDING && $item->status === \App\Models\Item::STATUS_OPEN)
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('claims.approve', $claim) }}">@csrf
                                    <button class="rounded bg-emerald-600 text-white px-3 py-1 text-xs">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('claims.reject', $claim) }}">@csrf
                                    <button class="rounded bg-red-600 text-white px-3 py-1 text-xs">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
>>>>>>> abe5959 (Mengembalikan folder resources/views/partials)
    @endif
@endauth