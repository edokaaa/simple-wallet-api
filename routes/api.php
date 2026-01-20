<?php

use App\Http\Controllers\TransferController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WalletController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('token')->group(function () {
    Route::post('/wallet', [WalletController::class, 'create']);
    Route::get('/wallet/summary/{wallet}', [WalletController::class, 'summary']);
    Route::post('/wallet/fund', [WalletController::class, 'fund']);
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw']);
    Route::delete('/wallet/{wallet}', [WalletController::class, 'delete']);

    Route::post('/transfer', [TransferController::class, 'transfer']);
    Route::get('/transfer/{reference}', [TransferController::class, 'show']);
    Route::get('/wallet/{wallet}/transfers', [TransferController::class, 'walletTransfers']);

    Route::get('/users', [UserController::class, 'getAllUsers']);
    Route::get('/users/{user}', [UserController::class, 'getUser']);
});

