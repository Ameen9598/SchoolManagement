<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $fillable = [
        'school_id', 'parent_user_id', 'grade_id', 'section_id', 'admission_no', 'roll_no',
        'name', 'dob', 'gender', 'blood_group', 'biometric_id', 'parent_name',
        'parent_phone', 'parent_email', 'address', 'status', 'academic_year',
    ];

    protected function casts(): array
    {
        return ['dob' => 'date'];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function parentUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(StudentStatusLog::class);
    }

    public function dropLocation(): HasOne
    {
        return $this->hasOne(StudentDropLocation::class);
    }

    public function fees(): HasMany
    {
        return $this->hasMany(StudentFee::class);
    }
}
