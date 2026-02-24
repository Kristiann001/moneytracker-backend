<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    protected static function booted()
    {
        static::created(function ($transaction) {
            $transaction->wallet->updateBalance();
        });

        static::updated(function ($transaction) {
            $transaction->wallet->updateBalance();
        });

        static::deleted(function ($transaction) {
            $transaction->wallet->updateBalance();
        });
    }
}
