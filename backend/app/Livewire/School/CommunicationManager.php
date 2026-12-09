<?php

namespace App\Livewire\School;

use App\Models\Event;
use App\Models\Holiday;
use App\Models\Newsletter;
use App\Models\PtmSlot;
use App\Models\StaffDetail;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Schedules & PTM')]
class CommunicationManager extends Component
{
    public string $eventTitle = '';
    public string $eventDate = '';
    public string $holidayTitle = '';
    public string $holidayDate = '';
    public string $circularTitle = '';
    public string $circularContent = '';
    public string $ptmDate = '';
    public string $ptmStart = '15:00';
    public string $ptmEnd = '15:20';

    public function mount(): void
    {
        $this->eventDate = now()->addDays(7)->toDateString();
        $this->holidayDate = now()->addDays(14)->toDateString();
        $this->ptmDate = now()->addDays(3)->toDateString();
    }

    public function addEvent(): void
    {
        $this->validate(['eventTitle' => 'required|string', 'eventDate' => 'required|date']);
        Event::create([
            'school_id' => auth()->user()->school_id,
            'title' => $this->eventTitle,
            'event_date' => $this->eventDate,
            'audience' => 'all',
        ]);
        $this->reset('eventTitle');
        session()->flash('status', 'Event scheduled.');
    }

    public function addHoliday(): void
    {
        $this->validate(['holidayTitle' => 'required|string', 'holidayDate' => 'required|date']);
        Holiday::create([
            'school_id' => auth()->user()->school_id,
            'title' => $this->holidayTitle,
            'start_date' => $this->holidayDate,
            'end_date' => $this->holidayDate,
        ]);
        $this->reset('holidayTitle');
        session()->flash('status', 'Holiday added.');
    }

    public function addCircular(): void
    {
        $this->validate(['circularTitle' => 'required|string', 'circularContent' => 'required|string']);
        Newsletter::create([
            'school_id' => auth()->user()->school_id,
            'title' => $this->circularTitle,
            'content' => $this->circularContent,
            'category' => 'circular',
            'published_at' => now(),
            'created_by' => auth()->id(),
        ]);
        $this->reset(['circularTitle', 'circularContent']);
        session()->flash('status', 'Circular published.');
    }

    public function addPtmSlot(): void
    {
        $schoolId = auth()->user()->school_id;
        $staff = StaffDetail::where('school_id', $schoolId)->first();
        if (! $staff) return;

        PtmSlot::create([
            'school_id' => $schoolId,
            'staff_id' => $staff->id,
            'meeting_date' => $this->ptmDate,
            'start_time' => $this->ptmStart,
            'end_time' => $this->ptmEnd,
            'location' => 'Main Block',
        ]);
        session()->flash('status', 'PTM slot created.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.communication-manager', [
            'events' => Event::where('school_id', $schoolId)->latest()->get(),
            'holidays' => Holiday::where('school_id', $schoolId)->latest()->get(),
            'newsletters' => Newsletter::where('school_id', $schoolId)->latest()->get(),
            'ptmSlots' => PtmSlot::with(['staff.user', 'student'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
