@if (isset($item) && auth()->id() === $item->user_id && $item->type === \App\Models\Item::TYPE_LOST && isset($matches) && $matches->isNotEmpty())
    <section class="rounded-2xl border-2 border-slate-900 bg-white p-6 mt-6 space-y-4" style="box-shadow: 4px 4px 0 #1E293B;">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Rekomendasi barang cocok</h2>
            <p class="text-xs text-slate-600 mt-0.5">
                Barang temuan di PJ yang mirip dengan laporanmu. Rekomendasi otomatis dari AI, bukan penentu kepemilikan.
            </p>
        </div>

        <div class="space-y-3">
            @foreach ($matches as $m)
                @php($isHigh = ($m['score'] ?? 0) >= 70)
                <div class="rounded-xl border-2 border-slate-900 {{ $isHigh ? 'bg-[#FAF6E8]' : 'bg-white' }} p-4 flex flex-wrap items-center justify-between gap-4">
                    <div class="space-y-1.5 min-w-[220px] flex-1">
                        <span class="inline-block px-2.5 py-0.5 rounded-full border border-slate-900 text-[11px] font-semibold {{ $isHigh ? 'bg-[#A8C677]' : 'bg-[#FDEBD6]' }}">
                            Kecocokan {{ $m['band'] ?? ($isHigh ? 'Tinggi' : 'Sedang') }}
                        </span>
                        <h3 class="font-bold text-sm text-slate-900">
                            <a href="{{ route('items.show', $m['item']) }}" class="hover:underline">{{ $m['item']->title }}</a>
                        </h3>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach (($m['reasons'] ?? []) as $chip)
                                <span class="px-2 py-0.5 rounded-md bg-white border border-slate-300 text-[11px] text-slate-700">{{ $chip }}</span>
                            @endforeach
                        </div>
                        <p class="text-xs text-slate-500">
                            {{ $m['item']->location }} &bull; {{ $m['item']->created_at->translatedFormat('j M Y') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('matches.dismiss', [$item, $m['item']]) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-full bg-white border border-slate-400 text-xs text-slate-600 hover:border-slate-900 cursor-pointer">
                                Tidak sesuai
                            </button>
                        </form>
                        <a href="{{ route('items.show', $m['item']) }}" class="px-4 py-2 rounded-full bg-[#C86D2D] text-white border-2 border-slate-900 text-xs font-semibold">
                            Lihat detail &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif