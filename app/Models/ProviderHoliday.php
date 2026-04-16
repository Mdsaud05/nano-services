<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderHoliday extends Model
{
    protected $fillable = [
        'user_id',
        'holiday_date',
        'reason',
        'is_recurring',
    ];

    protected $casts = [
        'holiday_date' => 'date',
        'is_recurring' => 'boolean',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
