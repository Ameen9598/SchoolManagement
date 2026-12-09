<div class="w-full max-w-xl bg-white rounded-2xl shadow-lg border border-slate-200 p-8">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Kalam International School</h2>
        <p class="text-sm text-slate-500 mt-1">Online Admission &amp; Document Upload Portal</p>
    </div>

    @if($submittedRef)
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm mb-4">
            Application submitted successfully! Reference No: <strong>{{ $submittedRef }}</strong>. Our admissions team will review and contact you shortly.
        </div>
    @endif

    <form wire:submit="submit" class="space-y-3 text-sm">
        <div class="grid grid-cols-2 gap-3">
            <select wire:model.live="school_id" class="rounded-lg border border-slate-300 px-3 py-2">
                @foreach($schools as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
            </select>
            <select wire:model="grade_id" class="rounded-lg border border-slate-300 px-3 py-2">
                <option value="">Select Grade</option>
                @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
            </select>
        </div>
        <input wire:model="student_name" placeholder="Student Full Name" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        <div class="grid grid-cols-2 gap-3">
            <input type="date" wire:model="dob" class="rounded-lg border border-slate-300 px-3 py-2">
            <select wire:model="gender" class="rounded-lg border border-slate-300 px-3 py-2">
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>
        <input wire:model="parent_name" placeholder="Parent / Guardian Name" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        <div class="grid grid-cols-2 gap-3">
            <input wire:model="parent_email" type="email" placeholder="Parent Email" class="rounded-lg border border-slate-300 px-3 py-2">
            <input wire:model="parent_phone" placeholder="Parent Phone" class="rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <input wire:model="previous_school" placeholder="Previous School (Optional)" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Upload Birth Certificate / TC (PDF or Image, max 5MB)</label>
            <input type="file" wire:model="document" class="w-full text-xs text-slate-500">
        </div>
        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-lg">Submit Application</button>
    </form>

    <div class="mt-4 text-center text-xs">
        <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">&larr; Back to Login</a>
    </div>
</div>
