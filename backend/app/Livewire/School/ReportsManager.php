<?php

namespace App\Livewire\School;

use App\Models\Exam;
use App\Models\ProgressReport;
use App\Models\Student;
use App\Models\Subject;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Progress Reports')]
class ReportsManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $exam_id = null;
    public ?int $student_id = null;
    public ?int $subject_id = null;
    public string $marks_obtained = '';
    public string $max_marks = '100';
    public string $grade_letter = 'A';
    public string $remarks = '';

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'exam_id' => 'required|exists:exams,id',
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks_obtained' => 'required|numeric|min:0',
            'max_marks' => 'required|numeric|min:1',
        ]);

        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'exam_id' => $this->exam_id,
            'student_id' => $this->student_id,
            'subject_id' => $this->subject_id,
            'marks_obtained' => $this->marks_obtained,
            'max_marks' => $this->max_marks,
            'grade_letter' => $this->grade_letter,
            'remarks' => $this->remarks,
        ];

        if ($this->editingId) {
            ProgressReport::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Progress report updated.');
        } else {
            ProgressReport::create($payload);
            session()->flash('status', 'Progress report added.');
        }

        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $r = ProgressReport::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $r->id;
        $this->exam_id = $r->exam_id;
        $this->student_id = $r->student_id;
        $this->subject_id = $r->subject_id;
        $this->marks_obtained = (string) $r->marks_obtained;
        $this->max_marks = (string) $r->max_marks;
        $this->grade_letter = $r->grade_letter ?? 'A';
        $this->remarks = $r->remarks ?? '';
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        ProgressReport::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        if ($this->editingId === $id) $this->cancelEdit();
        session()->flash('status', 'Progress report deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'exam_id', 'student_id', 'subject_id', 'marks_obtained', 'remarks']);
        $this->max_marks = '100';
        $this->grade_letter = 'A';
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.reports-manager', [
            'exams' => Exam::where('school_id', $schoolId)->latest()->get(),
            'students' => Student::where('school_id', $schoolId)->where('status', 'active')->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'reports' => ProgressReport::with(['exam', 'student', 'subject'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
