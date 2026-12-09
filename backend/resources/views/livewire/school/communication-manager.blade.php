<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Create Event &amp; Holiday</h3>
            <form wire:submit="addEvent" class="flex gap-2 mb-3 text-sm">
                <input wire:model="eventTitle" placeholder="Event Title" class="flex-1 rounded-lg border border-slate-300 px-3 py-2">
                <input type="date" wire:model="eventDate" class="rounded-lg border border-slate-300 px-2 py-2">
                <button class="bg-indigo-600 text-white px-3 py-2 rounded-lg">Add Event</button>
            </form>
            <form wire:submit="addHoliday" class="flex gap-2 text-sm">
                <input wire:model="holidayTitle" placeholder="Holiday Title" class="flex-1 rounded-lg border border-slate-300 px-3 py-2">
                <input type="date" wire:model="holidayDate" class="rounded-lg border border-slate-300 px-2 py-2">
                <button class="bg-slate-800 text-white px-3 py-2 rounded-lg">Add Holiday</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Publish Newsletter / Circular</h3>
            <form wire:submit="addCircular" class="space-y-2 text-sm">
                <input wire:model="circularTitle" placeholder="Circular Title" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <textarea wire:model="circularContent" placeholder="Message..." class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                <button class="w-full bg-indigo-600 text-white py-2 rounded-lg">Publish Circular</button>
            </form>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h3 class="font-semibold text-slate-900">Parent-Teacher Meeting (PTM) Slots</h3>
            <form wire:submit="addPtmSlot" class="flex gap-2 text-sm">
                <input type="date" wire:model="ptmDate" class="rounded-lg border border-slate-300 px-2 py-1.5">
                <input type="time" wire:model="ptmStart" class="rounded-lg border border-slate-300 px-2 py-1.5">
                <input type="time" wire:model="ptmEnd" class="rounded-lg border border-slate-300 px-2 py-1.5">
                <button class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg">Add PTM Slot</button>
            </form>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
            @foreach($ptmSlots as $slot)
                <div class="p-3 rounded-lg border {{ $slot->is_booked ? 'bg-amber-50 border-amber-200' : 'bg-slate-50 border-slate-200' }}">
                    <div class="font-medium">{{ $slot->meeting_date->format('M d, Y') }} ({{ $slot->start_time }} - {{ $slot->end_time }})</div>
                    <div class="text-xs text-slate-500 mt-0.5">Staff: {{ $slot->staff?->user?->name }}</div>
                    <div class="text-xs mt-1 font-semibold {{ $slot->is_booked ? 'text-amber-700' : 'text-emerald-700' }}">
                        {{ $slot->is_booked ? 'Booked by ' . ($slot->student?->name ?? 'Parent') : 'Available' }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
