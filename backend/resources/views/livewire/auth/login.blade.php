<div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200 p-8">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Kalam International School</h2>
        <p class="text-sm text-slate-500 mt-1">School Management System</p>
    </div>

    <form wire:submit="authenticate" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
            <input type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="you@school.edu">
            @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" wire:model="password" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="••••••••">
            @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-lg text-sm transition">
            Sign In
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-200">
        <p class="text-xs font-medium text-slate-500 mb-2">Quick Demo Accounts (password: <code class="bg-slate-100 px-1 rounded">password</code>)</p>
        <div class="grid grid-cols-2 gap-2 text-xs">
            <button type="button" wire:click="fillDemo('school@app.com')" class="px-2 py-1.5 rounded bg-slate-100 hover:bg-indigo-50 text-slate-700 font-medium">School Admin</button>
            <button type="button" wire:click="fillDemo('teacher@app.com')" class="px-2 py-1.5 rounded bg-slate-100 hover:bg-indigo-50 text-slate-700 font-medium">Teacher</button>
        </div>
        <div class="mt-3 text-center">
            <a href="{{ route('public.admission') }}" class="text-xs text-indigo-600 hover:underline font-medium">New Student? Apply for Online Admission &rarr;</a>
        </div>
    </div>
</div>
