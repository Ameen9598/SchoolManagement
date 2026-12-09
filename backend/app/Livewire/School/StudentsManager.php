<?php

namespace App\Livewire\School;

use App\Models\Grade;
use App\Models\Role;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentStatusLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Students & Promotions')]
class StudentsManager extends Component
{
    public bool $showAddModal = false;
    public bool $showPromoteModal = false;
    public bool $showDiscontinueModal = false;

    public string $name = '';
    public string $admission_no = '';
    public string $parent_name = '';
    public string $parent_email = '';
    public string $parent_phone = '';
    public ?int $grade_id = null;
    public ?int $section_id = null;

    // Quick create master fields
    public bool $showQuickGrade = false;
    public string $quickGradeName = '';
    public bool $showQuickSection = false;
    public string $quickSectionName = '';

    // Promote modal fields
    public ?int $targetStudentId = null;
    public string $targetStudentName = '';
    public ?int $promoteGradeId = null;
    public ?int $promoteSectionId = null;
    public string $promoteAcademicYear = '2027-2028';
    public string $promoteRemarks = '';

    // Discontinue modal fields
    public string $discontinueReason = '';

    public string $search = '';
    public ?int $filterGradeId = null;

    public function openAddModal(): void
    {
        $this->reset(['name', 'admission_no', 'parent_name', 'parent_email', 'parent_phone', 'grade_id', 'section_id', 'showQuickGrade', 'showQuickSection']);
        $this->showAddModal = true;
    }

    public function quickCreateGrade(): void
    {
        $this->validate(['quickGradeName' => 'required|string|max:100']);
        $grade = Grade::create([
            'school_id' => auth()->user()->school_id,
            'name' => $this->quickGradeName,
            'code' => strtoupper(substr($this->quickGradeName, 0, 4)),
        ]);
        $this->grade_id = $grade->id;
        $this->reset(['quickGradeName', 'showQuickGrade']);
    }

    public function quickCreateSection(): void
    {
        $this->validate(['grade_id' => 'required|exists:grades,id', 'quickSectionName' => 'required|string|max:50']);
        $section = Section::create([
            'school_id' => auth()->user()->school_id,
            'grade_id' => $this->grade_id,
            'name' => $this->quickSectionName,
        ]);
        $this->section_id = $section->id;
        $this->reset(['quickSectionName', 'showQuickSection']);
    }

    public function addStudent(): void
    {
        $this->validate([
            'name' => 'required|string',
            'admission_no' => 'required|string',
            'grade_id' => 'required|exists:grades,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $schoolId = auth()->user()->school_id;
        $parentUser = null;
        if ($this->parent_email) {
            $parentUser = User::firstOrCreate(
                ['email' => $this->parent_email],
                [
                    'school_id' => $schoolId,
                    'name' => $this->parent_name ?: 'Parent',
                    'phone' => $this->parent_phone,
                    'user_type' => 'parent',
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]
            );
            if ($role = Role::where('name', 'parent')->first()) {
                $parentUser->addRole($role);
            }
        }

        $student = Student::create([
            'school_id' => $schoolId,
            'parent_user_id' => $parentUser?->id,
            'grade_id' => $this->grade_id,
            'section_id' => $this->section_id,
            'admission_no' => $this->admission_no,
            'name' => $this->name,
            'parent_name' => $this->parent_name,
            'parent_email' => $this->parent_email,
            'parent_phone' => $this->parent_phone,
            'status' => 'active',
        ]);

        StudentStatusLog::create([
            'school_id' => $schoolId,
            'student_id' => $student->id,
            'to_grade_id' => $this->grade_id,
            'to_section_id' => $this->section_id,
            'action' => 'enrolled',
            'remarks' => 'New admission',
            'action_by' => auth()->id(),
        ]);

        $this->showAddModal = false;
        session()->flash('status', 'Student enrolled.');
    }

    public function openPromoteModal(int $studentId): void
    {
        $st = Student::findOrFail($studentId);
        $this->targetStudentId = $st->id;
        $this->targetStudentName = $st->name;
        $this->promoteGradeId = $st->grade_id;
        $this->promoteSectionId = $st->section_id;
        $this->promoteAcademicYear = '2027-2028';
        $this->promoteRemarks = '';
        $this->showPromoteModal = true;
    }

    public function confirmPromote(): void
    {
        $this->validate([
            'promoteGradeId' => 'required|exists:grades,id',
            'promoteSectionId' => 'required|exists:sections,id',
            'promoteAcademicYear' => 'required|string',
        ]);

        $student = Student::findOrFail($this->targetStudentId);
        $fromGrade = $student->grade_id;
        $fromSection = $student->section_id;

        $student->update([
            'grade_id' => $this->promoteGradeId,
            'section_id' => $this->promoteSectionId,
            'academic_year' => $this->promoteAcademicYear,
            'status' => 'promoted',
        ]);

        StudentStatusLog::create([
            'school_id' => $student->school_id,
            'student_id' => $student->id,
            'from_grade_id' => $fromGrade,
            'from_section_id' => $fromSection,
            'to_grade_id' => $this->promoteGradeId,
            'to_section_id' => $this->promoteSectionId,
            'action' => 'promoted',
            'academic_year' => $this->promoteAcademicYear,
            'remarks' => $this->promoteRemarks ?: 'Promoted to next class',
            'action_by' => auth()->id(),
        ]);

        $this->showPromoteModal = false;
        session()->flash('status', "{$student->name} promoted successfully.");
    }

    public function openDiscontinueModal(int $studentId): void
    {
        $st = Student::findOrFail($studentId);
        $this->targetStudentId = $st->id;
        $this->targetStudentName = $st->name;
        $this->discontinueReason = '';
        $this->showDiscontinueModal = true;
    }

    public function confirmDiscontinue(): void
    {
        $this->validate(['discontinueReason' => 'required|string|min:3']);
        $student = Student::findOrFail($this->targetStudentId);
        $student->update(['status' => 'discontinued']);

        StudentStatusLog::create([
            'school_id' => $student->school_id,
            'student_id' => $student->id,
            'from_grade_id' => $student->grade_id,
            'from_section_id' => $student->section_id,
            'action' => 'discontinued',
            'remarks' => $this->discontinueReason,
            'action_by' => auth()->id(),
        ]);

        $this->showDiscontinueModal = false;
        session()->flash('status', "{$student->name} marked as discontinued.");
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        $students = Student::with(['grade', 'section'])
            ->where('school_id', $schoolId)
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('admission_no', 'like', '%' . $this->search . '%')
                        ->orWhere('parent_name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterGradeId, fn ($q) => $q->where('grade_id', $this->filterGradeId))
            ->latest()
            ->get();

        return view('livewire.school.students-manager', [
            'students' => $students,
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'sections' => Section::where('school_id', $schoolId)->get(),
        ]);
    }
}
