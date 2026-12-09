<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    protected $fillable = ['school_id', 'staff_id', 'month_year', 'gross_salary', 'deductions', 'net_salary', 'status', 'paid_at', 'payment_ref'];

    protected function casts(): array
    {
        return ['gross_salary' => 'decimal:2', 'deductions' => 'decimal:2', 'net_salary' => 'decimal:2', 'paid_at' => 'datetime'];
    }

    public function staff(): BelongsTo { return $this->belongsTo(StaffDetail::class, 'staff_id'); }
}
