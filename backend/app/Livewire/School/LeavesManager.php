<?php

namespace App\Livewire\School;

use App\Models\LeaveApplication;
use App\Models\StaffDetail;
use App\Models\Student;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Leave Management')]
class LeavesManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $applicant_type = 'student';
    public ?int $student_id = null;
    public ?int $staff_id = null;
    public string $from_date = '';
    public string $to_date = '';
    public string $reason = '';

    public function mount(): void
    {
        $this->from_date = now()->toDateString();
        $this->to_date = now()->toDateString();
    }

    public function save(): void
    {
        $this->validate([
            'applicant_type' => 'required|in:student,staff',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string',
        ]);

        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'applicant_type' => $this->applicant_type,
            'student_id' => $this->applicant_type === 'student' ? $this->student_id : null,
            'staff_id' => $this->applicant_type === 'staff' ? $this->staff_id : null,
            'from_date' => $this->from_date,
            'to_date' => $this->to_date,
            'reason' => $this->reason,
        ];

        if ($this->editingId) {
            LeaveApplication::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Leave application updated.');
        } else {
            LeaveApplication::create([...$payload, 'applied_by' => auth()->id(), 'status' => 'pending']);
            session()->flash('status', 'Leave application created.');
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
        $l = LeaveApplication::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $l->id;
        $this->applicant_type = $l->applicant_type;
        $this->student_id = $l->student_id;
        $this->staff_id = $l->staff_id;
        $this->from_date = $l->from_date->toDateString();
        $this->to_date = $l->to_date->toDateString();
        $this->reason = $l->reason;
        $this->showModal = true;
    }

    public function reviewLeave(int $id, string $decision): void
    {
        $leave = LeaveApplication::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $leave->update(['status' => $decision, 'reviewed_by' => auth()->id()]);
        session()->flash('status', "Leave {$decision}.");
    }

    public function delete(int $id): void
    {
        LeaveApplication::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        if ($this->editingId === $id) $this->cancelEdit();
        session()->flash('status', 'Leave application deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'student_id', 'staff_id', 'reason']);
        $this->from_date = now()->toDateString();
        $this->to_date = now()->toDateString();
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.leaves-manager', [
            'students' => Student::where('school_id', $schoolId)->where('status', 'active')->get(),
            'staffList' => StaffDetail::with('user')->where('school_id', $schoolId)->get(),
            'leaves' => LeaveApplication::with(['student', 'staff.user'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
