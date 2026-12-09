<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <!-- Sub-navigation Tabs -->
    <div class="flex gap-2 border-b border-slate-200 pb-3">
        <button type="button" wire:click="setTab('hostel')" class="px-4 py-2 rounded-lg text-sm font-medium {{ $tab === 'hostel' ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            Hostel Rooms &amp; Allocations
        </button>
        <button type="button" wire:click="setTab('canteen')" class="px-4 py-2 rounded-lg text-sm font-medium {{ $tab === 'canteen' ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            Canteen &amp; Stationery
        </button>
    </div>

    @if($tab === 'hostel')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <h3 class="font-semibold text-slate-900 mb-3">Add Hostel Room</h3>
                <form wire:submit="addRoom" class="grid grid-cols-2 gap-3 text-sm">
                    <input wire:model="hostel_name" placeholder="Hostel Name" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input wire:model="room_number" placeholder="Room #" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input wire:model="capacity" type="number" placeholder="Capacity" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input wire:model="monthly_fee" type="number" step="0.01" placeholder="Monthly Fee" class="rounded-lg border border-slate-300 px-3 py-2">
                    <button class="col-span-2 bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700">Add Hostel Room</button>
                </form>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <h3 class="font-semibold text-slate-900 mb-3">Allocate Student to Room</h3>
                <form wire:submit="allocateStudent" class="space-y-3 text-sm">
                    <select wire:model="allocRoomId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Hostel Room</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->hostel_name }} - {{ $r->room_number }} ({{ $r->occupied }}/{{ $r->capacity }})</option>
                        @endforeach
                    </select>
                    <select wire:model="allocStudentId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Student</option>
                        @foreach($students as $st)
                            <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->admission_no }})</option>
                        @endforeach
                    </select>
                    @error('allocRoomId') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                    <button class="w-full bg-slate-900 text-white py-2 rounded-lg font-medium hover:bg-slate-800">Allocate Student</button>
                </form>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Hostel Rooms List</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-500 uppercase border-b">
                        <tr><th class="py-2">Hostel Name</th><th class="py-2">Room #</th><th class="py-2">Capacity</th><th class="py-2">Occupied</th><th class="py-2">Monthly Fee</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($rooms as $r)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $r->hostel_name }}</td>
                            <td class="py-2.5">{{ $r->room_number }}</td>
                            <td class="py-2.5">{{ $r->capacity }}</td>
                            <td class="py-2.5">{{ $r->occupied }} / {{ $r->capacity }}</td>
                            <td class="py-2.5">${{ number_format($r->monthly_fee, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="py-4 text-center text-slate-500">No hostel rooms added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Student Hostel Allocations</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-500 uppercase border-b">
                        <tr><th class="py-2">Student</th><th class="py-2">Hostel</th><th class="py-2">Room #</th><th class="py-2">Allocated Date</th><th class="py-2">Status</th><th class="py-2">Action</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($allocations as $a)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $a->student?->name }}</td>
                            <td class="py-2.5">{{ $a->room?->hostel_name }}</td>
                            <td class="py-2.5">{{ $a->room?->room_number }}</td>
                            <td class="py-2.5 text-slate-500">{{ $a->allocated_at->format('M d, Y') }}</td>
                            <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $a->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $a->status }}</span></td>
                            <td class="py-2.5">
                                @if($a->status === 'active')
                                    <button wire:click="vacateAllocation({{ $a->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs">Vacate</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="py-4 text-center text-slate-500">No student allocations yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Add Canteen / Stationery Item</h3>
            <form wire:submit="addCanteenItem" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
                <input wire:model="itemName" placeholder="Item Name" class="rounded-lg border border-slate-300 px-3 py-2">
                <select wire:model="itemCategory" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="meal">Meal</option>
                    <option value="snack">Snack</option>
                    <option value="beverage">Beverage</option>
                    <option value="stationery">Stationery</option>
                </select>
                <input wire:model="itemPrice" type="number" step="0.01" placeholder="Price" class="rounded-lg border border-slate-300 px-3 py-2">
                <button class="bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700">Add Item</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Canteen &amp; Stationery Menu List</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-500 uppercase border-b">
                        <tr><th class="py-2">Item Name</th><th class="py-2">Category</th><th class="py-2">Price</th><th class="py-2">Status</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($canteenItems as $item)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $item->name }}</td>
                            <td class="py-2.5 capitalize">{{ $item->category }}</td>
                            <td class="py-2.5">${{ number_format($item->price, 2) }}</td>
                            <td class="py-2.5">
                                <button wire:click="toggleItem({{ $item->id }})" class="px-2.5 py-1 rounded text-xs {{ $item->is_available ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $item->is_available ? 'Available' : 'Out of Stock' }}
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-4 text-center text-slate-500">No canteen items added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
