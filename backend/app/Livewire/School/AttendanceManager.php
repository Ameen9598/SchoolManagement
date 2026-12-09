<?php

namespace App\Livewire\School;

use App\Models\AttendanceLog;
use App\Models\Student;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Attendance')]
class AttendanceManager extends Component
{
    public string $attendance_date = '';
    public array $bulkStatuses = [];
    public bool $showManualModal = false;
    public ?int $manualStudentId = null;
    public string $manualStatus = 'present';
    public string $manualRemarks = '';

    public function mount(): void
    {
        $this->attendance_date = now()->toDateString();
        $this->loadBulkStatuses();
    }

    public function updatedAttendanceDate(): void
    {
        $this->loadBulkStatuses();
    }

    public function loadBulkStatuses(): void
    {
        $schoolId = auth()->user()->school_id;
        $students = Student::where('school_id', $schoolId)->where('status', 'active')->get();
        $logs = AttendanceLog::where('school_id', $schoolId)
            ->where('attendable_type', 'student')
            ->whereDate('attendance_date', $this->attendance_date)
            ->get()
            ->keyBy('attendable_id');

        $this->bulkStatuses = [];
        foreach ($students as $st) {
            $this->bulkStatuses[$st->id] = $logs->get($st->id)?->status ?? 'present';
        }
    }

    public function setAllStatus(string $status): void
    {
        foreach (array_keys($this->bulkStatuses) as $studentId) {
            $this->bulkStatuses[$studentId] = $status;
        }
    }

    public function saveAllAttendance(): void
    {
        $schoolId = auth()->user()->school_id;
        $students = Student::where('school_id', $schoolId)->where('status', 'active')->get()->keyBy('id');

        foreach ($this->bulkStatuses as $studentId => $status) {
            $student = $students->get((int) $studentId);
            if (! $student) continue;

            AttendanceLog::updateOrCreate(
                [
                    'school_id' => $schoolId,
                    'attendable_type' => 'student',
                    'attendable_id' => $student->id,
                    'attendance_date' => $this->attendance_date,
                ],
                [
                    'grade_id' => $student->grade_id,
                    'section_id' => $student->section_id,
                    'status' => $status,
                    'check_in_at' => in_array($status, ['present', 'late'], true) ? now()->format('H:i:s') : null,
                    'source' => 'manual',
                    'marked_by' => auth()->id(),
                ]
            );
        }

        session()->flash('status', 'All students attendance saved for ' . $this->attendance_date . '.');
    }

    public function markAttendance(int $studentId, string $status, ?string $remarks = null): void
    {
        $student = Student::findOrFail($studentId);
        AttendanceLog::updateOrCreate(
            [
                'school_id' => $student->school_id,
                'attendable_type' => 'student',
                'attendable_id' => $student->id,
                'attendance_date' => $this->attendance_date,
            ],
            [
                'grade_id' => $student->grade_id,
                'section_id' => $student->section_id,
                'status' => $status,
                'check_in_at' => in_array($status, ['present', 'late'], true) ? now()->format('H:i:s') : null,
                'source' => 'manual',
                'marked_by' => auth()->id(),
                'remarks' => $remarks,
            ]
        );
        $this->bulkStatuses[$studentId] = $status;
        session()->flash('status', "Marked {$student->name} as {$status}.");
    }

    public function openManualModal(): void
    {
        $this->reset(['manualStudentId', 'manualRemarks']);
        $this->manualStatus = 'present';
        $this->showManualModal = true;
    }

    public function saveManualAttendance(): void
    {
        $this->validate([
            'manualStudentId' => 'required|exists:students,id',
            'manualStatus' => 'required|in:present,absent,late,half_day,excused',
        ]);
        $this->markAttendance($this->manualStudentId, $this->manualStatus, $this->manualRemarks ?: null);
        $this->showManualModal = false;
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.attendance-manager', [
            'students' => Student::with(['grade', 'section'])->where('school_id', $schoolId)->where('status', 'active')->get(),
            'logs' => AttendanceLog::where('school_id', $schoolId)->where('attendable_type', 'student')->whereDate('attendance_date', $this->attendance_date)->get()->keyBy('attendable_id'),
        ]);
    }
}
