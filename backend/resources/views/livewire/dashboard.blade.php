<div class="space-y-6">
    @if($user->user_type === 'super_admin')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Total Schools</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['schools'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Active Subscriptions</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['active_schools'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Hardware Devices</div>
                <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $stats['hardware_total'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Total Students</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['students_total'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Onboarded Schools</h3>
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-500 uppercase border-b">
                    <tr><th class="py-2">School</th><th class="py-2">Code</th><th class="py-2">Package</th><th class="py-2">Status</th></tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($recentSchools as $school)
                    <tr>
                        <td class="py-2.5 font-medium">{{ $school->name }}</td>
                        <td class="py-2.5 text-slate-500">{{ $school->code }}</td>
                        <td class="py-2.5">{{ $school->package?->name ?? 'Standard' }}</td>
                        <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs {{ $school->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $school->is_active ? 'Active' : 'Inactive' }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @elseif($user->user_type === 'teacher')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">My Allotted Classes</div>
                <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $stats['allotted_classes'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">My Allotted Subjects</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['allotted_subjects'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">My Students Present Today</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['present_today'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Pending Student Leaves</div>
                <div class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending_leaves'] }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-slate-900">My Allotted Classes &amp; Subjects</h3>
                    <a href="{{ route('school.attendance') }}" class="text-xs font-medium text-indigo-600 hover:underline">Mark Attendance &rarr;</a>
                </div>
                <div class="space-y-2.5">
                    @forelse($classAllotments as $ca)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <span class="font-medium text-sm text-slate-900">{{ $ca->grade?->name }} - Section {{ $ca->section?->name }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-700">{{ $ca->is_class_teacher ? 'Class Teacher' : 'Assigned' }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No classes allotted yet.</p>
                    @endforelse

                    @foreach($subjectAllotments as $sa)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <span class="text-sm text-slate-800">{{ $sa->subject?->name }}</span>
                            <span class="text-xs text-slate-500">{{ $sa->grade?->name }} - {{ $sa->section?->name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-slate-900 mb-3">My Teaching Timetable</h3>
                <div class="space-y-2.5">
                    @forelse($myTimetable as $tt)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <div class="font-medium text-sm text-slate-900">{{ $tt->subject?->name }}</div>
                                <div class="text-xs text-slate-500 capitalize">{{ $tt->day_of_week }} • {{ $tt->grade?->name }}-{{ $tt->section?->name }} • {{ $tt->room_no ?? 'Classroom' }}</div>
                            </div>
                            <span class="text-xs font-medium text-indigo-700">{{ $tt->start_time }} - {{ $tt->end_time }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No timetable slots assigned.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-slate-900">Homework I Posted</h3>
                <a href="{{ route('school.classroom') }}" class="text-xs font-medium text-indigo-600 hover:underline">Manage Homework &rarr;</a>
            </div>
            <div class="space-y-2.5">
                @forelse($myHomework as $hw)
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="font-medium text-sm text-slate-900">{{ $hw->title }}</div>
                            <div class="text-xs text-slate-500">{{ $hw->grade?->name }}-{{ $hw->section?->name }} • {{ $hw->subject?->name }}</div>
                        </div>
                        <span class="text-xs text-slate-600">Due {{ $hw->due_date->format('M d, Y') }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No homework posted yet.</p>
                @endforelse
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Active Students</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['students'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Present Today (Biometric/Manual)</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['present_today'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Pending Leave Requests</div>
                <div class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending_leaves'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Active Staff</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['staff'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Active Buses</div>
                <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $stats['active_buses'] }}</div>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="text-xs text-slate-500 uppercase font-semibold">Fees Collected</div>
                <div class="text-2xl font-bold text-emerald-700 mt-1">${{ number_format($stats['fees_collected'], 2) }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-slate-900 mb-3">Recent Homework</h3>
                <div class="space-y-3">
                    @forelse($recentHomework as $hw)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-100">
                            <div class="font-medium text-sm text-slate-900">{{ $hw->title }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $hw->grade?->name }} • {{ $hw->subject?->name }} • Due {{ $hw->due_date->format('M d, Y') }}</div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No homework posted yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-slate-900 mb-3">Latest Bus GPS Pings</h3>
                <div class="space-y-3">
                    @forelse($latestGps as $gps)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <div class="font-medium text-sm text-slate-900">{{ $gps->vehicle?->vehicle_number }}</div>
                                <div class="text-xs text-slate-500">{{ $gps->latitude }}, {{ $gps->longitude }} • {{ $gps->speed_kmh }} km/h</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-700">{{ $gps->geofence_status }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No GPS logs recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
