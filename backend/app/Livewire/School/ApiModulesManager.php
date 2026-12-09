<?php

namespace App\Livewire\School;

use App\Models\ApiModule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Mobile App Feature Toggles')]
class ApiModulesManager extends Component
{
    public array $modules = [];

    public function mount(): void
    {
        $record = ApiModule::firstOrCreate(['school_id' => auth()->user()->school_id]);
        $this->modules = $record->only([
            'attendance', 'live_tracking', 'fees', 'timetable', 'leave',
            'newsletter', 'homework', 'ptm', 'event', 'exam', 'report', 'drop_location', 'holiday',
        ]);
    }

    public function toggleFeature(string $feature): void
    {
        $record = ApiModule::firstOrCreate(['school_id' => auth()->user()->school_id]);
        $newValue = ! ($this->modules[$feature] ?? false);
        $record->update([$feature => $newValue]);
        $this->modules[$feature] = $newValue;
        session()->flash('status', ucfirst(str_replace('_', ' ', $feature)) . ' module ' . ($newValue ? 'enabled' : 'disabled') . '.');
    }

    public function render()
    {
        return view('livewire.school.api-modules-manager');
    }
}
