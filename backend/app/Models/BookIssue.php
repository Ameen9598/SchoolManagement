<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookIssue extends Model
{
    protected $fillable = ['school_id', 'library_book_id', 'student_id', 'issued_at', 'due_date', 'returned_at', 'fine_amount', 'status'];

    protected function casts(): array
    {
        return ['issued_at' => 'date', 'due_date' => 'date', 'returned_at' => 'date', 'fine_amount' => 'decimal:2'];
    }

    public function book(): BelongsTo { return $this->belongsTo(LibraryBook::class, 'library_book_id'); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
}
