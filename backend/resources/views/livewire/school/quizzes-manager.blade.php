<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Quizzes List</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                + Add Quiz
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Quiz Title</th><th class="py-2">Grade</th><th class="py-2">Subject</th><th class="py-2">Duration</th><th class="py-2">Questions</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($quizzes as $q)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $q->title }}</td>
                        <td class="py-2.5">{{ $q->grade?->name }}</td>
                        <td class="py-2.5">{{ $q->subject?->name }}</td>
                        <td class="py-2.5">{{ $q->duration_minutes }} mins</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-700">{{ $q->questions->count() }} MCQs</span></td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="openQuestionModal({{ $q->id }})" class="px-2.5 py-1 rounded bg-indigo-100 text-indigo-700 text-xs font-medium">+ Question</button>
                            <button wire:click="edit({{ $q->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $q->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-4 text-center text-slate-500">No quizzes created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showQuizModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Quiz' : 'Add Quiz' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="saveQuiz" class="grid grid-cols-2 gap-3 text-sm">
                <select wire:model="grade_id" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Grade</option>
                    @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                </select>
                <select wire:model="subject_id" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Subject</option>
                    @foreach($subjects as $sub) <option value="{{ $sub->id }}">{{ $sub->name }}</option> @endforeach
                </select>
                <input wire:model="title" placeholder="Quiz Title" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input type="number" wire:model="duration_minutes" placeholder="Duration (mins)" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                        {{ $editingId ? 'Update Quiz' : 'Create Quiz' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if($showQuestionModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">Add MCQ Question</h3>
                <button type="button" wire:click="$set('showQuestionModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="saveQuestion" class="space-y-3 text-sm">
                <input wire:model="questionText" placeholder="Question" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="grid grid-cols-2 gap-2">
                    <input wire:model="optA" placeholder="Option A" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input wire:model="optB" placeholder="Option B" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input wire:model="optC" placeholder="Option C" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input wire:model="optD" placeholder="Option D" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <input wire:model="correctOption" placeholder="Correct Option Exact Text" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showQuestionModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Save Question</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
