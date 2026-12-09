<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Vehicles &amp; Fleet List</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Add Vehicle</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Vehicle #</th><th class="py-2">Driver</th><th class="py-2">IMEI</th><th class="py-2">Latest GPS</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($vehicles as $v)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $v->vehicle_number }}</td>
                        <td class="py-2.5">{{ $v->driver_name }} ({{ $v->driver_phone }})</td>
                        <td class="py-2.5 text-slate-500">{{ $v->gps_device_imei ?? '-' }}</td>
                        <td class="py-2.5 text-xs">
                            @if($v->latestGps)
                                {{ $v->latestGps->latitude }}, {{ $v->latestGps->longitude }} &bull; {{ $v->latestGps->speed_kmh }} km/h
                            @else
                                No telemetry
                            @endif
                        </td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="simulateGpsPing({{ $v->id }})" class="px-2.5 py-1 rounded bg-indigo-600 text-white text-xs">Ping GPS</button>
                            <button wire:click="edit({{ $v->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $v->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-4 text-center text-slate-500">No vehicles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Vehicle' : 'Add Vehicle' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="grid grid-cols-2 gap-3 text-sm">
                <input wire:model="vehicle_number" placeholder="Vehicle Number" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="model" placeholder="Model (e.g. Blue Bird)" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="driver_name" placeholder="Driver Name" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="driver_phone" placeholder="Driver Phone" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="gps_device_imei" placeholder="GPS Device IMEI" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="capacity" type="number" placeholder="Capacity" class="rounded-lg border border-slate-300 px-3 py-2">
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">{{ $editingId ? 'Update' : 'Save' }}</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
