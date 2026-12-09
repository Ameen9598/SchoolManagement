<?php

namespace App\Livewire\School;

use App\Livewire\Concerns\HasQuickMasters;
use App\Models\Grade;
use App\Models\Homework;
use App\Models\NotificationLog;
use App\Models\Section;
use App\Models\StaffDetail;
use App\Models\Subject;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Homework Management')]
class HomeworkManager extends Component
{
    use HasQuickMasters;

    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $grade_id = null;
    public ?int $section_id = null;
    public ?int $subject_id = null;
    public string $title = '';
    public string $description = '';
    public string $due_date = '';

    public function mount(): void
    {
        $this->due_date = now()->addDays(2)->toDateString();
    }

    public function save(): void
    {
        $this->validate([
            'grade_id' => 'required|exists:grades,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
        ]);

        $schoolId = auth()->user()->school_id;
        $staff = auth()->user()->staffDetail ?? StaffDetail::where('school_id', $schoolId)->first();

        if ($this->editingId) {
            $hw = Homework::where('school_id', $schoolId)->findOrFail($this->editingId);
            $hw->update([
                'grade_id' => $this->grade_id,
                'section_id' => $this->section_id,
                'subject_id' => $this->subject_id,
                'title' => $this->title,
                'description' => $this->description,
                'due_date' => $this->due_date,
            ]);
            session()->flash('status', 'Homework updated.');
        } else {
            Homework::create([
                'school_id' => $schoolId,
                'grade_id' => $this->grade_id,
                'section_id' => $this->section_id,
                'subject_id' => $this->subject_id,
                'staff_id' => $staff->id,
                'title' => $this->title,
                'description' => $this->description,
                'due_date' => $this->due_date,
                'notify_parents' => true,
            ]);
            NotificationLog::create([
                'school_id' => $schoolId,
                'channel' => 'push',
                'title' => 'New Homework: ' . $this->title,
                'body' => $this->description,
                'status' => 'sent',
            ]);
            session()->flash('status', 'Homework published & alert queued.');
        }

        $this->cancelEdit();
    }

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $hw = Homework::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $hw->id;
        $this->grade_id = $hw->grade_id;
        $this->section_id = $hw->section_id;
        $this->subject_id = $hw->subject_id;
        $this->title = $hw->title;
        $this->description = $hw->description;
        $this->due_date = $hw->due_date->toDateString();
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Homework::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        if ($this->editingId === $id) $this->cancelEdit();
        session()->flash('status', 'Homework deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'grade_id', 'section_id', 'subject_id', 'title', 'description']);
        $this->due_date = now()->addDays(2)->toDateString();
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.homework-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'sections' => Section::where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'homeworks' => Homework::with(['grade', 'section', 'subject', 'staff.user'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
