<?php

namespace App\Livewire\School;

use App\Models\Grade;
use App\Models\OnlineClass;
use App\Models\Section;
use App\Models\StaffDetail;
use App\Models\Subject;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Online Classes')]
class OnlineClassesManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $grade_id = null;
    public ?int $section_id = null;
    public ?int $subject_id = null;
    public string $title = '';
    public string $meeting_url = 'https://meet.google.com/';
    public string $platform = 'Google Meet';
    public string $scheduled_at = '';
    public int $duration_minutes = 45;

    public function mount(): void
    {
        $this->scheduled_at = now()->addDay()->format('Y-m-d\TH:i');
    }

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'grade_id' => 'required|exists:grades,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'meeting_url' => 'required|url',
            'scheduled_at' => 'required|date',
        ]);

        $schoolId = auth()->user()->school_id;
        $staff = auth()->user()->staffDetail ?? StaffDetail::where('school_id', $schoolId)->first();

        $payload = [
            'school_id' => $schoolId,
            'grade_id' => $this->grade_id,
            'section_id' => $this->section_id,
            'subject_id' => $this->subject_id,
            'staff_id' => $staff->id,
            'title' => $this->title,
            'meeting_url' => $this->meeting_url,
            'platform' => $this->platform,
            'scheduled_at' => $this->scheduled_at,
            'duration_minutes' => $this->duration_minutes,
        ];

        if ($this->editingId) {
            OnlineClass::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Online class updated.');
        } else {
            OnlineClass::create($payload);
            session()->flash('status', 'Online class scheduled.');
        }

        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $oc = OnlineClass::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $oc->id;
        $this->grade_id = $oc->grade_id;
        $this->section_id = $oc->section_id;
        $this->subject_id = $oc->subject_id;
        $this->title = $oc->title;
        $this->meeting_url = $oc->meeting_url;
        $this->platform = $oc->platform;
        $this->scheduled_at = $oc->scheduled_at->format('Y-m-d\TH:i');
        $this->duration_minutes = $oc->duration_minutes;
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        OnlineClass::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        if ($this->editingId === $id) $this->cancelEdit();
        session()->flash('status', 'Online class deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'grade_id', 'section_id', 'subject_id', 'title']);
        $this->meeting_url = 'https://meet.google.com/';
        $this->platform = 'Google Meet';
        $this->scheduled_at = now()->addDay()->format('Y-m-d\TH:i');
        $this->duration_minutes = 45;
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.online-classes-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'sections' => Section::where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'onlineClasses' => OnlineClass::with(['grade', 'section', 'subject'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
