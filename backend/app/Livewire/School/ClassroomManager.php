<?php

namespace App\Livewire\School;

use App\Models\Exam;
use App\Models\Grade;
use App\Models\Homework;
use App\Models\LeaveApplication;
use App\Models\NotificationLog;
use App\Models\ProgressReport;
use App\Models\Section;
use App\Models\StaffDetail;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Timetable;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Classroom & Exams')]
class ClassroomManager extends Component
{
    public string $hwTitle = '';
    public string $hwDescription = '';
    public string $hwDueDate = '';
    public ?int $hwGradeId = null;
    public ?int $hwSectionId = null;
    public ?int $hwSubjectId = null;

    public string $examName = '';
    public ?int $examGradeId = null;

    public function mount(): void
    {
        $this->hwDueDate = now()->addDays(2)->toDateString();
    }

    public function postHomework(): void
    {
        $this->validate([
            'hwTitle' => 'required|string',
            'hwDescription' => 'required|string',
            'hwDueDate' => 'required|date',
            'hwGradeId' => 'required|exists:grades,id',
            'hwSectionId' => 'required|exists:sections,id',
            'hwSubjectId' => 'required|exists:subjects,id',
        ]);

        $schoolId = auth()->user()->school_id;
        $staff = StaffDetail::where('school_id', $schoolId)->first();

        Homework::create([
            'school_id' => $schoolId,
            'grade_id' => $this->hwGradeId,
            'section_id' => $this->hwSectionId,
            'subject_id' => $this->hwSubjectId,
            'staff_id' => $staff->id,
            'title' => $this->hwTitle,
            'description' => $this->hwDescription,
            'due_date' => $this->hwDueDate,
            'notify_parents' => true,
        ]);

        NotificationLog::create([
            'school_id' => $schoolId,
            'channel' => 'push',
            'title' => 'New Homework: ' . $this->hwTitle,
            'body' => $this->hwDescription,
            'status' => 'sent',
        ]);

        $this->reset(['hwTitle', 'hwDescription']);
        session()->flash('status', 'Homework posted & parent alert queued.');
    }

    public function reviewLeave(int $leaveId, string $decision): void
    {
        $leave = LeaveApplication::findOrFail($leaveId);
        $leave->update([
            'status' => $decision,
            'reviewed_by' => auth()->id(),
        ]);
        session()->flash('status', "Leave application {$decision}.");
    }

    public function createExam(): void
    {
        $this->validate(['examName' => 'required|string', 'examGradeId' => 'required|exists:grades,id']);
        Exam::create([
            'school_id' => auth()->user()->school_id,
            'grade_id' => $this->examGradeId,
            'name' => $this->examName,
            'start_date' => now()->addDays(7)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'is_published' => true,
        ]);
        $this->reset('examName');
        session()->flash('status', 'Exam created.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.classroom-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'sections' => Section::where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'homeworks' => Homework::with(['grade', 'subject'])->where('school_id', $schoolId)->latest()->get(),
            'timetables' => Timetable::with(['grade', 'section', 'subject', 'staff.user'])->where('school_id', $schoolId)->get(),
            'leaves' => LeaveApplication::with(['student', 'staff.user'])->where('school_id', $schoolId)->latest()->get(),
            'exams' => Exam::with('grade')->where('school_id', $schoolId)->latest()->get(),
            'reports' => ProgressReport::with(['student', 'subject', 'exam'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
