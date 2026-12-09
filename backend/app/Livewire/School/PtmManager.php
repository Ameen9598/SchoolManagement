<?php

namespace App\Livewire\School;

use App\Models\Grade;
use App\Models\PtmSlot;
use App\Models\StaffDetail;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('PTM Slots')]
class PtmManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $staff_id = null;
    public ?int $grade_id = null;
    public string $meeting_date = '';
    public string $start_time = '15:00';
    public string $end_time = '15:20';
    public string $location = 'Main Block';

    public function mount(): void
    {
        $this->meeting_date = now()->addDays(3)->toDateString();
    }

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'staff_id' => 'required|exists:staff_details,id',
            'meeting_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);
        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'staff_id' => $this->staff_id,
            'grade_id' => $this->grade_id ?: null,
            'meeting_date' => $this->meeting_date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'location' => $this->location ?: 'Campus',
        ];
        if ($this->editingId) {
            PtmSlot::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'PTM slot updated.');
        } else {
            PtmSlot::create($payload);
            session()->flash('status', 'PTM slot created.');
        }
        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $s = PtmSlot::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $s->id;
        $this->staff_id = $s->staff_id;
        $this->grade_id = $s->grade_id;
        $this->meeting_date = $s->meeting_date->toDateString();
        $this->start_time = substr($s->start_time, 0, 5);
        $this->end_time = substr($s->end_time, 0, 5);
        $this->location = $s->location ?? '';
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        PtmSlot::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        session()->flash('status', 'PTM slot deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'staff_id', 'grade_id']);
        $this->meeting_date = now()->addDays(3)->toDateString();
        $this->start_time = '15:00';
        $this->end_time = '15:20';
        $this->location = 'Main Block';
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.ptm-manager', [
            'staffList' => StaffDetail::with('user')->where('school_id', $schoolId)->get(),
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'ptmSlots' => PtmSlot::with(['staff.user', 'grade', 'student'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
