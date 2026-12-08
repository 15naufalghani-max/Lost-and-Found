{{-- Dipanggil di items/show: @include('partials.smart-matches', ['matches' => $matches]) --}}
@if (isset($item) && auth()->check() && $item->type === \App\Models\Item::TYPE_LOST && isset($matches) && $matches->isNotEmpty())
    <section class="card space-y-4" aria-labelledby="judul-smart-match"
        style="padding: var(--space-6); margin-top: var(--space-6); background: var(--peach-50); box-shadow: var(--shadow-card);">
        <div>
            <span class="tag tag--olive">
                Smart Matching &bull; {{ ($matches->first()['source'] ?? 'keyword') === 'ai' ? 'Gemini AI' : 'Kata Kunci' }}
            </span>
            <h2 id="judul-smart-match" style="margin-top: 0.5rem; font-family: var(--font-display); font-size: 1.45rem; font-weight: 700;">
                Rekomendasi Barang Cocok
            </h2>
            <p class="text-xs mt-1" style="color: var(--text-soft);">
                Rekomendasi otomatis dari sistem berdasarkan kemiripan laporanmu, bukan penentu kepemilikan.
            </p>
        </div>

        <div class="space-y-3">
            @foreach ($matches as $m)
                @php
                    $isHigh = ($m['score'] ?? 0) >= 70;
                    $band = $m['band'] ?? ($isHigh ? 'Tinggi' : (($m['score'] ?? 0) >= 40 ? 'Sedang' : 'Rendah'));
                @endphp
                <div class="match {{ $isHigh ? '' : 'match--medium' }}"
                    style="margin-top: 0; background: {{ $isHigh ? 'var(--beige-500)' : 'var(--white)' }}; justify-content: space-between; flex-wrap: wrap;">
                    <div class="space-y-1.5 flex-1 min-w-[220px]">
                        <div class="match__head">
                            <a href="{{ route('items.show', $m['item']) }}" class="match__name" style="text-decoration: underline;">
                                {{ $m['item']->title }}
                            </a>
                            <span class="status {{ $isHigh ? 'status--high' : 'status--medium' }}">
                                Kecocokan {{ $band }} ({{ $m['score'] }}%)
                            </span>
                        </div>

                        <ul class="match__reasons">
                            @foreach (($m['reasons'] ?? []) as $chip)
                                <li class="match__reason">{{ $chip }}</li>
                            @endforeach
                        </ul>

                        <p class="text-xs" style="color: var(--text-muted);">
                            {{ $m['item']->location }} &bull; {{ $m['item']->created_at->translatedFormat('j M Y') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if (auth()->id() === $item->user_id)
                            <form method="POST" action="{{ route('matches.dismiss', [$item, $m['item']]) }}">
                                @csrf
                                <button type="submit" class="btn btn--plain btn--small cursor-pointer">
                                    Tidak sesuai
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('items.show', $m['item']) }}" class="claim-btn">
                            Cek &amp; Ajukan Klaim
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif