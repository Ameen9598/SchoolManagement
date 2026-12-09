<?php

namespace App\Livewire\SuperAdmin;

use App\Models\ApiModule;
use App\Models\School;
use App\Models\SubscriptionPackage;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Schools & Packages')]
class SchoolsManager extends Component
{
    public string $name = '';
    public string $code = '';
    public string $email = '';
    public string $phone = '';
    public string $city = '';
    public ?int $subscription_package_id = null;

    public string $pkgName = '';
    public string $pkgPrice = '199';
    public string $pkgCycle = 'monthly';

    public function createSchool(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:schools,code',
            'email' => 'nullable|email',
        ]);

        $school = School::create([
            'name' => $this->name,
            'code' => $this->code,
            'email' => $this->email,
            'phone' => $this->phone,
            'city' => $this->city,
            'subscription_package_id' => $this->subscription_package_id,
            'subscription_expires_at' => now()->addYear(),
            'is_active' => true,
        ]);

        ApiModule::create(['school_id' => $school->id]);
        $this->reset(['name', 'code', 'email', 'phone', 'city', 'subscription_package_id']);
        session()->flash('status', 'School created with default mobile API modules.');
    }

    public function createPackage(): void
    {
        $this->validate(['pkgName' => 'required|string', 'pkgPrice' => 'required|numeric|min:0']);
        SubscriptionPackage::create([
            'name' => $this->pkgName,
            'price' => $this->pkgPrice,
            'billing_cycle' => $this->pkgCycle,
            'is_active' => true,
        ]);
        $this->reset(['pkgName']);
        session()->flash('status', 'Subscription package added.');
    }

    public function toggleSchool(int $id): void
    {
        $school = School::findOrFail($id);
        $school->update(['is_active' => ! $school->is_active]);
    }

    public function render()
    {
        return view('livewire.super-admin.schools-manager', [
            'schools' => School::with('package')->latest()->get(),
            'packages' => SubscriptionPackage::latest()->get(),
        ]);
    }
}
