<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassAlloted extends Model
{
    protected $fillable = [
        'school_id', 'staff_id', 'grade_id', 'section_id', 'academic_year', 'is_class_teacher',
    ];

    protected function casts(): array
    {
        return ['is_class_teacher' => 'boolean'];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(StaffDetail::class, 'staff_id');
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}
