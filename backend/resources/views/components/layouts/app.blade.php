<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'School Management System' }}</title>
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@auth
@php
    $user = auth()->user();
    $isSuper = $user->hasRole('super_admin') || $user->user_type === 'super_admin';
    $isSchoolAdmin = $user->hasRole('school_admin') || $user->user_type === 'school_admin';
    $isTeacher = $user->hasRole('teacher') || $user->user_type === 'teacher';
@endphp
<div class="min-h-screen flex">
    <!-- Role-Based Sidebar with Dropdown Sub-menus -->
    <aside class="w-64 bg-slate-900 text-slate-100 flex flex-col shrink-0">
        <div class="p-5 border-b border-slate-800">
            <div class="text-lg font-bold tracking-tight text-white">Kalam International School</div>
            <div class="text-xs text-slate-400 mt-0.5">
                @if($isSuper) Super Admin Console
                @elseif($isSchoolAdmin) School Admin Console
                @else Staff &amp; Teacher Portal
                @endif
            </div>
        </div>

        <nav class="flex-1 p-3 space-y-1 text-sm overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                <span>Dashboard</span>
            </a>

            @if($isSuper)
                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Platform SaaS</div>
                <a href="{{ route('super.schools') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('super.schools') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>Schools &amp; Packages</span>
                </a>
                <a href="{{ route('super.hardware') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('super.hardware') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>Hardware Inventory</span>
                </a>
                <a href="{{ route('super.settings') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('super.settings') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>Global Settings</span>
                </a>
            @endif

            @if($isSchoolAdmin)
                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">School Management</div>

                <!-- Master Menu -->
                <div x-data="{ open: {{ request()->routeIs('school.masters') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                        <span>Master</span>
                        <span class="text-xs transition-transform" :class="open ? 'rotate-90' : ''">&rsaquo;</span>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('school.masters', ['tab' => 'grades']) }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.masters') && request('tab', 'grades') === 'grades' ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Grades</a>
                        <a href="{{ route('school.masters', ['tab' => 'sections']) }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.masters') && request('tab') === 'sections' ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Sections</a>
                        <a href="{{ route('school.masters', ['tab' => 'subjects']) }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.masters') && request('tab') === 'subjects' ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Subjects</a>
                    </div>
                </div>

                <!-- Staff & Students -->
                <div x-data="{ open: {{ request()->routeIs('school.staff', 'school.students', 'school.admissions') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                        <span>Staff &amp; Students</span>
                        <span class="text-xs transition-transform" :class="open ? 'rotate-90' : ''">&rsaquo;</span>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('school.staff') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.staff') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Staff &amp; Allotments</a>
                        <a href="{{ route('school.students') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.students') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Students &amp; Promotions</a>
                        <a href="{{ route('school.admissions') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.admissions') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Online Admissions</a>
                    </div>
                </div>

                <!-- Attendance & Classroom -->
                <div x-data="{ open: {{ request()->routeIs('school.attendance', 'school.homework', 'school.timetable', 'school.leaves', 'school.exams', 'school.reports', 'school.online-classes', 'school.quizzes') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                        <span>Classroom &amp; Exams</span>
                        <span class="text-xs transition-transform" :class="open ? 'rotate-90' : ''">&rsaquo;</span>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('school.attendance') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.attendance') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Attendance</a>
                        <a href="{{ route('school.homework') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.homework') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Homework</a>
                        <a href="{{ route('school.timetable') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.timetable') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Timetable</a>
                        <a href="{{ route('school.leaves') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.leaves') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Leave Applications</a>
                        <a href="{{ route('school.exams') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.exams') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Exams</a>
                        <a href="{{ route('school.reports') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.reports') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Progress Reports</a>
                        <a href="{{ route('school.online-classes') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.online-classes') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Online Classes</a>
                        <a href="{{ route('school.quizzes') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.quizzes') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Quizzes</a>
                    </div>
                </div>

                <!-- Schedules & Transport -->
                <div x-data="{ open: {{ request()->routeIs('school.events', 'school.holidays', 'school.newsletters', 'school.ptm', 'school.vehicles', 'school.routes') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                        <span>Schedules &amp; GPS</span>
                        <span class="text-xs transition-transform" :class="open ? 'rotate-90' : ''">&rsaquo;</span>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('school.events') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.events') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Events</a>
                        <a href="{{ route('school.holidays') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.holidays') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Holidays</a>
                        <a href="{{ route('school.newsletters') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.newsletters') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Circulars &amp; Newsletters</a>
                        <a href="{{ route('school.ptm') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.ptm') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">PTM Slots</a>
                        <a href="{{ route('school.vehicles') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.vehicles') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Vehicles &amp; Fleet</a>
                        <a href="{{ route('school.routes') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.routes') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Routes &amp; Live GPS</a>
                    </div>
                </div>

                <!-- Finance & Payroll -->
                <div x-data="{ open: {{ request()->routeIs('school.fees', 'school.payroll') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                        <span>Finance &amp; Payroll</span>
                        <span class="text-xs transition-transform" :class="open ? 'rotate-90' : ''">&rsaquo;</span>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('school.fees') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.fees') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Fees Management</a>
                        <a href="{{ route('school.payroll') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.payroll') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Staff Payroll</a>
                    </div>
                </div>

                <!-- Hostel & Canteen Dropdown -->
                <div x-data="{ open: {{ request()->routeIs('school.hostel-canteen') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                        <span>Hostel &amp; Canteen</span>
                        <span class="text-xs transition-transform" :class="open ? 'rotate-90' : ''">&rsaquo;</span>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('school.hostel-canteen', ['tab' => 'hostel']) }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.hostel-canteen') && request('tab', 'hostel') === 'hostel' ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Hostel Rooms &amp; List</a>
                        <a href="{{ route('school.hostel-canteen', ['tab' => 'canteen']) }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.hostel-canteen') && request('tab') === 'canteen' ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Canteen &amp; Menu</a>
                    </div>
                </div>

                <a href="{{ route('school.library') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('school.library') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>Library</span>
                </a>
                <a href="{{ route('school.api-modules') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('school.api-modules') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>Mobile Feature Toggles</span>
                </a>
            @endif

            @if($isTeacher)
                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Teacher Workspace</div>
                <div x-data="{ open: {{ request()->routeIs('school.attendance', 'school.homework', 'school.timetable', 'school.leaves', 'school.exams', 'school.reports', 'school.online-classes', 'school.quizzes') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                        <span>Classroom &amp; Exams</span>
                        <span class="text-xs transition-transform" :class="open ? 'rotate-90' : ''">&rsaquo;</span>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('school.attendance') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.attendance') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Attendance</a>
                        <a href="{{ route('school.homework') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.homework') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Homework</a>
                        <a href="{{ route('school.timetable') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.timetable') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Timetable</a>
                        <a href="{{ route('school.leaves') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.leaves') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Leave Applications</a>
                        <a href="{{ route('school.exams') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.exams') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Exams</a>
                        <a href="{{ route('school.reports') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.reports') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Progress Reports</a>
                        <a href="{{ route('school.online-classes') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.online-classes') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Online Classes</a>
                        <a href="{{ route('school.quizzes') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.quizzes') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Quizzes</a>
                    </div>
                </div>
                <div x-data="{ open: {{ request()->routeIs('school.events', 'school.holidays', 'school.newsletters', 'school.ptm') ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-slate-300 hover:bg-slate-800">
                        <span>Schedules &amp; PTM</span>
                        <span class="text-xs transition-transform" :class="open ? 'rotate-90' : ''">&rsaquo;</span>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('school.events') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.events') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Events</a>
                        <a href="{{ route('school.holidays') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.holidays') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Holidays</a>
                        <a href="{{ route('school.newsletters') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.newsletters') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">Circulars</a>
                        <a href="{{ route('school.ptm') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('school.ptm') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">PTM Slots</a>
                    </div>
                </div>
            @endif
        </nav>

        <div class="p-4 border-t border-slate-800 flex items-center justify-between text-xs">
            <div>
                <div class="font-medium text-white truncate max-w-[140px]">{{ $user->name }}</div>
                <div class="text-slate-400 capitalize">{{ str_replace('_', ' ', $user->user_type) }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-2.5 py-1.5 rounded bg-slate-800 hover:bg-rose-600 text-slate-200 transition">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-900">{{ $title ?? 'Dashboard' }}</h1>
            <div class="text-xs text-slate-500">Academic Year: {{ $user->school?->academic_year ?? '2026-2027' }}</div>
        </header>
        <div class="p-6">
            {{ $slot }}
        </div>
    </main>
</div>
@else
    <main class="min-h-screen flex items-center justify-center p-4">
        {{ $slot }}
    </main>
@endauth

@livewireScripts
</body>
</html>
