<?php

namespace App\Policies;

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;

class ClaimPolicy
{
    public function viewAnyAdmin(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function view(User $user, Claim $claim): bool
    {
        return $user->id === $claim->user_id
            || $this->review($user, $claim);
    }

    /**
     * Otorisasi verifikasi klaim (Approve / Reject / Pickup).
     *
     * SKEMA UTAMA (Aktif): Verifikasi Ganda (Pemilik Postingan Barang Temuan ATAU Admin/PJ).
     *
     * RANCANGAN BACKUP (Jika tim tidak sepakat verifikasi ganda, ganti isi return menjadi salah satu):
     * - Backup A (Hanya Pemilik Postingan):
     *   return $user->id === $claim->item->user_id;
     * - Backup B (Hanya Admin / Petugas PJ):
     *   return $this->isAdmin($user);
     */
    public function review(User $user, Claim $claim): bool
    {
        return $user->id === $claim->item->user_id
            || $this->isAdmin($user);
    }

    public function cancel(User $user, Claim $claim): bool
    {
        return $user->id === $claim->user_id
            && $claim->status === Claim::STATUS_PENDING;
    }

    public function pickup(User $user, Claim $claim): bool
    {
        return $this->review($user, $claim)
            && $claim->status === Claim::STATUS_APPROVED
            && $claim->picked_up_at === null;
    }

    public function markItemFound(User $user, Item $item): bool
    {
        return $user->id === $item->user_id
            || $this->isAdmin($user);
    }

    private function isAdmin(User $user): bool
    {
        return ($user->role ?? 'student') === 'admin';
    }
}