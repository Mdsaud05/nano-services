<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutRequest extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'payout_method',
        'status',
        'processed_at',
        'admin_notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getFormattedAmountAttribute()
    {
        return $this->amount ? \App\Helpers\CurrencyHelper::formatINR($this->amount) : null;
    }
}
