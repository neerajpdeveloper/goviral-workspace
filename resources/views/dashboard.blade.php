@extends('layouts.app')

@php
    $userRole = strtoupper(auth()->user()->roles->pluck('name')->first() ?? 'EMPLOYEE');
    $isAdmin = in_array($userRole, ['ADMIN', 'SUPER-ADMIN', 'SUPER ADMIN']);
@endphp

@section('title', $isAdmin ? 'Admin Dashboard' : 'Employee Dashboard')

@section('content')
<div class="space-y-8">

    @if($isAdmin)
        {{-- ========================================== --}}
        {{-- ADMIN DASHBOARD CONTENT                    --}}
        {{-- ========================================== --}}
        
        <!-- 1. Hero / Welcome Banner (With Admin Calendar Modal Scope) -->
        <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-2xl border border-slate-800" x-data="{ showAdminCalendar: false }">
            <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 mb-3">
                        ✨ Workspace Control Center
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                        Welcome back, {{ auth()->user()->name ?? 'Admin' }}!
                    </h2>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1 max-w-xl">
                        Here is what is happening across Goviral Workspace today. Manage team profiles, live attendance logs, and workforce stats in one place.
                    </p>
                </div>
                
                <div class="flex items-center gap-3 shrink-0 flex-wrap">
                    <!-- Admin Calendar Popup Button -->
                    <button @click="showAdminCalendar = true" 
                            class="inline-flex items-center gap-2 bg-slate-800/80 hover:bg-slate-800 text-slate-200 font-semibold text-xs px-4 py-3 rounded-2xl border border-slate-700/80 transition duration-200 backdrop-blur-md cursor-pointer">
                        <svg class="w-4 h-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Workspace Calendar</span>
                    </button>

                    <a href="{{ Route::has('attendance.index') ? route('attendance.index') : '#' }}" 
                       class="inline-flex items-center gap-2 bg-slate-800/80 hover:bg-slate-800 text-slate-200 font-semibold text-xs px-4 py-3 rounded-2xl border border-slate-700/80 transition duration-200 backdrop-blur-md">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>View Attendance</span>
                    </a>
                    
                    <a href="{{ Route::has('employees.index') ? route('employees.index') : '#' }}" 
                       class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs px-5 py-3 rounded-2xl shadow-lg shadow-indigo-600/30 transition duration-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Manage Workforce</span>
                    </a>
                </div>
            </div>

            <!-- ADMIN CALENDAR POPUP MODAL -->
            <div x-show="showAdminCalendar" 
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4"
                 style="display: none;"
                 x-transition.opacity>
                
                <div @click.away="showAdminCalendar = false" 
                     class="bg-slate-900 border border-slate-800 w-full max-w-4xl h-[85vh] rounded-3xl shadow-2xl flex flex-col overflow-hidden">
                    
                    <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between bg-slate-950/50">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-purple-500/10 text-purple-400 border border-purple-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold text-white uppercase tracking-wider">Admin Workspace Calendar</h3>
                        </div>
                        <button @click="showAdminCalendar = false" class="w-8 h-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition cursor-pointer">
                            ✕
                        </button>
                    </div>

                    <div class="flex-1 p-4 bg-slate-900 overflow-y-auto">
                        <iframe src="{{ Route::has('calendar.index') ? route('calendar.index') : '#' }}" class="w-full h-full rounded-2xl border border-slate-800 bg-slate-950"></iframe>
                    </div>

                    <div class="px-6 py-3 border-t border-slate-800 flex justify-end bg-slate-950/50">
                        <button @click="showAdminCalendar = false" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition cursor-pointer">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Dynamic KPI Stat Cards Grid (Admin) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Workforce Card -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl hover:border-slate-700 transition duration-300 relative group overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Workforce</p>
                        <h3 class="text-3xl font-black text-white mt-1">{{ $totalEmployees ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-indigo-500/10 text-indigo-400 rounded-2xl border border-indigo-500/20 flex items-center justify-center shrink-0 group-hover:scale-110 transition duration-300">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center text-[11px] text-slate-400 gap-2">
                    <span class="inline-flex items-center gap-1 text-emerald-400 font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Active Team
                    </span>
                    <span>• Registered in workspace</span>
                </div>
            </div>

            <!-- Attendance Today Card -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl hover:border-slate-700 transition duration-300 relative group overflow-hidden">
                @php
                    $total = $totalEmployees ?? 0;
                    $present = $todayAttendanceCount ?? 0;
                    $percentage = $total > 0 ? round(($present / $total) * 100) : 0;
                @endphp
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Attendance Today</p>
                        <h3 class="text-3xl font-black text-white mt-1">
                            {{ $present }} <span class="text-xs font-normal text-slate-500">/ {{ $total }}</span>
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-500/10 text-emerald-400 rounded-2xl border border-emerald-500/20 flex items-center justify-center shrink-0 group-hover:scale-110 transition duration-300">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-800/80">
                    <div class="flex items-center justify-between text-[11px] text-slate-400 mb-1.5">
                        <span>Check-in Ratio</span>
                        <span class="text-indigo-400 font-bold">{{ $percentage }}%</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Active Tasks Card -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl hover:border-slate-700 transition duration-300 relative group overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Active Tasks</p>
                        <h3 class="text-3xl font-black text-white mt-1">{{ $activeTasksCount ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-amber-500/10 text-amber-400 rounded-2xl border border-amber-500/20 flex items-center justify-center shrink-0 group-hover:scale-110 transition duration-300">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center text-[11px] text-slate-400 gap-2">
                    <span class="text-amber-400 font-semibold">In Progress</span>
                    <span>• Ongoing project sprints</span>
                </div>
            </div>
        </div>

        <!-- 3. Management Hub (Admin Shortcuts) -->
        <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider">Management Hub</h3>
                    <p class="text-xs text-slate-400">Quick access to essential admin actions</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ Route::has('employees.index') ? route('employees.index') : '#' }}" class="p-4 rounded-2xl bg-slate-950/60 hover:bg-slate-800 border border-slate-800/80 transition duration-200 group flex flex-col items-center text-center">
                    <div class="w-11 h-11 rounded-xl bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center mb-3 group-hover:scale-110 transition duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-slate-200 group-hover:text-white">Manage Employees</span>
                    <span class="text-[10px] text-slate-500 mt-1">Profiles & Directory</span>
                </a>

                <a href="{{ Route::has('attendance.index') ? route('attendance.index') : '#' }}" class="p-4 rounded-2xl bg-slate-950/60 hover:bg-slate-800 border border-slate-800/80 transition duration-200 group flex flex-col items-center text-center">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center mb-3 group-hover:scale-110 transition duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-slate-200 group-hover:text-white">Attendance Logs</span>
                    <span class="text-[10px] text-slate-500 mt-1">Clock In/Out Records</span>
                </a>

                <a href="{{ Route::has('designations.index') ? route('designations.index') : '#' }}" class="p-4 rounded-2xl bg-slate-950/60 hover:bg-slate-800 border border-slate-800/80 transition duration-200 group flex flex-col items-center text-center">
                    <div class="w-11 h-11 rounded-xl bg-purple-500/10 text-purple-400 border border-purple-500/20 flex items-center justify-center mb-3 group-hover:scale-110 transition duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-slate-200 group-hover:text-white">Designations</span>
                    <span class="text-[10px] text-slate-500 mt-1">Manage Roles & Titles</span>
                </a>

                <a href="#" class="p-4 rounded-2xl bg-slate-950/60 hover:bg-slate-800 border border-slate-800/80 transition duration-200 group flex flex-col items-center text-center">
                    <div class="w-11 h-11 rounded-xl bg-violet-500/10 text-violet-400 border border-violet-500/20 flex items-center justify-center mb-3 group-hover:scale-110 transition duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-slate-200 group-hover:text-white">Expenses</span>
                    <span class="text-[10px] text-slate-500 mt-1">Claims & Payroll</span>
                </a>
            </div>
        </div>

    @else
        {{-- ========================================== --}}
        {{-- EMPLOYEE DASHBOARD CONTENT                 --}}
        {{-- ========================================== --}}
        
        <!-- 1. Employee Hero / Welcome Banner (With Employee Calendar Modal Scope) -->
        <div class="bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-2xl border border-slate-800" x-data="{ showEmployeeCalendar: false }">
            <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-3">
                        👋 Welcome Employee Portal
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                        Hello, {{ auth()->user()->name ?? 'Employee' }}!
                    </h2>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1 max-w-xl">
                        Track your personal attendance, view assigned projects, and check your profile details right from your dashboard.
                    </p>
                </div>
                
                <div class="flex items-center gap-3 shrink-0 flex-wrap">
                    <!-- Employee Calendar Popup Button -->
                    <button @click="showEmployeeCalendar = true" 
                            class="inline-flex items-center gap-2 bg-slate-800/80 hover:bg-slate-800 text-slate-200 font-semibold text-xs px-4 py-3 rounded-2xl border border-slate-700/80 transition duration-200 backdrop-blur-md cursor-pointer">
                        <svg class="w-4 h-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Workspace Calendar</span>
                    </button>

                    <a href="{{ Route::has('employee.my-profile') ? route('employee.my-profile') : '#' }}" 
                       class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs px-5 py-3 rounded-2xl shadow-lg shadow-emerald-600/30 transition duration-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>View My Profile</span>
                    </a>
                </div>
            </div>

            <!-- EMPLOYEE CALENDAR POPUP MODAL -->
            <div x-show="showEmployeeCalendar" 
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4"
                 style="display: none;"
                 x-transition.opacity>
                
                <div @click.away="showEmployeeCalendar = false" 
                     class="bg-slate-900 border border-slate-800 w-full max-w-4xl h-[85vh] rounded-3xl shadow-2xl flex flex-col overflow-hidden">
                    
                    <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between bg-slate-950/50">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-purple-500/10 text-purple-400 border border-purple-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold text-white uppercase tracking-wider">Workspace Calendar & Events</h3>
                        </div>
                        <button @click="showEmployeeCalendar = false" class="w-8 h-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition cursor-pointer">
                            ✕
                        </button>
                    </div>

                    <div class="flex-1 p-4 bg-slate-900 overflow-y-auto">
                        <iframe src="{{ Route::has('calendar.index') ? route('calendar.index') : '#' }}" class="w-full h-full rounded-2xl border border-slate-800 bg-slate-950"></iframe>
                    </div>

                    <div class="px-6 py-3 border-t border-slate-800 flex justify-end bg-slate-950/50">
                        <button @click="showEmployeeCalendar = false" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition cursor-pointer">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Employee Quick Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- My Attendance Status -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-2">My Attendance Status</h3>
                <p class="text-xs text-slate-400 mb-4">Check your daily check-in logs and status.</p>
                <div class="p-4 rounded-2xl bg-slate-950/60 border border-slate-800/80 flex items-center justify-between">
                    <span class="text-xs text-slate-300">Today's Punch Status</span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        Active / Logged In
                    </span>
                </div>
            </div>

            <!-- Assigned Tasks -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-2">My Assigned Tasks</h3>
                <p class="text-xs text-slate-400 mb-4">View your pending milestones and sprints.</p>
                <div class="p-4 rounded-2xl bg-slate-950/60 border border-slate-800/80 flex items-center justify-between">
                    <span class="text-xs text-slate-300">Pending Tasks</span>
                    <span class="text-base font-bold text-indigo-400">{{ $employeeTasksCount ?? 0 }} Tasks</span>
                </div>
            </div>
        </div>

    @endif

</div>
@endsection