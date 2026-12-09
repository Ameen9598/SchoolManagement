<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiModule;
use App\Models\AttendanceLog;
use App\Models\BookIssue;
use App\Models\BusRoute;
use App\Models\CanteenItem;
use App\Models\Event;
use App\Models\Exam;
use App\Models\Holiday;
use App\Models\Homework;
use App\Models\HostelAllocation;
use App\Models\LeaveApplication;
use App\Models\LibraryBook;
use App\Models\Newsletter;
use App\Models\NotificationLog;
use App\Models\OnlineClass;
use App\Models\Payroll;
use App\Models\ProgressReport;
use App\Models\PtmSlot;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use App\Models\StudentDropLocation;
use App\Models\StudentFee;
use App\Models\Timetable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MobileDataController extends Controller
{
    public function modules(): JsonResponse
    {
        $user = auth('api')->user();
        $modules = ApiModule::firstOrCreate(['school_id' => $user->school_id]);
        return response()->json(['data' => $modules]);
    }

    public function attendance(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        if ($user->user_type === 'parent') {
            $studentIds = $user->children()->pluck('id');
            $logs = AttendanceLog::where('school_id', $user->school_id)
                ->where('attendable_type', 'student')
                ->whereIn('attendable_id', $studentIds)
                ->latest('attendance_date')
                ->get();
            return response()->json(['data' => $logs]);
        }

        $date = $request->query('date', now()->toDateString());
        $students = Student::with(['grade', 'section'])
            ->where('school_id', $user->school_id)
            ->where('status', 'active')
            ->get();

        $logs = AttendanceLog::where('school_id', $user->school_id)
            ->where('attendable_type', 'student')
            ->whereDate('attendance_date', $date)
            ->get()
            ->keyBy('attendable_id');

        $result = $students->map(fn ($s) => [
            'student' => $s,
            'attendance' => $logs->get($s->id),
        ]);

        return response()->json(['data' => $result]);
    }

    public function markAttendance(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'status' => 'required|in:present,absent,late,half_day,excused',
            'attendance_date' => 'nullable|date',
        ]);

        $student = Student::where('school_id', $user->school_id)->findOrFail($data['student_id']);
        $log = AttendanceLog::updateOrCreate(
            [
                'school_id' => $user->school_id,
                'attendable_type' => 'student',
                'attendable_id' => $student->id,
                'attendance_date' => $data['attendance_date'] ?? now()->toDateString(),
            ],
            [
                'grade_id' => $student->grade_id,
                'section_id' => $student->section_id,
                'status' => $data['status'],
                'check_in_at' => $data['status'] === 'present' ? now()->format('H:i:s') : null,
                'source' => 'mobile',
                'marked_by' => $user->id,
            ]
        );

        return response()->json(['message' => 'Attendance saved', 'data' => $log]);
    }

    public function homework(): JsonResponse
    {
        $user = auth('api')->user();
        $query = Homework::with(['grade', 'section', 'subject', 'staff.user'])
            ->where('school_id', $user->school_id);

        if ($user->user_type === 'parent' && ($child = $user->children()->first())) {
            $query->where('grade_id', $child->grade_id)->where('section_id', $child->section_id);
        }

        return response()->json(['data' => $query->latest()->get()]);
    }

    public function storeHomework(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        $data = $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
        ]);

        $hw = Homework::create([
            ...$data,
            'school_id' => $user->school_id,
            'staff_id' => $user->staffDetail->id,
            'notify_parents' => true,
        ]);

        NotificationLog::create([
            'school_id' => $user->school_id,
            'channel' => 'push',
            'title' => 'New Homework: ' . $hw->title,
            'body' => $hw->description,
            'status' => 'sent',
        ]);

        return response()->json(['message' => 'Homework created', 'data' => $hw], 201);
    }

    public function timetable(): JsonResponse
    {
        $user = auth('api')->user();
        $query = Timetable::with(['grade', 'section', 'subject', 'staff.user'])
            ->where('school_id', $user->school_id);

        if ($user->user_type === 'teacher' && $user->staffDetail) {
            $query->where('staff_id', $user->staffDetail->id);
        } elseif ($user->user_type === 'parent' && ($child = $user->children()->first())) {
            $query->where('grade_id', $child->grade_id)->where('section_id', $child->section_id);
        }

        return response()->json(['data' => $query->orderBy('start_time')->get()]);
    }

    public function leaves(): JsonResponse
    {
        $user = auth('api')->user();
        $query = LeaveApplication::with(['student', 'staff.user'])->where('school_id', $user->school_id);
        if ($user->user_type === 'parent') {
            $query->where('applied_by', $user->id);
        }
        return response()->json(['data' => $query->latest()->get()]);
    }

    public function storeLeave(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        $data = $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string',
            'student_id' => 'nullable|exists:students,id',
        ]);

        $leave = LeaveApplication::create([
            'school_id' => $user->school_id,
            'applicant_type' => $user->user_type === 'teacher' ? 'staff' : 'student',
            'student_id' => $data['student_id'] ?? $user->children()->first()?->id,
            'staff_id' => $user->user_type === 'teacher' ? $user->staffDetail?->id : null,
            'applied_by' => $user->id,
            'from_date' => $data['from_date'],
            'to_date' => $data['to_date'],
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Leave submitted', 'data' => $leave], 201);
    }

    public function reviewLeave(Request $request, int $id): JsonResponse
    {
        $user = auth('api')->user();
        $data = $request->validate(['status' => 'required|in:approved,rejected', 'review_remarks' => 'nullable|string']);
        $leave = LeaveApplication::where('school_id', $user->school_id)->findOrFail($id);
        $leave->update([
            'status' => $data['status'],
            'review_remarks' => $data['review_remarks'] ?? null,
            'reviewed_by' => $user->id,
        ]);
        return response()->json(['message' => 'Leave updated', 'data' => $leave]);
    }

    public function exams(): JsonResponse
    {
        $user = auth('api')->user();
        $exams = Exam::with(['grade', 'schedules.subject'])
            ->where('school_id', $user->school_id)
            ->where('is_published', true)
            ->latest()
            ->get();
        return response()->json(['data' => $exams]);
    }

    public function reports(): JsonResponse
    {
        $user = auth('api')->user();
        $query = ProgressReport::with(['exam', 'student', 'subject'])->where('school_id', $user->school_id);
        if ($user->user_type === 'parent') {
            $query->whereIn('student_id', $user->children()->pluck('id'));
        }
        return response()->json(['data' => $query->latest()->get()]);
    }

    public function events(): JsonResponse
    {
        return response()->json(['data' => Event::where('school_id', auth('api')->user()->school_id)->latest()->get()]);
    }

    public function holidays(): JsonResponse
    {
        return response()->json(['data' => Holiday::where('school_id', auth('api')->user()->school_id)->latest()->get()]);
    }

    public function newsletters(): JsonResponse
    {
        return response()->json(['data' => Newsletter::where('school_id', auth('api')->user()->school_id)->latest('published_at')->get()]);
    }

    public function ptmSlots(): JsonResponse
    {
        $slots = PtmSlot::with(['staff.user', 'grade', 'student'])
            ->where('school_id', auth('api')->user()->school_id)
            ->orderBy('meeting_date')
            ->get();
        return response()->json(['data' => $slots]);
    }

    public function bookPtmSlot(Request $request, int $id): JsonResponse
    {
        $user = auth('api')->user();
        $slot = PtmSlot::where('school_id', $user->school_id)->where('is_booked', false)->findOrFail($id);
        $slot->update([
            'is_booked' => true,
            'booked_by_parent_id' => $user->id,
            'student_id' => $request->input('student_id') ?? $user->children()->first()?->id,
            'notes' => $request->input('notes'),
        ]);
        return response()->json(['message' => 'PTM slot booked', 'data' => $slot]);
    }

    public function fees(): JsonResponse
    {
        $user = auth('api')->user();
        $query = StudentFee::with(['student', 'feeStructure'])->where('school_id', $user->school_id);
        if ($user->user_type === 'parent') {
            $query->whereIn('student_id', $user->children()->pluck('id'));
        }
        return response()->json(['data' => $query->latest()->get()]);
    }

    public function busTracking(): JsonResponse
    {
        $user = auth('api')->user();
        $child = $user->children()->with('dropLocation.route.vehicle.latestGps')->first();
        if ($child && $child->dropLocation) {
            return response()->json([
                'data' => [
                    'student' => $child->only(['id', 'name']),
                    'drop_location' => $child->dropLocation,
                    'route' => $child->dropLocation->route,
                    'vehicle' => $child->dropLocation->route?->vehicle,
                    'latest_gps' => $child->dropLocation->route?->vehicle?->latestGps,
                ],
            ]);
        }

        $route = BusRoute::with('vehicle.latestGps')->where('school_id', $user->school_id)->first();
        return response()->json([
            'data' => [
                'route' => $route,
                'vehicle' => $route?->vehicle,
                'latest_gps' => $route?->vehicle?->latestGps,
            ],
        ]);
    }

    public function updateDropLocation(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        $data = $request->validate([
            'pickup_address' => 'required|string',
            'drop_address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
        $child = $user->children()->firstOrFail();
        $route = BusRoute::where('school_id', $user->school_id)->firstOrFail();

        $loc = StudentDropLocation::updateOrCreate(
            ['school_id' => $user->school_id, 'student_id' => $child->id],
            [...$data, 'bus_route_id' => $route->id]
        );
        return response()->json(['message' => 'Drop location updated', 'data' => $loc]);
    }

    public function lms(): JsonResponse
    {
        $user = auth('api')->user();
        return response()->json([
            'data' => [
                'online_classes' => OnlineClass::with(['grade', 'section', 'subject'])
                    ->where('school_id', $user->school_id)->latest('scheduled_at')->get(),
                'quizzes' => Quiz::with(['grade', 'subject', 'questions'])
                    ->where('school_id', $user->school_id)->where('is_published', true)->latest()->get(),
            ],
        ]);
    }

    public function submitQuiz(Request $request, int $id): JsonResponse
    {
        $user = auth('api')->user();
        $quiz = Quiz::with('questions')->where('school_id', $user->school_id)->findOrFail($id);
        $answers = $request->input('answers', []);
        $score = 0;
        $total = 0;
        foreach ($quiz->questions as $q) {
            $total += $q->marks;
            if (($answers[$q->id] ?? null) === $q->correct_option) {
                $score += $q->marks;
            }
        }
        $student = $user->children()->first();
        $attempt = $student ? QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => $score,
            'total_marks' => $total,
        ]) : null;

        return response()->json(['message' => 'Quiz submitted', 'score' => $score, 'total_marks' => $total, 'data' => $attempt]);
    }

    public function library(): JsonResponse
    {
        $user = auth('api')->user();
        return response()->json([
            'data' => [
                'books' => LibraryBook::where('school_id', $user->school_id)->latest()->get(),
                'issued' => BookIssue::with(['book', 'student'])->where('school_id', $user->school_id)->latest()->get(),
            ],
        ]);
    }

    public function hostelCanteen(): JsonResponse
    {
        $user = auth('api')->user();
        return response()->json([
            'data' => [
                'hostel_allocations' => HostelAllocation::with(['room', 'student'])->where('school_id', $user->school_id)->get(),
                'canteen_items' => CanteenItem::where('school_id', $user->school_id)->where('is_available', true)->get(),
            ],
        ]);
    }

    public function payroll(): JsonResponse
    {
        $user = auth('api')->user();
        $query = Payroll::with('staff.user')->where('school_id', $user->school_id);
        if ($user->user_type === 'teacher' && $user->staffDetail) {
            $query->where('staff_id', $user->staffDetail->id);
        }
        return response()->json(['data' => $query->latest()->get()]);
    }
}
