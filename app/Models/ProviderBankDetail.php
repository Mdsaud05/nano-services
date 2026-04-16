<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderBankDetail extends Model
{
    protected $fillable = [
        'user_id',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'upi_id',
        'pan_number',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
