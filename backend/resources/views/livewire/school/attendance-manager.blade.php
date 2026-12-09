<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h3 class="font-semibold text-slate-900">Student Attendance</h3>
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <input type="date" wire:model.live="attendance_date" class="rounded-lg border border-slate-300 px-3 py-1.5">
                <button type="button" wire:click="setAllStatus('present')" class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium">All Present</button>
                <button type="button" wire:click="setAllStatus('absent')" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 font-medium">All Absent</button>
                <button type="button" wire:click="saveAllAttendance" class="px-4 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-medium">Save All Attendance</button>
                <button type="button" wire:click="openManualModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1.5 rounded-lg font-medium">
                    + Manual Attendance
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">Student</th><th class="py-2">Class</th><th class="py-2">Saved Status</th><th class="py-2">Bulk Status</th><th class="py-2">Quick Mark</th></tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($students as $st)
                    @php $log = $logs->get($st->id); @endphp
                    <tr>
                        <td class="py-2.5 font-medium">{{ $st->name }}</td>
                        <td class="py-2.5">{{ $st->grade?->name }} - {{ $st->section?->name }}</td>
                        <td class="py-2.5">
                            @if($log)
                                <span class="px-2 py-0.5 rounded-full text-xs {{ $log->status === 'present' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">Not marked</span>
                            @endif
                        </td>
                        <td class="py-2.5">
                            <select wire:model="bulkStatuses.{{ $st->id }}" class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs">
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="late">Late</option>
                                <option value="half_day">Half Day</option>
                                <option value="excused">Excused</option>
                            </select>
                        </td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            <button wire:click="markAttendance({{ $st->id }}, 'present')" class="px-2.5 py-1 rounded text-xs bg-emerald-600 text-white">P</button>
                            <button wire:click="markAttendance({{ $st->id }}, 'absent')" class="px-2.5 py-1 rounded text-xs bg-rose-600 text-white">A</button>
                            <button wire:click="markAttendance({{ $st->id }}, 'late')" class="px-2.5 py-1 rounded text-xs bg-amber-500 text-white">L</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($showManualModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">Mark Manual Attendance</h3>
                <button type="button" wire:click="$set('showManualModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="saveManualAttendance" class="space-y-3 text-sm">
                <select wire:model="manualStudentId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Student</option>
                    @foreach($students as $st) <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->grade?->name }}-{{ $st->section?->name }})</option> @endforeach
                </select>
                <select wire:model="manualStatus" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="present">Present</option>
                    <option value="absent">Absent</option>
                    <option value="late">Late</option>
                    <option value="half_day">Half Day</option>
                    <option value="excused">Excused</option>
                </select>
                <input wire:model="manualRemarks" placeholder="Remarks (Optional)" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showManualModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Save Attendance</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
