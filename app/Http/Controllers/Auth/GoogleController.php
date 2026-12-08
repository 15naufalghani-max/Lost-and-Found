<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    // Kirim user ke halaman pilih akun Google.
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    // Google mengembalikan user ke sini.
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login Google dibatalkan atau gagal. Coba lagi.');
        }

        $email = strtolower($googleUser->getEmail());

        // Hanya email mahasiswa/dosen UPNVJ yang boleh masuk.
        if (! preg_match(User::CAMPUS_EMAIL_REGEX, $email)) {
            return redirect()->route('login')
                ->with('error', 'Gunakan email UPNVJ (@mahasiswa.upnvj.ac.id atau @dosen.upnvj.ac.id). Email pribadi tidak bisa dipakai.');
        }

        // Cari user berdasarkan email. Kalau belum ada, buat baru.
        // Kolom password wajib terisi, jadi diisi acak (password asli tetap diurus Google).
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'password' => Hash::make(Str::random(40)),
            ]
        );

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }
}