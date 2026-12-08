<?php

namespace App\Policies;

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;

class ClaimPolicy
{
    public function isVerifier(User $user): bool
    {
        return in_array(mb_strtolower((string) ($user->role ?? '')), ['admin', 'pj'], true);
    }

    public function create(User $user, Item $item): bool
    {
        if ($user->id === $item->user_id) {
            return false;
        }

        if ($item->type !== Item::TYPE_FOUND || $item->status !== Item::STATUS_OPEN) {
            return false;
        }

        if (method_exists($item, 'isExpired') && $item->isExpired()) {
            return false;
        }

        // Jika sudah ada klaim lain yang disetujui pada barang ini, tutup pengajuan klaim baru
        $hasApprovedClaim = $item->claims()
            ->whereIn('status', [Claim::STATUS_APPROVED, Claim::STATUS_PICKED_UP])
            ->exists();

        if ($hasApprovedClaim) {
            return false;
        }

        // Cegah duplikasi jika user masih punya klaim aktif (pending/approved);
        // Izinkan jika klaim sebelumnya ditolak ("Ajukan klaim lagi")
        $hasActiveUserClaim = $item->claims()
            ->where('user_id', $user->id)
            ->whereIn('status', [Claim::STATUS_PENDING, Claim::STATUS_APPROVED, Claim::STATUS_PICKED_UP])
            ->exists();

        return ! $hasActiveUserClaim;
    }

    public function view(User $user, Claim $claim): bool
    {
        return $user->id === $claim->user_id || $this->isVerifier($user);
    }

    public function cancel(User $user, Claim $claim): bool
    {
        return $user->id === $claim->user_id && $claim->status === Claim::STATUS_PENDING;
    }

    public function review(User $user, Claim $claim): bool
    {
        return $this->isVerifier($user);
    }

    public function viewProof(User $user, Claim $claim): bool
    {
        return $user->id === $claim->user_id || $this->isVerifier($user);
    }
}