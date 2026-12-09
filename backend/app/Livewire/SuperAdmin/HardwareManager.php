<?php

namespace App\Livewire\SuperAdmin;

use App\Models\HardwareInventory;
use App\Models\School;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Hardware Inventory')]
class HardwareManager extends Component
{
    public string $device_type = 'biometric';
    public string $serial_number = '';
    public string $imei_or_sim = '';
    public string $model_name = '';
    public ?int $school_id = null;

    public function addDevice(): void
    {
        $this->validate([
            'device_type' => 'required|in:biometric,gps,router,sim_card',
            'serial_number' => 'required|string|unique:hardware_inventories,serial_number',
        ]);

        HardwareInventory::create([
            'school_id' => $this->school_id ?: null,
            'device_type' => $this->device_type,
            'serial_number' => $this->serial_number,
            'imei_or_sim' => $this->imei_or_sim ?: null,
            'model_name' => $this->model_name ?: null,
            'status' => $this->school_id ? 'assigned' : 'in_stock',
            'assigned_at' => $this->school_id ? now() : null,
        ]);

        $this->reset(['serial_number', 'imei_or_sim', 'model_name', 'school_id']);
        session()->flash('status', 'Hardware device registered.');
    }

    public function render()
    {
        return view('livewire.super-admin.hardware-manager', [
            'devices' => HardwareInventory::with('school')->latest()->get(),
            'schools' => School::orderBy('name')->get(),
        ]);
    }
}
