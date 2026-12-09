<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h3 class="font-semibold text-slate-900">Student Directory</h3>
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <input wire:model.live.debounce.300ms="search" placeholder="Search name or admission #..." class="rounded-lg border border-slate-300 px-3 py-1.5">
                <select wire:model.live="filterGradeId" class="rounded-lg border border-slate-300 px-2.5 py-1.5">
                    <option value="">All Grades</option>
                    @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                </select>
                <button type="button" wire:click="openAddModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1.5 rounded-lg font-medium">
                    + Add Student
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Admission #</th><th class="py-2">Name</th><th class="py-2">Class</th><th class="py-2">Biometric ID</th><th class="py-2">Parent</th><th class="py-2">Status</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($students as $st)
                    <tr>
                        <td class="py-2.5">{{ $st->admission_no }}</td>
                        <td class="py-2.5 font-medium">{{ $st->name }}</td>
                        <td class="py-2.5">{{ $st->grade?->name }} - {{ $st->section?->name }}</td>
                        <td class="py-2.5 text-slate-500">{{ $st->biometric_id ?? '-' }}</td>
                        <td class="py-2.5 text-slate-500">{{ $st->parent_name }} ({{ $st->parent_email }})</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $st->status === 'discontinued' ? 'bg-rose-100 text-rose-700' : 'bg-indigo-100 text-indigo-700' }}">{{ $st->status }}</span></td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="openPromoteModal({{ $st->id }})" class="px-2.5 py-1 text-xs rounded bg-emerald-100 text-emerald-700 font-medium">Promote</button>
                            <button wire:click="openDiscontinueModal({{ $st->id }})" class="px-2.5 py-1 text-xs rounded bg-rose-100 text-rose-700 font-medium">Discontinue</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="py-4 text-center text-slate-500">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Student Modal -->
    @if($showAddModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">Enroll New Student</h3>
                <button type="button" wire:click="$set('showAddModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="addStudent" class="grid grid-cols-2 gap-3 text-sm">
                <input wire:model="name" placeholder="Student Name" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="admission_no" placeholder="Admission No" class="rounded-lg border border-slate-300 px-3 py-2">

                <div class="flex gap-1">
                    <select wire:model="grade_id" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Grade</option>
                        @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickGrade')" title="Quick Add Grade" class="px-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>

                <div class="flex gap-1">
                    <select wire:model="section_id" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Section</option>
                        @foreach($sections as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickSection')" title="Quick Add Section" class="px-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>

                @if($showQuickGrade)
                    <div class="col-span-2 flex gap-2 bg-slate-50 p-2 rounded-lg border">
                        <input wire:model="quickGradeName" placeholder="New Grade Name (e.g. Grade 9)" class="min-w-0 flex-1 rounded border border-slate-300 px-2.5 py-1 text-xs">
                        <button type="button" wire:click="quickCreateGrade" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Add Grade</button>
                    </div>
                @endif

                @if($showQuickSection)
                    <div class="col-span-2 flex gap-2 bg-slate-50 p-2 rounded-lg border">
                        <input wire:model="quickSectionName" placeholder="New Section Name (e.g. C)" class="min-w-0 flex-1 rounded border border-slate-300 px-2.5 py-1 text-xs">
                        <button type="button" wire:click="quickCreateSection" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Add Section</button>
                    </div>
                @endif

                <input wire:model="parent_name" placeholder="Parent Name" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="parent_email" placeholder="Parent Email (creates login)" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="parent_phone" placeholder="Parent Phone" class="rounded-lg border border-slate-300 px-3 py-2">

                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showAddModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Enroll Student</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Promote Student Modal -->
    @if($showPromoteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">Promote Student: {{ $targetStudentName }}</h3>
                <button type="button" wire:click="$set('showPromoteModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="confirmPromote" class="space-y-3 text-sm">
                <select wire:model="promoteGradeId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Target Grade</option>
                    @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                </select>
                <select wire:model="promoteSectionId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Target Section</option>
                    @foreach($sections as $s) <option value="{{ $s->id }}">{{ $s->grade?->name }} - {{ $s->name }}</option> @endforeach
                </select>
                <input wire:model="promoteAcademicYear" placeholder="Academic Year (e.g. 2027-2028)" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <textarea wire:model="promoteRemarks" rows="2" placeholder="Promotion Remarks (Optional)" class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showPromoteModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700">Confirm Promotion</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Discontinue Student Modal -->
    @if($showDiscontinueModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-rose-700">Discontinue Student: {{ $targetStudentName }}</h3>
                <button type="button" wire:click="$set('showDiscontinueModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="confirmDiscontinue" class="space-y-3 text-sm">
                <textarea wire:model="discontinueReason" rows="3" placeholder="Enter reason for discontinuation (e.g. Transferred to another city)..." class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                @error('discontinueReason') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showDiscontinueModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 text-white font-medium hover:bg-rose-700">Confirm Discontinue</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
