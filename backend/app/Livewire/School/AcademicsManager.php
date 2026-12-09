<?php

namespace App\Livewire\School;

use App\Models\ClassAlloted;
use App\Models\Grade;
use App\Models\Role;
use App\Models\Section;
use App\Models\StaffDetail;
use App\Models\Subject;
use App\Models\SubjectAlloted;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Academics & Staff')]
class AcademicsManager extends Component
{
    public string $gradeName = '';
    public string $sectionName = '';
    public ?int $sectionGradeId = null;
    public string $subjectName = '';
    public string $subjectCode = '';

    public string $staffName = '';
    public string $staffEmail = '';
    public string $employeeCode = '';
    public string $designation = 'Teacher';

    public ?int $allotStaffId = null;
    public ?int $allotGradeId = null;
    public ?int $allotSectionId = null;
    public ?int $allotSubjectId = null;

    public function addGrade(): void
    {
        $this->validate(['gradeName' => 'required|string|max:100']);
        Grade::create([
            'school_id' => auth()->user()->school_id,
            'name' => $this->gradeName,
            'code' => strtoupper(substr($this->gradeName, 0, 4)),
        ]);
        $this->reset('gradeName');
        session()->flash('status', 'Grade added.');
    }

    public function addSection(): void
    {
        $this->validate(['sectionGradeId' => 'required|exists:grades,id', 'sectionName' => 'required|string|max:50']);
        Section::create([
            'school_id' => auth()->user()->school_id,
            'grade_id' => $this->sectionGradeId,
            'name' => $this->sectionName,
        ]);
        $this->reset(['sectionName']);
        session()->flash('status', 'Section added.');
    }

    public function addSubject(): void
    {
        $this->validate(['subjectName' => 'required|string|max:100']);
        Subject::create([
            'school_id' => auth()->user()->school_id,
            'name' => $this->subjectName,
            'code' => $this->subjectCode ?: strtoupper(substr($this->subjectName, 0, 4)),
        ]);
        $this->reset(['subjectName', 'subjectCode']);
        session()->flash('status', 'Subject added.');
    }

    public function addStaff(): void
    {
        $this->validate([
            'staffName' => 'required|string',
            'staffEmail' => 'required|email|unique:users,email',
            'employeeCode' => 'required|string',
        ]);
        $schoolId = auth()->user()->school_id;
        $user = User::create([
            'school_id' => $schoolId,
            'name' => $this->staffName,
            'email' => $this->staffEmail,
            'user_type' => 'teacher',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        if ($role = Role::where('name', 'teacher')->first()) {
            $user->addRole($role);
        }
        StaffDetail::create([
            'school_id' => $schoolId,
            'user_id' => $user->id,
            'employee_code' => $this->employeeCode,
            'designation' => $this->designation,
            'joining_date' => now()->toDateString(),
        ]);
        $this->reset(['staffName', 'staffEmail', 'employeeCode']);
        session()->flash('status', 'Staff member created.');
    }

    public function allotClassAndSubject(): void
    {
        $this->validate([
            'allotStaffId' => 'required|exists:staff_details,id',
            'allotGradeId' => 'required|exists:grades,id',
            'allotSectionId' => 'required|exists:sections,id',
        ]);
        $schoolId = auth()->user()->school_id;
        ClassAlloted::firstOrCreate([
            'school_id' => $schoolId,
            'staff_id' => $this->allotStaffId,
            'grade_id' => $this->allotGradeId,
            'section_id' => $this->allotSectionId,
            'academic_year' => '2026-2027',
        ]);
        if ($this->allotSubjectId) {
            SubjectAlloted::firstOrCreate([
                'school_id' => $schoolId,
                'staff_id' => $this->allotStaffId,
                'grade_id' => $this->allotGradeId,
                'section_id' => $this->allotSectionId,
                'subject_id' => $this->allotSubjectId,
                'academic_year' => '2026-2027',
            ]);
        }
        session()->flash('status', 'Class / Subject allotment saved.');
    }

    public function removeClassAllotment(int $id): void
    {
        ClassAlloted::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        session()->flash('status', 'Class allotment removed.');
    }

    public function removeSubjectAllotment(int $id): void
    {
        SubjectAlloted::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        session()->flash('status', 'Subject allotment removed.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.academics-manager', [
            'grades' => Grade::with('sections')->where('school_id', $schoolId)->get(),
            'sections' => Section::with('grade')->where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'staffList' => StaffDetail::with('user')->where('school_id', $schoolId)->get(),
            'classAllotments' => ClassAlloted::with(['staff.user', 'grade', 'section'])->where('school_id', $schoolId)->get(),
            'subjectAllotments' => SubjectAlloted::with(['staff.user', 'grade', 'section', 'subject'])->where('school_id', $schoolId)->get(),
        ]);
    }
}
