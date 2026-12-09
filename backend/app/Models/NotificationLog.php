<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $fillable = ['school_id', 'user_id', 'channel', 'title', 'body', 'status', 'payload'];

    protected function casts(): array
    {
        return ['payload' => 'array'];
    }
}
