<?php

namespace App\Repositories;

use App\Enums\TransactionTypes;
use App\Enums\TransferStatus;
use App\Models\Transaction;

class TransactionRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function create(array $data): Transaction
    {
        return Transaction::create($data);
    }

    public function getWalletTotals(int $walletId): array
    {
        $credit = Transaction::where('wallet_id', $walletId)
            ->where('status', TransferStatus::SUCCESS)
            ->whereIn('type', [TransactionTypes::CREDIT, TransactionTypes::TRANSFER_IN])
            ->sum('amount');

        $debit = Transaction::where('wallet_id', $walletId)
            ->where('status', TransferStatus::SUCCESS)
            ->whereIn('type', [TransactionTypes::DEBIT, TransactionTypes::TRANSFER_OUT])
            ->sum('amount');

        return [
            'credit' => (float) $credit,
            'debit' => (float) $debit,
            'balance' => (float) max(round($credit - $debit, 2, PHP_ROUND_HALF_DOWN), 0)
        ];
    }
}
