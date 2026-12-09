<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = [
        'school_id', 'grade_id', 'name', 'academic_year', 'start_date', 'end_date', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
    public function schedules(): HasMany { return $this->hasMany(ExamSchedule::class); }
    public function reports(): HasMany { return $this->hasMany(ProgressReport::class); }
}
