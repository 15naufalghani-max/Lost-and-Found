<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemShowViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_sees_found_and_edit_actions(): void
    {
        $owner = User::factory()->create();
        $item = Item::factory()->for($owner)->found()->create();

        $this->actingAs($owner)->get(route('items.show', $item))
            ->assertSee('Tandai Found / Selesai')
            ->assertSee(route('items.found', $item), false)
            ->assertSee(route('items.edit', $item), false);
    }

    public function test_page_has_no_leftover_placeholder_text(): void
    {
        $owner = User::factory()->create();
        $item = Item::factory()->for($owner)->found()->create();

        $this->actingAs($owner)->get(route('items.show', $item))
            ->assertDontSee('jangan diubah')
            ->assertDontSee('tidak berubah');
    }
}