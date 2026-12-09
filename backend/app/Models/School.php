<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class School extends Model
{
    protected $fillable = [
        'name', 'code', 'email', 'phone', 'address', 'city', 'state', 'logo',
        'subscription_package_id', 'subscription_expires_at', 'academic_year', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'subscription_expires_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPackage::class, 'subscription_package_id');
    }

    public function apiModule(): HasOne
    {
        return $this->hasOne(ApiModule::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(StaffDetail::class);
    }

    public function hardware(): HasMany
    {
        return $this->hasMany(HardwareInventory::class);
    }
}
