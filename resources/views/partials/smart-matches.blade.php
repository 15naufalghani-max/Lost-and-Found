{{-- Dipanggil di items/show: @include('partials.smart-matches', ['matches' => $matches]) --}}
@if (isset($item) && auth()->id() === $item->user_id && $item->type === \App\Models\Item::TYPE_LOST && isset($matches) && $matches->isNotEmpty())
    <section class="card" aria-labelledby="judul-smart-match" style="padding: 1.5rem; margin-top: 1.5rem;">
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.75rem;">
            <div>
                <span class="tag tag--olive">Smart Matching · {{ ($matches->first()['source'] ?? 'keyword') === 'ai' ? 'Gemini AI' : 'Kata Kunci' }}</span>
                <h2 id="judul-smart-match" style="margin-top: 0.5rem; font-size: 1.25rem; font-weight: 700;">
                    Barang Temuan yang Mirip dengan Laporanmu
                </h2>
            </div>
        </div>

        <div class="notice" style="margin-bottom: 1rem;">
            <p><strong>Rekomendasi otomatis, bukan penentu kepemilikan.</strong> Periksa kecocokan barang di bawah, lalu ajukan klaim dan jawab ciri rahasianya.</p>
        </div>

        <div style="display: grid; gap: 0.75rem;">
            @foreach ($matches as $m)
                @php($band = $m['band'] ?? ($m['score'] >= 70 ? 'Tinggi' : ($m['score'] >= 40 ? 'Sedang' : 'Rendah')))
                <div class="match {{ $m['score'] < 70 ? 'match--medium' : '' }}" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <div class="match__head">
                            <a href="{{ route('items.show', $m['item']) }}" class="match__name" style="text-decoration: underline;">
                                {{ $m['item']->title }}
                            </a>
                            <span class="status {{ $m['score'] >= 70 ? 'status--high' : 'status--medium' }}">
                                Kecocokan {{ $band }} ({{ $m['score'] }}%)
                            </span>
                        </div>
                        <ul class="match__reasons" style="margin-top: 0.35rem;">
                            <li class="match__reason">{{ $m['item']->category }}</li>
                            <li class="match__reason">{{ $m['item']->location }}</li>
                            @if (! empty($m['reason']))
                                <li class="match__reason">{{ $m['reason'] }}</li>
                            @endif
                        </ul>
                    </div>

                    <a href="{{ route('items.show', $m['item']) }}" class="btn btn--primary btn--small">
                        Cek &amp; Ajukan Klaim
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endif