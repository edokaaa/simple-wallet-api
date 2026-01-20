<?php

namespace App\Services;

use App\Enums\TransactionTypes;
use App\Enums\TransferStatus;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Repositories\TransactionRepository;
use App\Repositories\WalletRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    protected $walletRepo;
    protected $transactionRepo;
    /**
     * Create a new class instance.
     */
    public function __construct(WalletRepository $walletRepo, TransactionRepository $transactionRepo)
    {
        $this->walletRepo = $walletRepo;
        $this->transactionRepo = $transactionRepo;
    }

    public  function createWallet(int $userId)
    {
        return $this->walletRepo->create($userId);
    }

    public function getWalletSummary(Wallet $wallet)
    {
        return $this->transactionRepo->getWalletTotals($wallet->id);
    }

    public function fundWallet($walletId, float $amount, string | null $description = null)
    {

        return DB::transaction(function () use ($walletId, $amount, $description) {
            $wallet = $this->walletRepo->findByIdForUpdate($walletId);
            $this->walletRepo->incrementBalance($wallet, $amount);

            return $this->transactionRepo->create([
                'wallet_id' => $wallet->id,
                'type' => TransactionTypes::CREDIT,
                'amount' => $amount,
                'reference' => Str::uuid(),
                'description' => $description ?? 'Wallet funding',
                'status' => TransferStatus::SUCCESS,

            ]);
        });
    }

    public function withdrawWallet($walletId, float $amount, string | null $description = null): Transaction
    {

        return DB::transaction(function () use ($walletId, $amount, $description) {
            $wallet = $this->walletRepo->findByIdForUpdate($walletId);

            $walletBalance = $this->walletRepo->getLedgerBalance($wallet);

            if ($walletBalance < $amount) {
                throw new Exception('Insufficient balance for transfer');
            }

            $wallet->decrement('balance', $amount);

            return Transaction::create([
                'wallet_id' => $wallet->id,
                'type' => TransactionTypes::DEBIT,
                'amount' => $amount,
                'reference' => Str::uuid(),
                'description' => $description ?? 'Wallet withdrawal',
                'status' => TransferStatus::SUCCESS,
            ]);
        });
    }

    public function deleteWallet(Wallet $wallet): void
    {
        $walletBalance = $this->walletRepo->getLedgerBalance($wallet);

        if ($walletBalance > 0) {
            throw new Exception('Wallet balance must be zero before deletion');
        }

        $this->walletRepo->delete($wallet);
    }
}
