<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Parent-Teacher Meeting (PTM) Slots</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Add PTM Slot</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Date</th><th class="py-2">Time</th><th class="py-2">Staff</th><th class="py-2">Location</th><th class="py-2">Status</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($ptmSlots as $slot)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $slot->meeting_date->format('M d, Y') }}</td>
                        <td class="py-2.5">{{ $slot->start_time }} - {{ $slot->end_time }}</td>
                        <td class="py-2.5">{{ $slot->staff?->user?->name }}</td>
                        <td class="py-2.5 text-slate-500">{{ $slot->location }}</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $slot->is_booked ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">{{ $slot->is_booked ? 'Booked' : 'Available' }}</span></td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="edit({{ $slot->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $slot->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-4 text-center text-slate-500">No PTM slots found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit PTM Slot' : 'Add PTM Slot' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="grid grid-cols-2 gap-3 text-sm">
                <select wire:model="staff_id" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Staff / Teacher</option>
                    @foreach($staffList as $st) <option value="{{ $st->id }}">{{ $st->user?->name }}</option> @endforeach
                </select>
                <input type="date" wire:model="meeting_date" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="location" placeholder="Location" class="rounded-lg border border-slate-300 px-3 py-2">
                <input type="time" wire:model="start_time" class="rounded-lg border border-slate-300 px-3 py-2">
                <input type="time" wire:model="end_time" class="rounded-lg border border-slate-300 px-3 py-2">
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">{{ $editingId ? 'Update' : 'Save' }}</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
