<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceLog extends Model
{
    protected $fillable = [
        'school_id', 'device_serial', 'biometric_user_id', 'punched_at', 'punch_type', 'raw_payload', 'is_processed',
    ];

    protected function casts(): array
    {
        return [
            'punched_at' => 'datetime',
            'raw_payload' => 'array',
            'is_processed' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
