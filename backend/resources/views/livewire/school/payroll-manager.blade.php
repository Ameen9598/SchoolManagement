<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Set Staff Salary Structure</h3>
            <form wire:submit="saveStructure" class="grid grid-cols-2 gap-3 text-sm">
                <select wire:model="staff_id" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Staff</option>
                    @foreach($staffList as $s) <option value="{{ $s->id }}">{{ $s->user?->name }} ({{ $s->employee_code }})</option> @endforeach
                </select>
                <input wire:model="basic_salary" type="number" step="0.01" placeholder="Basic Salary" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="allowances" type="number" step="0.01" placeholder="Allowances" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="deductions" type="number" step="0.01" placeholder="Deductions" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <button class="col-span-2 bg-indigo-600 text-white py-2 rounded-lg font-medium">Save Salary Structure</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Generate Monthly Payroll</h3>
            <form wire:submit="generateMonthlyPayroll" class="flex gap-3 text-sm">
                <input type="month" wire:model="month_year" class="flex-1 rounded-lg border border-slate-300 px-3 py-2">
                <button class="bg-slate-900 text-white px-5 py-2 rounded-lg font-medium">Generate Payroll</button>
            </form>
            <div class="mt-4 space-y-2 text-xs">
                @foreach($structures as $st)
                    <div class="p-2.5 bg-slate-50 rounded border flex justify-between">
                        <span>{{ $st->staff?->user?->name }}</span>
                        <span>Basic: ${{ $st->basic_salary }} + Allow: ${{ $st->allowances }} - Ded: ${{ $st->deductions }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Payroll &amp; Payslips</h3>
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 uppercase border-b">
                <tr><th class="py-2">Staff</th><th class="py-2">Month</th><th class="py-2">Gross</th><th class="py-2">Deductions</th><th class="py-2">Net Salary</th><th class="py-2">Status</th><th class="py-2">Action</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($payrolls as $p)
                <tr>
                    <td class="py-2.5 font-medium">{{ $p->staff?->user?->name }}</td>
                    <td class="py-2.5">{{ $p->month_year }}</td>
                    <td class="py-2.5">${{ number_format($p->gross_salary, 2) }}</td>
                    <td class="py-2.5">${{ number_format($p->deductions, 2) }}</td>
                    <td class="py-2.5 font-semibold">${{ number_format($p->net_salary, 2) }}</td>
                    <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $p->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $p->status }}</span></td>
                    <td class="py-2.5">
                        @if($p->status !== 'paid')
                            <button wire:click="markPaid({{ $p->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Mark Paid</button>
                        @else
                            <span class="text-xs text-slate-400">{{ $p->payment_ref }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
