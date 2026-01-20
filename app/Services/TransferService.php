<?php

namespace App\Services;

use App\Enums\TransactionTypes;
use App\Enums\TransferStatus;
use App\Models\Transfer;
use App\Models\Wallet;
use App\Repositories\TransactionRepository;
use App\Repositories\TransferRepository;
use App\Repositories\WalletRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransferService
{
    protected $walletRepo;
    protected $transactionRepo;
    protected $transferRepo;
    /**
     * Create a new class instance.
     */
    public function __construct(WalletRepository $walletRepo, TransactionRepository $transactionRepo, TransferRepository $transferRepo)
    {
        $this->walletRepo = $walletRepo;
        $this->transactionRepo = $transactionRepo;
        $this->transferRepo = $transferRepo;
    }

    public function initiateTransfer(
        int $senderWalletId,
        int $receiverWalletId,
        float $amount,
        string | null $description = null
    ): Transfer {
        if ($senderWalletId === $receiverWalletId) {
            throw new Exception('Sender and receiver wallets must be different');
        }

        return DB::transaction(function () use ($senderWalletId, $receiverWalletId, $amount, $description) {

            $senderWallet = $this->walletRepo->findByIdForUpdate($senderWalletId);

            $receiverWallet = $this->walletRepo->findByIdForUpdate($receiverWalletId);

            $senderWalletBalance = $this->walletRepo->getLedgerBalance($senderWallet);

            if ($senderWalletBalance < $amount) {
                throw new Exception('Insufficient balance for transfer');
            }

            // Debit sender
            $this->walletRepo->decrementBalance($senderWallet, $amount);

            // create debit transaction
            $this->transactionRepo->create([
                'wallet_id' => $senderWallet->id,
                'type' => TransactionTypes::TRANSFER_OUT,
                'amount' => $amount,
                'reference' => Str::uuid(),
                'description' => $description ?? 'Transfer to wallet #' . $receiverWallet->id,
                'status' => TransferStatus::SUCCESS,

            ]);

            // Credit receiver
            $this->walletRepo->incrementBalance($receiverWallet, $amount);

            // create credit transaction
            $this->transactionRepo->create([
                'wallet_id' => $receiverWallet->id,
                'type' => TransactionTypes::TRANSFER_IN,
                'amount' => $amount,
                'reference' => Str::uuid(),
                'description' => $description ?? 'Transfer from wallet #' . $senderWallet->id,
                'status' => TransferStatus::SUCCESS,
            ]);

            return $this->transferRepo->create([
                'sender_wallet_id' => $senderWallet->id,
                'receiver_wallet_id' => $receiverWallet->id,
                'amount' => $amount,
                'reference' => Str::uuid(),
                'status' => TransferStatus::SUCCESS,
            ]);
        });
    }

    public function getTransferByReference(string $reference): Transfer
    {
        return $this->transferRepo->findByReference($reference);
    }

    public function getWalletTransfers(Wallet $wallet)
    {
        return $this->transferRepo->getByWalletId($wallet->id);
    }
}
