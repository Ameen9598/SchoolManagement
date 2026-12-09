<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-900">Online Classes List</h3>
            <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                + Schedule Online Class
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Title</th><th class="py-2">Class</th><th class="py-2">Subject</th><th class="py-2">Scheduled</th><th class="py-2">Link</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($onlineClasses as $oc)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $oc->title }}</td>
                        <td class="py-2.5">{{ $oc->grade?->name }} - {{ $oc->section?->name }}</td>
                        <td class="py-2.5">{{ $oc->subject?->name }}</td>
                        <td class="py-2.5">{{ $oc->scheduled_at->format('M d, H:i') }} ({{ $oc->duration_minutes }}m)</td>
                        <td class="py-2.5"><a href="{{ $oc->meeting_url }}" target="_blank" class="text-indigo-600 underline text-xs">Join ({{ $oc->platform }})</a></td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="edit({{ $oc->id }})" class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $oc->id }})" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-4 text-center text-slate-500">No online classes scheduled yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Online Class' : 'Schedule Online Class' }}</h3>
                <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="save" class="space-y-3 text-sm">
                <div class="grid grid-cols-3 gap-2">
                    <select wire:model="grade_id" class="rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Grade</option>
                        @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                    </select>
                    <select wire:model="section_id" class="rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Section</option>
                        @foreach($sections as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
                    </select>
                    <select wire:model="subject_id" class="rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Subject</option>
                        @foreach($subjects as $sub) <option value="{{ $sub->id }}">{{ $sub->name }}</option> @endforeach
                    </select>
                </div>
                <input wire:model="title" placeholder="Session Title" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="grid grid-cols-2 gap-2">
                    <input wire:model="platform" placeholder="Platform (Google Meet / Zoom)" class="rounded-lg border border-slate-300 px-3 py-2">
                    <input type="number" wire:model="duration_minutes" placeholder="Duration (mins)" class="rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <input wire:model="meeting_url" placeholder="Meeting URL" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <input type="datetime-local" wire:model="scheduled_at" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                        {{ $editingId ? 'Update Class' : 'Schedule Class' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
