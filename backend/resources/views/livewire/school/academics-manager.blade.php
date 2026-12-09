<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="bg-white p-5 rounded-xl border border-slate-200 overflow-hidden">
            <h3 class="font-semibold text-slate-900 mb-3">Add Grade</h3>
            <form wire:submit="addGrade" class="flex flex-wrap sm:flex-nowrap gap-2 text-sm">
                <input wire:model="gradeName" placeholder="e.g. Grade 9" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2">
                <button class="shrink-0 bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700">Add</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 overflow-hidden">
            <h3 class="font-semibold text-slate-900 mb-3">Add Section</h3>
            <form wire:submit="addSection" class="flex flex-wrap gap-2 text-sm">
                <select wire:model="sectionGradeId" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-2 py-2">
                    <option value="">Grade</option>
                    @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                </select>
                <input wire:model="sectionName" placeholder="A / B" class="min-w-0 w-20 rounded-lg border border-slate-300 px-3 py-2">
                <button class="shrink-0 bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700">Add</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 overflow-hidden">
            <h3 class="font-semibold text-slate-900 mb-3">Add Subject</h3>
            <form wire:submit="addSubject" class="flex flex-wrap gap-2 text-sm">
                <input wire:model="subjectName" placeholder="Subject" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="subjectCode" placeholder="Code" class="min-w-0 w-20 rounded-lg border border-slate-300 px-3 py-2">
                <button class="shrink-0 bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700">Add</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Add Staff / Teacher</h3>
            <form wire:submit="addStaff" class="grid grid-cols-2 gap-3 text-sm">
                <input wire:model="staffName" placeholder="Full Name" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="staffEmail" placeholder="Email" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="employeeCode" placeholder="Employee Code" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="designation" placeholder="Designation" class="rounded-lg border border-slate-300 px-3 py-2">
                <button class="col-span-2 bg-slate-900 text-white py-2 rounded-lg">Create Staff Account</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Class &amp; Subject Allocation</h3>
            <form wire:submit="allotClassAndSubject" class="grid grid-cols-2 gap-3 text-sm">
                <select wire:model="allotStaffId" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Staff</option>
                    @foreach($staffList as $s) <option value="{{ $s->id }}">{{ $s->user?->name }}</option> @endforeach
                </select>
                <select wire:model="allotGradeId" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Grade</option>
                    @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                </select>
                <select wire:model="allotSectionId" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Section</option>
                    @foreach($sections as $sec) <option value="{{ $sec->id }}">{{ $sec->grade?->name }} - {{ $sec->name }}</option> @endforeach
                </select>
                <select wire:model="allotSubjectId" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Subject (Optional)</option>
                    @foreach($subjects as $sub) <option value="{{ $sub->id }}">{{ $sub->name }}</option> @endforeach
                </select>
                <button class="col-span-2 bg-indigo-600 text-white py-2 rounded-lg">Assign Allotment</button>
            </form>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Staff &amp; Teachers List</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr>
                        <th class="py-2">Emp Code</th>
                        <th class="py-2">Name</th>
                        <th class="py-2">Email</th>
                        <th class="py-2">Designation</th>
                        <th class="py-2">Biometric ID</th>
                        <th class="py-2">Phone</th>
                        <th class="py-2">Status</th>
                    </tr>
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
                        <td class="py-2.5">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $staff->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $staff->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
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
                        <button type="button" wire:click="removeClassAllotment({{ $ca->id }})" title="Remove class allotment" class="text-rose-600 hover:text-rose-800 hover:bg-rose-50 px-2 py-0.5 rounded font-bold">&times;</button>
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
                        <button type="button" wire:click="removeSubjectAllotment({{ $sa->id }})" title="Remove subject allotment" class="text-rose-600 hover:text-rose-800 hover:bg-rose-50 px-2 py-0.5 rounded font-bold">&times;</button>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No subject allotments.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
