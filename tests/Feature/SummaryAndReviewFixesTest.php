<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SummaryAndReviewFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_summary_page_renders_eloquent_aggregates(): void
    {
        $this->seed(DatabaseSeeder::class);

        $count = Item::count();
        $avgFormatted = 'Rp ' . number_format((float) Item::avg('estimated_value'), 0, ',', '.');
        $minFormatted = 'Rp ' . number_format((float) Item::min('estimated_value'), 0, ',', '.');
        $maxFormatted = 'Rp ' . number_format((float) Item::max('estimated_value'), 0, ',', '.');

        $this->actingAs(User::first())
            ->get(route('summary.index'))
            ->assertOk()
            ->assertSee((string) $count)
            ->assertSee($avgFormatted)
            ->assertSee($minFormatted)
            ->assertSee($maxFormatted);
    }

    public function test_seeded_demo_user_can_log_in_and_browse_pages_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/login', [
            'email' => 'dosen@dosen.upnvj.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('home'));

        $this->get(route('home'))->assertOk();
        $this->get(route('items.index'))->assertOk();
        $this->get(route('summary.index'))->assertOk();
        $this->get(route('profile.index'))->assertOk();
        $this->get(route('settings.index'))->assertOk();
    }

    public function test_non_owner_cannot_mark_item_found_even_with_legacy_admin_role(): void
    {
        $owner = User::factory()->create();
        $nonOwnerWithAdminRole = User::factory()->create(['role' => 'admin']);
        $item = Item::factory()->for($owner)->lost()->create();

        $this->assertFalse($nonOwnerWithAdminRole->isStaffVerifier());

        $this->actingAs($nonOwnerWithAdminRole)
            ->post(route('items.found', $item))
            ->assertForbidden();

        $this->actingAs($owner)
            ->post(route('items.found', $item))
            ->assertRedirect();

        $this->assertSame(Item::STATUS_RESOLVED, $item->fresh()->status);
    }
}
