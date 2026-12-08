<?php

namespace App\Http\Controllers;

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
    public function create(Item $item): View
    {
        Gate::authorize('create', [Claim::class, $item]);

        $user = auth()->user();
        $defaultWhatsapp = $user->whatsapp ?? $user->phone ?? '';
        $defaultLine = $user->line_id ?? '';

        return view('claims.create', compact('item', 'defaultWhatsapp', 'defaultLine'));
    }

    public function store(Request $request, Item $item): RedirectResponse
    {
        Gate::authorize('create', [Claim::class, $item]);

        $validated = $request->validate([
            'answer' => ['required', 'string', 'min:2', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'contact_type' => ['required', 'in:whatsapp,line'],
            'contact_value' => ['required', 'string', 'min:3', 'max:100'],
            'proof_images' => ['nullable', 'array', 'max:3'],
            'proof_images.*' => ['image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'agreement' => ['accepted'],
        ], [
            'answer.required' => 'Jawaban pertanyaan verifikasi wajib diisi.',
            'contact_value.required' => 'Kontak WhatsApp atau ID LINE wajib diisi.',
            'proof_images.max' => 'Maksimal 3 foto bukti yang dapat diunggah.',
            'proof_images.*.mimes' => 'Format foto bukti harus JPG atau PNG.',
            'proof_images.*.max' => 'Ukuran setiap foto bukti maksimal 2 MB.',
            'agreement.accepted' => 'Centang pernyataan kepemilikan terlebih dahulu.',
        ]);

        $storedPaths = [];
        if ($request->hasFile('proof_images')) {
            foreach ($request->file('proof_images') as $file) {
                $storedPaths[] = $file->store('claim-proofs', 'local');
            }
        }

        $claim = DB::transaction(function () use ($validated, $storedPaths, $item): Claim {
            $claim = Claim::create([
                'item_id' => $item->id,
                'user_id' => auth()->id(),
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
            ->with('status', 'Klaim berhasil diajukan! Admin akan memeriksa jawaban dan buktimu.');
    }

    public function show(Claim $claim): View
    {
        Gate::authorize('view', $claim);

        $claim->load(['item.user', 'user', 'reviewer']);

        return view('claims.show', [
            'claim' => $claim,
            'item' => $claim->item,
        ]);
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

    public function approve(Claim $claim): RedirectResponse
    {
        Gate::authorize('review', $claim);

        if ($claim->status !== Claim::STATUS_PENDING) {
            return back()->with('error', 'Klaim ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($claim): void {
            $claim->update([
                'status' => Claim::STATUS_APPROVED,
                'claim_code' => $claim->claim_code ?: Claim::generateClaimCode($claim->id),
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            // Tolak otomatis klaim pending lain pada barang yang sama
            Claim::where('item_id', $claim->item_id)
                ->where('id', '!=', $claim->id)
                ->where('status', Claim::STATUS_PENDING)
                ->update([
                    'status' => Claim::STATUS_REJECTED,
                    'rejection_reason' => 'Barang telah diverifikasi dan disetujui untuk pemilik sah lainnya.',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                ]);

            $this->syncItemStatusSafely($claim->item, 'pending_pickup');
        });

        return back()->with('status', "Klaim {$claim->claim_code} disetujui. Pemilik dapat mengambil barang di PJ dengan membawa KTM.");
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
            'rejection_reason' => $validated['rejection_reason'] ?: 'Jawaban verifikasi tidak cocok dengan ciri yang disimpan penemu.',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Klaim telah ditolak.');
    }

    public function pickup(Claim $claim): RedirectResponse
    {
        Gate::authorize('review', $claim);

        if ($claim->status !== Claim::STATUS_APPROVED) {
            return back()->with('error', 'Hanya klaim berstatus disetujui yang dapat dikonfirmasi pengambilannya.');
        }

        DB::transaction(function () use ($claim): void {
            $claim->update([
                'status' => Claim::STATUS_PICKED_UP,
                'picked_up_at' => now(),
                'picked_up_by' => auth()->id(),
            ]);

            $this->syncItemStatusSafely($claim->item, Item::STATUS_CLOSED);
        });

        return back()->with('status', "Serah terima barang untuk klaim {$claim->claim_code} telah dicatat selesai.");
    }

    public function proof(Claim $claim, int $index = 0): StreamedResponse
    {
        Gate::authorize('viewProof', $claim);

        $images = $claim->all_proof_images;
        abort_unless(isset($images[$index]) && Storage::disk('local')->exists($images[$index]), 404);

        return Storage::disk('local')->response($images[$index]);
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

    /**
     * Update status tabel items milik Kenny secara aman tanpa memicu error ENUM.
     */
    private function syncItemStatusSafely(Item $item, string $targetStatus): void
    {
        try {
            $item->update(['status' => $targetStatus]);
        } catch (\Throwable) {
            // Jika kolom items.status memakai ENUM ketat sebelum Kenny menambahkan 'pending_pickup',
            // status klaim tetap terjaga via relasi claims() tanpa memicu SQL error.
        }
    }
}