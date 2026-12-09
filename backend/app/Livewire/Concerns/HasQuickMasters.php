<?php

namespace App\Livewire\Concerns;

use App\Models\Grade;
use App\Models\Section;
use App\Models\Subject;

trait HasQuickMasters
{
    public bool $showQuickGrade = false;
    public string $quickGradeName = '';
    public bool $showQuickSection = false;
    public string $quickSectionName = '';
    public bool $showQuickSubject = false;
    public string $quickSubjectName = '';

    public function quickCreateGrade(string $targetField = 'grade_id'): void
    {
        $this->validate(['quickGradeName' => 'required|string|max:100']);
        $g = Grade::create([
            'school_id' => auth()->user()->school_id,
            'name' => $this->quickGradeName,
            'code' => strtoupper(substr($this->quickGradeName, 0, 4)),
        ]);
        $this->{$targetField} = $g->id;
        $this->reset(['quickGradeName', 'showQuickGrade']);
    }

    public function quickCreateSection(string $gradeField = 'grade_id', string $targetField = 'section_id'): void
    {
        $this->validate([$gradeField => 'required|exists:grades,id', 'quickSectionName' => 'required|string|max:50']);
        $s = Section::create([
            'school_id' => auth()->user()->school_id,
            'grade_id' => $this->{$gradeField},
            'name' => $this->quickSectionName,
        ]);
        $this->{$targetField} = $s->id;
        $this->reset(['quickSectionName', 'showQuickSection']);
    }

    public function quickCreateSubject(string $targetField = 'subject_id'): void
    {
        $this->validate(['quickSubjectName' => 'required|string|max:100']);
        $sub = Subject::create([
            'school_id' => auth()->user()->school_id,
            'name' => $this->quickSubjectName,
            'code' => strtoupper(substr($this->quickSubjectName, 0, 4)),
        ]);
        $this->{$targetField} = $sub->id;
        $this->reset(['quickSubjectName', 'showQuickSubject']);
    }
}
