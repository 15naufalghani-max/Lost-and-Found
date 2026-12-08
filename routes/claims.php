<?php

use App\Http\Controllers\ClaimController;
use App\Http\Controllers\FoundResponseController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    // Pengajuan & pelacakan klaim
    Route::get('/items/{item}/claims/create', [ClaimController::class, 'create'])->name('claims.create');
    Route::post('/items/{item}/claims', [ClaimController::class, 'store'])
        ->name('claims.store')
        ->middleware('throttle:10,1');
    Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
    Route::delete('/claims/{claim}', [ClaimController::class, 'cancel'])->name('claims.cancel');

    // Verifikasi & serah terima klaim (hanya pemilik postingan barang temuan)
    Route::match(['post', 'patch'], '/claims/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
    Route::match(['post', 'patch'], '/claims/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');
    Route::patch('/claims/{claim}/pickup', [ClaimController::class, 'pickup'])->name('claims.pickup');

    // Bukti privat multi-foto klaim (index 0, 1, 2)
    Route::get('/claims/{claim}/proof/{index?}', [ClaimController::class, 'proof'])
        ->whereNumber('index')
        ->name('claims.proof');

    // Respons Found ("Saya Menemukan Barang Ini") pada pengumuman kehilangan
    Route::post('/items/{item}/found-responses', [FoundResponseController::class, 'store'])
        ->name('found-responses.store')
        ->middleware('throttle:10,1');
    Route::get('/found-responses/{foundResponse}/proof/{index?}', [FoundResponseController::class, 'proof'])
        ->whereNumber('index')
        ->name('found-responses.proof');
    Route::post('/found-responses/{foundResponse}/claim', [FoundResponseController::class, 'claim'])
        ->name('found-responses.claim');
    Route::post('/found-responses/{foundResponse}/dismiss', [FoundResponseController::class, 'dismiss'])
        ->name('found-responses.dismiss');

    // Sembunyikan rekomendasi Smart Matching ("Tidak sesuai")
    Route::post('/items/{item}/matches/{matchedItem}/dismiss', [ClaimController::class, 'dismissMatch'])
        ->name('matches.dismiss');
});
