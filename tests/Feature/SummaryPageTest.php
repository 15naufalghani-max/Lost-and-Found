<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SummaryPageTest extends TestCase
{
    use RefreshDatabase;

    private function buatLaporan(User $user, string $judul, string $tipe, string $status = Item::STATUS_OPEN): Item
    {
        return Item::create([
            'user_id' => $user->id,
            'title' => $judul,
            'type' => $tipe,
            'category' => 'Kunci',
            'location' => 'Parkiran',
            'description' => 'Laporan contoh untuk tes.',
            'status' => $status,
            'event_at' => now()->subDay(),
            'expires_at' => now()->addDays(29),
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('summary.index'))->assertRedirect(route('login'));
    }

    public function test_user_only_sees_own_reports_and_tabs_filter_them(): void
    {
        $user = User::factory()->create();
        $orangLain = User::factory()->create();

        $this->buatLaporan($user, 'Dompet hitam milikku', Item::TYPE_LOST);
        $this->buatLaporan($user, 'Kunci motor temuanku', Item::TYPE_FOUND, Item::STATUS_RESOLVED);
        $this->buatLaporan($orangLain, 'Laptop orang lain', Item::TYPE_FOUND);

        $this->actingAs($user)->get(route('summary.index'))
            ->assertOk()
            ->assertSee('Laporan Saya')
            ->assertSee('Dompet hitam milikku')
            ->assertSee('Kunci motor temuanku')
            ->assertSee('Sudah dikembalikan')
            ->assertDontSee('Laptop orang lain');

        $this->actingAs($user)->get(route('summary.index', ['tipe' => 'lost']))
            ->assertOk()
            ->assertSee('Dompet hitam milikku')
            ->assertDontSee('Kunci motor temuanku');
    }

    public function test_empty_state_is_shown_when_user_has_no_reports(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('summary.index'))
            ->assertOk()
            ->assertSee('Kamu belum pernah melapor.');
    }
}
