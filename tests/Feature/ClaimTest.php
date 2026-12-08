<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClaimTest extends TestCase
{
    use RefreshDatabase;

    private function validClaimPayload(array $overrides = []): array
    {
        return array_merge([
            'answer' => 'Ada stiker logo FIK UPNVJ di bagian bawah.',
            'notes' => 'Tertinggal kemarin sore.',
            'contact_type' => 'whatsapp',
            'contact_value' => '081234567890',
            'agreement' => '1',
        ], $overrides);
    }

    public function test_full_claim_approval_and_pickup_flow_by_post_owner(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $otherClaimant = User::factory()->create();
        $outsider = User::factory()->create();

        $item = Item::factory()->for($owner)->found()->create([
            'verification_answer' => 'stiker logo FIK UPNVJ',
        ]);

        $this->actingAs($claimant)->get(route('claims.create', $item))->assertOk();

        $response = $this->actingAs($claimant)->post(
            route('claims.store', $item),
            $this->validClaimPayload([
                'proof_images' => [UploadedFile::fake()->image('bukti.jpg')],
            ])
        );

        $claim = Claim::where('item_id', $item->id)->where('user_id', $claimant->id)->firstOrFail();
        $response->assertRedirect(route('claims.show', $claim));
        $this->assertSame(Claim::STATUS_PENDING, $claim->status);
        $this->assertNotNull($claim->claim_code);
        $this->assertCount(1, $claim->all_proof_images);

        $this->actingAs($claimant)->get(route('claims.proof', [$claim, 0]))->assertOk();
        $this->actingAs($owner)->get(route('claims.proof', [$claim, 0]))->assertOk();
        $this->actingAs($outsider)->get(route('claims.proof', [$claim, 0]))->assertForbidden();

        $this->actingAs($claimant)
            ->post(route('claims.store', $item), $this->validClaimPayload())
            ->assertRedirect(route('items.show', $item))
            ->assertSessionHas('error');

        $otherClaim = Claim::factory()->for($item)->for($otherClaimant)->create([
            'status' => Claim::STATUS_PENDING,
        ]);

        $this->actingAs($claimant)->post(route('claims.approve', $claim))->assertForbidden();
        $this->actingAs($outsider)->post(route('claims.approve', $claim))->assertForbidden();

        $this->actingAs($owner)->post(route('claims.approve', $claim))->assertRedirect();
        $this->assertSame(Claim::STATUS_APPROVED, $claim->fresh()->status);
        $this->assertSame(Claim::STATUS_REJECTED, $otherClaim->fresh()->status);
        $this->assertSame(Item::STATUS_PENDING_PICKUP, $item->fresh()->status);

        $this->actingAs($claimant)->patch(route('claims.pickup', $claim))->assertForbidden();

        $this->actingAs($owner)->patch(route('claims.pickup', $claim))->assertRedirect();
        $this->assertSame(Claim::STATUS_PICKED_UP, $claim->fresh()->status);
        $this->assertNotNull($claim->fresh()->picked_up_at);
        $this->assertSame(Item::STATUS_RESOLVED, $item->fresh()->status);
    }

    public function test_claimant_can_cancel_pending_claim_and_max_attempts_is_enforced(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = Item::factory()->for($owner)->found()->create();

        $this->actingAs($claimant)->post(route('claims.store', $item), $this->validClaimPayload());
        $claim = Claim::firstOrFail();

        $this->actingAs($owner)->delete(route('claims.cancel', $claim))->assertForbidden();
        $this->actingAs($claimant)
            ->delete(route('claims.cancel', $claim))
            ->assertRedirect(route('items.show', $item));
        $this->assertDatabaseMissing('claims', ['id' => $claim->id]);

        Claim::factory()->count(Claim::MAX_ATTEMPTS)->for($item)->for($claimant)->create([
            'status' => Claim::STATUS_REJECTED,
        ]);

        $this->actingAs($claimant)
            ->get(route('claims.create', $item))
            ->assertRedirect(route('items.show', $item))
            ->assertSessionHas('error');
    }

    public function test_owner_can_reject_claim_and_mark_item_found(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = Item::factory()->for($owner)->found()->create();
        $claim = Claim::factory()->for($item)->for($claimant)->create();

        $this->actingAs($owner)
            ->post(route('claims.store', $item), $this->validClaimPayload())
            ->assertRedirect(route('items.show', $item))
            ->assertSessionHas('error');

        $this->actingAs($owner)
            ->post(route('claims.reject', $claim), ['rejection_reason' => 'Ciri tidak sesuai'])
            ->assertRedirect();
        $this->assertSame(Claim::STATUS_REJECTED, $claim->fresh()->status);
        $this->assertSame('Ciri tidak sesuai', $claim->fresh()->rejection_reason);

        $this->actingAs($claimant)->post(route('items.found', $item))->assertForbidden();

        $this->actingAs($owner)->post(route('items.found', $item))->assertRedirect();
        $this->assertSame(Item::STATUS_RESOLVED, $item->fresh()->status);

        $this->actingAs($claimant)
            ->post(route('claims.store', $item), $this->validClaimPayload())
            ->assertRedirect(route('items.show', $item))
            ->assertSessionHas('error');
    }
}