<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceRequest extends Model
{
    protected $fillable = [
        'customer_id',
        'category_id',
        'title',
        'description',
        'budget_min',
        'budget_max',
        'location',
        'status',
        'preferred_date',
        'assigned_provider_id',
    ];

    protected $casts = [
        'preferred_date' => 'datetime',
        'budget_min'     => 'decimal:2',
        'budget_max'     => 'decimal:2',
    ];

    const STATUS_OPEN        = 'open';
    const STATUS_ASSIGNED    = 'assigned';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED   = 'completed';
    const STATUS_CANCELLED   = 'cancelled';

    const STATUSES = [
        self::STATUS_OPEN,
        self::STATUS_ASSIGNED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    // Relationships

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function assignedProvider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_provider_id');
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the formatted minimum budget in INR (₹)
     */
    public function getFormattedBudgetMinAttribute()
    {
        return $this->budget_min ? \App\Helpers\CurrencyHelper::formatINR($this->budget_min) : null;
    }

    /**
     * Get the formatted maximum budget in INR (₹)
     */
    public function getFormattedBudgetMaxAttribute()
    {
        return $this->budget_max ? \App\Helpers\CurrencyHelper::formatINR($this->budget_max) : null;
    }
}
