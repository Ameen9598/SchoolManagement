<?php

namespace App\Livewire\School;

use App\Models\AdmissionApplication;
use App\Models\Grade;
use App\Models\Role;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentStatusLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Online Admissions')]
class AdmissionsManager extends Component
{
    use WithFileUploads;

    public bool $showModal = false;
    public ?int $grade_id = null;
    public string $student_name = '';
    public string $dob = '';
    public string $gender = 'male';
    public string $parent_name = '';
    public string $parent_email = '';
    public string $parent_phone = '';
    public string $previous_school = '';
    public $document;

    public function openCreateModal(): void
    {
        $this->reset(['grade_id', 'student_name', 'dob', 'parent_name', 'parent_email', 'parent_phone', 'previous_school', 'document']);
        $this->gender = 'male';
        $this->showModal = true;
    }

    public function createApplication(): void
    {
        $this->validate([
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
            'school_id' => auth()->user()->school_id,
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

        $this->showModal = false;
        session()->flash('status', "Admission application {$appNo} created.");
    }

    public function approve(int $id): void
    {
        $app = AdmissionApplication::findOrFail($id);
        if ($app->status === 'approved') return;

        $parent = User::firstOrCreate(
            ['email' => $app->parent_email],
            [
                'school_id' => $app->school_id,
                'name' => $app->parent_name,
                'phone' => $app->parent_phone,
                'user_type' => 'parent',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        if ($role = Role::where('name', 'parent')->first()) {
            $parent->addRole($role);
        }

        $section = Section::where('school_id', $app->school_id)->where('grade_id', $app->grade_id)->first();
        if ($app->grade_id && $section) {
            $student = Student::create([
                'school_id' => $app->school_id,
                'parent_user_id' => $parent->id,
                'grade_id' => $app->grade_id,
                'section_id' => $section->id,
                'admission_no' => 'ADM-' . $app->id . '-' . rand(100, 999),
                'name' => $app->student_name,
                'dob' => $app->dob,
                'gender' => $app->gender,
                'parent_name' => $app->parent_name,
                'parent_email' => $app->parent_email,
                'parent_phone' => $app->parent_phone,
                'status' => 'active',
            ]);
            StudentStatusLog::create([
                'school_id' => $app->school_id,
                'student_id' => $student->id,
                'to_grade_id' => $app->grade_id,
                'to_section_id' => $section->id,
                'action' => 'enrolled',
                'remarks' => "Approved from online application {$app->application_no}",
                'action_by' => auth()->id(),
            ]);
        }

        $app->update(['status' => 'approved']);
        session()->flash('status', "Application {$app->application_no} approved and student enrolled.");
    }

    public function reject(int $id): void
    {
        AdmissionApplication::findOrFail($id)->update(['status' => 'rejected']);
        session()->flash('status', 'Application rejected.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.admissions-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'applications' => AdmissionApplication::with('grade')->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
