<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman "Laporan Saya" (Figma: "07 — Laporan Saya").
 * Menampilkan semua barang hilang dan temuan yang pernah dilaporkan user yang sedang login.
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

        return view('summary.index', compact('daftar', 'jumlah', 'tipe', 'urut'));
    }
}
