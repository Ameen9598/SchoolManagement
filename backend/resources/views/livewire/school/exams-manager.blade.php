<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Exams List</h3>
            <button type="button" wire:click="openCreateExamModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                + Add Exam
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Exam Name</th><th class="py-2">Grade</th><th class="py-2">Dates</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($exams as $ex)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $ex->name }}</td>
                        <td class="py-2.5">{{ $ex->grade?->name }}</td>
                        <td class="py-2.5">{{ $ex->start_date->format('M d') }} - {{ $ex->end_date->format('M d, Y') }}</td>
                        <td class="py-2.5 space-x-1">
                            <button wire:click="editExam({{ $ex->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="deleteExam({{ $ex->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-4 text-center text-slate-500">No exams created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showExamModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingExamId ? 'Edit Exam' : 'Add Exam' }}</h3>
                <button type="button" wire:click="cancelExamEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="saveExam" class="grid grid-cols-2 gap-3 text-sm">
                <div class="col-span-2 flex gap-1">
                    <select wire:model="grade_id" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Grade</option>
                        @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickGrade')" class="px-3 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>
                @include('livewire.school.partials.quick-masters')
                <input wire:model="name" placeholder="Exam Name (e.g. Finals)" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input type="date" wire:model="start_date" class="rounded-lg border border-slate-300 px-3 py-2">
                <input type="date" wire:model="end_date" class="rounded-lg border border-slate-300 px-3 py-2">
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelExamEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                        {{ $editingExamId ? 'Update Exam' : 'Create Exam' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
