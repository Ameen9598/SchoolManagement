<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryStructure extends Model
{
    protected $fillable = ['school_id', 'staff_id', 'basic_salary', 'allowances', 'deductions'];

    protected function casts(): array
    {
        return ['basic_salary' => 'decimal:2', 'allowances' => 'decimal:2', 'deductions' => 'decimal:2'];
    }

    public function staff(): BelongsTo { return $this->belongsTo(StaffDetail::class, 'staff_id'); }
}
