<?php

namespace App\Livewire\School;

use App\Models\BusRoute;
use App\Models\GpsLog;
use App\Models\StudentDropLocation;
use App\Models\Vehicle;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Transport & Live GPS')]
class TransportManager extends Component
{
    public string $vehicle_number = '';
    public string $driver_name = '';
    public string $driver_phone = '';
    public string $gps_device_imei = '';

    public function addVehicle(): void
    {
        $this->validate(['vehicle_number' => 'required|string', 'driver_name' => 'required|string']);
        Vehicle::create([
            'school_id' => auth()->user()->school_id,
            'vehicle_number' => $this->vehicle_number,
            'driver_name' => $this->driver_name,
            'driver_phone' => $this->driver_phone,
            'gps_device_imei' => $this->gps_device_imei,
            'is_active' => true,
        ]);
        $this->reset(['vehicle_number', 'driver_name', 'driver_phone', 'gps_device_imei']);
        session()->flash('status', 'Vehicle added.');
    }

    public function simulateGpsPing(int $vehicleId): void
    {
        $vehicle = Vehicle::findOrFail($vehicleId);
        $lat = 30.2672 + (rand(-50, 50) / 10000);
        $lng = -97.7431 + (rand(-50, 50) / 10000);

        GpsLog::create([
            'school_id' => $vehicle->school_id,
            'vehicle_id' => $vehicle->id,
            'device_imei' => $vehicle->gps_device_imei ?: 'SIM-IMEI-001',
            'latitude' => $lat,
            'longitude' => $lng,
            'speed_kmh' => rand(15, 55),
            'heading' => rand(0, 359),
            'ignition_on' => true,
            'geofence_status' => 'approaching_stop',
            'recorded_at' => now(),
            'raw_packet' => '$GPRMC,LIVE,A,' . $lat . ',' . $lng,
        ]);
        session()->flash('status', "GPS ping recorded for {$vehicle->vehicle_number}.");
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.transport-manager', [
            'vehicles' => Vehicle::with('latestGps')->where('school_id', $schoolId)->get(),
            'routes' => BusRoute::with('vehicle')->where('school_id', $schoolId)->get(),
            'dropLocations' => StudentDropLocation::with(['student', 'route'])->where('school_id', $schoolId)->get(),
        ]);
    }
}
