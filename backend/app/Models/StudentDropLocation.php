<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentDropLocation extends Model
{
    protected $fillable = [
        'school_id', 'student_id', 'bus_route_id', 'pickup_address', 'drop_address',
        'latitude', 'longitude', 'geofence_alert_enabled',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'geofence_alert_enabled' => 'boolean',
        ];
    }

    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function route(): BelongsTo { return $this->belongsTo(BusRoute::class, 'bus_route_id'); }
}
