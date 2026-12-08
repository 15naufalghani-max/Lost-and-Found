{{-- Dipanggil di backend/items/show untuk menampilkan Respons Found dan Riwayat Status kepada pemilik pengumuman / Admin PJ --}}
@auth
    @if ($item->type === \App\Models\Item::TYPE_LOST && (auth()->id() === $item->user_id || auth()->user()->isStaffVerifier()))
        @php
            $responses = $foundResponses ?? collect();
            $latestResponse = $responses->first();
        @endphp

        <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <section class="card lg:col-span-8 space-y-4" style="padding: 1.4rem; box-shadow: var(--shadow-card);">
                <div>
                    <span class="tag tag--olive" style="font-size: 11px;">{{ $responses->isNotEmpty() ? 'Baru' : 'Privat' }}</span>
                    <h2 style="margin-top: 0.4rem; font-family: var(--font-display); font-size: 1.35rem; font-weight: 700;">
                        Respons Found
                    </h2>
                    <p class="text-xs mt-0.5" style="color: var(--text-soft);">
                        @if ($responses->isNotEmpty())
                            {{ $responses->count() }} info penemuan barang yang mirip. Hanya kamu dan Admin/PJ yang dapat melihat ini.
                        @else
                            Belum ada laporan penemuan yang masuk. Jika ada yang menekan "Saya Menemukan Barang Ini", infonya tampil privat di sini.
                        @endif
                    </p>
                </div>

                @foreach ($responses as $resp)
                    @php
                        $respPhotos = is_array($resp->photos) ? array_values(array_filter($resp->photos)) : [];
                    @endphp
                    <article class="rounded-xl p-4 space-y-3" style="background: var(--white); border: var(--border-default);">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="status status--high">
                                {{ $resp->pj_confirmed ? 'Sudah dititipkan ke PJ' : 'Dipegang penemu' }}
                            </span>
                            <span class="text-xs" style="color: var(--text-muted);">
                                Dikirim {{ $resp->created_at->translatedFormat('j M Y, H.i') }} WIB
                            </span>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 items-start">
                            @if ($respPhotos !== [])
                                <a href="{{ route('found-responses.proof', [$resp, 0]) }}" target="_blank"
                                    class="w-28 h-24 rounded-xl overflow-hidden shrink-0 block"
                                    style="border: var(--border-default); background: var(--muted-bg);">
                                    <img src="{{ route('found-responses.proof', [$resp, 0]) }}" alt="Foto barang temuan" class="w-full h-full object-cover">
                                </a>
                            @endif

                            <div class="space-y-1.5 text-xs flex-1 min-w-0">
                                <p>
                                    <span class="eyebrow block">Ditemukan di</span>
                                    <strong>{{ $resp->found_location }}</strong> &bull; {{ $resp->found_at->translatedFormat('j M Y') }}
                                </p>
                                <p>
                                    <span class="eyebrow block">Ciri yang terlihat</span>
                                    {{ $resp->description }}
                                </p>
                                <p>
                                    <span class="eyebrow block">Kontak penemu</span>
                                    {{ $resp->contact_type === 'line' ? 'ID LINE' : 'WhatsApp' }} &bull; <strong>{{ $resp->contact_value }}</strong>
                                </p>
                            </div>
                        </div>

                        @if ($respPhotos !== [] && count($respPhotos) > 1)
                            <div class="flex flex-wrap gap-3 text-xs">
                                @foreach ($respPhotos as $idx => $path)
                                    <a href="{{ route('found-responses.proof', [$resp, $idx]) }}" target="_blank" style="text-decoration: underline; font-weight: 600;">
                                        Lihat Foto #{{ $idx + 1 }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        @if (auth()->id() === $item->user_id)
                            <div class="pt-3 flex flex-wrap items-center gap-2" style="border-top: var(--border-dashed);">
                                @if ($resp->status === \App\Models\FoundResponse::STATUS_PENDING)
                                    <form method="POST" action="{{ route('found-responses.claim', $resp) }}">
                                        @csrf
                                        <button type="submit" class="btn btn--primary btn--small cursor-pointer">
                                            &#10003; Ini barangku, ajukan klaim
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('found-responses.dismiss', $resp) }}">
                                        @csrf
                                        <button type="submit" class="btn btn--plain btn--small cursor-pointer">
                                            Bukan barangku
                                        </button>
                                    </form>
                                @elseif ($resp->status === \App\Models\FoundResponse::STATUS_CLAIMED && $resp->matched_item_id)
                                    <a href="{{ route('items.show', $resp->matched_item_id) }}" class="btn btn--olive btn--small">
                                        Lihat Progres Klaim Barang Ini
                                    </a>
                                @endif
                            </div>
                        @endif

                        <p class="text-[11px]" style="color: var(--text-muted);">
                            Kontak penemu hanya terlihat olehmu. Barang ada di PJ; setelah klaimmu disetujui Admin, ambil barangmu di Resepsionis, Gedung Ki Hadjar.
                        </p>
                    </article>
                @endforeach
            </section>

            <aside class="card lg:col-span-4 space-y-3" style="padding: 1.4rem; box-shadow: var(--shadow-subtle);">
                <h3 style="font-family: var(--font-display); font-size: 1.2rem; font-weight: 700;">Riwayat status</h3>
                <ul class="space-y-3 text-xs">
                    @if ($item->status === \App\Models\Item::STATUS_RESOLVED)
                        <li>
                            <p class="font-bold">Barang sudah kembali / selesai</p>
                            <p style="color: var(--text-muted);">{{ $item->updated_at->translatedFormat('j M Y, H.i') }} WIB</p>
                        </li>
                    @endif
                    @if ($latestResponse)
                        @if ($latestResponse->pj_confirmed)
                            <li>
                                <p class="font-bold">Barang dititipkan ke PJ</p>
                                <p style="color: var(--text-muted);">{{ $latestResponse->created_at->translatedFormat('j M Y, H.i') }} WIB</p>
                            </li>
                        @endif
                        <li>
                            <p class="font-bold">Respons Found diterima</p>
                            <p style="color: var(--text-muted);">{{ $latestResponse->created_at->translatedFormat('j M Y, H.i') }} WIB</p>
                        </li>
                    @endif
                    <li>
                        <p class="font-bold">Pengumuman dibuat</p>
                        <p style="color: var(--text-muted);">{{ $item->created_at->translatedFormat('j M Y, H.i') }} WIB</p>
                    </li>
                </ul>
            </aside>
        </div>
    @endif
@endauth
