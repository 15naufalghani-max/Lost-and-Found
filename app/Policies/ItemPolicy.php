<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function update(User $user, Item $item): bool
    {
        return $user->id === $item->user_id;
    }

    public function delete(User $user, Item $item): bool
    {
        return $user->id === $item->user_id;
    }

    /**
     * Pemilik laporan atau Admin/PJ dapat menandai barang sudah ditemukan / selesai.
     */
    public function markItemFound(User $user, Item $item): bool
    {
        $isStaff = in_array(mb_strtolower((string) ($user->role ?? '')), ['admin', 'pj'], true);

        return $user->id === $item->user_id || $isStaff;
    }
}
