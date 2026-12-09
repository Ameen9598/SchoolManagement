<?php

namespace App\Livewire\School;

use App\Models\Payroll;
use App\Models\SalaryStructure;
use App\Models\StaffDetail;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Staff Payroll & Salary')]
class PayrollManager extends Component
{
    public ?int $staff_id = null;
    public string $basic_salary = '3500';
    public string $allowances = '300';
    public string $deductions = '150';
    public string $month_year = '';

    public function mount(): void
    {
        $this->month_year = now()->format('Y-m');
    }

    public function saveStructure(): void
    {
        $this->validate([
            'staff_id' => 'required|exists:staff_details,id',
            'basic_salary' => 'required|numeric|min:0',
        ]);
        SalaryStructure::updateOrCreate(
            ['school_id' => auth()->user()->school_id, 'staff_id' => $this->staff_id],
            ['basic_salary' => $this->basic_salary, 'allowances' => $this->allowances, 'deductions' => $this->deductions]
        );
        session()->flash('status', 'Salary structure saved.');
    }

    public function generateMonthlyPayroll(): void
    {
        $schoolId = auth()->user()->school_id;
        $structures = SalaryStructure::where('school_id', $schoolId)->get();
        foreach ($structures as $st) {
            $gross = $st->basic_salary + $st->allowances;
            $net = $gross - $st->deductions;
            Payroll::firstOrCreate(
                ['school_id' => $schoolId, 'staff_id' => $st->staff_id, 'month_year' => $this->month_year],
                ['gross_salary' => $gross, 'deductions' => $st->deductions, 'net_salary' => $net, 'status' => 'pending']
            );
        }
        session()->flash('status', "Payroll generated for {$this->month_year}.");
    }

    public function markPaid(int $id): void
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->update(['status' => 'paid', 'paid_at' => now(), 'payment_ref' => 'PAY-' . time()]);
        session()->flash('status', 'Salary marked as paid.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.payroll-manager', [
            'staffList' => StaffDetail::with('user')->where('school_id', $schoolId)->get(),
            'structures' => SalaryStructure::with('staff.user')->where('school_id', $schoolId)->get(),
            'payrolls' => Payroll::with('staff.user')->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
