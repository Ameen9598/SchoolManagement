<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Post Homework</h3>
            <form wire:submit="postHomework" class="space-y-3 text-sm">
                <div class="grid grid-cols-3 gap-2">
                    <select wire:model="hwGradeId" class="rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Grade</option>
                        @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                    </select>
                    <select wire:model="hwSectionId" class="rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Section</option>
                        @foreach($sections as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
                    </select>
                    <select wire:model="hwSubjectId" class="rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Subject</option>
                        @foreach($subjects as $sub) <option value="{{ $sub->id }}">{{ $sub->name }}</option> @endforeach
                    </select>
                </div>
                <input wire:model="hwTitle" placeholder="Homework Title" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <textarea wire:model="hwDescription" placeholder="Instructions..." class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                <div class="flex gap-2">
                    <input type="date" wire:model="hwDueDate" class="rounded-lg border border-slate-300 px-3 py-2">
                    <button class="flex-1 bg-indigo-600 text-white py-2 rounded-lg font-medium">Publish Homework</button>
                </div>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Leave Approvals</h3>
            <div class="space-y-2.5 text-sm">
                @forelse($leaves as $leave)
                    <div class="p-3 bg-slate-50 rounded-lg border flex items-center justify-between">
                        <div>
                            <div class="font-medium">{{ $leave->student?->name ?? $leave->staff?->user?->name }} ({{ $leave->applicant_type }})</div>
                            <div class="text-xs text-slate-500">{{ $leave->from_date->format('M d') }} - {{ $leave->to_date->format('M d') }}: {{ $leave->reason }}</div>
                        </div>
                        <div class="flex items-center gap-1.5">
                            @if($leave->status === 'pending')
                                <button wire:click="reviewLeave({{ $leave->id }}, 'approved')" class="px-2 py-1 text-xs rounded bg-emerald-600 text-white">Approve</button>
                                <button wire:click="reviewLeave({{ $leave->id }}, 'rejected')" class="px-2 py-1 text-xs rounded bg-rose-600 text-white">Reject</button>
                            @else
                                <span class="px-2 py-0.5 rounded text-xs bg-slate-200">{{ $leave->status }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm">No leave applications.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Timetable</h3>
            <div class="space-y-2 text-sm">
                @foreach($timetables as $tt)
                    <div class="p-2.5 bg-slate-50 rounded border flex justify-between">
                        <span><strong class="capitalize">{{ $tt->day_of_week }}</strong> • {{ $tt->subject?->name }} ({{ $tt->grade?->name }}-{{ $tt->section?->name }})</span>
                        <span class="text-slate-500">{{ $tt->start_time }} - {{ $tt->end_time }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Exams &amp; Progress Reports</h3>
            <form wire:submit="createExam" class="flex gap-2 mb-3 text-sm">
                <select wire:model="examGradeId" class="rounded-lg border border-slate-300 px-2 py-1.5">
                    <option value="">Grade</option>
                    @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                </select>
                <input wire:model="examName" placeholder="Exam Name" class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5">
                <button class="bg-slate-900 text-white px-3 py-1.5 rounded-lg">Add Exam</button>
            </form>
            <div class="space-y-2 text-xs">
                @foreach($reports as $r)
                    <div class="p-2.5 bg-slate-50 rounded border flex justify-between">
                        <span><strong>{{ $r->student?->name }}</strong> • {{ $r->exam?->name }} ({{ $r->subject?->name }})</span>
                        <span class="font-semibold text-indigo-700">{{ $r->marks_obtained }}/{{ $r->max_marks }} ({{ $r->grade_letter }})</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
