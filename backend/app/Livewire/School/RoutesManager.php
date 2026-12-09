<?php

namespace App\Livewire\School;

use App\Models\BusRoute;
use App\Models\GpsLog;
use App\Models\Vehicle;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Bus Routes & Live GPS')]
class RoutesManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $vehicle_id = null;
    public string $name = '';
    public string $start_point = '';
    public string $end_point = '';
    public int $geofence_radius_meters = 250;

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'name' => 'required|string',
            'start_point' => 'required|string',
            'end_point' => 'required|string',
        ]);
        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'vehicle_id' => $this->vehicle_id,
            'name' => $this->name,
            'start_point' => $this->start_point,
            'end_point' => $this->end_point,
            'geofence_radius_meters' => $this->geofence_radius_meters,
            'is_active' => true,
        ];
        if ($this->editingId) {
            BusRoute::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Route updated.');
        } else {
            BusRoute::create($payload);
            session()->flash('status', 'Route created.');
        }
        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $r = BusRoute::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $r->id;
        $this->vehicle_id = $r->vehicle_id;
        $this->name = $r->name;
        $this->start_point = $r->start_point;
        $this->end_point = $r->end_point;
        $this->geofence_radius_meters = $r->geofence_radius_meters;
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        BusRoute::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        session()->flash('status', 'Route deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'vehicle_id', 'name', 'start_point', 'end_point']);
        $this->geofence_radius_meters = 250;
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.routes-manager', [
            'vehicles' => Vehicle::where('school_id', $schoolId)->get(),
            'routes' => BusRoute::with('vehicle')->where('school_id', $schoolId)->latest()->get(),
            'gpsLogs' => GpsLog::with('vehicle')->where('school_id', $schoolId)->latest('recorded_at')->take(10)->get(),
        ]);
    }
}
