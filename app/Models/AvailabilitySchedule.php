<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailabilitySchedule extends Model
{
    protected $fillable = [
        'user_id',
        'day_of_week',
        'start_time',
        'end_time',
        'is_available',
        'breaks',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'breaks' => 'array',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
