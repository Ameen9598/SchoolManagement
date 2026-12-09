<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-5 rounded-xl border border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="font-semibold text-slate-900">Online Admission Applications</h3>
            <p class="text-xs text-slate-500">Public admission portal: <a href="{{ route('public.admission') }}" target="_blank" class="text-indigo-600 underline">{{ route('public.admission') }}</a></p>
        </div>
        <button type="button" wire:click="openCreateModal" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            + New Admission / Enroll
        </button>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">App #</th><th class="py-2">Student</th><th class="py-2">Grade</th><th class="py-2">Parent</th><th class="py-2">Document</th><th class="py-2">Status</th><th class="py-2">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($applications as $app)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $app->application_no }}</td>
                        <td class="py-2.5">{{ $app->student_name }}</td>
                        <td class="py-2.5">{{ $app->grade?->name ?? '-' }}</td>
                        <td class="py-2.5 text-slate-500">{{ $app->parent_name }} ({{ $app->parent_phone }})</td>
                        <td class="py-2.5">
                            @if($app->document_path)
                                <a href="{{ asset('storage/' . $app->document_path) }}" target="_blank" class="text-indigo-600 underline text-xs">View File</a>
                            @else
                                <span class="text-xs text-slate-400">None</span>
                            @endif
                        </td>
                        <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $app->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($app->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">{{ $app->status }}</span></td>
                        <td class="py-2.5 space-x-1 whitespace-nowrap">
                            @if($app->status === 'pending')
                                <button wire:click="approve({{ $app->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Approve &amp; Enroll</button>
                                <button wire:click="reject({{ $app->id }})" class="px-2.5 py-1 rounded bg-rose-600 text-white text-xs">Reject</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-slate-900">New Admission / Student Enroll</h3>
                <button type="button" wire:click="$set('showModal', false)" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form wire:submit="createApplication" class="grid grid-cols-2 gap-3 text-sm">
                <select wire:model="grade_id" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Grade</option>
                    @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                </select>
                <select wire:model="gender" class="rounded-lg border border-slate-300 px-3 py-2">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
                <input wire:model="student_name" placeholder="Student Full Name" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input type="date" wire:model="dob" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="previous_school" placeholder="Previous School (Optional)" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="parent_name" placeholder="Parent Name" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="parent_email" type="email" placeholder="Parent Email" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="parent_phone" placeholder="Parent Phone" class="rounded-lg border border-slate-300 px-3 py-2">
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Birth Certificate / TC (Optional)</label>
                    <input type="file" wire:model="document" class="w-full text-xs text-slate-500">
                </div>
                <div class="col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">Submit Admission</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
