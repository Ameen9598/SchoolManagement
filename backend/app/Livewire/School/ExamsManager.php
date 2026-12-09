<?php

namespace App\Livewire\School;

use App\Livewire\Concerns\HasQuickMasters;
use App\Models\Exam;
use App\Models\Grade;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Exams Management')]
class ExamsManager extends Component
{
    use HasQuickMasters;

    public bool $showExamModal = false;
    public ?int $editingExamId = null;
    public ?int $grade_id = null;
    public string $name = '';
    public string $start_date = '';
    public string $end_date = '';
    public bool $is_published = true;

    public function mount(): void
    {
        $this->start_date = now()->addDays(7)->toDateString();
        $this->end_date = now()->addDays(12)->toDateString();
    }

    public function saveExam(): void
    {
        $this->validate([
            'grade_id' => 'required|exists:grades,id',
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'grade_id' => $this->grade_id,
            'name' => $this->name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_published' => $this->is_published,
        ];
        if ($this->editingExamId) {
            Exam::where('school_id', $schoolId)->findOrFail($this->editingExamId)->update($payload);
            session()->flash('status', 'Exam updated.');
        } else {
            Exam::create($payload);
            session()->flash('status', 'Exam created.');
        }
        $this->cancelExamEdit();
    }

    public function openCreateExamModal(): void
    {
        $this->cancelExamEdit();
        $this->showExamModal = true;
    }

    public function editExam(int $id): void
    {
        $e = Exam::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingExamId = $e->id;
        $this->grade_id = $e->grade_id;
        $this->name = $e->name;
        $this->start_date = $e->start_date->toDateString();
        $this->end_date = $e->end_date->toDateString();
        $this->is_published = $e->is_published;
        $this->showExamModal = true;
    }

    public function deleteExam(int $id): void
    {
        Exam::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        if ($this->editingExamId === $id) $this->cancelExamEdit();
        session()->flash('status', 'Exam deleted.');
    }

    public function cancelExamEdit(): void
    {
        $this->reset(['showExamModal', 'editingExamId', 'grade_id', 'name']);
        $this->start_date = now()->addDays(7)->toDateString();
        $this->end_date = now()->addDays(12)->toDateString();
        $this->is_published = true;
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.exams-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'exams' => Exam::with('grade')->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
