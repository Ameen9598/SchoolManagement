<?php

namespace App\Livewire\School;

use App\Livewire\Concerns\HasQuickMasters;
use App\Models\Grade;
use App\Models\Section;
use App\Models\StaffDetail;
use App\Models\Subject;
use App\Models\Timetable;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Timetable Management')]
class TimetableManager extends Component
{
    use HasQuickMasters;

    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $grade_id = null;
    public ?int $section_id = null;
    public ?int $subject_id = null;
    public ?int $staff_id = null;
    public string $day_of_week = 'monday';
    public string $period = 'Period 1';
    public string $room_no = '';

    public function save(): void
    {
        $this->validate([
            'grade_id' => 'required|exists:grades,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'staff_id' => 'required|exists:staff_details,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday',
            'period' => 'required|string|max:30',
        ]);

        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'grade_id' => $this->grade_id,
            'section_id' => $this->section_id,
            'subject_id' => $this->subject_id,
            'staff_id' => $this->staff_id,
            'day_of_week' => $this->day_of_week,
            'period' => $this->period,
            'room_no' => $this->room_no ?: null,
        ];

        if ($this->editingId) {
            Timetable::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Timetable slot updated.');
        } else {
            Timetable::create($payload);
            session()->flash('status', 'Timetable slot added.');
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
        $tt = Timetable::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $tt->id;
        $this->grade_id = $tt->grade_id;
        $this->section_id = $tt->section_id;
        $this->subject_id = $tt->subject_id;
        $this->staff_id = $tt->staff_id;
        $this->day_of_week = $tt->day_of_week;
        $this->period = $tt->period ?? 'Period 1';
        $this->room_no = $tt->room_no ?? '';
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Timetable::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        if ($this->editingId === $id) $this->cancelEdit();
        session()->flash('status', 'Timetable slot deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'grade_id', 'section_id', 'subject_id', 'staff_id', 'room_no']);
        $this->day_of_week = 'monday';
        $this->period = 'Period 1';
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.timetable-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'sections' => Section::where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'staffList' => StaffDetail::with('user')->where('school_id', $schoolId)->get(),
            'timetables' => Timetable::with(['grade', 'section', 'subject', 'staff.user'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
