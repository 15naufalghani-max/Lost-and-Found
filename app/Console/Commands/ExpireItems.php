<?php

namespace App\Console\Commands;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Console\Command;

class ExpireItems extends Command
{
    protected $signature = 'items:expire';

    protected $description = 'Tandai laporan barang yang melewati batas waktu sebagai expired';

    public function handle(): int
    {
        $count = Item::expireOverdue();

        $closedClaims = Claim::query()
            ->where('status', Claim::STATUS_PENDING)
            ->whereHas('item', fn ($q) => $q->where('status', Item::STATUS_EXPIRED))
            ->update([
                'status' => Claim::STATUS_REJECTED,
                'rejection_reason' => 'Laporan barang telah melewati batas waktu aktif (expired).',
                'reviewed_at' => now(),
            ]);

        $this->info("Berhasil menandai {$count} laporan kadaluwarsa dan menutup {$closedClaims} klaim tertunda.");

        return self::SUCCESS;
    }
}