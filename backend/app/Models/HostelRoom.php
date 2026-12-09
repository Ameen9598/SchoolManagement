<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HostelRoom extends Model
{
    protected $fillable = ['school_id', 'hostel_name', 'room_number', 'capacity', 'occupied', 'monthly_fee'];

    protected function casts(): array
    {
        return ['monthly_fee' => 'decimal:2'];
    }
}
