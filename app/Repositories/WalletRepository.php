<?php

namespace App\Repositories;

use App\Enums\TransactionTypes;
use App\Enums\TransferStatus;
use App\Models\Wallet;

class WalletRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function find($id)
    {
        return Wallet::find($id);
    }

    public function create(int $userId): Wallet
    {
        return Wallet::create([
            'user_id' => $userId,
            'balance' => 0,
        ]);
    }

    public function findByUserId(int $userId): ?Wallet
    {
        return Wallet::where('user_id', $userId)->first();
    }
    public function findByIdForUpdate(int $walletId): Wallet
    {
        return Wallet::where('id', $walletId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function incrementBalance(Wallet $wallet, float $amount): void
    {
        $wallet->increment('balance', $amount);
    }

    public function decrementBalance(Wallet $wallet, float $amount): void
    {
        $wallet->decrement('balance', $amount);
    }

    public function delete(Wallet $wallet): void
    {
        $wallet->delete();
    }

    public function getLedgerBalance(Wallet $wallet)
    {
        $totals = $wallet->transactions()
            ->where('status', TransferStatus::SUCCESS)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) AS total_credit,
                COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) AS total_debit
            ", [
                TransactionTypes::CREDIT,
                TransactionTypes::DEBIT,
            ])
            ->first();

        return (float) $totals->total_credit - (float) $totals->total_debit;
    }
}
