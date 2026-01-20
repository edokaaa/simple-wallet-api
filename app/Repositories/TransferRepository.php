<?php

namespace App\Repositories;

use App\Models\Transfer;
use Illuminate\Database\Eloquent\Collection;

class TransferRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

public function create(array $data): Transfer
    {
        return Transfer::create($data);
    }

    public function findByReference(string $reference): Transfer
    {
        return Transfer::where('reference', $reference)
            ->with(['senderWallet.user', 'receiverWallet.user'])
            ->firstOrFail();
    }

    public function getByWalletId(int $walletId): Collection
    {
        return Transfer::where('sender_wallet_id', $walletId)
            ->orWhere('receiver_wallet_id', $walletId)
            ->latest()
            ->get();
    }    
}
