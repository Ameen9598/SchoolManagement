<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PtmSlot extends Model
{
    protected $fillable = [
        'school_id', 'staff_id', 'grade_id', 'meeting_date', 'start_time', 'end_time',
        'location', 'is_booked', 'booked_by_parent_id', 'student_id', 'notes',
    ];

    protected function casts(): array
    {
        return ['meeting_date' => 'date', 'is_booked' => 'boolean'];
    }

    public function staff(): BelongsTo { return $this->belongsTo(StaffDetail::class, 'staff_id'); }
    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
    public function parentUser(): BelongsTo { return $this->belongsTo(User::class, 'booked_by_parent_id'); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
}
