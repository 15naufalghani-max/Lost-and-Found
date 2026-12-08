<?php

namespace Tests\Unit;

use App\Models\Claim;
use App\Models\Comment;
use App\Models\FoundResponse;
use App\Models\Item;
use App\Models\User;
use App\Services\Matching\ItemSnapshot;
use Carbon\CarbonInterface;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_models_relationships_casts_and_item_snapshot_compatibility(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(MustVerifyEmail::class, $user);

        $item = Item::factory()->for($user)->found()->create();
        $comment = Comment::factory()->for($item)->for($user)->create();
        $claim = Claim::factory()->for($item)->for($user)->create();
        $foundResponse = FoundResponse::create([
            'item_id' => $item->id,
            'user_id' => $user->id,
            'found_location' => 'Lab Komputer FIK',
            'found_at' => now()->toDateString(),
            'description' => 'Ditemukan di dekat meja asisten.',
            'contact_type' => 'whatsapp',
            'contact_value' => '081234567890',
        ]);

        // Explicit $table, $primaryKey, and $timestamps on every model
        foreach ([
            [$user, 'users'],
            [$item, 'items'],
            [$comment, 'comments'],
            [$claim, 'claims'],
            [$foundResponse, 'found_responses'],
        ] as [$model, $expectedTable]) {
            $this->assertSame($expectedTable, $model->getTable());
            $this->assertSame('id', $model->getKeyName());
            $this->assertTrue($model->usesTimestamps());
        }

        $this->assertInstanceOf(CarbonInterface::class, $item->event_at);
        $this->assertInstanceOf(CarbonInterface::class, $foundResponse->found_at);
        $this->assertTrue($user->items->contains($item));
        $this->assertTrue($user->comments->contains($comment));
        $this->assertTrue($user->claims->contains($claim));
        $this->assertTrue($user->foundResponses->contains($foundResponse));
        $this->assertTrue($item->comments->contains($comment));
        $this->assertTrue($item->claims->contains($claim));
        $this->assertTrue($item->foundResponses->contains($foundResponse));
        $this->assertSame($user->id, $item->user->id);
        $this->assertSame($item->id, $comment->item->id);
        $this->assertSame($user->id, $comment->user->id);
        $this->assertSame($item->id, $claim->item->id);
        $this->assertSame($user->id, $claim->user->id);
        $this->assertSame($item->id, $foundResponse->item->id);
        $this->assertSame($user->id, $foundResponse->user->id);

        $snapshot = ItemSnapshot::from($item);
        $this->assertSame($item->id, $snapshot->id);
        $this->assertSame($item->title, $snapshot->title);
    }

    public function test_database_seeder_runs_cleanly_and_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);

        $counts = [User::count(), Item::count(), Comment::count(), Claim::count()];

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($counts, [User::count(), Item::count(), Comment::count(), Claim::count()]);
        $this->assertDatabaseHas('users', ['email' => '2510512027@mahasiswa.upnvj.ac.id', 'nim' => '2510512027']);
        $this->assertDatabaseHas('users', ['email' => 'dosen@dosen.upnvj.ac.id']);
        $this->assertGreaterThanOrEqual(40, Item::count());
    }
}
