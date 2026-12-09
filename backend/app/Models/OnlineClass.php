<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnlineClass extends Model
{
    protected $fillable = ['school_id', 'grade_id', 'section_id', 'subject_id', 'staff_id', 'title', 'meeting_url', 'platform', 'scheduled_at', 'duration_minutes'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
    public function section(): BelongsTo { return $this->belongsTo(Section::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function staff(): BelongsTo { return $this->belongsTo(StaffDetail::class, 'staff_id'); }
}
