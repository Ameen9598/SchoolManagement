<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Homework extends Model
{
    protected $table = 'homeworks';

    protected $fillable = [
        'school_id', 'grade_id', 'section_id', 'subject_id', 'staff_id',
        'title', 'description', 'due_date', 'attachment_url', 'notify_parents',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'notify_parents' => 'boolean',
        ];
    }

    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
    public function section(): BelongsTo { return $this->belongsTo(Section::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function staff(): BelongsTo { return $this->belongsTo(StaffDetail::class, 'staff_id'); }
}
