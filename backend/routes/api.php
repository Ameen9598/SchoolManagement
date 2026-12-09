<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HardwareController;
use App\Http\Controllers\Api\MobileDataController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes (/api/auth/*)
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/send-otp', [AuthController::class, 'sendOtp']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
});

// Hardware Ingestion Routes (/api/hardware/*)
Route::prefix('hardware')->group(function () {
    Route::post('/biometric-punch', [HardwareController::class, 'biometricPunch']);
    Route::post('/gps-ping', [HardwareController::class, 'gpsPing']);
});

// Protected Mobile App Routes (/api/verified/*)
Route::prefix('verified')->middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::post('/fcm-token', [AuthController::class, 'updateFcmToken']);

    Route::get('/modules', [MobileDataController::class, 'modules']);
    Route::get('/attendance', [MobileDataController::class, 'attendance']);
    Route::post('/attendance', [MobileDataController::class, 'markAttendance']);

    Route::get('/homework', [MobileDataController::class, 'homework']);
    Route::post('/homework', [MobileDataController::class, 'storeHomework']);

    Route::get('/timetable', [MobileDataController::class, 'timetable']);

    Route::get('/leaves', [MobileDataController::class, 'leaves']);
    Route::post('/leaves', [MobileDataController::class, 'storeLeave']);
    Route::post('/leaves/{id}/review', [MobileDataController::class, 'reviewLeave']);

    Route::get('/exams', [MobileDataController::class, 'exams']);
    Route::get('/reports', [MobileDataController::class, 'reports']);

    Route::get('/events', [MobileDataController::class, 'events']);
    Route::get('/holidays', [MobileDataController::class, 'holidays']);
    Route::get('/newsletters', [MobileDataController::class, 'newsletters']);

    Route::get('/ptm', [MobileDataController::class, 'ptmSlots']);
    Route::post('/ptm/{id}/book', [MobileDataController::class, 'bookPtmSlot']);

    Route::get('/fees', [MobileDataController::class, 'fees']);

    Route::get('/bus-tracking', [MobileDataController::class, 'busTracking']);
    Route::post('/drop-location', [MobileDataController::class, 'updateDropLocation']);

    Route::get('/lms', [MobileDataController::class, 'lms']);
    Route::post('/lms/quizzes/{id}/submit', [MobileDataController::class, 'submitQuiz']);
    Route::get('/library', [MobileDataController::class, 'library']);
    Route::get('/hostel-canteen', [MobileDataController::class, 'hostelCanteen']);
    Route::get('/payroll', [MobileDataController::class, 'payroll']);
});
