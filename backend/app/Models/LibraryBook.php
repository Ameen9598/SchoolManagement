<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBook extends Model
{
    protected $fillable = ['school_id', 'title', 'author', 'isbn', 'category', 'total_copies', 'available_copies'];
}
