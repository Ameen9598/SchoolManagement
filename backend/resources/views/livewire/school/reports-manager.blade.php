<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Student Progress Reports</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                + Add Progress Report
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Student</th><th class="py-2">Exam</th><th class="py-2">Subject</th><th class="py-2">Marks</th><th class="py-2">Grade</th><th class="py-2">Remarks</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($reports as $r)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $r->student?->name }}</td>
                        <td class="py-2.5">{{ $r->exam?->name }}</td>
                        <td class="py-2.5">{{ $r->subject?->name }}</td>
                        <td class="py-2.5">{{ $r->marks_obtained }} / {{ $r->max_marks }}</td>
                        <td class="py-2.5 font-semibold text-indigo-700">{{ $r->grade_letter }}</td>
                        <td class="py-2.5 text-slate-500">{{ $r->remarks ?? '-' }}</td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="edit({{ $r->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $r->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="py-4 text-center text-slate-500">No progress reports yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Progress Report' : 'Add Progress Report' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="grid grid-cols-2 gap-3 text-sm">
                <select wire:model="exam_id" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Exam</option>
                    @foreach($exams as $ex) <option value="{{ $ex->id }}">{{ $ex->name }}</option> @endforeach
                </select>
                <select wire:model="student_id" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Student</option>
                    @foreach($students as $st) <option value="{{ $st->id }}">{{ $st->name }}</option> @endforeach
                </select>
                <select wire:model="subject_id" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Subject</option>
                    @foreach($subjects as $sub) <option value="{{ $sub->id }}">{{ $sub->name }}</option> @endforeach
                </select>
                <input wire:model="marks_obtained" type="number" step="0.01" placeholder="Marks Obtained" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="max_marks" type="number" step="0.01" placeholder="Max Marks" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="grade_letter" placeholder="Grade (e.g. A+)" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="remarks" placeholder="Remarks" class="rounded-lg border border-slate-300 px-3 py-2">
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                        {{ $editingId ? 'Update Report' : 'Save Report' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
