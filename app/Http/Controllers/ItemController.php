<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use App\Services\SmartMatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    /**
     * Display a filtered and paginated listing of lost and found items.
     */
    public function index(Request $request): View
    {
        Item::expireOverdue();

        $filters = $request->only([
            'search', 'q', 'type', 'tab', 'category', 'location', 'status', 'date_from', 'date_to',
        ]);

        $items = Item::with('user')
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'found' => Item::found()->count(),
            'lost' => Item::lost()->count(),
        ];

        $tab = ($filters['tab'] ?? $filters['type'] ?? null) === Item::TYPE_LOST
            ? Item::TYPE_LOST
            : Item::TYPE_FOUND;

        return $this->renderView('items.index', 'backend.items.index', [
            'items' => $items,
            'filters' => $filters,
            'tab' => $tab,
            'counts' => $counts,
            'categories' => Item::CATEGORIES,
            'locations' => Item::LOCATIONS,
            'statuses' => Item::STATUSES,
        ]);
    }

    /**
     * Show the form for creating a new lost or found item report.
     */
    public function create(): View
    {
        return $this->renderView('items.create', 'backend.items.create', [
            'categories' => Item::CATEGORIES,
            'locations' => Item::LOCATIONS,
            'types' => Item::TYPES,
        ]);
    }

    /**
     * Store a newly created item report in storage.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['photos']);

        $data['user_id'] = $request->user()->id;
        $data['status'] = Item::STATUS_OPEN;
        $data['event_at'] = $data['event_at'] ?? now();
        $data['expires_at'] = $data['expires_at'] ?? now()->addDays(30);

        if ($request->hasFile('photos')) {
            $storedPhotos = [];
            foreach ($request->file('photos') as $file) {
                $storedPhotos[] = $file->store('items', 'public');
            }
            $data['photos'] = $storedPhotos;
            $data['image'] = $storedPhotos[0] ?? null;
        } elseif ($request->hasFile('image')) {
            $path = $request->file('image')->store('items', 'public');
            $data['image'] = $path;
            $data['photos'] = [$path];
        }

        $item = Item::create($data);

        return redirect()->route('items.show', $item)
            ->with('status', 'Laporan barang berhasil dipublikasikan.');
    }

    /**
     * Display the specified item along with comments, claims, and smart matches.
     */
    public function show(Item $item, SmartMatchService $smartMatch): View
    {
        if ($item->status === Item::STATUS_OPEN && $item->isExpired()) {
            $item->update(['status' => Item::STATUS_EXPIRED]);
        }

        $item->load([
            'user',
            'comments' => fn ($q) => $q->with('user')->latest(),
            'claims' => fn ($q) => $q->with('user')->latest(),
        ]);

        $matches = auth()->check() ? $smartMatch->matchesFor($item) : collect();

        return $this->renderView('items.show', 'backend.items.show', [
            'item' => $item,
            'matches' => $matches,
        ]);
    }

    /**
     * Show the form for editing an item owned by the current user.
     */
    public function edit(Request $request, Item $item): View
    {
        abort_if($item->user_id !== $request->user()->id, 403);

        return $this->renderView('items.edit', 'backend.items.edit', [
            'item' => $item,
            'categories' => Item::CATEGORIES,
            'locations' => Item::LOCATIONS,
            'types' => Item::TYPES,
        ]);
    }

    /**
     * Update the specified item in storage.
     */
    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->validated();
        unset($data['photos']);

        if ($request->hasFile('photos')) {
            $this->deleteItemImages($item);
            $storedPhotos = [];
            foreach ($request->file('photos') as $file) {
                $storedPhotos[] = $file->store('items', 'public');
            }
            $data['photos'] = $storedPhotos;
            $data['image'] = $storedPhotos[0] ?? null;
        } elseif ($request->hasFile('image')) {
            $this->deleteItemImages($item);
            $path = $request->file('image')->store('items', 'public');
            $data['image'] = $path;
            $data['photos'] = [$path];
        }

        $item->update($data);

        return redirect()->route('items.show', $item)
            ->with('status', 'Laporan barang berhasil diperbarui.');
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(Request $request, Item $item): RedirectResponse
    {
        abort_if($item->user_id !== $request->user()->id, 403);

        $this->deleteItemImages($item);

        $item->delete();

        return redirect()->route('items.index')
            ->with('status', 'Laporan barang berhasil dihapus.');
    }

    /**
     * Delete all stored public images associated with an item.
     */
    private function deleteItemImages(Item $item): void
    {
        $paths = collect($item->photos ?? [])
            ->push($item->image)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($paths !== []) {
            Storage::disk('public')->delete($paths);
        }
    }
    
    /**
     * Render frontend Blade view when available, otherwise use backend fallback view.
     *
     * @param array<string, mixed> $data
     */
    private function renderView(string $primary, string $fallback, array $data = []): View
    {
        return view()->exists($primary) ? view($primary, $data) : view($fallback, $data);
    }
}
