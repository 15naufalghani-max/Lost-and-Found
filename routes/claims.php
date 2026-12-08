<?php

use App\Http\Controllers\ClaimController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    // Pengajuan & pelacakan klaim
    Route::get('/items/{item}/claims/create', [ClaimController::class, 'create'])->name('claims.create');
    Route::post('/items/{item}/claims', [ClaimController::class, 'store'])
        ->name('claims.store')
        ->middleware('throttle:10,1');
    Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
    Route::delete('/claims/{claim}', [ClaimController::class, 'cancel'])->name('claims.cancel');

    // Verifikasi & serah terima (Pemilik Postingan atau Admin/PJ)
    Route::match(['post', 'patch'], '/claims/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
    Route::match(['post', 'patch'], '/claims/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');
    Route::patch('/claims/{claim}/pickup', [ClaimController::class, 'pickup'])->name('claims.pickup');

    // Bukti privat multi-foto (index 0, 1, 2)
    Route::get('/claims/{claim}/proof/{index?}', [ClaimController::class, 'proof'])
        ->whereNumber('index')
        ->name('claims.proof');

    // Sembunyikan rekomendasi Smart Matching ("Tidak sesuai")
    Route::post('/items/{item}/matches/{matchedItem}/dismiss', [ClaimController::class, 'dismissMatch'])
        ->name('matches.dismiss');

    // Panel verifikasi Admin / PJ
    Route::get('/admin/claims', [ClaimController::class, 'adminIndex'])->name('admin.claims.index');
});