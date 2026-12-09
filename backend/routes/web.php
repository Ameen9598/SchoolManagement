<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\PublicPages\OnlineAdmission;
use App\Livewire\School\AcademicsManager;
use App\Livewire\School\AdmissionsManager;
use App\Livewire\School\ApiModulesManager;
use App\Livewire\School\AttendanceManager;
use App\Livewire\School\ClassroomManager;
use App\Livewire\School\CommunicationManager;
use App\Livewire\School\EventsManager;
use App\Livewire\School\ExamsManager;
use App\Livewire\School\FeesManager;
use App\Livewire\School\HolidaysManager;
use App\Livewire\School\HomeworkManager;
use App\Livewire\School\HostelCanteenManager;
use App\Livewire\School\LeavesManager;
use App\Livewire\School\LibraryManager;
use App\Livewire\School\LmsManager;
use App\Livewire\School\MastersManager;
use App\Livewire\School\NewslettersManager;
use App\Livewire\School\OnlineClassesManager;
use App\Livewire\School\PayrollManager;
use App\Livewire\School\PtmManager;
use App\Livewire\School\QuizzesManager;
use App\Livewire\School\ReportsManager;
use App\Livewire\School\RoutesManager;
use App\Livewire\School\StaffManager;
use App\Livewire\School\StudentsManager;
use App\Livewire\School\TimetableManager;
use App\Livewire\School\TransportManager;
use App\Livewire\School\VehiclesManager;
use App\Livewire\SuperAdmin\GlobalSettingsManager;
use App\Livewire\SuperAdmin\HardwareManager;
use App\Livewire\SuperAdmin\SchoolsManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::get('/admission', OnlineAdmission::class)->name('public.admission');
Route::get('/login', Login::class)->name('login')->middleware('guest');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Super Admin Routes
    Route::prefix('super-admin')->group(function () {
        Route::get('/schools', SchoolsManager::class)->name('super.schools');
        Route::get('/hardware', HardwareManager::class)->name('super.hardware');
        Route::get('/settings', GlobalSettingsManager::class)->name('super.settings');
    });

    // School Admin & Teacher Routes
    Route::prefix('school')->group(function () {
        Route::get('/academics', AcademicsManager::class)->name('school.academics');
        Route::get('/staff', StaffManager::class)->name('school.staff');
        Route::get('/masters', MastersManager::class)->name('school.masters');
        Route::get('/students', StudentsManager::class)->name('school.students');
        Route::get('/attendance', AttendanceManager::class)->name('school.attendance');
        Route::get('/classroom', ClassroomManager::class)->name('school.classroom');
        Route::get('/homework', HomeworkManager::class)->name('school.homework');
        Route::get('/timetable', TimetableManager::class)->name('school.timetable');
        Route::get('/leaves', LeavesManager::class)->name('school.leaves');
        Route::get('/exams', ExamsManager::class)->name('school.exams');
        Route::get('/reports', ReportsManager::class)->name('school.reports');
        Route::get('/online-classes', OnlineClassesManager::class)->name('school.online-classes');
        Route::get('/quizzes', QuizzesManager::class)->name('school.quizzes');
        Route::get('/communication', CommunicationManager::class)->name('school.communication');
        Route::get('/events', EventsManager::class)->name('school.events');
        Route::get('/holidays', HolidaysManager::class)->name('school.holidays');
        Route::get('/newsletters', NewslettersManager::class)->name('school.newsletters');
        Route::get('/ptm', PtmManager::class)->name('school.ptm');
        Route::get('/transport', TransportManager::class)->name('school.transport');
        Route::get('/vehicles', VehiclesManager::class)->name('school.vehicles');
        Route::get('/routes', RoutesManager::class)->name('school.routes');
        Route::get('/fees', FeesManager::class)->name('school.fees');
        Route::get('/payroll', PayrollManager::class)->name('school.payroll');
        Route::get('/library', LibraryManager::class)->name('school.library');
        Route::get('/hostel-canteen', HostelCanteenManager::class)->name('school.hostel-canteen');
        Route::get('/admissions', AdmissionsManager::class)->name('school.admissions');
        Route::get('/lms', LmsManager::class)->name('school.lms');
        Route::get('/api-modules', ApiModulesManager::class)->name('school.api-modules');
    });
});
