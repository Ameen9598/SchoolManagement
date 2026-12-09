<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusRoute extends Model
{
    protected $fillable = [
        'school_id', 'vehicle_id', 'name', 'start_point', 'end_point', 'geofence_radius_meters', 'stops', 'is_active',
    ];

    protected function casts(): array
    {
        return ['stops' => 'array', 'is_active' => 'boolean'];
    }

    public function vehicle(): BelongsTo { return $this->belongsTo(Vehicle::class); }
    public function dropLocations(): HasMany { return $this->hasMany(StudentDropLocation::class); }
}
