<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ServiceCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'category_id');
    }

    public function providers()
    {
        return $this->hasMany(User::class, 'category_id')->where('role', 'provider');
    }

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
