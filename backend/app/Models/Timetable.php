<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Timetable extends Model
{
    protected $fillable = [
        'school_id', 'grade_id', 'section_id', 'subject_id', 'staff_id',
        'day_of_week', 'period', 'start_time', 'end_time', 'room_no',
    ];

    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
    public function section(): BelongsTo { return $this->belongsTo(Section::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function staff(): BelongsTo { return $this->belongsTo(StaffDetail::class, 'staff_id'); }
}
