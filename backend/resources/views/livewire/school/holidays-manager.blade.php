<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif
    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Holidays List</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Add Holiday</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Title</th><th class="py-2">Start Date</th><th class="py-2">End Date</th><th class="py-2">Description</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($holidays as $h)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $h->title }}</td>
                        <td class="py-2.5">{{ $h->start_date->format('M d, Y') }}</td>
                        <td class="py-2.5">{{ $h->end_date->format('M d, Y') }}</td>
                        <td class="py-2.5 text-slate-500">{{ $h->description ?? '-' }}</td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="edit({{ $h->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $h->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-4 text-center text-slate-500">No holidays found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Holiday' : 'Add Holiday' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="space-y-3 text-sm">
                <input wire:model="title" placeholder="Holiday Title" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" wire:model="start_date" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input type="date" wire:model="end_date" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <textarea wire:model="description" rows="2" placeholder="Description..." class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">{{ $editingId ? 'Update' : 'Save' }}</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
