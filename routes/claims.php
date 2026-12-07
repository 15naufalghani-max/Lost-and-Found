<?php

use App\Http\Controllers\ClaimController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
    Route::delete('/claims/{claim}', [ClaimController::class, 'cancel'])->name('claims.cancel');
    Route::get('/claims/{claim}/proof', [ClaimController::class, 'proof'])->name('claims.proof');
    Route::patch('/claims/{claim}/pickup', [ClaimController::class, 'markPickedUp'])->name('claims.pickup');

    // Panel verifikasi Admin / PJ
    Route::get('/admin/claims', [ClaimController::class, 'adminIndex'])->name('admin.claims.index');
});