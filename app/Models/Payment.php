<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'customer_id',
        'provider_id',
        'amount',
        'transaction_id',
        'payment_method',
        'status',
        'refund_status',
        'refund_amount',
        'refund_reason',
        'refunded_at',
        'payment_date',
        'payment_details',
        'notes',
        'currency',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'payment_details' => 'array',
        'payment_date' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    /**
     * Get the formatted amount in INR (₹)
     */
    public function getFormattedAmountAttribute()
    {
        return \App\Helpers\CurrencyHelper::formatINR($this->amount);
    }

    /**
     * Get the formatted refund amount in INR (₹)
     */
    public function getFormattedRefundAmountAttribute()
    {
        return $this->refund_amount ? \App\Helpers\CurrencyHelper::formatINR($this->refund_amount) : '₹0.00';
    }

    /**
     * Format amount in INR (₹) - Legacy method
     */
    public function formattedAmount()
    {
        return \App\Helpers\CurrencyHelper::formatINR($this->amount);
    }

    /**
     * Format refund amount in INR (₹)
     */
    public function formattedRefundAmount()
    {
        return $this->refund_amount ? \App\Helpers\CurrencyHelper::formatINR($this->refund_amount) : '₹0.00';
    }

    /**
     * Get the booking associated with the payment.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the customer associated with the payment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the provider associated with the payment.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'provider_id');
    }
}
