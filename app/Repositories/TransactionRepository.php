<?php

namespace App\Repositories;

use App\Enums\TransactionTypes;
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
            ->whereIn('type', [TransactionTypes::CREDIT, TransactionTypes::TRANSFER_IN])
            ->sum('amount');

        $debit = Transaction::where('wallet_id', $walletId)
            ->whereIn('type', [TransactionTypes::DEBIT, TransactionTypes::TRANSFER_OUT])
            ->sum('amount');

        return [
            'credit' => $credit,
            'debit' => $debit,
        ];
    }  
    
    public function getUserTransactions()
    {

    }
    
}
