<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h3 class="font-semibold text-slate-900">Staff &amp; Teachers List</h3>
            <div class="flex gap-2 text-sm">
                <button type="button" wire:click="openAllotModal" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg font-medium">
                    + Allocate Class / Subject
                </button>
                <button type="button" wire:click="openAddStaffModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium">
                    + Add Staff
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Emp Code</th><th class="py-2">Name</th><th class="py-2">Email</th><th class="py-2">Designation</th><th class="py-2">Biometric ID</th><th class="py-2">Phone</th><th class="py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($staffList as $staff)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $staff->employee_code }}</td>
                        <td class="py-2.5 font-medium text-slate-900">{{ $staff->user?->name }}</td>
                        <td class="py-2.5 text-slate-500">{{ $staff->user?->email }}</td>
                        <td class="py-2.5">{{ $staff->designation }}</td>
                        <td class="py-2.5 text-slate-500">{{ $staff->biometric_id ?? '-' }}</td>
                        <td class="py-2.5 text-slate-500">{{ $staff->phone ?? '-' }}</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $staff->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $staff->is_active ? 'Active' : 'Inactive' }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="py-4 text-center text-slate-500">No staff records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Current Allotments</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <h4 class="font-medium text-slate-600 mb-2">Class Alloted</h4>
                @forelse($classAllotments as $ca)
                    <div class="p-2.5 bg-slate-50 rounded border mb-1.5 flex items-center justify-between gap-2">
                        <span>{{ $ca->staff?->user?->name }} &rarr; {{ $ca->grade?->name }} ({{ $ca->section?->name }})</span>
                        <button type="button" wire:click="removeClassAllotment({{ $ca->id }})" class="text-rose-600 hover:text-rose-800 hover:bg-rose-50 px-2 py-0.5 rounded font-bold">&times;</button>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No class allotments.</p>
                @endforelse
            </div>
            <div>
                <h4 class="font-medium text-slate-600 mb-2">Subject Alloted</h4>
                @forelse($subjectAllotments as $sa)
                    <div class="p-2.5 bg-slate-50 rounded border mb-1.5 flex items-center justify-between gap-2">
                        <span>{{ $sa->staff?->user?->name }} &rarr; {{ $sa->subject?->name }} ({{ $sa->grade?->name }}-{{ $sa->section?->name }})</span>
                        <button type="button" wire:click="removeSubjectAllotment({{ $sa->id }})" class="text-rose-600 hover:text-rose-800 hover:bg-rose-50 px-2 py-0.5 rounded font-bold">&times;</button>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No subject allotments.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Add Staff Modal -->
    @if($showAddStaffModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">Add Staff / Teacher</h3>
                <button type="button" wire:click="$set('showAddStaffModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="addStaff" class="grid grid-cols-2 gap-3 text-sm">
                <input wire:model="staffName" placeholder="Full Name" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="staffEmail" type="email" placeholder="Email" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="employeeCode" placeholder="Employee Code" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="designation" placeholder="Designation" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="phone" placeholder="Phone" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="biometric_id" placeholder="Biometric ID" class="rounded-lg border border-slate-300 px-3 py-2">
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showAddStaffModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Create Staff</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Allocate Class & Subject Modal -->
    @if($showAllotModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">Allocate Class &amp; Subject</h3>
                <button type="button" wire:click="$set('showAllotModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="allotClassAndSubject" class="space-y-3 text-sm">
                <select wire:model="allotStaffId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Staff / Teacher</option>
                    @foreach($staffList as $s) <option value="{{ $s->id }}">{{ $s->user?->name }}</option> @endforeach
                </select>

                <div class="flex gap-1">
                    <select wire:model="allotGradeId" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Grade</option>
                        @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickGrade')" class="px-3 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>
                @if($showQuickGrade)
                    <div class="flex gap-2 bg-slate-50 p-2 rounded border">
                        <input wire:model="quickGradeName" placeholder="New Grade" class="min-w-0 flex-1 rounded border px-2 py-1 text-xs">
                        <button type="button" wire:click="quickCreateGrade" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Add</button>
                    </div>
                @endif

                <div class="flex gap-1">
                    <select wire:model="allotSectionId" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Section</option>
                        @foreach($sections as $sec) <option value="{{ $sec->id }}">{{ $sec->grade?->name }} - {{ $sec->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickSection')" class="px-3 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>
                @if($showQuickSection)
                    <div class="flex gap-2 bg-slate-50 p-2 rounded border">
                        <input wire:model="quickSectionName" placeholder="New Section" class="min-w-0 flex-1 rounded border px-2 py-1 text-xs">
                        <button type="button" wire:click="quickCreateSection" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Add</button>
                    </div>
                @endif

                <div class="flex gap-1">
                    <select wire:model="allotSubjectId" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2">
                        <option value="">Select Subject (Optional)</option>
                        @foreach($subjects as $sub) <option value="{{ $sub->id }}">{{ $sub->name }}</option> @endforeach
                    </select>
                    <button type="button" wire:click="$toggle('showQuickSubject')" class="px-3 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">+</button>
                </div>
                @if($showQuickSubject)
                    <div class="flex gap-2 bg-slate-50 p-2 rounded border">
                        <input wire:model="quickSubjectName" placeholder="New Subject" class="min-w-0 flex-1 rounded border px-2 py-1 text-xs">
                        <button type="button" wire:click="quickCreateSubject" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Add</button>
                    </div>
                @endif

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showAllotModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Assign Allotment</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
