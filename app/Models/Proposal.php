<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    protected $fillable = [
        'service_request_id',
        'provider_id',
        'proposed_price',
        'estimated_days',
        'message',
        'notes',
        'status',
    ];

    protected $casts = [
        'proposed_price' => 'decimal:2',
    ];

    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function getFormattedProposedPriceAttribute()
    {
        return $this->proposed_price ? \App\Helpers\CurrencyHelper::formatINR($this->proposed_price) : null;
    }
}
