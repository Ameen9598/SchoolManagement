<?php

namespace App\Livewire\School;

use App\Models\CanteenItem;
use App\Models\HostelAllocation;
use App\Models\HostelRoom;
use App\Models\Student;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Hostel & Canteen Management')]
class HostelCanteenManager extends Component
{
    #[Url]
    public string $tab = 'hostel';

    public string $hostel_name = '';
    public string $room_number = '';
    public int $capacity = 4;
    public string $monthly_fee = '350';

    public ?int $allocRoomId = null;
    public ?int $allocStudentId = null;

    public string $itemName = '';
    public string $itemCategory = 'meal';
    public string $itemPrice = '5.00';

    public function setTab(string $tab): void
    {
        $this->tab = in_array($tab, ['hostel', 'canteen'], true) ? $tab : 'hostel';
    }

    public function addRoom(): void
    {
        $this->validate(['hostel_name' => 'required|string', 'room_number' => 'required|string']);
        HostelRoom::create([
            'school_id' => auth()->user()->school_id,
            'hostel_name' => $this->hostel_name,
            'room_number' => $this->room_number,
            'capacity' => $this->capacity,
            'monthly_fee' => $this->monthly_fee,
        ]);
        $this->reset(['hostel_name', 'room_number']);
        session()->flash('status', 'Hostel room added.');
    }

    public function allocateStudent(): void
    {
        $this->validate(['allocRoomId' => 'required|exists:hostel_rooms,id', 'allocStudentId' => 'required|exists:students,id']);
        $room = HostelRoom::findOrFail($this->allocRoomId);
        if ($room->occupied >= $room->capacity) {
            $this->addError('allocRoomId', 'Room is full.');
            return;
        }
        $room->increment('occupied');
        HostelAllocation::create([
            'school_id' => auth()->user()->school_id,
            'hostel_room_id' => $room->id,
            'student_id' => $this->allocStudentId,
            'allocated_at' => now()->toDateString(),
            'status' => 'active',
        ]);
        $this->reset(['allocRoomId', 'allocStudentId']);
        session()->flash('status', 'Student allocated to hostel room.');
    }

    public function vacateAllocation(int $allocationId): void
    {
        $alloc = HostelAllocation::where('school_id', auth()->user()->school_id)->findOrFail($allocationId);
        if ($alloc->status === 'active') {
            $alloc->update(['status' => 'vacated']);
            $alloc->room?->decrement('occupied');
            session()->flash('status', 'Student vacated from hostel room.');
        }
    }

    public function addCanteenItem(): void
    {
        $this->validate(['itemName' => 'required|string', 'itemPrice' => 'required|numeric|min:0']);
        CanteenItem::create([
            'school_id' => auth()->user()->school_id,
            'name' => $this->itemName,
            'category' => $this->itemCategory,
            'price' => $this->itemPrice,
            'is_available' => true,
        ]);
        $this->reset('itemName');
        session()->flash('status', 'Canteen item added.');
    }

    public function toggleItem(int $id): void
    {
        $item = CanteenItem::findOrFail($id);
        $item->update(['is_available' => ! $item->is_available]);
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.hostel-canteen-manager', [
            'rooms' => HostelRoom::where('school_id', $schoolId)->get(),
            'allocations' => HostelAllocation::with(['room', 'student'])->where('school_id', $schoolId)->latest()->get(),
            'students' => Student::where('school_id', $schoolId)->where('status', 'active')->get(),
            'canteenItems' => CanteenItem::where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
