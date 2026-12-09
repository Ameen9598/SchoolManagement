<?php

namespace App\Livewire\School;

use App\Models\BookIssue;
use App\Models\LibraryBook;
use App\Models\Student;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Library Management')]
class LibraryManager extends Component
{
    public string $title = '';
    public string $author = '';
    public string $category = 'General';
    public int $total_copies = 3;

    public ?int $issueBookId = null;
    public ?int $issueStudentId = null;

    public function addBook(): void
    {
        $this->validate(['title' => 'required|string', 'author' => 'required|string', 'total_copies' => 'required|integer|min:1']);
        LibraryBook::create([
            'school_id' => auth()->user()->school_id,
            'title' => $this->title,
            'author' => $this->author,
            'category' => $this->category,
            'total_copies' => $this->total_copies,
            'available_copies' => $this->total_copies,
        ]);
        $this->reset(['title', 'author']);
        session()->flash('status', 'Book added to catalog.');
    }

    public function issueBook(): void
    {
        $this->validate(['issueBookId' => 'required|exists:library_books,id', 'issueStudentId' => 'required|exists:students,id']);
        $book = LibraryBook::findOrFail($this->issueBookId);
        if ($book->available_copies < 1) {
            $this->addError('issueBookId', 'No copies available.');
            return;
        }
        $book->decrement('available_copies');
        BookIssue::create([
            'school_id' => auth()->user()->school_id,
            'library_book_id' => $book->id,
            'student_id' => $this->issueStudentId,
            'issued_at' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'status' => 'issued',
        ]);
        session()->flash('status', 'Book issued to student.');
    }

    public function returnBook(int $issueId): void
    {
        $issue = BookIssue::findOrFail($issueId);
        if ($issue->status === 'returned') return;

        $daysLate = max(0, now()->startOfDay()->diffInDays($issue->due_date, false) * -1);
        $fine = $daysLate * 5.00;
        $issue->update(['returned_at' => now()->toDateString(), 'fine_amount' => $fine, 'status' => 'returned']);
        $issue->book->increment('available_copies');
        session()->flash('status', 'Book returned.' . ($fine > 0 ? " Late fine: \${$fine}" : ''));
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.library-manager', [
            'books' => LibraryBook::where('school_id', $schoolId)->latest()->get(),
            'students' => Student::where('school_id', $schoolId)->where('status', 'active')->get(),
            'issues' => BookIssue::with(['book', 'student'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
