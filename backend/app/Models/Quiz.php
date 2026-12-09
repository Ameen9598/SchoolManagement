<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = ['school_id', 'grade_id', 'subject_id', 'staff_id', 'title', 'duration_minutes', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function questions(): HasMany { return $this->hasMany(QuizQuestion::class); }
    public function attempts(): HasMany { return $this->hasMany(QuizAttempt::class); }
}
