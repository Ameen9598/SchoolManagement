<?php

namespace App\Livewire\School;

use App\Models\FeeStructure;
use App\Models\Grade;
use App\Models\StudentFee;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Fees Management')]
class FeesManager extends Component
{
    public string $title = '';
    public string $amount = '500';
    public ?int $grade_id = null;

    public function addFeeStructure(): void
    {
        $this->validate(['title' => 'required|string', 'amount' => 'required|numeric|min:1', 'grade_id' => 'required|exists:grades,id']);
        FeeStructure::create([
            'school_id' => auth()->user()->school_id,
            'grade_id' => $this->grade_id,
            'title' => $this->title,
            'amount' => $this->amount,
            'due_date' => now()->addDays(15)->toDateString(),
        ]);
        $this->reset('title');
        session()->flash('status', 'Fee structure created.');
    }

    public function markPaid(int $studentFeeId): void
    {
        $fee = StudentFee::findOrFail($studentFeeId);
        $fee->update([
            'amount_paid' => $fee->amount_due,
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => 'cash',
        ]);
        session()->flash('status', 'Fee marked as paid.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.fees-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'structures' => FeeStructure::with('grade')->where('school_id', $schoolId)->latest()->get(),
            'studentFees' => StudentFee::with(['student', 'feeStructure'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
