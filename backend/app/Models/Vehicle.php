<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vehicle extends Model
{
    protected $fillable = [
        'school_id', 'vehicle_number', 'model', 'capacity', 'driver_name', 'driver_phone', 'gps_device_imei', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function routes(): HasMany { return $this->hasMany(BusRoute::class); }
    public function gpsLogs(): HasMany { return $this->hasMany(GpsLog::class); }
    public function latestGps(): HasOne { return $this->hasOne(GpsLog::class)->latestOfMany('recorded_at'); }
}
