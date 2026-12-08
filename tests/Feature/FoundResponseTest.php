<?php

namespace Tests\Feature;

use App\Models\FoundResponse;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FoundResponseTest extends TestCase
{
    use RefreshDatabase;

    public function test_finder_can_submit_private_found_response_and_owner_can_claim_or_dismiss(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $owner = User::factory()->create();
        $finder = User::factory()->create();
        $stranger = User::factory()->create();

        $lostItem = Item::factory()->for($owner)->lost()->create(['title' => 'Dompet Kulit Hitam']);

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->actingAs($finder)
            ->post(route('found-responses.store', $lostItem), [
                'found_location' => 'Kantin FIK',
                'found_at' => now()->toDateString(),
                'description' => 'Dompet hitam lipat dua di meja pojok.',
                'photos' => [UploadedFile::fake()->createWithContent('dompet.png', $tinyPng)],
                'contact_type' => 'whatsapp',
                'contact_value' => '081234567890',
                'pj_confirmed' => '1',
            ])
            ->assertRedirect(route('items.show', $lostItem))
            ->assertSessionHas('found_sent', true);

        $responseRecord = FoundResponse::firstOrFail();
        $this->assertSame(FoundResponse::STATUS_PENDING, $responseRecord->status);
        Storage::disk('local')->assertExists($responseRecord->photos[0]);
        Storage::disk('public')->assertMissing($responseRecord->photos[0]);

        // Stranger cannot see or download private found response photos or act on it
        $this->actingAs($stranger)->get(route('found-responses.proof', [$responseRecord, 0]))->assertForbidden();
        $this->actingAs($stranger)->post(route('found-responses.claim', $responseRecord))->assertForbidden();
        $this->actingAs($stranger)->post(route('found-responses.dismiss', $responseRecord))->assertForbidden();

        // Owner sees Respons Found on item detail and private photo
        $this->actingAs($owner)->get(route('found-responses.proof', [$responseRecord, 0]))->assertOk();
        $this->actingAs($owner)->get(route('items.show', $lostItem))
            ->assertOk()
            ->assertSee('Respons Found')
            ->assertSee('Ini barangku, ajukan klaim');

        // Owner clicks "Ini barangku, ajukan klaim" -> creates linked found item & redirects to claims.create
        $claimAction = $this->actingAs($owner)->post(route('found-responses.claim', $responseRecord));
        $responseRecord->refresh();
        $this->assertSame(FoundResponse::STATUS_CLAIMED, $responseRecord->status);
        $this->assertNotNull($responseRecord->matched_item_id);
        $claimAction->assertRedirect(route('claims.create', $responseRecord->matched_item_id));
    }

    public function test_owner_can_dismiss_found_response(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create();
        $finder = User::factory()->create();
        $lostItem = Item::factory()->for($owner)->lost()->create();

        $resp = FoundResponse::create([
            'item_id' => $lostItem->id,
            'user_id' => $finder->id,
            'found_location' => 'Perpustakaan',
            'found_at' => now()->toDateString(),
            'description' => 'Barang mirip di dekat rak buku.',
            'photos' => [],
            'contact_type' => 'line',
            'contact_value' => 'finder_line',
            'pj_confirmed' => true,
            'status' => FoundResponse::STATUS_PENDING,
        ]);

        $this->actingAs($owner)
            ->post(route('found-responses.dismiss', $resp))
            ->assertRedirect();

        $this->assertSame(FoundResponse::STATUS_DISMISSED, $resp->fresh()->status);
    }
}
