<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Timetable List</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                + Add Timetable Slot
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Day</th><th class="py-2">Period</th><th class="py-2">Class</th><th class="py-2">Subject</th><th class="py-2">Teacher</th><th class="py-2">Room</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($timetables as $tt)
                    <tr>
                        <td class="py-2.5 capitalize font-medium">{{ $tt->day_of_week }}</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $tt->period ?? 'Period 1' }}</span></td>
                        <td class="py-2.5">{{ $tt->grade?->name }} - {{ $tt->section?->name }}</td>
                        <td class="py-2.5">{{ $tt->subject?->name }}</td>
                        <td class="py-2.5">{{ $tt->staff?->user?->name }}</td>
                        <td class="py-2.5 text-slate-500">{{ $tt->room_no ?? '-' }}</td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="edit({{ $tt->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $tt->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="py-4 text-center text-slate-500">No timetable slots found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Timetable Slot' : 'Add Timetable Slot' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="grid grid-cols-2 gap-3 text-sm">
                <div class="flex gap-1">
                    <select wire:model="grade_id" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Select Grade</option>
                        @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickGrade')" class="px-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>
                <div class="flex gap-1">
                    <select wire:model="section_id" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Select Section</option>
                        @foreach($sections as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickSection')" class="px-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>
                <div class="flex gap-1">
                    <select wire:model="subject_id" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Select Subject</option>
                        @foreach($subjects as $sub) <option value="{{ $sub->id }}">{{ $sub->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickSubject')" class="px-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>
                <select wire:model="staff_id" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Teacher</option>
                    @foreach($staffList as $st) <option value="{{ $st->id }}">{{ $st->user?->name }}</option> @endforeach
                </select>
                @include('livewire.school.partials.quick-masters')
                <select wire:model="day_of_week" class="rounded-lg border border-slate-300 px-3 py-2">
                    @foreach(['monday','tuesday','wednesday','thursday','friday','saturday'] as $day)
                        <option value="{{ $day }}">{{ ucfirst($day) }}</option>
                    @endforeach
                </select>
                <select wire:model="period" class="rounded-lg border border-slate-300 px-3 py-2">
                    @for($i = 1; $i <= 8; $i++)
                        <option value="Period {{ $i }}">Period {{ $i }}</option>
                    @endfor
                </select>
                <input wire:model="room_no" placeholder="Room No (e.g. Room 204)" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                        {{ $editingId ? 'Update Slot' : 'Add Timetable Slot' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
