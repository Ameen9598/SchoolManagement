<?php

namespace App\Livewire\PublicPages;

use App\Models\AdmissionApplication;
use App\Models\Grade;
use App\Models\School;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Online Admission - Kalam International School')]
class OnlineAdmission extends Component
{
    use WithFileUploads;

    public ?int $school_id = null;
    public ?int $grade_id = null;
    public string $student_name = '';
    public string $dob = '';
    public string $gender = 'male';
    public string $parent_name = '';
    public string $parent_email = '';
    public string $parent_phone = '';
    public string $previous_school = '';
    public $document;
    public ?string $submittedRef = null;

    public function mount(): void
    {
        $this->school_id = School::first()?->id;
    }

    public function submit(): void
    {
        $this->validate([
            'school_id' => 'required|exists:schools,id',
            'grade_id' => 'required|exists:grades,id',
            'student_name' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'parent_email' => 'required|email',
            'parent_phone' => 'required|string',
            'document' => 'nullable|file|max:5120',
        ]);

        $path = $this->document ? $this->document->store('admissions', 'public') : null;
        $appNo = 'ADM-' . date('Y') . '-' . rand(1000, 9999);

        AdmissionApplication::create([
            'school_id' => $this->school_id,
            'grade_id' => $this->grade_id,
            'application_no' => $appNo,
            'student_name' => $this->student_name,
            'dob' => $this->dob ?: null,
            'gender' => $this->gender,
            'parent_name' => $this->parent_name,
            'parent_email' => $this->parent_email,
            'parent_phone' => $this->parent_phone,
            'previous_school' => $this->previous_school,
            'document_path' => $path,
            'status' => 'pending',
        ]);

        $this->submittedRef = $appNo;
        $this->reset(['student_name', 'dob', 'parent_name', 'parent_email', 'parent_phone', 'previous_school', 'document']);
    }

    public function render()
    {
        return view('livewire.public.online-admission', [
            'schools' => School::where('is_active', true)->get(),
            'grades' => Grade::where('school_id', $this->school_id)->get(),
        ]);
    }
}
