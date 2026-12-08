<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Comment;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman "Laporan Saya" & Ringkasan Statistik (Figma: "07 — Laporan Saya").
 * Menampilkan laporan milik user yang sedang login sekaligus agregat Eloquent (count, avg, min, max).
 */
class SummaryController extends Controller
{
    public function index(Request $request): View
    {
        // Sama seperti katalog: laporan yang lewat batas waktu ditandai "expired" (diarsipkan).
        Item::expireOverdue();

        $tipe = in_array($request->query('tipe'), Item::TYPES, true) ? $request->query('tipe') : 'semua';
        $urut = $request->query('urut') === 'terlama' ? 'terlama' : 'terbaru';

        $laporan = $request->user()->items()
            ->withCount([
                'comments',
                'claims as klaim_menunggu_count' => fn ($q) => $q->where('status', Claim::STATUS_PENDING),
            ])
            ->get();

        $jumlah = [
            'semua' => $laporan->count(),
            Item::TYPE_LOST => $laporan->where('type', Item::TYPE_LOST)->count(),
            Item::TYPE_FOUND => $laporan->where('type', Item::TYPE_FOUND)->count(),
        ];

        $daftar = $laporan
            ->when($tipe !== 'semua', fn ($c) => $c->where('type', $tipe))
            ->sortBy('created_at', SORT_REGULAR, $urut === 'terbaru')
            ->values();

        // Agregat Eloquent global (count, avg, min, max)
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
            'daftar' => $daftar,
            'jumlah' => $jumlah,
            'tipe' => $tipe,
            'urut' => $urut,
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
