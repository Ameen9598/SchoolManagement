<?php

namespace App\Livewire\School;

use App\Models\Event;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Events')]
class EventsManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $description = '';
    public string $event_date = '';
    public string $location = '';
    public string $audience = 'all';

    public function mount(): void
    {
        $this->event_date = now()->addDays(7)->toDateString();
    }

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate(['title' => 'required|string|max:255', 'event_date' => 'required|date']);
        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'title' => $this->title,
            'description' => $this->description ?: null,
            'event_date' => $this->event_date,
            'location' => $this->location ?: null,
            'audience' => $this->audience,
        ];
        if ($this->editingId) {
            Event::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Event updated.');
        } else {
            Event::create($payload);
            session()->flash('status', 'Event created.');
        }
        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $e = Event::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $e->id;
        $this->title = $e->title;
        $this->description = $e->description ?? '';
        $this->event_date = $e->event_date->toDateString();
        $this->location = $e->location ?? '';
        $this->audience = $e->audience;
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Event::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        session()->flash('status', 'Event deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'title', 'description', 'location']);
        $this->event_date = now()->addDays(7)->toDateString();
        $this->audience = 'all';
    }

    public function render()
    {
        return view('livewire.school.events-manager', [
            'events' => Event::where('school_id', auth()->user()->school_id)->latest()->get(),
        ]);
    }
}
