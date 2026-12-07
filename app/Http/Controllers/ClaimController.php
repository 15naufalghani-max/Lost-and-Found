<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClaimRequest;
use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClaimController extends Controller
{
    public function create(Request $request, Item $item): RedirectResponse|View
    {
        if ($item->user_id === $request->user()->id) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Anda tidak dapat mengklaim laporan milik sendiri.');
        }

        if ($item->status !== Item::STATUS_OPEN || $item->isExpired()) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Barang ini sudah tidak menerima klaim.');
        }

        if ($item->type !== Item::TYPE_FOUND) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Klaim hanya dapat diajukan untuk barang temuan.');
        }

        $view = view()->exists('claims.create') ? 'claims.create' : 'backend.claims.create';

        return view($view, [
            'item' => $item->load('user'),
        ]);
    }

    public function store(StoreClaimRequest $request, Item $item): RedirectResponse
    {
        $user = $request->user();

        if ($item->user_id === $user->id) {
            return back()->with('error', 'Anda tidak dapat mengklaim laporan milik sendiri.');
        }

        if ($item->status !== Item::STATUS_OPEN || $item->isExpired()) {
            return back()->with('error', 'Barang ini sudah selesai atau kadaluwarsa.');
        }

        if ($item->type !== Item::TYPE_FOUND) {
            return back()->with('error', 'Klaim hanya dapat diajukan untuk barang temuan.');
        }

        $alreadyPending = $item->claims()
            ->where('user_id', $user->id)
            ->where('status', Claim::STATUS_PENDING)
            ->exists();

        if ($alreadyPending) {
            return back()->with('error', 'Anda sudah mengajukan klaim yang masih menunggu verifikasi untuk barang ini.');
        }

        $attempts = $item->claims()->where('user_id', $user->id)->count();
        if ($attempts >= Claim::MAX_ATTEMPTS) {
            return back()->with('error', 'Batas pengajuan klaim untuk barang ini sudah tercapai.');
        }

        $validated = $request->validated();
        $uploadedProof = $request->file('proof_image') ?? $request->file('proof_photo');
        $proofPath = $uploadedProof ? $uploadedProof->store('claims', 'local') : null;

        // Many-to-Many attach; status selalu pending (kecocokan jawaban hanya petunjuk bagi verifikator)
        $user->claimedItems()->attach($item->id, [
            'answer' => $validated['answer'],
            'notes' => $validated['notes'] ?? null,
            'proof_image' => $proofPath,
            'status' => Claim::STATUS_PENDING,
        ]);

        return redirect()->route('items.show', $item)
            ->with('status', 'Klaim berhasil diajukan dan sedang menunggu verifikasi.');
    }

    public function show(Claim $claim): View
    {
        $claim->load(['item.user', 'user']);
        Gate::authorize('view', $claim);

        $view = view()->exists('claims.show') ? 'claims.show' : 'backend.claims.show';

        return view($view, [
            'claim' => $claim,
            'isSecretMatch' => Claim::matchesSecretAnswer($claim->answer, $claim->item->verification_answer),
        ]);
    }

    public function adminIndex(Request $request): View
    {
        Gate::authorize('viewAnyAdmin', Claim::class);

        $statusFilter = $request->query('status', Claim::STATUS_PENDING);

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

        $view = view()->exists('admin.claims.index') ? 'admin.claims.index' : 'backend.claims.index';

        return view($view, [
            'claims' => $claims,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function approve(Claim $claim): RedirectResponse
    {
        Gate::authorize('review', $claim);

        $approved = DB::transaction(function () use ($claim) {
            $item = Item::whereKey($claim->item_id)->lockForUpdate()->firstOrFail();
            $fresh = Claim::whereKey($claim->id)->lockForUpdate()->firstOrFail();

            if ($fresh->status !== Claim::STATUS_PENDING || $item->status !== Item::STATUS_OPEN) {
                return false;
            }

            $fresh->update([
                'claim_code' => 'KLM-'.str_pad((string) $fresh->id, 4, '0', STR_PAD_LEFT),
                'status' => Claim::STATUS_APPROVED,
                'reviewed_at' => now(),
            ]);

            $this->resolveItemForClaim($item, $fresh);

            return true;
        });

        return $approved
            ? back()->with('status', 'Klaim disetujui! Kode pengambilan barang telah diterbitkan.')
            : back()->with('error', 'Klaim ini sudah diproses atau barang sudah selesai.');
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
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Klaim ditolak.');
    }

    public function markPickedUp(Claim $claim): RedirectResponse
    {
        Gate::authorize('pickup', $claim);

        $claim->update(['picked_up_at' => now()]);

        return back()->with('status', 'Penyerahan barang di PJ berhasil dikonfirmasi.');
    }

    public function cancel(Request $request, Claim $claim): RedirectResponse
    {
        Gate::authorize('cancel', $claim);

        if ($claim->proof_image) {
            Storage::disk('local')->delete($claim->proof_image);
        }

        $request->user()->claimedItems()
            ->wherePivot('id', $claim->id)
            ->detach($claim->item_id);

        return back()->with('status', 'Klaim berhasil dibatalkan.');
    }

    public function proof(Claim $claim): StreamedResponse
    {
        Gate::authorize('view', $claim);
        abort_if(! $claim->proof_image || ! Storage::disk('local')->exists($claim->proof_image), 404);

        return Storage::disk('local')->download(
            $claim->proof_image,
            'bukti-klaim-'.$claim->id.'.'.pathinfo($claim->proof_image, PATHINFO_EXTENSION)
        );
    }

    public function markFound(Item $item): RedirectResponse
    {
        Gate::authorize('markItemFound', $item);

        if ($item->status !== Item::STATUS_RESOLVED) {
            $item->update(['status' => Item::STATUS_RESOLVED]);
        }

        return back()->with('status', 'Barang berhasil ditandai sudah ditemukan / selesai.');
    }

    private function resolveItemForClaim(Item $item, Claim $approvedClaim): void
    {
        $item->update(['status' => Item::STATUS_RESOLVED]);

        $item->claims()
            ->where('id', '!=', $approvedClaim->id)
            ->where('status', Claim::STATUS_PENDING)
            ->update([
                'status' => Claim::STATUS_REJECTED,
                'rejection_reason' => 'Barang telah disetujui untuk pengklaim lain yang terverifikasi.',
                'reviewed_at' => now(),
            ]);
    }
}