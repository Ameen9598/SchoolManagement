@if($showQuickGrade ?? false)
    <div class="col-span-full flex gap-2 bg-slate-50 p-2 rounded-lg border">
        <input wire:model="quickGradeName" placeholder="New Grade (e.g. Grade 9)" class="min-w-0 flex-1 rounded border border-slate-300 px-2.5 py-1 text-xs">
        <button type="button" wire:click="quickCreateGrade" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Add Grade</button>
    </div>
@endif
@if($showQuickSection ?? false)
    <div class="col-span-full flex gap-2 bg-slate-50 p-2 rounded-lg border">
        <input wire:model="quickSectionName" placeholder="New Section (e.g. C)" class="min-w-0 flex-1 rounded border border-slate-300 px-2.5 py-1 text-xs">
        <button type="button" wire:click="quickCreateSection" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Add Section</button>
    </div>
@endif
@if($showQuickSubject ?? false)
    <div class="col-span-full flex gap-2 bg-slate-50 p-2 rounded-lg border">
        <input wire:model="quickSubjectName" placeholder="New Subject (e.g. Physics)" class="min-w-0 flex-1 rounded border border-slate-300 px-2.5 py-1 text-xs">
        <button type="button" wire:click="quickCreateSubject" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Add Subject</button>
    </div>
@endif
