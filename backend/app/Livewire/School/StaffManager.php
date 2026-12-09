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

#[Title('Staff & Allotments')]
class StaffManager extends Component
{
    public bool $showAddStaffModal = false;
    public bool $showAllotModal = false;

    public string $staffName = '';
    public string $staffEmail = '';
    public string $employeeCode = '';
    public string $designation = 'Teacher';
    public string $phone = '';
    public string $biometric_id = '';

    public ?int $allotStaffId = null;
    public ?int $allotGradeId = null;
    public ?int $allotSectionId = null;
    public ?int $allotSubjectId = null;

    // Quick create masters inside Allocate modal
    public bool $showQuickGrade = false;
    public string $quickGradeName = '';
    public bool $showQuickSection = false;
    public string $quickSectionName = '';
    public bool $showQuickSubject = false;
    public string $quickSubjectName = '';

    public function openAddStaffModal(): void
    {
        $this->reset(['staffName', 'staffEmail', 'employeeCode', 'phone', 'biometric_id']);
        $this->designation = 'Teacher';
        $this->showAddStaffModal = true;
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
            'phone' => $this->phone ?: null,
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
            'phone' => $this->phone ?: null,
            'biometric_id' => $this->biometric_id ?: null,
            'joining_date' => now()->toDateString(),
        ]);
        $this->showAddStaffModal = false;
        session()->flash('status', 'Staff member created.');
    }

    public function openAllotModal(): void
    {
        $this->reset(['allotStaffId', 'allotGradeId', 'allotSectionId', 'allotSubjectId', 'showQuickGrade', 'showQuickSection', 'showQuickSubject']);
        $this->showAllotModal = true;
    }

    public function quickCreateGrade(): void
    {
        $this->validate(['quickGradeName' => 'required|string|max:100']);
        $g = Grade::create(['school_id' => auth()->user()->school_id, 'name' => $this->quickGradeName, 'code' => strtoupper(substr($this->quickGradeName, 0, 4))]);
        $this->allotGradeId = $g->id;
        $this->reset(['quickGradeName', 'showQuickGrade']);
    }

    public function quickCreateSection(): void
    {
        $this->validate(['allotGradeId' => 'required|exists:grades,id', 'quickSectionName' => 'required|string|max:50']);
        $s = Section::create(['school_id' => auth()->user()->school_id, 'grade_id' => $this->allotGradeId, 'name' => $this->quickSectionName]);
        $this->allotSectionId = $s->id;
        $this->reset(['quickSectionName', 'showQuickSection']);
    }

    public function quickCreateSubject(): void
    {
        $this->validate(['quickSubjectName' => 'required|string|max:100']);
        $sub = Subject::create(['school_id' => auth()->user()->school_id, 'name' => $this->quickSubjectName, 'code' => strtoupper(substr($this->quickSubjectName, 0, 4))]);
        $this->allotSubjectId = $sub->id;
        $this->reset(['quickSubjectName', 'showQuickSubject']);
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
        $this->showAllotModal = false;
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
        return view('livewire.school.staff-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'sections' => Section::with('grade')->where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'staffList' => StaffDetail::with('user')->where('school_id', $schoolId)->get(),
            'classAllotments' => ClassAlloted::with(['staff.user', 'grade', 'section'])->where('school_id', $schoolId)->get(),
            'subjectAllotments' => SubjectAlloted::with(['staff.user', 'grade', 'section', 'subject'])->where('school_id', $schoolId)->get(),
        ]);
    }
}
