<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\DeviceLog;
use App\Models\GpsLog;
use App\Models\HardwareInventory;
use App\Models\Student;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HardwareController extends Controller
{
    public function biometricPunch(Request $request): JsonResponse
    {
        $data = $request->validate([
            'device_serial' => 'required|string',
            'biometric_user_id' => 'required|string',
            'punch_type' => 'nullable|in:in,out,unknown',
        ]);

        $device = HardwareInventory::where('serial_number', $data['device_serial'])->firstOrFail();

        $log = DeviceLog::create([
            'school_id' => $device->school_id,
            'device_serial' => $data['device_serial'],
            'biometric_user_id' => $data['biometric_user_id'],
            'punched_at' => now(),
            'punch_type' => $data['punch_type'] ?? 'in',
            'raw_payload' => $request->all(),
            'is_processed' => true,
        ]);

        $student = Student::where('school_id', $device->school_id)
            ->where('biometric_id', $data['biometric_user_id'])
            ->first();

        if ($student) {
            AttendanceLog::updateOrCreate(
                [
                    'school_id' => $device->school_id,
                    'attendable_type' => 'student',
                    'attendable_id' => $student->id,
                    'attendance_date' => today(),
                ],
                [
                    'grade_id' => $student->grade_id,
                    'section_id' => $student->section_id,
                    'status' => 'present',
                    'check_in_at' => now()->format('H:i:s'),
                    'source' => 'biometric',
                ]
            );
        }

        return response()->json(['message' => 'Biometric punch logged', 'data' => $log], 201);
    }

    public function gpsPing(Request $request): JsonResponse
    {
        $data = $request->validate([
            'device_imei' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'speed_kmh' => 'nullable|numeric',
            'heading' => 'nullable|numeric',
            'ignition_on' => 'nullable|boolean',
            'raw_packet' => 'nullable|string',
        ]);

        $vehicle = Vehicle::where('gps_device_imei', $data['device_imei'])->firstOrFail();

        $gps = GpsLog::create([
            'school_id' => $vehicle->school_id,
            'vehicle_id' => $vehicle->id,
            'device_imei' => $data['device_imei'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'speed_kmh' => $data['speed_kmh'] ?? 0,
            'heading' => $data['heading'] ?? 0,
            'ignition_on' => $data['ignition_on'] ?? true,
            'geofence_status' => 'outside',
            'recorded_at' => now(),
            'raw_packet' => $data['raw_packet'] ?? null,
        ]);

        return response()->json(['message' => 'GPS telemetry recorded', 'data' => $gps], 201);
    }
}
