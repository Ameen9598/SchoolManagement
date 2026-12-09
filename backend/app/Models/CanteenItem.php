<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CanteenItem extends Model
{
    protected $fillable = ['school_id', 'name', 'category', 'price', 'is_available'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'is_available' => 'boolean'];
    }
}
