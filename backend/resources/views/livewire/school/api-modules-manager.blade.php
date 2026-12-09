<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white p-6 rounded-xl border border-slate-200">
        <h3 class="font-semibold text-slate-900 mb-1">School-Wise Mobile App Feature Toggles (ApiModule)</h3>
        <p class="text-xs text-slate-500 mb-5">Enable or disable individual mobile app modules for this school's parents and teachers.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($modules as $feature => $enabled)
                <div class="p-4 rounded-xl border border-slate-200 flex items-center justify-between">
                    <div>
                        <div class="font-medium text-sm capitalize text-slate-900">{{ str_replace('_', ' ', $feature) }}</div>
                        <div class="text-xs text-slate-500">{{ $enabled ? 'Visible in Mobile App' : 'Hidden in Mobile App' }}</div>
                    </div>
                    <button wire:click="toggleFeature('{{ $feature }}')" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $enabled ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700' }}">
                        {{ $enabled ? 'Enabled' : 'Disabled' }}
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>
