<?php

namespace App\Livewire;

use App\Models\AttendanceLog;
use App\Models\ClassAlloted;
use App\Models\GpsLog;
use App\Models\HardwareInventory;
use App\Models\Homework;
use App\Models\LeaveApplication;
use App\Models\School;
use App\Models\StaffDetail;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\SubjectAlloted;
use App\Models\Timetable;
use App\Models\Vehicle;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        $schoolId = $user->school_id;

        if ($user->user_type === 'super_admin') {
            $stats = [
                'schools' => School::count(),
                'active_schools' => School::where('is_active', true)->count(),
                'hardware_total' => HardwareInventory::count(),
                'students_total' => Student::count(),
            ];
            $recentSchools = School::with('package')->latest()->take(5)->get();
            return view('livewire.dashboard', compact('user', 'stats', 'recentSchools'));
        }

        if ($user->user_type === 'teacher') {
            $staff = $user->staffDetail;
            $classAllotments = $staff
                ? ClassAlloted::with(['grade', 'section'])->where('staff_id', $staff->id)->get()
                : collect();
            $subjectAllotments = $staff
                ? SubjectAlloted::with(['grade', 'section', 'subject'])->where('staff_id', $staff->id)->get()
                : collect();

            $gradeIds = $classAllotments->pluck('grade_id')->unique();

            $stats = [
                'allotted_classes' => $classAllotments->count(),
                'allotted_subjects' => $subjectAllotments->count(),
                'present_today' => AttendanceLog::where('school_id', $schoolId)
                    ->where('attendable_type', 'student')
                    ->whereIn('grade_id', $gradeIds)
                    ->whereDate('attendance_date', today())
                    ->where('status', 'present')
                    ->count(),
                'pending_leaves' => LeaveApplication::where('school_id', $schoolId)
                    ->where('applicant_type', 'student')
                    ->where('status', 'pending')
                    ->count(),
            ];

            $myTimetable = $staff
                ? Timetable::with(['grade', 'section', 'subject'])->where('staff_id', $staff->id)->orderBy('start_time')->get()
                : collect();

            $myHomework = $staff
                ? Homework::with(['grade', 'section', 'subject'])->where('staff_id', $staff->id)->latest()->take(5)->get()
                : collect();

            return view('livewire.dashboard', compact(
                'user', 'stats', 'classAllotments', 'subjectAllotments', 'myTimetable', 'myHomework'
            ));
        }

        $stats = [
            'students' => Student::where('school_id', $schoolId)->where('status', 'active')->count(),
            'staff' => StaffDetail::where('school_id', $schoolId)->where('is_active', true)->count(),
            'present_today' => AttendanceLog::where('school_id', $schoolId)
                ->where('attendable_type', 'student')
                ->whereDate('attendance_date', today())
                ->where('status', 'present')
                ->count(),
            'pending_leaves' => LeaveApplication::where('school_id', $schoolId)->where('status', 'pending')->count(),
            'active_buses' => Vehicle::where('school_id', $schoolId)->where('is_active', true)->count(),
            'fees_collected' => StudentFee::where('school_id', $schoolId)->sum('amount_paid'),
        ];

        $recentHomework = Homework::with(['grade', 'subject'])->where('school_id', $schoolId)->latest()->take(5)->get();
        $latestGps = GpsLog::with('vehicle')->where('school_id', $schoolId)->latest('recorded_at')->take(5)->get();

        return view('livewire.dashboard', compact('user', 'stats', 'recentHomework', 'latestGps'));
    }
}
