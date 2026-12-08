<<<<<<< HEAD
{{-- Dipanggil di items/show: @include('partials.smart-matches', ['matches' => $matches]) --}}
@if (isset($item) && auth()->id() === $item->user_id && $item->type === \App\Models\Item::TYPE_LOST && isset($matches) && $matches->isNotEmpty())
    <section class="card" aria-labelledby="judul-smart-match" style="padding: var(--space-6); margin-top: var(--space-6); background: var(--peach-50); box-shadow: var(--shadow-card); font-family: var(--font-ui); color: var(--ink);">
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: var(--space-3);">
            <div>
                <span class="tag tag--olive">Smart Matching · {{ ($matches->first()['source'] ?? 'keyword') === 'ai' ? 'Gemini AI' : 'Kata Kunci' }}</span>
                <h2 id="judul-smart-match" style="margin-top: var(--space-3); font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; line-height: 1.15; color: var(--ink);">
                    Barang Temuan yang Mirip dengan Laporanmu
                </h2>
            </div>
        </div>

        <div class="notice" style="margin-top: var(--space-4);">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 11v5M12 8h.01" />
            </svg>
            <p><strong>Rekomendasi otomatis, bukan penentu kepemilikan.</strong> Periksa kecocokan barang di bawah, lalu ajukan klaim dan jawab ciri rahasianya.</p>
        </div>

        <div style="display: grid; gap: var(--space-3); margin-top: var(--space-4);">
            @foreach ($matches as $m)
                @php($band = $m['band'] ?? ($m['score'] >= 70 ? 'Tinggi' : ($m['score'] >= 40 ? 'Sedang' : 'Rendah')))
                <div class="match {{ $m['score'] < 70 ? 'match--medium' : '' }}" style="margin-top: 0; background: var(--white); justify-content: space-between; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 220px;">
                        <div class="match__head">
                            <a href="{{ route('items.show', $m['item']) }}" class="match__name" style="text-decoration: underline; text-underline-offset: 3px;">
                                {{ $m['item']->title }}
                            </a>
                            <span class="status {{ $m['score'] >= 70 ? 'status--high' : 'status--medium' }}">
                                @if ($m['score'] >= 70)
                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M4 16l6-6 4 4 6-6M15 8h5v5" />
                                    </svg>
                                @else
                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12h14" />
                                    </svg>
                                @endif
                                Kecocokan {{ $band }} ({{ $m['score'] }}%)
                            </span>
                        </div>
                        <ul class="match__reasons">
                            <li class="match__reason">{{ $m['item']->category }}</li>
                            <li class="match__reason">{{ $m['item']->location }}</li>
                            @if (! empty($m['reason']))
                                <li class="match__reason">{{ $m['reason'] }}</li>
                            @endif
                        </ul>
                    </div>

                    <a href="{{ route('items.show', $m['item']) }}" class="claim-btn">
                        Cek &amp; Ajukan Klaim
                    </a>
                </div>
            @endforeach
        </div>
    </section>
=======
{{-- Input: $matches (Collection dari SmartMatchService::matchesFor) --}}
@if (isset($matches) && $matches->isNotEmpty())
    <div class="bg-white rounded-xl border border-emerald-200 p-6">
        <h2 class="font-semibold text-emerald-900">Rekomendasi Barang Cocok (Smart Matching)</h2>
        <div class="mt-3 space-y-2">
            @foreach ($matches as $m)
                @php($band = $m['score'] >= 70 ? 'Tinggi' : ($m['score'] >= 40 ? 'Sedang' : 'Rendah'))
                <a href="{{ route('items.show', $m['item']) }}" class="block rounded-lg border border-slate-200 p-3 hover:border-emerald-400">
                    <div class="flex justify-between text-sm font-medium">
                        <span>{{ $m['item']->title }}</span>
                        <span class="text-emerald-700">{{ $band }} ({{ $m['score'] }}%)</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $m['reason'] }} · {{ $m['source'] === 'ai' ? 'dinilai AI' : 'kecocokan kata kunci' }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
>>>>>>> abe5959 (Mengembalikan folder resources/views/partials)
@endif