<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Leave Applications List</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                + Add Leave
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Applicant</th><th class="py-2">Type</th><th class="py-2">Dates</th><th class="py-2">Reason</th><th class="py-2">Status</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($leaves as $l)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $l->student?->name ?? $l->staff?->user?->name ?? 'N/A' }}</td>
                        <td class="py-2.5 capitalize">{{ $l->applicant_type }}</td>
                        <td class="py-2.5">{{ $l->from_date->format('M d') }} - {{ $l->to_date->format('M d, Y') }}</td>
                        <td class="py-2.5 text-slate-500">{{ $l->reason }}</td>
                        <td class="py-2.5">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $l->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($l->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">{{ $l->status }}</span>
                        </td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            @if($l->status === 'pending')
                                <button wire:click="reviewLeave({{ $l->id }}, 'approved')" class="px-2 py-1 rounded bg-emerald-600 text-white text-xs">Approve</button>
                                <button wire:click="reviewLeave({{ $l->id }}, 'rejected')" class="px-2 py-1 rounded bg-slate-700 text-white text-xs">Reject</button>
                            @endif
                            <button wire:click="edit({{ $l->id }})" class="px-2 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $l->id }})" class="px-2 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-4 text-center text-slate-500">No leave applications found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Leave Application' : 'Add Leave Application' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="grid grid-cols-2 gap-3 text-sm">
                <select wire:model.live="applicant_type" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="student">Student Leave</option>
                    <option value="staff">Staff Leave</option>
                </select>
                @if($applicant_type === 'student')
                    <select wire:model="student_id" class="rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Student</option>
                        @foreach($students as $st) <option value="{{ $st->id }}">{{ $st->name }}</option> @endforeach
                    </select>
                @else
                    <select wire:model="staff_id" class="rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Staff</option>
                        @foreach($staffList as $s) <option value="{{ $s->id }}">{{ $s->user?->name }}</option> @endforeach
                    </select>
                @endif
                <input type="date" wire:model="from_date" class="rounded-lg border border-slate-300 px-3 py-2">
                <input type="date" wire:model="to_date" class="rounded-lg border border-slate-300 px-3 py-2">
                <textarea wire:model="reason" rows="3" placeholder="Reason for leave..." class="col-span-2 rounded-lg border border-slate-300 px-3 py-2"></textarea>
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                        {{ $editingId ? 'Update Leave' : 'Submit Leave' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
