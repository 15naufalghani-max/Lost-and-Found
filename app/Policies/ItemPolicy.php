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
     * Hanya pemilik postingan yang dapat menandai barang sudah ditemukan / selesai.
     */
    public function markItemFound(User $user, Item $item): bool
    {
        return $user->id === $item->user_id;
    }
}
