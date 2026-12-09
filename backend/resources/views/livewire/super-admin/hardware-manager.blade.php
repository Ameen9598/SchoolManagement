<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="font-semibold text-slate-900 mb-4">Register Hardware (Biometric, GPS, Router, SIM)</h3>
        <form wire:submit="addDevice" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-sm">
            <select wire:model="device_type" class="rounded-lg border border-slate-300 px-3 py-2">
                <option value="biometric">Biometric Device</option>
                <option value="gps">GPS Tracker</option>
                <option value="router">Router</option>
                <option value="sim_card">SIM Card</option>
            </select>
            <input wire:model="serial_number" placeholder="Serial Number" class="rounded-lg border border-slate-300 px-3 py-2">
            <input wire:model="imei_or_sim" placeholder="IMEI / SIM Number" class="rounded-lg border border-slate-300 px-3 py-2">
            <input wire:model="model_name" placeholder="Model Name" class="rounded-lg border border-slate-300 px-3 py-2">
            <select wire:model="school_id" class="rounded-lg border border-slate-300 px-3 py-2">
                <option value="">In Stock (Unassigned)</option>
                @foreach($schools as $school)
                    <option value="{{ $school->id }}">{{ $school->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="md:col-span-5 bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700">Save Hardware</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="font-semibold text-slate-900 mb-3">Inventory List</h3>
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 uppercase border-b">
                <tr><th class="py-2">Type</th><th class="py-2">Serial</th><th class="py-2">IMEI/SIM</th><th class="py-2">School</th><th class="py-2">Status</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($devices as $device)
                <tr>
                    <td class="py-2.5 uppercase text-xs font-semibold">{{ $device->device_type }}</td>
                    <td class="py-2.5 font-medium">{{ $device->serial_number }}</td>
                    <td class="py-2.5 text-slate-500">{{ $device->imei_or_sim ?? '-' }}</td>
                    <td class="py-2.5">{{ $device->school?->name ?? 'Warehouse' }}</td>
                    <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-700">{{ $device->status }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
