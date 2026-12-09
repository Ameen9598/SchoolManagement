<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GpsLog extends Model
{
    protected $fillable = [
        'school_id', 'vehicle_id', 'device_imei', 'latitude', 'longitude', 'speed_kmh',
        'heading', 'ignition_on', 'geofence_status', 'recorded_at', 'raw_packet',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'speed_kmh' => 'float',
            'heading' => 'float',
            'ignition_on' => 'boolean',
            'recorded_at' => 'datetime',
        ];
    }

    public function vehicle(): BelongsTo { return $this->belongsTo(Vehicle::class); }
}
