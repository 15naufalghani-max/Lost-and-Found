<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SmartMatchService
{
    public function findMatchesFor(Item $lostItem, ?int $userId = null, int $limit = 5): Collection
    {
        if ($lostItem->type !== Item::TYPE_LOST) {
            return collect();
        }

        $dismissedIds = [];
        if ($userId && Schema::hasTable('dismissed_item_matches')) {
            $dismissedIds = DB::table('dismissed_item_matches')
                ->where('user_id', $userId)
                ->where('lost_item_id', $lostItem->id)
                ->pluck('found_item_id')
                ->all();
        }

        $candidates = Item::query()
            ->where('type', Item::TYPE_FOUND)
            ->where('status', Item::STATUS_OPEN)
            ->where('user_id', '!=', $lostItem->user_id)
            ->when($dismissedIds !== [], fn ($q) => $q->whereNotIn('id', $dismissedIds))
            ->whereDoesntHave('claims', fn ($q) => $q->whereIn('status', ['approved', 'picked_up']))
            ->latest()
            ->take(50)
            ->get();

        return $candidates
            ->map(function (Item $found) use ($lostItem): array {
                $score = 0;
                $reasons = [];

                if ($lostItem->category && $found->category && mb_strtolower($lostItem->category) === mb_strtolower($found->category)) {
                    $score += 35;
                    $reasons[] = 'Kategori sama';
                }

                $lostTokens = $this->tokenize($lostItem->title . ' ' . $lostItem->description);
                $foundTokens = $this->tokenize($found->title . ' ' . $found->description);
                $overlap = array_intersect($lostTokens, $foundTokens);

                if (count($overlap) >= 2) {
                    $score += 35;
                    $reasons[] = 'Ciri & kata kunci mirip';
                } elseif (count($overlap) === 1) {
                    $score += 20;
                    $reasons[] = 'Kata kunci mirip';
                }

                if ($lostItem->location && $found->location) {
                    $l1 = mb_strtolower($lostItem->location);
                    $l2 = mb_strtolower($found->location);
                    if ($l1 === $l2) {
                        $score += 20;
                        $reasons[] = 'Lokasi sama';
                    } elseif (str_contains($l1, $l2) || str_contains($l2, $l1) || count(array_intersect($this->tokenize($l1), $this->tokenize($l2))) > 0) {
                        $score += 12;
                        $reasons[] = 'Lokasi berdekatan';
                    }
                }

                if ($lostItem->created_at && $found->created_at && abs($lostItem->created_at->diffInDays($found->created_at)) <= 3) {
                    $score += 10;
                    $reasons[] = 'Waktu berdekatan';
                }

                $score = min(98, $score);

                return [
                    'item' => $found,
                    'score' => $score,
                    'band' => $score >= 70 ? 'Tinggi' : 'Sedang',
                    'reasons' => $reasons !== [] ? $reasons : ['Kategori terkait'],
                    'reason' => implode(' · ', $reasons),
                    'source' => 'ai',
                ];
            })
            ->filter(fn (array $m) => $m['score'] >= 40)
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }

    private function tokenize(string $text): array
    {
        $clean = preg_replace('/[^a-z0-9\s]/', ' ', mb_strtolower($text)) ?? '';
        $stop = ['dan', 'yang', 'di', 'ke', 'dari', 'ini', 'itu', 'ada', 'dengan', 'warna', 'untuk', 'pada', 'atau'];

        return array_values(array_unique(array_filter(
            explode(' ', $clean),
            fn (string $w) => mb_strlen($w) >= 3 && ! in_array($w, $stop, true)
        )));
    }
}