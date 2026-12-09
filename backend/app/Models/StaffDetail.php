<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StaffDetail extends Model
{
    protected $fillable = [
        'school_id', 'user_id', 'employee_code', 'designation', 'department',
        'qualification', 'joining_date', 'biometric_id', 'phone', 'address', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function classAllotments(): HasMany
    {
        return $this->hasMany(ClassAlloted::class, 'staff_id');
    }

    public function subjectAllotments(): HasMany
    {
        return $this->hasMany(SubjectAlloted::class, 'staff_id');
    }
}
