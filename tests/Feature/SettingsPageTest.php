<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('settings.index'))->assertRedirect(route('login'));
    }

    public function test_settings_page_renders_with_all_notifications_on_by_default(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Pengaturan')
            ->assertSee('Status klaim')
            ->assertSee('Selalu aktif')
            ->assertSee($user->email)
            ->assertSee('Keluar dari SEEKLY?');

        foreach (User::NOTIFICATION_TYPES as $jenis) {
            $this->assertTrue($user->wantsNotification($jenis));
        }
    }

    public function test_unchecked_switch_is_saved_as_off(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('settings.update'), [
                'barang_ditemukan' => '1',
                'laporan_diarsipkan' => '1',
                // komentar_baru tidak dicentang, jadi tidak ikut terkirim
            ])
            ->assertRedirect(route('settings.index'))
            ->assertSessionHas('settings_saved', 'Notifikasi komentar baru tidak akan muncul lagi.');

        $user->refresh();
        $this->assertTrue($user->wantsNotification('barang_ditemukan'));
        $this->assertFalse($user->wantsNotification('komentar_baru'));
    }

    public function test_navbar_dropdown_links_to_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertSee(route('settings.index'), false);
    }
}
