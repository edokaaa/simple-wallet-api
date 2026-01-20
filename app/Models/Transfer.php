<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_wallet_id',
        'receiver_wallet_id',
        'amount',
        'reference',
        'status',
    ];

    public function senderWallet()
    {
        return $this->belongsTo(Wallet::class, 'sender_wallet_id');
    }

    public function sender()
    {
        return $this->hasOneThrough(
        User::class,
        Wallet::class,
        'id',
        'id',
        'sender_wallet_id',
        'user_id'
    );
    }

    public function receiver()
    {
        return $this->hasOneThrough(
        User::class,
        Wallet::class,
        'id',
        'id',
        'receiver_wallet_id',
        'user_id'
    );
    }

    public function receiverWallet()
    {
        return $this->belongsTo(Wallet::class, 'receiver_wallet_id');
    }
}
