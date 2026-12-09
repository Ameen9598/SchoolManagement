<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'school_id', 'title', 'description', 'event_date', 'start_time', 'end_time', 'location', 'audience',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }
}
