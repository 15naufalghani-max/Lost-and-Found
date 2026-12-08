<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClaimRequest;
use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClaimController extends Controller
{
    public function create(Request $request, Item $item): RedirectResponse|View
    {
        if (Gate::denies('create', [Claim::class, $item])) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Anda tidak dapat mengajukan klaim untuk barang ini saat ini.');
        }

        $user = $request->user();
        $defaultWhatsapp = (string) ($user->whatsapp ?? $user->phone ?? '');
        $defaultLine = (string) ($user->line_id ?? '');

        $view = view()->exists('claims.create') ? 'claims.create' : 'backend.claims.create';

        return view($view, [
            'item' => $item->load('user'),
            'defaultWhatsapp' => $defaultWhatsapp,
            'defaultLine' => $defaultLine,
        ]);
    }

    public function store(StoreClaimRequest $request, Item $item): RedirectResponse
    {
        if (Gate::denies('create', [Claim::class, $item])) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Barang ini tidak dapat diklaim atau Anda masih memiliki klaim aktif.');
        }

        $validated = $request->validated();

        $storedPaths = [];
        if ($request->hasFile('proof_images')) {
            foreach ($request->file('proof_images') as $file) {
                $storedPaths[] = $file->store('claim-proofs', 'local');
            }
        } elseif ($singleFile = ($request->file('proof_image') ?? $request->file('proof_photo'))) {
            $storedPaths[] = $singleFile->store('claim-proofs', 'local');
        }

        $claim = DB::transaction(function () use ($validated, $storedPaths, $item, $request): Claim {
            $claim = Claim::create([
                'item_id' => $item->id,
                'user_id' => $request->user()->id,
                'answer' => $validated['answer'],
                'notes' => $validated['notes'] ?? null,
                'contact_type' => $validated['contact_type'],
                'contact_value' => $validated['contact_value'],
                'proof_image' => $storedPaths[0] ?? null,
                'proof_images' => $storedPaths,
                'status' => Claim::STATUS_PENDING,
            ]);

            $claim->update([
                'claim_code' => Claim::generateClaimCode($claim->id),
            ]);

            return $claim;
        });

        return redirect()
            ->route('claims.show', $claim)
            ->with('status', 'Klaim berhasil diajukan! Pemilik laporan atau Admin/PJ akan memeriksa jawaban dan buktimu.');
    }

    public function show(Claim $claim): View
    {
        $claim->load(['item.user', 'user', 'reviewer']);
        Gate::authorize('view', $claim);

        $view = view()->exists('claims.show') ? 'claims.show' : 'backend.claims.show';

        return view($view, [
            'claim' => $claim,
            'item' => $claim->item,
            'isSecretMatch' => Claim::matchesSecretAnswer($claim->answer, $claim->item->verification_answer),
        ]);
    }

    public function adminIndex(Request $request): View
    {
        Gate::authorize('viewAnyAdmin', Claim::class);

        $statusFilter = (string) $request->query('status', Claim::STATUS_PENDING);

        $claims = Claim::with(['item.user', 'user'])
            ->when(in_array($statusFilter, Claim::STATUSES, true), fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $claims->getCollection()->transform(function (Claim $claim) {
            $claim->is_secret_match = Claim::matchesSecretAnswer(
                $claim->answer,
                $claim->item->verification_answer
            );

            return $claim;
        });

        $view = match (true) {
            view()->exists('admin.claims.index') => 'admin.claims.index',
            view()->exists('claims.index') => 'claims.index',
            default => 'backend.claims.index',
        };

        return view($view, [
            'claims' => $claims,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function approve(Claim $claim): RedirectResponse
    {
        Gate::authorize('review', $claim);

        $approved = DB::transaction(function () use ($claim): bool {
            $item = Item::whereKey($claim->item_id)->lockForUpdate()->firstOrFail();
            $fresh = Claim::whereKey($claim->id)->lockForUpdate()->firstOrFail();

            if ($fresh->status !== Claim::STATUS_PENDING || $item->status !== Item::STATUS_OPEN) {
                return false;
            }

            $fresh->update([
                'claim_code' => $fresh->claim_code ?: Claim::generateClaimCode($fresh->id),
                'status' => Claim::STATUS_APPROVED,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            Claim::where('item_id', $item->id)
                ->where('id', '!=', $fresh->id)
                ->where('status', Claim::STATUS_PENDING)
                ->update([
                    'status' => Claim::STATUS_REJECTED,
                    'rejection_reason' => 'Barang telah diverifikasi dan disetujui untuk pemilik sah lainnya.',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                ]);

            $item->update(['status' => Item::STATUS_PENDING_PICKUP]);

            return true;
        });

        return $approved
            ? back()->with('status', "Klaim {$claim->claim_code} disetujui! Pemilik dapat mengambil barang di PJ atau penemu dengan membawa KTM.")
            : back()->with('error', 'Klaim ini sudah diproses atau barang sudah dalam tahap pengambilan.');
    }

    public function reject(Request $request, Claim $claim): RedirectResponse
    {
        Gate::authorize('review', $claim);

        if ($claim->status !== Claim::STATUS_PENDING) {
            return back()->with('error', 'Klaim ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $claim->update([
            'status' => Claim::STATUS_REJECTED,
            'rejection_reason' => filled($validated['rejection_reason'] ?? null)
                ? $validated['rejection_reason']
                : 'Jawaban verifikasi belum sesuai dengan ciri barang yang disimpan.',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Klaim telah ditolak.');
    }

    public function pickup(Claim $claim): RedirectResponse
    {
        Gate::authorize('pickup', $claim);

        DB::transaction(function () use ($claim): void {
            $claim->update([
                'status' => Claim::STATUS_PICKED_UP,
                'picked_up_at' => now(),
                'picked_up_by' => auth()->id(),
            ]);

            $claim->item()->update(['status' => Item::STATUS_RESOLVED]);
        });

        return back()->with('status', "Serah terima barang untuk klaim {$claim->claim_code} telah dicatat selesai.");
    }

    public function markPickedUp(Claim $claim): RedirectResponse
    {
        return $this->pickup($claim);
    }

    public function cancel(Claim $claim): RedirectResponse
    {
        Gate::authorize('cancel', $claim);

        foreach ($claim->all_proof_images as $path) {
            Storage::disk('local')->delete($path);
        }

        $item = $claim->item;
        $claim->delete();

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Pengajuan klaim berhasil dibatalkan.');
    }

    public function proof(Claim $claim, int $index = 0): StreamedResponse
    {
        Gate::authorize('viewProof', $claim);

        $images = $claim->all_proof_images;
        abort_unless(isset($images[$index]) && Storage::disk('local')->exists($images[$index]), 404);

        return Storage::disk('local')->response($images[$index]);
    }

    public function markFound(Item $item): RedirectResponse
    {
        Gate::authorize('markItemFound', $item);

        if ($item->status !== Item::STATUS_RESOLVED) {
            $item->update(['status' => Item::STATUS_RESOLVED]);
        }

        return back()->with('status', 'Barang berhasil ditandai sudah ditemukan / selesai.');
    }

    public function dismissMatch(Item $item, Item $matchedItem): RedirectResponse
    {
        abort_unless(auth()->id() === $item->user_id, 403);

        if (Schema::hasTable('dismissed_item_matches')) {
            DB::table('dismissed_item_matches')->updateOrInsert(
                [
                    'user_id' => auth()->id(),
                    'lost_item_id' => $item->id,
                    'found_item_id' => $matchedItem->id,
                ],
                [
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        return back()->with('status', 'Rekomendasi barang disembunyikan dari daftar kecocokan.');
    }
}