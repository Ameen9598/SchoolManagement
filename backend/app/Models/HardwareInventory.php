<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HardwareInventory extends Model
{
    protected $fillable = [
        'school_id', 'device_type', 'serial_number', 'imei_or_sim', 'model_name', 'status', 'assigned_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
