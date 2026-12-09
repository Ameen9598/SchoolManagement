<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveApplication extends Model
{
    protected $fillable = [
        'school_id', 'applicant_type', 'student_id', 'staff_id', 'applied_by',
        'from_date', 'to_date', 'reason', 'status', 'reviewed_by', 'review_remarks',
    ];

    protected function casts(): array
    {
        return [
            'from_date' => 'date',
            'to_date' => 'date',
        ];
    }

    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function staff(): BelongsTo { return $this->belongsTo(StaffDetail::class, 'staff_id'); }
    public function applicant(): BelongsTo { return $this->belongsTo(User::class, 'applied_by'); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
}
