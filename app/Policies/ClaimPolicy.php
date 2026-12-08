<?php

namespace App\Policies;

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;

class ClaimPolicy
{
    public function isStaffVerifier(User $user): bool
    {
        return in_array(mb_strtolower((string) ($user->role ?? '')), ['admin', 'pj'], true);
    }

    public function canVerifyItem(User $user, Item $item): bool
    {
        return $user->id === $item->user_id || $this->isStaffVerifier($user);
    }

    public function viewAnyAdmin(User $user): bool
    {
        return $this->isStaffVerifier($user);
    }

    public function create(User $user, Item $item): bool
    {
        if ($user->id === $item->user_id) {
            return false;
        }

        if ($item->type !== Item::TYPE_FOUND || $item->status !== Item::STATUS_OPEN) {
            return false;
        }

        if ($item->isExpired()) {
            return false;
        }

        $hasApprovedClaim = $item->claims()
            ->whereIn('status', [Claim::STATUS_APPROVED, Claim::STATUS_PICKED_UP])
            ->exists();

        if ($hasApprovedClaim) {
            return false;
        }

        $userClaims = $item->claims()->where('user_id', $user->id)->get();

        if ($userClaims->count() >= Claim::MAX_ATTEMPTS) {
            return false;
        }

        $hasActiveUserClaim = $userClaims->contains(
            fn (Claim $c) => in_array($c->status, [
                Claim::STATUS_PENDING,
                Claim::STATUS_APPROVED,
                Claim::STATUS_PICKED_UP,
            ], true)
        );

        return ! $hasActiveUserClaim;
    }

    public function view(User $user, Claim $claim): bool
    {
        return $user->id === $claim->user_id || $this->review($user, $claim);
    }

    public function cancel(User $user, Claim $claim): bool
    {
        return $user->id === $claim->user_id && $claim->status === Claim::STATUS_PENDING;
    }

    /**
     * Verifikasi klaim dapat dilakukan oleh Pemilik Postingan Barang Temuan ATAU Admin/PJ.
     */
    public function review(User $user, Claim $claim): bool
    {
        return $this->canVerifyItem($user, $claim->item);
    }

    public function pickup(User $user, Claim $claim): bool
    {
        return $this->review($user, $claim)
            && $claim->status === Claim::STATUS_APPROVED
            && $claim->picked_up_at === null;
    }

    public function viewProof(User $user, Claim $claim): bool
    {
        return $user->id === $claim->user_id || $this->review($user, $claim);
    }

    public function markItemFound(User $user, Item $item): bool
    {
        return $this->canVerifyItem($user, $item);
    }
}