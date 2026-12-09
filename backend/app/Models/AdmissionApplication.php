<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdmissionApplication extends Model
{
    protected $fillable = [
        'school_id', 'grade_id', 'application_no', 'student_name', 'dob', 'gender',
        'parent_name', 'parent_email', 'parent_phone', 'previous_school', 'document_path', 'status', 'remarks',
    ];

    protected function casts(): array
    {
        return ['dob' => 'date'];
    }

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
}
