<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Add Book to Library</h3>
            <form wire:submit="addBook" class="grid grid-cols-2 gap-3 text-sm">
                <input wire:model="title" placeholder="Book Title" class="col-span-2 rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="author" placeholder="Author" class="rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="total_copies" type="number" min="1" placeholder="Copies" class="rounded-lg border border-slate-300 px-3 py-2">
                <button class="col-span-2 bg-indigo-600 text-white py-2 rounded-lg font-medium">Add Book</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Issue Book to Student</h3>
            <form wire:submit="issueBook" class="space-y-3 text-sm">
                <select wire:model="issueBookId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Book</option>
                    @foreach($books as $b) <option value="{{ $b->id }}">{{ $b->title }} (Avail: {{ $b->available_copies }})</option> @endforeach
                </select>
                <select wire:model="issueStudentId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Student</option>
                    @foreach($students as $st) <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->admission_no }})</option> @endforeach
                </select>
                <button class="w-full bg-slate-900 text-white py-2 rounded-lg font-medium">Issue Book</button>
            </form>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-3">Book Issues &amp; Returns</h3>
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 uppercase border-b">
                <tr><th class="py-2">Book</th><th class="py-2">Student</th><th class="py-2">Issued</th><th class="py-2">Due</th><th class="py-2">Fine</th><th class="py-2">Status</th><th class="py-2">Action</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($issues as $iss)
                <tr>
                    <td class="py-2.5 font-medium">{{ $iss->book?->title }}</td>
                    <td class="py-2.5">{{ $iss->student?->name }}</td>
                    <td class="py-2.5">{{ $iss->issued_at->format('M d') }}</td>
                    <td class="py-2.5">{{ $iss->due_date->format('M d') }}</td>
                    <td class="py-2.5">${{ number_format($iss->fine_amount, 2) }}</td>
                    <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $iss->status === 'returned' ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }}">{{ $iss->status }}</span></td>
                    <td class="py-2.5">
                        @if($iss->status !== 'returned')
                            <button wire:click="returnBook({{ $iss->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Return</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
