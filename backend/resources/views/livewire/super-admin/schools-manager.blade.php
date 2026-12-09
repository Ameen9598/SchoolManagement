<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-4">Onboard New School</h3>
            <form wire:submit="createSchool" class="grid grid-cols-2 gap-3 text-sm">
                <input wire:model="name" placeholder="School Name" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="code" placeholder="Code (e.g. SCH-02)" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="email" placeholder="Email" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="phone" placeholder="Phone" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="city" placeholder="City" class="rounded-lg border border-slate-300 px-3 py-2">
                <select wire:model="subscription_package_id" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">-- Select Subscription Package --</option>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}">{{ $pkg->name }} (${{ $pkg->price }}/{{ $pkg->billing_cycle }})</option>
                    @endforeach
                </select>
                <button type="submit" class="col-span-2 bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700">Create School</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-4">Add Subscription / Box Package</h3>
            <form wire:submit="createPackage" class="grid grid-cols-2 gap-3 text-sm">
                <input wire:model="pkgName" placeholder="Package Name" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="pkgPrice" type="number" step="0.01" placeholder="Price" class="rounded-lg border border-slate-300 px-3 py-2">
                <select wire:model="pkgCycle" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                </select>
                <button type="submit" class="col-span-2 bg-slate-900 text-white py-2 rounded-lg font-medium hover:bg-slate-800">Add Package</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="font-semibold text-slate-900 mb-3">Registered Schools</h3>
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 uppercase border-b">
                <tr><th class="py-2">Name</th><th class="py-2">Code</th><th class="py-2">Package</th><th class="py-2">City</th><th class="py-2">Action</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($schools as $school)
                <tr>
                    <td class="py-2.5 font-medium">{{ $school->name }}</td>
                    <td class="py-2.5">{{ $school->code }}</td>
                    <td class="py-2.5">{{ $school->package?->name ?? 'None' }}</td>
                    <td class="py-2.5">{{ $school->city }}</td>
                    <td class="py-2.5">
                        <button wire:click="toggleSchool({{ $school->id }})" class="px-2.5 py-1 rounded text-xs {{ $school->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $school->is_active ? 'Active' : 'Suspended' }}
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
