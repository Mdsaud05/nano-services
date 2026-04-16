<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'profile_photo',
        'role',
        // Provider verification fields
        'is_verified',
        'admin_notes',
        'company_name',
        'hourly_rate',
        'is_available',
        'completed_jobs',
        'rating',
        // Provider profile fields
        'professional_title',
        'bio',
        'experience_years',
        'qualification',
        'working_hours_start',
        'working_hours_end',
        'city',
        'state',
        'service_areas',
        'certifications',
        'fb_link',
        'ig_link',
        'li_link',
        'tw_link',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_verified'       => 'boolean',
            'is_available'      => 'boolean',
            'hourly_rate'       => 'decimal:2',
            'rating'            => 'decimal:2',
        ];
    }

    /**
     * Normalize service_areas from any storage format into an array.
     */
    public function getServiceAreasAttribute($value): ?array
    {
        if (is_null($value)) return null;
        if (is_array($value)) return $value;
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) return $decoded;
        // Plain comma-separated string fallback
        return array_filter(array_map('trim', explode(',', $value)));
    }

    public function setServiceAreasAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['service_areas'] = json_encode(array_filter($value));
        } else {
            $this->attributes['service_areas'] = $value;
        }
    }

    /**
     * Normalize certifications from any storage format into an array.
     */
    public function getCertificationsAttribute($value): ?array
    {
        if (is_null($value)) return null;
        if (is_array($value)) return $value;
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) return $decoded;
        // Plain comma-separated string fallback
        return array_filter(array_map('trim', explode(',', $value)));
    }

    public function setCertificationsAttribute($value): void
    {
        if (is_array($value)) {
            $this->attributes['certifications'] = json_encode(array_filter($value));
        } else {
            $this->attributes['certifications'] = $value;
        }
    }

    // Relationships

    public function serviceRequests()
    {
        return $this->hasMany(\App\Models\ServiceRequest::class, 'customer_id');
    }

    public function providedServices()
    {
        return $this->hasMany(\App\Models\ServiceRequest::class, 'assigned_provider_id');
    }

    public function bookings()
    {
        return $this->hasMany(\App\Models\Booking::class, 'customer_id');
    }

    public function appointments()
    {
        return $this->hasMany(\App\Models\Booking::class, 'provider_id');
    }

    /**
     * Get the formatted hourly rate in INR (₹)
     */
    public function getFormattedHourlyRateAttribute()
    {
        return $this->hourly_rate ? \App\Helpers\CurrencyHelper::formatINR($this->hourly_rate) : null;
    }

    public function bankDetail()
    {
        return $this->hasOne(\App\Models\ProviderBankDetail::class, 'user_id');
    }

    public function availabilitySchedules()
    {
        return $this->hasMany(\App\Models\AvailabilitySchedule::class, 'user_id');
    }

    public function holidays()
    {
        return $this->hasMany(\App\Models\ProviderHoliday::class, 'user_id');
    }

    public function proposals()
    {
        return $this->hasMany(\App\Models\Proposal::class, 'provider_id');
    }

    public function payoutRequests()
    {
        return $this->hasMany(\App\Models\PayoutRequest::class, 'user_id');
    }

    public function givenReviews()
    {
        return $this->hasMany(\App\Models\Review::class, 'customer_id');
    }

    public function receivedReviews()
    {
        return $this->hasMany(\App\Models\Review::class, 'provider_id');
    }

    /**
     * Alias for receivedReviews to support generic 'reviews' relationship calls
     */
    public function reviews()
    {
        return $this->receivedReviews();
    }

    /**
     * Backward compatibility with code expecting a separate profile object
     */
    public function getProviderProfileAttribute()
    {
        return $this;
    }

    /**
     * Relationship to the service category
     */
    public function category()
    {
        return $this->belongsTo(\App\Models\ServiceCategory::class, 'category_id');
    }
}
