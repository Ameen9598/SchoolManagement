<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Create Class-Wise Fee Structure</h3>
        <form wire:submit="addFeeStructure" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
            <select wire:model="grade_id" class="rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Select Grade</option>
                @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
            </select>
            <input wire:model="title" placeholder="Fee Title (e.g. Term 2)" class="rounded-lg border border-slate-300 px-3 py-2">
            <input wire:model="amount" type="number" step="0.01" placeholder="Amount" class="rounded-lg border border-slate-300 px-3 py-2">
            <button class="bg-indigo-600 text-white py-2 rounded-lg font-medium">Save Structure</button>
        </form>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Student Fee Payments</h3>
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 uppercase border-b">
                <tr><th class="py-2">Student</th><th class="py-2">Fee</th><th class="py-2">Due</th><th class="py-2">Paid</th><th class="py-2">Status</th><th class="py-2">Action</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($studentFees as $sf)
                <tr>
                    <td class="py-2.5 font-medium">{{ $sf->student?->name }}</td>
                    <td class="py-2.5">{{ $sf->feeStructure?->title }}</td>
                    <td class="py-2.5">${{ number_format($sf->amount_due, 2) }}</td>
                    <td class="py-2.5">${{ number_format($sf->amount_paid, 2) }}</td>
                    <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $sf->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $sf->status }}</span></td>
                    <td class="py-2.5">
                        @if($sf->status !== 'paid')
                            <button wire:click="markPaid({{ $sf->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Mark Paid</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
