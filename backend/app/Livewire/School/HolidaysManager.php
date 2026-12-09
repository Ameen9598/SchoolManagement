<?php

namespace App\Livewire\School;

use App\Models\Holiday;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Holidays')]
class HolidaysManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $start_date = '';
    public string $end_date = '';
    public string $description = '';

    public function mount(): void
    {
        $this->start_date = now()->addDays(7)->toDateString();
        $this->end_date = now()->addDays(7)->toDateString();
    }

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'title' => $this->title,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'description' => $this->description ?: null,
        ];
        if ($this->editingId) {
            Holiday::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Holiday updated.');
        } else {
            Holiday::create($payload);
            session()->flash('status', 'Holiday added.');
        }
        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $h = Holiday::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $h->id;
        $this->title = $h->title;
        $this->start_date = $h->start_date->toDateString();
        $this->end_date = $h->end_date->toDateString();
        $this->description = $h->description ?? '';
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Holiday::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        session()->flash('status', 'Holiday deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'title', 'description']);
        $this->start_date = now()->addDays(7)->toDateString();
        $this->end_date = now()->addDays(7)->toDateString();
    }

    public function render()
    {
        return view('livewire.school.holidays-manager', [
            'holidays' => Holiday::where('school_id', auth()->user()->school_id)->latest()->get(),
        ]);
    }
}
