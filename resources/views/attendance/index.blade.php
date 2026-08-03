@extends('layouts.app')

@section('title', 'Attendance & Leave Management')

@section('content')
<div class="space-y-6" x-data="{ 
    openLeaveModal: false, 
    openManualModal: false, 
    openRecordModal: false,
    selectedEmp: null,
    fetchRecord(userId) {
        fetch('/admin/employee-record/' + userId)
            .then(response => response.json())
            .then(data => {
                this.selectedEmp = data;
                this.openRecordModal = true;
            })
            .catch(error => {
                console.error('Error fetching employee record:', error);
                alert('Failed to load employee record.');
            });
    }
}">

    <!-- Top Action Grid: Clock In Widget & Stats / Admin Control Panel -->
<!-- Top Action Grid: Clock In Widget & Stats / Admin Control Panel -->
    <div class="grid grid-cols-1 @if(auth()->user()->hasRole('admin')) md:grid-cols-2 @else md:grid-cols-3 @endif gap-6">
        
        <!-- Quick Attendance Widget (Only visible to Employees) -->
        @if(!auth()->user()->hasRole('admin'))
        <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Daily Attendance</span>
                <h3 class="text-lg font-bold text-white mt-1">Today's Shift Tracker</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ now()->format('l, d M Y') }}</p>
            </div>

            <div class="mt-6">
                @if(!$todayAttendance)
                    <form id="clockInForm" action="{{ route('attendance.clockIn') }}" method="POST">
                        @csrf
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                        
                        <button type="button" onclick="handleClockIn()" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 px-4 rounded-2xl shadow-lg shadow-emerald-600/20 text-xs transition flex items-center justify-center gap-2">
                            <span>⏱️</span>
                            <span>Clock In Now</span>
                        </button>
                    </form>
                @elseif($todayAttendance && !$todayAttendance->clock_out)
                    <div class="mb-3 p-3 bg-emerald-500/10 rounded-2xl border border-emerald-500/20 text-xs text-emerald-400">
                        Clocked in at: <strong>{{ $todayAttendance->clock_in }}</strong>
                    </div>
                    <form action="{{ route('attendance.clockOut') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-500 text-white font-bold py-3 px-4 rounded-2xl shadow-lg shadow-rose-600/20 text-xs transition flex items-center justify-center gap-2">
                            <span>🛑</span>
                            <span>Clock Out</span>
                        </button>
                    </form>
                @else
                    <div class="p-4 bg-slate-950 rounded-2xl border border-slate-800 text-xs text-slate-300 text-center">
                        ✅ Shift completed for today! <br>
                        <span class="text-[11px] text-slate-400">In: {{ $todayAttendance->clock_in }} | Out: {{ $todayAttendance->clock_out }}</span>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Quick Apply Leave Button Box (For Employee) / Quick Stats (For Admin) -->
        <div class="bg-gradient-to-br from-indigo-950 to-slate-900 border border-indigo-900/40 text-white p-6 rounded-3xl shadow-xl flex flex-col justify-between">
            <div>
                <span class="text-xs font-medium text-indigo-300 uppercase tracking-wider">
                    @if(auth()->user()->hasRole('admin')) System Portal @else Leave Portal @endif
                </span>
                <h3 class="text-xl font-bold mt-1">
                    @if(auth()->user()->hasRole('admin')) Total Employees @else Need Time Off? @endif
                </h3>
                <p class="text-xs text-indigo-200 mt-1">
                    @if(auth()->user()->hasRole('admin')) Monitor overall company workforce and attendance records. @else Submit casual, sick, or planned leave applications directly to HR. @endif
                </p>
            </div>
            
            @if(!auth()->user()->hasRole('admin'))
                <button @click="openLeaveModal = true" class="w-full mt-6 bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-4 rounded-2xl text-xs transition shadow-md shadow-indigo-600/20">
                    + Apply for Leave
                </button>
            @else
                <div class="mt-6 flex items-center justify-between bg-indigo-950/60 p-3 rounded-2xl border border-indigo-800/50">
                    <span class="text-xs text-indigo-300 font-semibold">Registered Staff</span>
                    <span class="text-lg font-extrabold text-white">{{ \App\Models\User::where('id', '!=', auth()->id())->count() }}</span>
                </div>
            @endif
        </div>

        <!-- Summary Metric / Admin Master Action trigger -->
        <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Overview</span>
                <h3 class="text-lg font-bold text-white mt-1">
                    @if(auth()->user()->hasRole('admin')) Management Tools @else Leave Balance @endif
                </h3>
            </div>
            
            <div class="mt-4">
                @if(auth()->user()->hasRole('admin'))
                    <div class="grid grid-cols-1 gap-2">
                        <button @click="openManualModal = true" class="w-full bg-purple-600 hover:bg-purple-500 text-white font-bold py-3 px-2 rounded-2xl text-[11px] transition shadow-md shadow-purple-600/20 flex items-center justify-center gap-1">
                            <span>🛠️</span>
                            <span>Admin Attendance Override</span>
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-slate-950 rounded-2xl text-center border border-slate-800">
                            <p class="text-xs text-slate-400">Casual</p>
                            <p class="text-lg font-bold text-white">12 / 14</p>
                        </div>
                        <div class="p-3 bg-slate-950 rounded-2xl text-center border border-slate-800">
                            <p class="text-xs text-slate-400">Sick</p>
                            <p class="text-lg font-bold text-white">07 / 10</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Professional Modern Attendance Calendar Section (Exclusively for Employees) -->
    @if(!auth()->user()->hasRole('admin'))
    <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl p-6 md:p-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8 pb-5 border-b border-slate-800">
            <div>
                <span class="text-xs font-semibold text-indigo-400 uppercase tracking-widest">Personal Tracker</span>
                <h3 class="text-xl font-extrabold text-white mt-1">My Attendance & Schedule Calendar</h3>
            </div>
            
            <!-- Professional Styled Legend Indicators -->
            <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-slate-300 bg-slate-950/80 px-4 py-3 rounded-2xl border border-slate-800/80 shadow-inner">
                <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-emerald-500 shadow-md shadow-emerald-500/50 inline-block"></span> Present</span>
                <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-rose-500 shadow-md shadow-rose-500/50 inline-block"></span> Absent</span>
                <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500 shadow-md shadow-blue-500/50 inline-block"></span> Holiday</span>
                <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-slate-800 border border-slate-700 inline-block"></span> Weekend</span>
            </div>
        </div>
        
        <!-- FullCalendar Container -->
        <div id="calendar" class="text-white text-xs"></div>
    </div>
    @endif

    <!-- Main Grid for Admin (Employee Directory on Left, Leave Applications on Right) OR Full-width Leave for Employees -->
    <div class="grid grid-cols-1 @if(auth()->user()->hasRole('admin')) lg:grid-cols-2 @endif gap-6">

        <!-- Admin Only: Employee Directory List in place of Attendance Logs -->
        @if(auth()->user()->hasRole('admin'))
        <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-sm overflow-hidden p-5 flex flex-col h-[500px]">
            <div class="flex justify-between items-center mb-4 border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold text-white flex items-center gap-2"><span>👥</span> Employee Directory & Records</h3>
                <span class="text-[11px] text-slate-400">Select employee to check records</span>
            </div>
            <div class="overflow-y-auto flex-1 space-y-3 pr-1">
              @foreach(\App\Models\User::where('id', '!=', auth()->id())->get() as $emp)
                <div class="bg-slate-950 p-3.5 rounded-2xl border border-slate-800/80 flex items-center justify-between hover:border-blue-500/40 transition">
                    <div>
                        <h4 class="text-xs font-bold text-white">{{ $emp->name }}</h4>
                        <p class="text-[11px] text-slate-400">{{ $emp->email }}</p>
                    </div>
                    <!-- Icon trigger button for individual employee records -->
                    <button @click="fetchRecord({{ $emp->id }})" title="View Complete Record" class="px-3 py-2 rounded-xl bg-blue-600/20 hover:bg-blue-600 text-blue-400 hover:text-white flex items-center gap-1.5 text-xs font-semibold transition border border-blue-500/30 shadow-sm">
                        <span>📁</span> View Record
                    </button>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Leave Applications Table -->
        <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-sm overflow-hidden p-5 @if(auth()->user()->hasRole('admin')) h-[500px] flex flex-col @endif">
            <div class="flex justify-between items-center mb-4 border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold text-white">Leave Applications & Status</h3>
                <span class="text-[11px] text-slate-400">Manage Requests</span>
            </div>
            <div class="overflow-y-auto flex-1 pr-1">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 font-bold uppercase tracking-wider border-b border-slate-800 text-[10px] sticky top-0">
                        <tr>
                            <th class="py-3 px-4">User</th>
                            <th class="py-3 px-4">Type</th>
                            <th class="py-3 px-4">Dates</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($leaves as $leave)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="py-3.5 px-4 font-bold text-white">{{ $leave->user->name ?? 'N/A' }}</td>
                                <td class="py-3.5 px-4">{{ $leave->leave_type }}</td>
                                <td class="py-3.5 px-4">{{ $leave->start_date }} to {{ $leave->end_date }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border 
                                        @if($leave->status == 'approved') bg-emerald-500/10 text-emerald-400 border-emerald-500/20 
                                        @elseif($leave->status == 'rejected') bg-rose-500/10 text-rose-400 border-rose-500/20 
                                        @else bg-amber-500/10 text-amber-400 border-amber-500/20 @endif">
                                        {{ strtoupper($leave->status) }}
                                    </span>

                                    <!-- Admin Action Button -->
                                    @if(auth()->user()->hasRole('admin') && $leave->status == 'pending')
                                        <div class="mt-2 flex gap-1">
                                            <form action="{{ route('leave.updateStatus', $leave->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button class="text-[10px] bg-emerald-600 hover:bg-emerald-500 text-white px-2 py-0.5 rounded font-semibold transition">Approve</button>
                                            </form>
                                            <form action="{{ route('leave.updateStatus', $leave->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="text-[10px] bg-rose-600 hover:bg-rose-500 text-white px-2 py-0.5 rounded font-semibold transition">Reject</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-slate-500">No leave requests found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Apply Leave Modal -->
    <div x-show="openLeaveModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl max-w-md w-full p-6 shadow-2xl relative" @click.away="openLeaveModal = false">
            <div class="flex items-center justify-between mb-4 border-b border-slate-800 pb-3">
                <h3 class="text-base font-bold text-white">Request Leave Application</h3>
                <button @click="openLeaveModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form action="{{ route('leave.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Leave Type</label>
                    <select name="leave_type" required class="w-full bg-slate-950 border border-slate-800 text-white p-2.5 rounded-xl text-xs focus:outline-none focus:border-indigo-500">
                        <option value="" class="bg-slate-950 text-slate-400">Select Leave Type</option>
                        <option value="Casual Leave" class="bg-slate-950 text-white">Casual Leave</option>
                        <option value="Sick Leave" class="bg-slate-950 text-white">Sick Leave</option>
                        <option value="Earned Leave" class="bg-slate-950 text-white">Earned Leave</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Start Date</label>
                        <input type="date" name="start_date" required class="w-full bg-slate-950 border border-slate-800 text-white p-2.5 rounded-xl text-xs focus:outline-none focus:border-indigo-500 [color-scheme:dark]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">End Date</label>
                        <input type="date" name="end_date" required class="w-full bg-slate-950 border border-slate-800 text-white p-2.5 rounded-xl text-xs focus:outline-none focus:border-indigo-500 [color-scheme:dark]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Reason</label>
                    <textarea name="reason" rows="3" required placeholder="Explain reason for leave..." class="w-full bg-slate-950 border border-slate-800 text-white placeholder-slate-500 p-2.5 rounded-xl text-xs focus:outline-none focus:border-indigo-500"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-800">
                    <button type="button" @click="openLeaveModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-white">Cancel</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl shadow-lg shadow-indigo-600/20">Submit Application</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin Manual Override Modal -->
    @if(auth()->user()->hasRole('admin'))
    <div x-show="openManualModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-slate-900 border border-purple-900/50 rounded-3xl max-w-md w-full p-6 shadow-2xl relative" @click.away="openManualModal = false">
            <div class="flex items-center justify-between mb-4 border-b border-slate-800 pb-3">
                <h3 class="text-base font-bold text-white flex items-center gap-2"><span>🛠️</span> Admin Master Attendance Override</h3>
                <button @click="openManualModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form action="{{ route('attendance.clockIn') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="is_manual" value="1">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Select Employee</label>
                    <select name="user_id" required class="w-full bg-slate-950 border border-slate-800 text-white p-2.5 rounded-xl text-xs focus:outline-none focus:border-purple-500">
                        <option value="">Select Employee</option>
                        @foreach(\App\Models\User::where('id', '!=', auth()->id())->get() as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Attendance Date</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full bg-slate-950 border border-slate-800 text-white p-2.5 rounded-xl text-xs [color-scheme:dark]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Clock In Time</label>
                        <input type="time" name="clock_in" required class="w-full bg-slate-950 border border-slate-800 text-white p-2.5 rounded-xl text-xs [color-scheme:dark]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Clock Out Time</label>
                        <input type="time" name="clock_out" class="w-full bg-slate-950 border border-slate-800 text-white p-2.5 rounded-xl text-xs [color-scheme:dark]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase mb-1">Status Override</label>
                    <select name="status" class="w-full bg-slate-950 border border-slate-800 text-white p-2.5 rounded-xl text-xs">
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="half-day">Half Day</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-800">
                    <button type="button" @click="openManualModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-white">Cancel</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-purple-600 hover:bg-purple-500 text-white rounded-xl shadow-lg shadow-purple-600/20">Save Master Record</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Full Record Modal for Individual Employee -->
    <div x-show="openRecordModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-slate-900 border border-indigo-900/50 rounded-3xl max-w-3xl w-full p-6 shadow-2xl relative max-h-[85vh] flex flex-col" @click.away="openRecordModal = false">
            <div class="flex items-center justify-between mb-4 border-b border-slate-800 pb-3">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span>📊</span> Record for: <span class="text-indigo-400" x-text="selectedEmp?.name"></span>
                </h3>
                <button @click="openRecordModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <div class="overflow-y-auto flex-1 space-y-4 text-xs text-slate-300 pr-1">
                <!-- Attendance History Table -->
<div>
                    <h4 class="font-bold text-white mb-2">Attendance History & Location</h4>
                    <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-slate-900 text-slate-400 border-b border-slate-800 text-[10px]">
                                <tr>
                                    <th class="p-2.5">Date</th>
                                    <th class="p-2.5">In / Out</th>
                                    <th class="p-2.5">IP Address</th>
                                    <th class="p-2.5">Geo / Map View</th>
                                    <th class="p-2.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/50">
                                <template x-for="att in selectedEmp?.attendances || []">
                                    <tr>
                                        <td class="p-2.5" x-text="att.date"></td>
                                        <td class="p-2.5">
                                            <span class="text-emerald-400" x-text="att.clock_in ?? '--'"></span> / 
                                            <span class="text-rose-400" x-text="att.clock_out ?? 'Running'"></span>
                                        </td>
                                        <!-- IP Address Column -->
                                        <td class="p-2.5 text-[10px] text-slate-400 font-mono" x-text="att.ip_address ?? 'N/A'"></td>
                                        
                                        <!-- Geo Coordinates & Map View Link -->
                                        <td class="p-2.5 text-[10px]">
                                            <template x-if="att.latitude && att.longitude">
                                                <a :href="'https://www.google.com/maps?q=' + att.latitude + ',' + att.longitude" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white rounded-lg border border-blue-500/30 transition font-semibold">
                                                    <span>🗺️</span> View Map
                                                </a>
                                            </template>
                                            <template x-if="!att.latitude || !att.longitude">
                                                <span class="text-slate-500">N/A</span>
                                            </template>
                                        </td>
                                        <td class="p-2.5 uppercase font-semibold" x-text="att.status"></td>
                                    </tr>
                                </template>
                                <template x-if="!selectedEmp?.attendances?.length">
                                    <tr><td colspan="5" class="p-4 text-center text-slate-500">No attendance logs found.</td></tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Leave History Table -->
                <div>
                    <h4 class="font-bold text-white mb-2">Leave Applications</h4>
                    <div class="bg-slate-950 rounded-2xl border border-slate-800 overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-slate-900 text-slate-400 border-b border-slate-800 text-[10px]">
                                <tr>
                                    <th class="p-2.5">Type</th>
                                    <th class="p-2.5">Dates</th>
                                    <th class="p-2.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/50">
                                <template x-for="leave in selectedEmp?.leaves || []">
                                    <tr>
                                        <td class="p-2.5" x-text="leave.leave_type"></td>
                                        <td class="p-2.5" x-text="leave.start_date + ' to ' + leave.end_date"></td>
                                        <td class="p-2.5 uppercase font-semibold" x-text="leave.status"></td>
                                    </tr>
                                </template>
                                <template x-if="!selectedEmp?.leaves?.length">
                                    <tr><td colspan="3" class="p-4 text-center text-slate-500">No leave records found.</td></tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-800 mt-4">
                <button type="button" @click="openRecordModal = false" class="px-4 py-2 text-xs font-semibold text-slate-400 hover:text-white bg-slate-800 rounded-xl">Close</button>
            </div>
        </div>
    </div>
    @endif

</div>

<!-- FullCalendar CSS & JS CDN -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>

<style>
    #calendar {
        --fc-border-color: #1e293b;
        --fc-page-bg-color: transparent;
        --fc-neutral-bg-color: #0f172a;
        --fc-list-event-hover-bg-color: #1e293b;
        --fc-today-bg-color: rgba(99, 102, 241, 0.08);
    }
    #calendar .fc-toolbar-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.025em;
    }
    #calendar .fc-button {
        background-color: #1e293b !important;
        border: 1px solid #334155 !important;
        color: #e2e8f0 !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 0.5rem 0.875rem !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        transition: all 0.2s ease;
    }
    #calendar .fc-button:hover {
        background-color: #334155 !important;
        border-color: #475569 !important;
        color: #ffffff !important;
    }
    #calendar .fc-button-active {
        background-color: #4f46e5 !important;
        border-color: #6366f1 !important;
    }
    #calendar .fc-col-header-cell-cushion {
        color: #94a3b8;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        padding: 0.75rem 0;
    }
    #calendar .fc-daygrid-day-number {
        color: #cbd5e1;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 0.5rem;
    }
    #calendar .fc-event {
        border-radius: 0.5rem;
        padding: 3px 6px;
        font-size: 0.7rem;
        font-weight: 600;
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
</style>

<script>
function handleClockIn() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                document.getElementById('clockInForm').submit();
            },
            function(error) {
                alert('Geolocation is required for attendance. Please enable location permissions.');
            },
            { enableHighAccuracy: true }
        );
    } else {
        alert('Geolocation is not supported by this browser.');
    }
}

@if(!auth()->user()->hasRole('admin'))
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek'
        },
        dayCellClassNames: function(arg) {
            let dayOfWeek = arg.date.getDay();
            if (dayOfWeek === 0 || dayOfWeek === 6) {
                return ['bg-slate-950/60', 'text-slate-600'];
            }
            return [];
        },
        eventSources: [
            {
                url: '/api/calendar/attendance',
                method: 'GET',
                failure: function() {
                    console.error('Error fetching attendance events.');
                }
            },
            {
                url: '/api/calendar/holidays/2026',
                method: 'GET',
                failure: function() {
                    console.error('Error fetching holiday events.');
                }
            }
        ],
        eventContent: function(arg) {
            let statusText = arg.event.extendedProps.status || 'Present';
            return {
                html: `<div class="flex items-center gap-1.5 px-1.5 py-0.5 rounded bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[11px] font-semibold truncate">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                    <span class="truncate">${statusText} <br>(${arg.timeText})</span>
                </div>`
            };
        },
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            meridiem: true
        }
    });
    calendar.render();
});
@endif
</script>
@endsection