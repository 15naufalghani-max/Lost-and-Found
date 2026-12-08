<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Comment;
use App\Models\Item;
use App\Models\User;
use Illuminate\View\View;

class SummaryController extends Controller
{
    /**
     * Display summary statistics using Eloquent aggregates (count, avg, min, max).
     */
    public function index(): View
    {
        $totalItems = Item::count();
        $avgEstimatedValue = Item::avg('estimated_value');
        $minEstimatedValue = Item::min('estimated_value');
        $maxEstimatedValue = Item::max('estimated_value');

        $lostCount = Item::lost()->count();
        $foundCount = Item::found()->count();
        $openCount = Item::open()->count();
        $resolvedCount = Item::where('status', Item::STATUS_RESOLVED)->count();

        $totalUsers = User::count();
        $totalClaims = Claim::count();
        $totalComments = Comment::count();

        $byCategory = Item::query()
            ->selectRaw('category, COUNT(*) as total, AVG(estimated_value) as avg_value, MIN(estimated_value) as min_value, MAX(estimated_value) as max_value')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return view('summary.index', [
            'totalItems' => $totalItems,
            'avgEstimatedValue' => $avgEstimatedValue !== null ? (float) $avgEstimatedValue : null,
            'minEstimatedValue' => $minEstimatedValue !== null ? (int) $minEstimatedValue : null,
            'maxEstimatedValue' => $maxEstimatedValue !== null ? (int) $maxEstimatedValue : null,
            'lostCount' => $lostCount,
            'foundCount' => $foundCount,
            'openCount' => $openCount,
            'resolvedCount' => $resolvedCount,
            'totalUsers' => $totalUsers,
            'totalClaims' => $totalClaims,
            'totalComments' => $totalComments,
            'byCategory' => $byCategory,
        ]);
    }
}
