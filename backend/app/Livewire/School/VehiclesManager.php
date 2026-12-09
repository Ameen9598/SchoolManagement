<?php

namespace App\Livewire\School;

use App\Models\GpsLog;
use App\Models\Vehicle;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Vehicles & Fleet')]
class VehiclesManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $vehicle_number = '';
    public string $model = '';
    public int $capacity = 40;
    public string $driver_name = '';
    public string $driver_phone = '';
    public string $gps_device_imei = '';

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate(['vehicle_number' => 'required|string', 'driver_name' => 'required|string']);
        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'vehicle_number' => $this->vehicle_number,
            'model' => $this->model ?: null,
            'capacity' => $this->capacity,
            'driver_name' => $this->driver_name,
            'driver_phone' => $this->driver_phone ?: null,
            'gps_device_imei' => $this->gps_device_imei ?: null,
            'is_active' => true,
        ];
        if ($this->editingId) {
            Vehicle::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Vehicle updated.');
        } else {
            Vehicle::create($payload);
            session()->flash('status', 'Vehicle added.');
        }
        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $v = Vehicle::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $v->id;
        $this->vehicle_number = $v->vehicle_number;
        $this->model = $v->model ?? '';
        $this->capacity = $v->capacity;
        $this->driver_name = $v->driver_name;
        $this->driver_phone = $v->driver_phone ?? '';
        $this->gps_device_imei = $v->gps_device_imei ?? '';
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Vehicle::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        session()->flash('status', 'Vehicle deleted.');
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

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'vehicle_number', 'model', 'driver_name', 'driver_phone', 'gps_device_imei']);
        $this->capacity = 40;
    }

    public function render()
    {
        return view('livewire.school.vehicles-manager', [
            'vehicles' => Vehicle::with('latestGps')->where('school_id', auth()->user()->school_id)->latest()->get(),
        ]);
    }
}
