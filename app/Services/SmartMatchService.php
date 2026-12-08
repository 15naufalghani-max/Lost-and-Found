<?php

namespace App\Services;

use App\Models\Claim;
use App\Models\Item;
use App\Services\Matching\ItemSnapshot;
use App\Services\Matching\KeywordMatcher;
use App\Services\Matching\MatchProvider;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class SmartMatchService
{
    private const CACHE_MINUTES = 15;
    private const MIN_SCORE = 20;

    public function __construct(
        private readonly MatchProvider $ai,
        private readonly KeywordMatcher $fallback,
    ) {}

    /**
     * @return Collection<int, array{item: Item, score: int, band: string, reasons: list<string>, reason: string, source: string}>
     */
    public function matchesFor(Item $lost): Collection
    {
        if ($lost->type !== Item::TYPE_LOST || $lost->status !== Item::STATUS_OPEN || $lost->isExpired()) {
            return collect();
        }

        if (auth()->check() && auth()->id() !== $lost->user_id) {
            return collect();
        }

        $candidates = $this->candidates($lost);
        if ($candidates->isEmpty()) {
            return collect();
        }

        $result = $this->scored($lost, $candidates);
        $byId = $candidates->keyBy('id');

        return collect($result['scores'])
            ->filter(fn (array $r) => ($r['score'] ?? 0) >= self::MIN_SCORE && $byId->has($r['id']))
            ->sortByDesc('score')
            ->take(3)
            ->map(function (array $r) use ($lost, $byId, $result) {
                /** @var Item $matchedItem */
                $matchedItem = $byId->get($r['id']);
                $matchedItem->makeHidden(['verification_question', 'verification_answer']);
                $score = (int) $r['score'];
                $aiReason = trim((string) ($r['reason'] ?? ''));

                $reasons = [];
                if ($lost->category && $matchedItem->category && mb_strtolower($lost->category) === mb_strtolower($matchedItem->category)) {
                    $reasons[] = 'Kategori sama';
                }
                if ($lost->location && $matchedItem->location && mb_strtolower($lost->location) === mb_strtolower($matchedItem->location)) {
                    $reasons[] = 'Lokasi sama';
                }
                if ($aiReason !== '') {
                    $reasons[] = $aiReason;
                }
                if ($reasons === []) {
                    $reasons[] = 'Ciri terkait';
                }

                return [
                    'item' => $matchedItem,
                    'score' => $score,
                    'band' => $score >= 70 ? 'Tinggi' : ($score >= 40 ? 'Sedang' : 'Rendah'),
                    'reasons' => array_values(array_unique($reasons)),
                    'reason' => $aiReason !== '' ? $aiReason : implode(' · ', $reasons),
                    'source' => $result['source'],
                ];
            })
            ->values();
    }

    private function candidates(Item $lost): Collection
    {
        $dismissedIds = [];
        if (auth()->check() && Schema::hasTable('dismissed_item_matches')) {
            $dismissedIds = DB::table('dismissed_item_matches')
                ->where('user_id', auth()->id())
                ->where('lost_item_id', $lost->id)
                ->pluck('found_item_id')
                ->all();
        }

        $base = Item::query()
            ->found()
            ->open()
            ->where('id', '!=', $lost->id)
            ->where('user_id', '!=', $lost->user_id)
            ->when($dismissedIds !== [], fn ($q) => $q->whereNotIn('id', $dismissedIds))
            ->whereDoesntHave('claims', fn ($q) => $q->whereIn('status', [Claim::STATUS_APPROVED, Claim::STATUS_PICKED_UP]))
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });

        $sameCategory = (clone $base)->where('category', $lost->category);

        return ($sameCategory->count() >= 3 ? $sameCategory : $base)
            ->latest('event_at')
            ->limit(10)
            ->get();
    }

    /**
     * @return array{source: string, scores: array<int, array{id:int, score:int, reason:string}>}
     */
    private function scored(Item $lost, Collection $candidates): array
    {
        $key = sprintf('smartmatch:%d:%s', $lost->id, md5($lost->updated_at.'|'.$candidates->pluck('id')->implode(',')));

        if ($cached = Cache::get($key)) {
            return $cached;
        }

        $lostSnap = ItemSnapshot::from($lost);
        $snaps = $candidates->map(fn (Item $c) => ItemSnapshot::from($c))->values();

        try {
            $result = ['source' => 'ai', 'scores' => $this->ai->score($lostSnap, $snaps)];
            Cache::put($key, $result, now()->addMinutes(self::CACHE_MINUTES));

            return $result;
        } catch (\Throwable $e) {
            if (Cache::add('smartmatch:fallback-warned', true, now()->addMinutes(10))) {
                Log::warning('Smart Matching memakai fallback kata kunci: '.$e->getMessage());
            }

            return ['source' => 'keyword', 'scores' => $this->fallback->score($lostSnap, $snaps)];
        }
    }
}