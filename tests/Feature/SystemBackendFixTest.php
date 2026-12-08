<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SystemBackendFixTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_store_accepts_frontend_field_aliases_and_multiple_photos(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $response = $this->actingAs($user)->post(route('items.store'), [
            'name' => 'Headphone Sony Hitam',
            'type' => Item::TYPE_FOUND,
            'category' => 'Elektronik',
            'location' => 'Perpustakaan',
            'location_detail' => 'Lantai 2 dekat jendela',
            'occurred_at' => now()->subDay()->toDateString(),
            'description' => 'Ditemukan headphone warna hitam lengkap dengan pouch.',
            'contact_type' => 'whatsapp',
            'contact_value' => '081234567890',
            'photos' => [
                UploadedFile::fake()->createWithContent('foto1.png', $tinyPng),
                UploadedFile::fake()->createWithContent('foto2.png', $tinyPng),
            ],
        ]);

        $item = Item::first();
        $this->assertNotNull($item);
        $response->assertRedirect(route('items.show', $item));

        $this->assertSame('Headphone Sony Hitam', $item->title);
        $this->assertSame('Headphone Sony Hitam', $item->name);
        $this->assertSame('Lantai 2 dekat jendela', $item->location_detail);
        $this->assertSame('whatsapp', $item->contact_type);
        $this->assertSame('081234567890', $item->contact_value);
        $this->assertNotNull($item->occurred_at);
        $this->assertCount(2, $item->photos);
        $this->assertSame($item->photos[0], $item->image);
        $this->assertSame($item->image, $item->image_path);

        foreach ($item->photos as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_item_scope_filter_supports_tab_multi_category_and_date_range(): void
    {
        $elektronik = Item::factory()->found()->create([
            'title' => 'Mouse Logitech',
            'category' => 'Elektronik',
            'event_at' => now()->subDays(2),
        ]);

        $kunci = Item::factory()->found()->create([
            'title' => 'Kunci Motor Beat',
            'category' => 'Kunci',
            'event_at' => now()->subDays(5),
        ]);

        $hilang = Item::factory()->lost()->create([
            'title' => 'Dompet Coklat',
            'category' => 'Dompet & Tas',
            'event_at' => now()->subDays(2),
        ]);

        $foundIds = Item::filter([
            'tab' => 'found',
            'category' => ['Elektronik', 'Kunci'],
        ])->pluck('id')->all();

        $this->assertEqualsCanonicalizing([$elektronik->id, $kunci->id], $foundIds);
        $this->assertNotContains($hilang->id, $foundIds);

        $recentIds = Item::filter([
            'tab' => 'found',
            'date_from' => now()->subDays(3)->toDateString(),
            'date_to' => now()->toDateString(),
        ])->pluck('id')->all();

        $this->assertSame([$elektronik->id], $recentIds);
    }

    public function test_only_owner_can_mark_item_found(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();

        $item = Item::factory()->for($owner)->lost()->create();

        $this->actingAs($stranger)
            ->post(route('items.found', $item))
            ->assertForbidden();

        $this->actingAs($owner)
            ->post(route('items.found', $item))
            ->assertRedirect();
        $this->assertSame(Item::STATUS_RESOLVED, $item->fresh()->status);
    }

    public function test_verified_user_can_update_profile_and_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $other = User::factory()->create(['username' => 'taken_user']);
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Kenny Pandia',
                'username' => '@taken_user',
                'whatsapp' => '12345',
            ])
            ->assertSessionHasErrors(['username', 'whatsapp']);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Kenny Pandia',
                'username' => '@kenny_fik',
                'whatsapp' => '0812-3456-7890',
                'line_id' => 'kenny.line',
                'avatar' => UploadedFile::fake()->createWithContent('avatar.png', $tinyPng),
            ])
            ->assertRedirect(route('profile.index'))
            ->assertSessionHas('status');

        $fresh = $user->fresh();
        $this->assertSame('Kenny Pandia', $fresh->name);
        $this->assertSame('kenny_fik', $fresh->username);
        $this->assertSame('081234567890', $fresh->whatsapp);
        $this->assertSame('kenny.line', $fresh->line_id);
        $this->assertNotNull($fresh->avatar);
        Storage::disk('public')->assertExists($fresh->avatar);
        $this->assertNotSame($other->username, $fresh->username);
    }

    public function test_user_seeder_creates_40_users_with_sso_team_and_password_demo_accounts(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);

        $this->assertDatabaseCount('users', 40);
        // 6 akun tim login via Google SSO (tanpa password), 34 akun demo login via email + kata sandi.
        $this->assertSame(6, User::whereNull('password')->count());
        $this->assertSame(34, User::whereNotNull('password')->count());
        $this->assertNull(User::where('nim', '2510512027')->value('password'));
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('password', User::where('email', 'dosen@dosen.upnvj.ac.id')->value('password')));
        $this->assertSame(0, User::where('role', 'admin')->count());
        $this->assertSame(0, User::where('role', 'pj')->count());
    }

    public function test_demo_account_can_log_in_with_password_against_users_table(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);

        $this->post('/login', [
            'email' => 'dosen@dosen.upnvj.ac.id',
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticatedAs(User::where('email', 'dosen@dosen.upnvj.ac.id')->first());
    }

    public function test_item_seeder_inserts_at_least_40_items_and_is_idempotent(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\ItemSeeder::class);
        $first = Item::count();

        $this->seed(\Database\Seeders\ItemSeeder::class);

        $this->assertGreaterThanOrEqual(40, $first);
        $this->assertSame($first, Item::count());
        $this->assertSame(0, Item::whereNull('estimated_value')->count());
    }
}
