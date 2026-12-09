<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamSchedule extends Model
{
    protected $fillable = [
        'exam_id', 'subject_id', 'exam_date', 'start_time', 'end_time', 'max_marks', 'passing_marks', 'room_no',
    ];

    protected function casts(): array
    {
        return ['exam_date' => 'date'];
    }

    public function exam(): BelongsTo { return $this->belongsTo(Exam::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
}
