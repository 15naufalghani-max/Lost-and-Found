<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman Pengaturan (Figma: "11 — Pengaturan").
 * Berisi pilihan notifikasi dan tombol keluar akun.
 */
class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        return view('settings.index', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $sebelumnya = collect(User::NOTIFICATION_TYPES)->mapWithKeys(fn ($jenis) => [$jenis => $user->wantsNotification($jenis)]);

        // Checkbox yang tidak dicentang tidak ikut terkirim, jadi dianggap mati.
        $pilihan = collect(User::NOTIFICATION_TYPES)->mapWithKeys(fn ($jenis) => [$jenis => $request->boolean($jenis)]);

        $user->forceFill(['notification_settings' => $pilihan->all()])->save();

        $judul = [
            'barang_ditemukan' => 'barang ditemukan',
            'laporan_diarsipkan' => 'pengumuman diarsipkan',
            'komentar_baru' => 'komentar baru',
        ];
        $dimatikan = $pilihan->filter(fn ($aktif, $jenis) => ! $aktif && $sebelumnya[$jenis])->keys()->map(fn ($j) => $judul[$j]);
        $dinyalakan = $pilihan->filter(fn ($aktif, $jenis) => $aktif && ! $sebelumnya[$jenis])->keys()->map(fn ($j) => $judul[$j]);

        $pesan = match (true) {
            $dimatikan->isNotEmpty() && $dinyalakan->isEmpty() => 'Notifikasi ' . $dimatikan->join(', ', ' dan ') . ' tidak akan muncul lagi.',
            $dinyalakan->isNotEmpty() && $dimatikan->isEmpty() => 'Notifikasi ' . $dinyalakan->join(', ', ' dan ') . ' akan muncul lagi.',
            default => 'Pilihan notifikasimu sudah diperbarui.',
        };

        return redirect()->route('settings.index')->with('settings_saved', $pesan);
    }
}
