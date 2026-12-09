<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiModule extends Model
{
    protected $fillable = [
        'school_id', 'attendance', 'live_tracking', 'fees', 'timetable', 'leave',
        'newsletter', 'homework', 'ptm', 'event', 'exam', 'report', 'drop_location', 'holiday',
    ];

    protected function casts(): array
    {
        return [
            'attendance' => 'boolean',
            'live_tracking' => 'boolean',
            'fees' => 'boolean',
            'timetable' => 'boolean',
            'leave' => 'boolean',
            'newsletter' => 'boolean',
            'homework' => 'boolean',
            'ptm' => 'boolean',
            'event' => 'boolean',
            'exam' => 'boolean',
            'report' => 'boolean',
            'drop_location' => 'boolean',
            'holiday' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
