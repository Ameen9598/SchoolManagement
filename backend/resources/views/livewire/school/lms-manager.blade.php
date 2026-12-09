<div class="space-y-6">
    @if(session('status'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Schedule Live Online Class</h3>
            <form wire:submit="createOnlineClass" class="space-y-3 text-sm">
                <div class="grid grid-cols-3 gap-2">
                    <select wire:model="grade_id" class="rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Grade</option>
                        @foreach($grades as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                    </select>
                    <select wire:model="section_id" class="rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Section</option>
                        @foreach($sections as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
                    </select>
                    <select wire:model="subject_id" class="rounded-lg border border-slate-300 px-2 py-2">
                        <option value="">Subject</option>
                        @foreach($subjects as $sub) <option value="{{ $sub->id }}">{{ $sub->name }}</option> @endforeach
                    </select>
                </div>
                <input wire:model="classTitle" placeholder="Session Title" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <input wire:model="meetingUrl" placeholder="Zoom / Google Meet URL" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <input type="datetime-local" wire:model="scheduledAt" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <button class="w-full bg-indigo-600 text-white py-2 rounded-lg font-medium">Schedule Live Class</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Create Online MCQ Quiz</h3>
            <form wire:submit="createQuiz" class="flex gap-2 mb-4 text-sm">
                <input wire:model="quizTitle" placeholder="Quiz Title" class="flex-1 rounded-lg border border-slate-300 px-3 py-2">
                <button class="bg-slate-900 text-white px-4 py-2 rounded-lg">Create Quiz</button>
            </form>
            <form wire:submit="addQuestion" class="space-y-2 text-sm">
                <select wire:model="selectedQuizId" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Select Quiz to Add Question</option>
                    @foreach($quizzes as $q) <option value="{{ $q->id }}">{{ $q->title }}</option> @endforeach
                </select>
                <input wire:model="questionText" placeholder="Question" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <div class="grid grid-cols-2 gap-2">
                    <input wire:model="optA" placeholder="Option A" class="rounded-lg border border-slate-300 px-2 py-1.5">
                    <input wire:model="optB" placeholder="Option B" class="rounded-lg border border-slate-300 px-2 py-1.5">
                    <input wire:model="optC" placeholder="Option C" class="rounded-lg border border-slate-300 px-2 py-1.5">
                    <input wire:model="optD" placeholder="Option D" class="rounded-lg border border-slate-300 px-2 py-1.5">
                </div>
                <input wire:model="correctOption" placeholder="Correct Option Exact Text" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <button class="w-full bg-indigo-600 text-white py-2 rounded-lg font-medium">Add MCQ Question</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Upcoming Live Classes</h3>
            <div class="space-y-2 text-sm">
                @foreach($onlineClasses as $oc)
                    <div class="p-3 bg-slate-50 rounded border flex items-center justify-between">
                        <div>
                            <div class="font-medium">{{ $oc->title }}</div>
                            <div class="text-xs text-slate-500">{{ $oc->grade?->name }}-{{ $oc->section?->name }} • {{ $oc->subject?->name }} • {{ $oc->scheduled_at->format('M d, H:i') }}</div>
                        </div>
                        <a href="{{ $oc->meeting_url }}" target="_blank" class="px-3 py-1 rounded bg-indigo-600 text-white text-xs">Join</a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <h3 class="font-semibold text-slate-900 mb-3">Published Quizzes</h3>
            <div class="space-y-2 text-sm">
                @foreach($quizzes as $q)
                    <div class="p-3 bg-slate-50 rounded border flex justify-between">
                        <span class="font-medium">{{ $q->title }} ({{ $q->subject?->name }})</span>
                        <span class="text-xs text-indigo-700 font-semibold">{{ $q->questions->count() }} Questions</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
