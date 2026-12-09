<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex gap-2">
                <a href="{{ route('school.masters', ['tab' => 'grades']) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $tab === 'grades' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }}">Grades</a>
                <a href="{{ route('school.masters', ['tab' => 'sections']) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $tab === 'sections' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }}">Sections</a>
                <a href="{{ route('school.masters', ['tab' => 'subjects']) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $tab === 'subjects' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }}">Subjects</a>
            </div>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                + Add {{ ucfirst(rtrim($tab, 's')) }}
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    @if($tab === 'sections')
                        <tr><th class="py-2">Grade</th><th class="py-2">Section Name</th><th class="py-2">Actions</th></tr>
                    @else
                        <tr><th class="py-2">Name</th><th class="py-2">Code</th><th class="py-2">Actions</th></tr>
                    @endif
                </thead>
                <tbody class="divide-y">
                    @if($tab === 'grades')
                        @foreach($grades as $item)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $item->name }}</td>
                            <td class="py-2.5 text-slate-500">{{ $item->code }}</td>
                            <td class="py-2.5 space-x-1">
                                <button wire:click="edit({{ $item->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                                <button wire:click="delete({{ $item->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    @elseif($tab === 'sections')
                        @foreach($sections as $item)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $item->grade?->name }}</td>
                            <td class="py-2.5">{{ $item->name }}</td>
                            <td class="py-2.5 space-x-1">
                                <button wire:click="edit({{ $item->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                                <button wire:click="delete({{ $item->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        @foreach($subjects as $item)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $item->name }}</td>
                            <td class="py-2.5 text-slate-500">{{ $item->code }}</td>
                            <td class="py-2.5 space-x-1">
                                <button wire:click="edit({{ $item->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                                <button wire:click="delete({{ $item->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit' : 'Add' }} {{ ucfirst(rtrim($tab, 's')) }}</h3>
                <button type="button" wire:click="$set('showModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="space-y-3 text-sm">
                @if($tab === 'sections')
                    <select wire:model="grade_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Grade</option>
                        @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                    </select>
                @endif
                <input wire:model="name" placeholder="Name" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                @if($tab !== 'sections')
                    <input wire:model="code" placeholder="Code (Optional)" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                @endif
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Save</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
