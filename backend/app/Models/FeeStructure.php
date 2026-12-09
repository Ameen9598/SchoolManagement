<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeStructure extends Model
{
    protected $fillable = [
        'school_id', 'grade_id', 'title', 'amount', 'frequency', 'due_date', 'academic_year',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'due_date' => 'date'];
    }

    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
}
