<?php

namespace App\Livewire\SuperAdmin;

use App\Models\GlobalSetting;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Global Settings')]
class GlobalSettingsManager extends Component
{
    public string $group = 'sms';
    public string $key = '';
    public string $value = '';

    public function saveSetting(): void
    {
        $this->validate(['key' => 'required|string', 'value' => 'required|string']);
        GlobalSetting::updateOrCreate(
            ['key' => $this->key],
            ['group' => $this->group, 'value' => $this->value]
        );
        $this->reset(['key', 'value']);
        session()->flash('status', 'Global setting saved.');
    }

    public function render()
    {
        return view('livewire.super-admin.global-settings-manager', [
            'settings' => GlobalSetting::orderBy('group')->get(),
        ]);
    }
}
