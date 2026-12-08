<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_and_register_routes_are_disabled(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Kenny Pandia',
            'email' => '2510512027@mahasiswa.upnvj.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertNotFound();
    }

    public function test_unverified_user_cannot_create_item_until_email_verified(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('items.create'))
            ->assertRedirect(route('verification.notice'));

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $this->actingAs($user)
            ->get($verificationUrl)
            ->assertRedirect(route('items.index'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        $this->actingAs($user->fresh())
            ->get(route('items.create'))
            ->assertOk();
    }

    public function test_login_and_logout_with_mahasiswa_and_dosen_emails(): void
    {
        $student = User::factory()->create([
            'email' => '2510512027@mahasiswa.upnvj.ac.id',
        ]);
        $dosen = User::factory()->create([
            'nim' => null,
            'email' => 'dosen.fik@dosen.upnvj.ac.id',
        ]);

        $this->post('/login', [
            'email' => 'salah@upnvj.ac.id',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => '2510512027@mahasiswa.upnvj.ac.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => '2510512027@mahasiswa.upnvj.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('items.index'));

        $this->assertAuthenticatedAs($student);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'dosen.fik@dosen.upnvj.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('items.index'));

        $this->assertAuthenticatedAs($dosen);
    }
}
