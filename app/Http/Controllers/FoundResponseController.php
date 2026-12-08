<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFoundResponseRequest;
use App\Models\FoundResponse;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FoundResponseController extends Controller
{
    public function store(StoreFoundResponseRequest $request, Item $item): RedirectResponse
    {
        if ($item->type !== Item::TYPE_LOST || $item->status !== Item::STATUS_OPEN || $item->isExpired()) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Pengumuman kehilangan ini sudah tidak aktif menerima laporan penemuan.');
        }

        if ($request->user()->id === $item->user_id) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Kamu adalah pembuat pengumuman ini.');
        }

        $validated = $request->validated();
        $storedPaths = [];

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $storedPaths[] = $file->store('found-responses', 'local');
            }
        }

        FoundResponse::create([
            'item_id' => $item->id,
            'user_id' => $request->user()->id,
            'found_location' => $validated['found_location'],
            'found_at' => $validated['found_at'],
            'description' => $validated['description'],
            'photos' => $storedPaths,
            'contact_type' => $validated['contact_type'],
            'contact_value' => $validated['contact_value'],
            'pj_confirmed' => true,
            'status' => FoundResponse::STATUS_PENDING,
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('found_sent', true)
            ->with('status', 'Info penemuan berhasil dikirim secara privat ke pembuat pengumuman!');
    }

    public function proof(Request $request, FoundResponse $foundResponse, int $index = 0): StreamedResponse
    {
        $user = $request->user();
        $foundResponse->loadMissing('item');

        $allowed = $user->id === $foundResponse->user_id
            || $user->id === $foundResponse->item->user_id
            || $user->isStaffVerifier();

        abort_unless($allowed, 403);

        $photos = is_array($foundResponse->photos) ? array_values(array_filter($foundResponse->photos)) : [];
        abort_unless(isset($photos[$index]) && Storage::disk('local')->exists($photos[$index]), 404);

        return Storage::disk('local')->response($photos[$index]);
    }

    public function claim(Request $request, FoundResponse $foundResponse): RedirectResponse
    {
        $foundResponse->loadMissing('item');
        abort_unless($request->user()->id === $foundResponse->item->user_id, 403);

        if ($foundResponse->matched_item_id) {
            return redirect()->route('claims.create', $foundResponse->matched_item_id);
        }

        $matchedItem = DB::transaction(function () use ($foundResponse): Item {
            $lostItem = $foundResponse->item;

            $foundItem = Item::create([
                'user_id' => $foundResponse->user_id,
                'title' => $lostItem->title,
                'type' => Item::TYPE_FOUND,
                'category' => $lostItem->category,
                'location' => $foundResponse->found_location,
                'description' => $foundResponse->description,
                'status' => Item::STATUS_OPEN,
                'event_at' => $foundResponse->found_at,
                'expires_at' => now()->addDays(30),
                'verification_question' => 'Sebutkan ciri khusus atau bukti kepemilikan barang "' . $lostItem->title . '"?',
                'contact_type' => $foundResponse->contact_type,
                'contact_value' => $foundResponse->contact_value,
                'pj_confirmed' => $foundResponse->pj_confirmed,
            ]);

            $foundResponse->update([
                'status' => FoundResponse::STATUS_CLAIMED,
                'matched_item_id' => $foundItem->id,
            ]);

            return $foundItem;
        });

        return redirect()
            ->route('claims.create', $matchedItem)
            ->with('status', 'Lengkapi formulir klaim berikut agar Admin/PJ dapat memverifikasi dan menerbitkan kode pengambilan.');
    }

    public function dismiss(Request $request, FoundResponse $foundResponse): RedirectResponse
    {
        $foundResponse->loadMissing('item');
        abort_unless($request->user()->id === $foundResponse->item->user_id, 403);

        $foundResponse->update([
            'status' => FoundResponse::STATUS_DISMISSED,
        ]);

        return back()->with('status', 'Respons penemuan ditandai bukan barangmu.');
    }
}
