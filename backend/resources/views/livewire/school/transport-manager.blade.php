<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Add School Bus / Vehicle</h3>
        <form wire:submit="addVehicle" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-sm">
            <input wire:model="vehicle_number" placeholder="Vehicle Number" class="rounded-lg border border-slate-300 px-3 py-2">
            <input wire:model="driver_name" placeholder="Driver Name" class="rounded-lg border border-slate-300 px-3 py-2">
            <input wire:model="driver_phone" placeholder="Driver Phone" class="rounded-lg border border-slate-300 px-3 py-2">
            <input wire:model="gps_device_imei" placeholder="GPS Device IMEI" class="rounded-lg border border-slate-300 px-3 py-2">
            <button class="bg-indigo-600 text-white py-2 rounded-lg font-medium">Add Vehicle</button>
        </form>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Fleet &amp; Live GPS Telemetry</h3>
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 uppercase border-b">
                <tr><th class="py-2">Vehicle</th><th class="py-2">Driver</th><th class="py-2">IMEI</th><th class="py-2">Latest GPS</th><th class="py-2">Action</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($vehicles as $v)
                <tr>
                    <td class="py-2.5 font-medium">{{ $v->vehicle_number }}</td>
                    <td class="py-2.5">{{ $v->driver_name }} ({{ $v->driver_phone }})</td>
                    <td class="py-2.5 text-slate-500">{{ $v->gps_device_imei }}</td>
                    <td class="py-2.5 text-xs">
                        @if($v->latestGps)
                            {{ $v->latestGps->latitude }}, {{ $v->latestGps->longitude }} • {{ $v->latestGps->speed_kmh }} km/h
                        @else
                            No telemetry
                        @endif
                    </td>
                    <td class="py-2.5">
                        <button wire:click="simulateGpsPing({{ $v->id }})" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Simulate GPS Ping</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
