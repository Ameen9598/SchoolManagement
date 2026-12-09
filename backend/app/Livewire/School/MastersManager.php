<?php

namespace App\Livewire\School;

use App\Models\Grade;
use App\Models\Section;
use App\Models\Subject;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Academic Masters')]
class MastersManager extends Component
{
    #[Url]
    public string $tab = 'grades';

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $code = '';
    public ?int $grade_id = null;

    public function openCreateModal(): void
    {
        $this->reset(['editingId', 'name', 'code', 'grade_id']);
        $this->showModal = true;
    }

    public function save(): void
    {
        $schoolId = auth()->user()->school_id;

        if ($this->tab === 'grades') {
            $this->validate(['name' => 'required|string|max:100']);
            $data = ['school_id' => $schoolId, 'name' => $this->name, 'code' => $this->code ?: strtoupper(substr($this->name, 0, 4))];
            $this->editingId
                ? Grade::where('school_id', $schoolId)->findOrFail($this->editingId)->update($data)
                : Grade::create($data);
        } elseif ($this->tab === 'sections') {
            $this->validate(['grade_id' => 'required|exists:grades,id', 'name' => 'required|string|max:50']);
            $data = ['school_id' => $schoolId, 'grade_id' => $this->grade_id, 'name' => $this->name];
            $this->editingId
                ? Section::where('school_id', $schoolId)->findOrFail($this->editingId)->update($data)
                : Section::create($data);
        } else {
            $this->validate(['name' => 'required|string|max:100']);
            $data = ['school_id' => $schoolId, 'name' => $this->name, 'code' => $this->code ?: strtoupper(substr($this->name, 0, 4))];
            $this->editingId
                ? Subject::where('school_id', $schoolId)->findOrFail($this->editingId)->update($data)
                : Subject::create($data);
        }

        $this->showModal = false;
        session()->flash('status', ucfirst(rtrim($this->tab, 's')) . ' saved.');
    }

    public function edit(int $id): void
    {
        $schoolId = auth()->user()->school_id;
        $this->editingId = $id;
        if ($this->tab === 'grades') {
            $m = Grade::where('school_id', $schoolId)->findOrFail($id);
            $this->name = $m->name;
            $this->code = $m->code ?? '';
        } elseif ($this->tab === 'sections') {
            $m = Section::where('school_id', $schoolId)->findOrFail($id);
            $this->name = $m->name;
            $this->grade_id = $m->grade_id;
        } else {
            $m = Subject::where('school_id', $schoolId)->findOrFail($id);
            $this->name = $m->name;
            $this->code = $m->code ?? '';
        }
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        $schoolId = auth()->user()->school_id;
        if ($this->tab === 'grades') {
            Grade::where('school_id', $schoolId)->where('id', $id)->delete();
        } elseif ($this->tab === 'sections') {
            Section::where('school_id', $schoolId)->where('id', $id)->delete();
        } else {
            Subject::where('school_id', $schoolId)->where('id', $id)->delete();
        }
        session()->flash('status', 'Record deleted.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.masters-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'sections' => Section::with('grade')->where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
        ]);
    }
}
