<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h3 class="font-semibold text-slate-900 mb-4">Platform Global Settings (SMS, Push, Payment Gateway, Backups)</h3>
        <form wire:submit="saveSetting" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
            <select wire:model="group" class="rounded-lg border border-slate-300 px-3 py-2">
                <option value="sms">SMS Gateway</option>
                <option value="notifications">Push Notifications (FCM)</option>
                <option value="payment_gateway">Payment Gateway</option>
                <option value="backups">Backups</option>
                <option value="general">General</option>
            </select>
            <input wire:model="key" placeholder="Setting Key" class="rounded-lg border border-slate-300 px-3 py-2">
            <input wire:model="value" placeholder="Value" class="rounded-lg border border-slate-300 px-3 py-2">
            <button type="submit" class="bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700">Save Setting</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-500 uppercase border-b">
                <tr><th class="py-2">Group</th><th class="py-2">Key</th><th class="py-2">Value</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach($settings as $s)
                <tr>
                    <td class="py-2.5 uppercase text-xs font-semibold text-indigo-600">{{ $s->group }}</td>
                    <td class="py-2.5 font-medium">{{ $s->key }}</td>
                    <td class="py-2.5 text-slate-600">{{ $s->value }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
