<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClaimSeeder extends Seeder
{
    /**
     * Seed sample claims on found items.
     */
    public function run(): void
    {
        $users = User::orderBy('id')->get();
        $foundItems = Item::found()->orderBy('id')->get();

        if ($users->count() < 2 || $foundItems->isEmpty()) {
            return;
        }

        foreach ($foundItems->take(2) as $index => $item) {
            $claimant = $users->firstWhere('id', '!=', $item->user_id);
            if (! $claimant) {
                continue;
            }

            $claim = Claim::firstOrCreate(
                [
                    'item_id' => $item->id,
                    'user_id' => $claimant->id,
                ],
                [
                    'answer' => $index === 0
                        ? 'Ada stiker logo FIK UPNVJ dan stiker kucing putih di bagian bawah.'
                        : 'Gantungan bebek warna kuning dengan tulisan FIK 25.',
                    'contact_type' => 'whatsapp',
                    'contact_value' => '08123456789' . $index,
                    'proof_images' => [],
                    'status' => Claim::STATUS_PENDING,
                ]
            );

            if (! $claim->claim_code) {
                $claim->update(['claim_code' => Claim::generateClaimCode($claim->id)]);
            }
        }
    }
}
