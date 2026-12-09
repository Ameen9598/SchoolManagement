<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Bus Routes List</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Add Route</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Route Name</th><th class="py-2">Vehicle</th><th class="py-2">Start &rarr; End</th><th class="py-2">Geofence</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($routes as $r)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $r->name }}</td>
                        <td class="py-2.5">{{ $r->vehicle?->vehicle_number }}</td>
                        <td class="py-2.5">{{ $r->start_point }} &rarr; {{ $r->end_point }}</td>
                        <td class="py-2.5">{{ $r->geofence_radius_meters }} m</td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="edit({{ $r->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $r->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-4 text-center text-slate-500">No routes found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Live GPS Telemetry Logs</h3>
        <div class="space-y-2 text-xs">
            @forelse($gpsLogs as $log)
                <div class="p-2.5 bg-slate-50 rounded border flex items-center justify-between">
                    <span><strong>{{ $log->vehicle?->vehicle_number }}</strong> ({{ $log->device_imei }}) &bull; {{ $log->latitude }}, {{ $log->longitude }} &bull; {{ $log->speed_kmh }} km/h</span>
                    <span class="px-2 py-0.5 rounded bg-indigo-100 text-indigo-700">{{ $log->geofence_status }} &bull; {{ $log->recorded_at->format('M d, H:i:s') }}</span>
                </div>
            @empty
                <p class="text-slate-500">No GPS logs yet.</p>
            @endforelse
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Bus Route' : 'Add Bus Route' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="space-y-3 text-sm">
                <select wire:model="vehicle_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Vehicle</option>
                    @foreach($vehicles as $v) <option value="{{ $v->id }}">{{ $v->vehicle_number }} ({{ $v->driver_name }})</option> @endforeach
                </select>
                <input wire:model="name" placeholder="Route Name" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="grid grid-cols-2 gap-2">
                    <input wire:model="start_point" placeholder="Start Point" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input wire:model="end_point" placeholder="End Point" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <input wire:model="geofence_radius_meters" type="number" placeholder="Geofence Radius (m)" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">{{ $editingId ? 'Update' : 'Save' }}</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
