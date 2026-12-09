<?php

namespace Database\Seeders;

use App\Models\AdmissionApplication;
use App\Models\ApiModule;
use App\Models\AttendanceLog;
use App\Models\BookIssue;
use App\Models\BusRoute;
use App\Models\CanteenItem;
use App\Models\ClassAlloted;
use App\Models\DeviceLog;
use App\Models\Event;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\FeeStructure;
use App\Models\GlobalSetting;
use App\Models\GpsLog;
use App\Models\Grade;
use App\Models\HardwareInventory;
use App\Models\Holiday;
use App\Models\Homework;
use App\Models\HostelAllocation;
use App\Models\HostelRoom;
use App\Models\LeaveApplication;
use App\Models\LibraryBook;
use App\Models\Newsletter;
use App\Models\OnlineClass;
use App\Models\Payroll;
use App\Models\Permission;
use App\Models\ProgressReport;
use App\Models\PtmSlot;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Role;
use App\Models\SalaryStructure;
use App\Models\School;
use App\Models\Section;
use App\Models\StaffDetail;
use App\Models\Student;
use App\Models\StudentDropLocation;
use App\Models\StudentFee;
use App\Models\StudentStatusLog;
use App\Models\Subject;
use App\Models\SubjectAlloted;
use App\Models\SubscriptionPackage;
use App\Models\Timetable;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Laratrust Roles & Permissions
        $roles = [
            'super_admin' => ['display_name' => 'Super Admin', 'description' => 'Platform-wide SaaS administrator'],
            'school_admin' => ['display_name' => 'School Admin', 'description' => 'Single school administrator'],
            'teacher' => ['display_name' => 'Teacher / Staff', 'description' => 'Teaching and school staff'],
            'parent' => ['display_name' => 'Parent', 'description' => 'Student parent / guardian'],
        ];

        $roleModels = [];
        foreach ($roles as $name => $meta) {
            $roleModels[$name] = Role::firstOrCreate(['name' => $name], $meta);
        }

        $permissionNames = [
            'manage-schools', 'manage-packages', 'manage-hardware', 'manage-global-settings',
            'manage-academics', 'manage-staff', 'manage-students', 'manage-attendance',
            'manage-homework', 'manage-timetable', 'manage-leaves', 'manage-exams',
            'manage-communication', 'manage-ptm', 'manage-transport', 'manage-fees',
            'manage-api-modules', 'view-reports',
        ];

        $permModels = [];
        foreach ($permissionNames as $perm) {
            $permModels[$perm] = Permission::firstOrCreate(
                ['name' => $perm],
                ['display_name' => ucwords(str_replace('-', ' ', $perm))]
            );
        }

        $roleModels['super_admin']->syncPermissions(array_values($permModels));
        $roleModels['school_admin']->syncPermissions([
            $permModels['manage-academics'], $permModels['manage-staff'], $permModels['manage-students'],
            $permModels['manage-attendance'], $permModels['manage-homework'], $permModels['manage-timetable'],
            $permModels['manage-leaves'], $permModels['manage-exams'], $permModels['manage-communication'],
            $permModels['manage-ptm'], $permModels['manage-transport'], $permModels['manage-fees'],
            $permModels['manage-api-modules'], $permModels['view-reports'],
        ]);
        $roleModels['teacher']->syncPermissions([
            $permModels['manage-attendance'], $permModels['manage-homework'], $permModels['manage-timetable'],
            $permModels['manage-leaves'], $permModels['manage-exams'], $permModels['manage-ptm'],
            $permModels['view-reports'],
        ]);

        // 2. Subscription Package & School
        $package = SubscriptionPackage::create([
            'name' => 'Enterprise Smart Campus',
            'price' => 299.00,
            'billing_cycle' => 'monthly',
            'max_students' => 2000,
            'max_staff' => 200,
            'features' => ['biometric_attendance', 'gps_live_tracking', 'parent_mobile_app', 'sms_alerts'],
            'is_active' => true,
        ]);

        $school = School::create([
            'name' => 'Kalam International School',
            'code' => 'KIS-001',
            'email' => 'info@kalam.edu',
            'phone' => '+1-555-0100',
            'address' => '100 Academic Way, Tech Park',
            'city' => 'Austin',
            'state' => 'TX',
            'subscription_package_id' => $package->id,
            'subscription_expires_at' => now()->addYear(),
            'academic_year' => '2026-2027',
            'is_active' => true,
        ]);

        // 3. School-Wise Mobile Feature Toggles (All Enabled)
        ApiModule::create([
            'school_id' => $school->id,
            'attendance' => true,
            'live_tracking' => true,
            'fees' => true,
            'timetable' => true,
            'leave' => true,
            'newsletter' => true,
            'homework' => true,
            'ptm' => true,
            'event' => true,
            'exam' => true,
            'report' => true,
            'drop_location' => true,
            'holiday' => true,
        ]);

        // 4. Hardware Inventory & Global Settings
        HardwareInventory::create([
            'school_id' => $school->id,
            'device_type' => 'biometric',
            'serial_number' => 'BIO-ZK-9001',
            'model_name' => 'ZKTeco SpeedFace V5L',
            'status' => 'assigned',
            'assigned_at' => now(),
            'notes' => 'Main Gate Entrance',
        ]);
        HardwareInventory::create([
            'school_id' => $school->id,
            'device_type' => 'gps',
            'serial_number' => 'GPS-GT06-8801',
            'imei_or_sim' => '867530900012345',
            'model_name' => 'Concox GT06N',
            'status' => 'assigned',
            'assigned_at' => now(),
            'notes' => 'School Bus #1',
        ]);

        GlobalSetting::insert([
            ['group' => 'sms', 'key' => 'sms_provider', 'value' => 'twilio', 'is_encrypted' => false, 'created_at' => now(), 'updated_at' => now()],
            ['group' => 'notifications', 'key' => 'fcm_enabled', 'value' => 'true', 'is_encrypted' => false, 'created_at' => now(), 'updated_at' => now()],
            ['group' => 'payment_gateway', 'key' => 'payment_provider', 'value' => 'stripe', 'is_encrypted' => false, 'created_at' => now(), 'updated_at' => now()],
            ['group' => 'backups', 'key' => 'auto_backup_daily', 'value' => 'true', 'is_encrypted' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 5. Users (1 per role)
        $superAdmin = User::create([
            'name' => 'Platform Super Admin',
            'email' => 'superadmin@app.com',
            'phone' => '9999990001',
            'user_type' => 'super_admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $superAdmin->addRole($roleModels['super_admin']);

        $schoolAdmin = User::create([
            'school_id' => $school->id,
            'name' => 'Dr. Evelyn Carter (School Admin)',
            'email' => 'school@app.com',
            'phone' => '9999990002',
            'user_type' => 'school_admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $schoolAdmin->addRole($roleModels['school_admin']);

        $teacherUser = User::create([
            'school_id' => $school->id,
            'name' => 'Rashid',
            'email' => 'teacher@app.com',
            'phone' => '9999990003',
            'user_type' => 'teacher',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $teacherUser->addRole($roleModels['teacher']);

        $parentUser = User::create([
            'school_id' => $school->id,
            'name' => 'Sarah Jenkins',
            'email' => 'parent@app.com',
            'phone' => '9999990004',
            'user_type' => 'parent',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $parentUser->addRole($roleModels['parent']);

        // 6. Academics: 1 Grade, 1 Section, 1 Subject, 1 StaffDetail, Allotments
        $grade = Grade::create([
            'school_id' => $school->id,
            'name' => 'Grade 8',
            'code' => 'G8',
            'sort_order' => 8,
        ]);

        $section = Section::create([
            'school_id' => $school->id,
            'grade_id' => $grade->id,
            'name' => 'A',
            'capacity' => 35,
        ]);

        $subject = Subject::create([
            'school_id' => $school->id,
            'name' => 'Mathematics',
            'code' => 'MATH-801',
            'type' => 'core',
        ]);

        $staff = StaffDetail::create([
            'school_id' => $school->id,
            'user_id' => $teacherUser->id,
            'employee_code' => 'EMP-101',
            'designation' => 'Senior Mathematics Teacher',
            'department' => 'Mathematics',
            'qualification' => 'M.Sc. Mathematics',
            'joining_date' => '2023-06-15',
            'biometric_id' => 'BIO-STAFF-101',
            'phone' => '9999990003',
            'is_active' => true,
        ]);

        ClassAlloted::create([
            'school_id' => $school->id,
            'staff_id' => $staff->id,
            'grade_id' => $grade->id,
            'section_id' => $section->id,
            'academic_year' => '2026-2027',
            'is_class_teacher' => true,
        ]);

        SubjectAlloted::create([
            'school_id' => $school->id,
            'staff_id' => $staff->id,
            'grade_id' => $grade->id,
            'section_id' => $section->id,
            'subject_id' => $subject->id,
            'academic_year' => '2026-2027',
        ]);

        // 7. Student & Status Log
        $student = Student::create([
            'school_id' => $school->id,
            'parent_user_id' => $parentUser->id,
            'grade_id' => $grade->id,
            'section_id' => $section->id,
            'admission_no' => 'GIA-2026-001',
            'roll_no' => '01',
            'name' => 'Abdullah',
            'dob' => '2012-05-14',
            'gender' => 'male',
            'blood_group' => 'O+',
            'biometric_id' => 'BIO-STU-001',
            'parent_name' => 'Sarah Jenkins',
            'parent_phone' => '9999990004',
            'parent_email' => 'parent@app.com',
            'address' => '42 Oakwood Avenue, Austin, TX',
            'status' => 'active',
            'academic_year' => '2026-2027',
        ]);

        StudentStatusLog::create([
            'school_id' => $school->id,
            'student_id' => $student->id,
            'to_grade_id' => $grade->id,
            'to_section_id' => $section->id,
            'action' => 'enrolled',
            'academic_year' => '2026-2027',
            'remarks' => 'Initial enrollment for 2026-2027',
            'action_by' => $schoolAdmin->id,
        ]);

        // 8. Attendance & Biometric Device Logs
        DeviceLog::create([
            'school_id' => $school->id,
            'device_serial' => 'BIO-ZK-9001',
            'biometric_user_id' => 'BIO-STU-001',
            'punched_at' => now()->setTime(8, 15),
            'punch_type' => 'in',
            'raw_payload' => ['device' => 'ZKTeco', 'verify_mode' => 'face'],
            'is_processed' => true,
        ]);

        AttendanceLog::create([
            'school_id' => $school->id,
            'attendable_type' => 'student',
            'attendable_id' => $student->id,
            'grade_id' => $grade->id,
            'section_id' => $section->id,
            'attendance_date' => now()->toDateString(),
            'status' => 'present',
            'check_in_at' => '08:15:00',
            'source' => 'biometric',
            'marked_by' => $teacherUser->id,
        ]);

        // 9. Classroom: Homework, Timetable, Leave, Exam & Progress Report
        Homework::create([
            'school_id' => $school->id,
            'grade_id' => $grade->id,
            'section_id' => $section->id,
            'subject_id' => $subject->id,
            'staff_id' => $staff->id,
            'title' => 'Linear Equations Practice Set',
            'description' => 'Complete Exercise 4.2 questions 1 to 15 in your notebook.',
            'due_date' => now()->addDays(2)->toDateString(),
            'notify_parents' => true,
        ]);

        Timetable::create([
            'school_id' => $school->id,
            'grade_id' => $grade->id,
            'section_id' => $section->id,
            'subject_id' => $subject->id,
            'staff_id' => $staff->id,
            'day_of_week' => strtolower(now()->format('l')) === 'sunday' ? 'monday' : strtolower(now()->format('l')),
            'period' => 'Period 1',
            'start_time' => '09:00:00',
            'end_time' => '09:50:00',
            'room_no' => 'Room 204',
        ]);

        LeaveApplication::create([
            'school_id' => $school->id,
            'applicant_type' => 'student',
            'student_id' => $student->id,
            'applied_by' => $parentUser->id,
            'from_date' => now()->addDays(5)->toDateString(),
            'to_date' => now()->addDays(6)->toDateString(),
            'reason' => 'Family out-of-town travel',
            'status' => 'pending',
        ]);

        $exam = Exam::create([
            'school_id' => $school->id,
            'grade_id' => $grade->id,
            'name' => 'Mid-Term Examination',
            'academic_year' => '2026-2027',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(15)->toDateString(),
            'is_published' => true,
        ]);

        ExamSchedule::create([
            'exam_id' => $exam->id,
            'subject_id' => $subject->id,
            'exam_date' => now()->addDays(10)->toDateString(),
            'start_time' => '09:30:00',
            'end_time' => '12:00:00',
            'max_marks' => 100,
            'passing_marks' => 35,
            'room_no' => 'Hall A',
        ]);

        ProgressReport::create([
            'school_id' => $school->id,
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'marks_obtained' => 92.00,
            'max_marks' => 100.00,
            'grade_letter' => 'A+',
            'remarks' => 'Excellent analytical problem-solving skills.',
        ]);

        // 10. Schedules & Communication: Event, Holiday, Newsletter, PTM Slot
        Event::create([
            'school_id' => $school->id,
            'title' => 'Annual Science & Robotics Expo',
            'description' => 'Students showcase STEM prototypes in the main auditorium.',
            'event_date' => now()->addDays(14)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '14:00:00',
            'location' => 'Main Auditorium',
            'audience' => 'all',
        ]);

        Holiday::create([
            'school_id' => $school->id,
            'title' => 'Winter Break',
            'start_date' => now()->addDays(20)->toDateString(),
            'end_date' => now()->addDays(27)->toDateString(),
            'description' => 'School closed for winter holidays.',
        ]);

        Newsletter::create([
            'school_id' => $school->id,
            'title' => 'Term 1 Academic & Transport Circular',
            'content' => 'Parents are requested to review updated bus stop timings and biometric ID card guidelines.',
            'category' => 'circular',
            'published_at' => now(),
            'created_by' => $schoolAdmin->id,
        ]);

        PtmSlot::create([
            'school_id' => $school->id,
            'staff_id' => $staff->id,
            'grade_id' => $grade->id,
            'meeting_date' => now()->addDays(3)->toDateString(),
            'start_time' => '15:00:00',
            'end_time' => '15:20:00',
            'location' => 'Room 204',
            'is_booked' => false,
        ]);

        // 11. Transport & Live GPS Tracking
        $vehicle = Vehicle::create([
            'school_id' => $school->id,
            'vehicle_number' => 'TX-BUS-101',
            'model' => 'Blue Bird Vision',
            'capacity' => 45,
            'driver_name' => 'Robert Miller',
            'driver_phone' => '+1-555-0199',
            'gps_device_imei' => '867530900012345',
            'is_active' => true,
        ]);

        $route = BusRoute::create([
            'school_id' => $school->id,
            'vehicle_id' => $vehicle->id,
            'name' => 'Route 1 - Oakwood Express',
            'start_point' => 'Oakwood Circle',
            'end_point' => 'Greenfield Campus',
            'geofence_radius_meters' => 250,
            'stops' => [
                ['name' => 'Oakwood Circle', 'lat' => 30.2672, 'lng' => -97.7431],
                ['name' => 'Cedar Park Stop', 'lat' => 30.2715, 'lng' => -97.7380],
                ['name' => 'Greenfield Campus', 'lat' => 30.2780, 'lng' => -97.7310],
            ],
            'is_active' => true,
        ]);

        StudentDropLocation::create([
            'school_id' => $school->id,
            'student_id' => $student->id,
            'bus_route_id' => $route->id,
            'pickup_address' => '42 Oakwood Avenue, Austin, TX',
            'drop_address' => '42 Oakwood Avenue, Austin, TX',
            'latitude' => 30.2672000,
            'longitude' => -97.7431000,
            'geofence_alert_enabled' => true,
        ]);

        GpsLog::create([
            'school_id' => $school->id,
            'vehicle_id' => $vehicle->id,
            'device_imei' => '867530900012345',
            'latitude' => 30.2715000,
            'longitude' => -97.7380000,
            'speed_kmh' => 34.50,
            'heading' => 45.00,
            'ignition_on' => true,
            'geofence_status' => 'approaching_stop',
            'recorded_at' => now(),
            'raw_packet' => '$GPRMC,081500,A,3016.29,N,09744.28,W,18.6,45.0,091226*0A',
        ]);

        // 12. Fees Management
        $feeStructure = FeeStructure::create([
            'school_id' => $school->id,
            'grade_id' => $grade->id,
            'title' => 'Tuition Fee - Quarter 1',
            'amount' => 1250.00,
            'frequency' => 'quarterly',
            'due_date' => now()->addDays(15)->toDateString(),
            'academic_year' => '2026-2027',
        ]);

        StudentFee::create([
            'school_id' => $school->id,
            'student_id' => $student->id,
            'fee_structure_id' => $feeStructure->id,
            'amount_due' => 1250.00,
            'amount_paid' => 500.00,
            'status' => 'partial',
            'payment_method' => 'card',
            'transaction_ref' => 'TXN-2026-8812',
        ]);

        // 13. Staff Payroll & Salary
        SalaryStructure::create([
            'school_id' => $school->id,
            'staff_id' => $staff->id,
            'basic_salary' => 4500.00,
            'allowances' => 500.00,
            'deductions' => 250.00,
        ]);
        Payroll::create([
            'school_id' => $school->id,
            'staff_id' => $staff->id,
            'month_year' => now()->format('Y-m'),
            'gross_salary' => 5000.00,
            'deductions' => 250.00,
            'net_salary' => 4750.00,
            'status' => 'paid',
            'paid_at' => now(),
            'payment_ref' => 'PAY-' . now()->format('Ym') . '-101',
        ]);

        // 14. Library Management
        $book = LibraryBook::create([
            'school_id' => $school->id,
            'title' => 'Higher Algebra & Problem Solving',
            'author' => 'H.S. Hall',
            'isbn' => '978-0-14-044913-6',
            'category' => 'Mathematics',
            'total_copies' => 5,
            'available_copies' => 4,
        ]);
        BookIssue::create([
            'school_id' => $school->id,
            'library_book_id' => $book->id,
            'student_id' => $student->id,
            'issued_at' => now()->subDays(3)->toDateString(),
            'due_date' => now()->addDays(11)->toDateString(),
            'status' => 'issued',
        ]);

        // 15. Hostel & Canteen Management
        $room = HostelRoom::create([
            'school_id' => $school->id,
            'hostel_name' => 'Kalam Boys Hostel',
            'room_number' => 'B-102',
            'capacity' => 4,
            'occupied' => 1,
            'monthly_fee' => 350.00,
        ]);
        HostelAllocation::create([
            'school_id' => $school->id,
            'hostel_room_id' => $room->id,
            'student_id' => $student->id,
            'allocated_at' => now()->subMonth()->toDateString(),
            'status' => 'active',
        ]);
        CanteenItem::create([
            'school_id' => $school->id,
            'name' => 'Healthy Veg Lunch Thali',
            'category' => 'meal',
            'price' => 4.50,
            'is_available' => true,
        ]);

        // 16. Online Admission Applications
        AdmissionApplication::create([
            'school_id' => $school->id,
            'grade_id' => $grade->id,
            'application_no' => 'ADM-2026-1001',
            'student_name' => 'Aarav Sharma',
            'dob' => '2013-08-20',
            'gender' => 'male',
            'parent_name' => 'Rajesh Sharma',
            'parent_email' => 'rajesh.sharma@example.com',
            'parent_phone' => '9876543210',
            'previous_school' => 'Sunrise Public School',
            'status' => 'pending',
        ]);

        // 17. Online Classes & Quizzes (LMS)
        OnlineClass::create([
            'school_id' => $school->id,
            'grade_id' => $grade->id,
            'section_id' => $section->id,
            'subject_id' => $subject->id,
            'staff_id' => $staff->id,
            'title' => 'Quadratic Equations Live Workshop',
            'meeting_url' => 'https://meet.google.com/kalam-math-801',
            'platform' => 'Google Meet',
            'scheduled_at' => now()->addDay()->setTime(10, 0),
            'duration_minutes' => 45,
        ]);

        $quiz = Quiz::create([
            'school_id' => $school->id,
            'grade_id' => $grade->id,
            'subject_id' => $subject->id,
            'staff_id' => $staff->id,
            'title' => 'Algebra Quick Check Quiz',
            'duration_minutes' => 15,
            'is_published' => true,
        ]);
        QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => 'If 2x + 6 = 14, what is the value of x?',
            'options' => ['2', '4', '6', '8'],
            'correct_option' => '4',
            'marks' => 5,
        ]);
    }
}
