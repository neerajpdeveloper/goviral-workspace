@extends('layouts.app')

@section('title', 'My Portal - Profile & Dashboard')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'profile' }">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-indigo-600/20 border border-indigo-500/30 rounded-2xl flex items-center justify-center text-2xl font-bold text-indigo-400">
                {{ substr($user->name, 0, 2) }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-white">{{ $user->name }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $employee->employee_code ?? 'EMP-ID' }} | {{ $employee->designation->title ?? 'Employee' }}</p>
            </div>
        </div>
        
        <!-- Navigation Tabs -->
        <div class="flex flex-wrap gap-2">
            <button @click="activeTab = 'profile'" :class="activeTab === 'profile' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-bold transition">
                👤 Full Profile
            </button>
            <button @click="activeTab = 'attendance'" :class="activeTab === 'attendance' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-bold transition">
                📊 Attendance Calculation
            </button>
            <button @click="activeTab = 'leaves'" :class="activeTab === 'leaves' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-bold transition">
                📅 Leave Calendar View
            </button>
            <button @click="activeTab = 'documents'" :class="activeTab === 'documents' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-bold transition">
                📁 Allowed Documents
            </button>
        </div>
    </div>

    <!-- TAB 1: FULL PROFILE -->
    <div x-show="activeTab === 'profile'" class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Basic Info Box -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 space-y-4">
            <h3 class="text-sm font-bold text-white border-b border-slate-800 pb-3">Basic Information</h3>
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-500 block">Email Address</span>
                    <strong class="text-white mt-0.5 block">{{ $user->email }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Phone Number</span>
                    <strong class="text-white mt-0.5 block">{{ $employee->phone ?? 'N/A' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Joining Date</span>
                    <strong class="text-white mt-0.5 block">{{ $employee->joining_date ?? 'N/A' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Department & Designation</span>
                    <strong class="text-indigo-400 mt-0.5 block">{{ $employee->designation->department->name ?? 'N/A' }} / {{ $employee->designation->title ?? 'N/A' }}</strong>
                </div>
            </div>
        </div>

        <!-- Financial & Statutory Info -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 space-y-4">
            <h3 class="text-sm font-bold text-white border-b border-slate-800 pb-3">Financial & Statutory</h3>
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-500 block">Bank Name</span>
                    <strong class="text-white mt-0.5 block">{{ $employee->bank_name ?? 'N/A' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Account Number</span>
                    <strong class="text-white mt-0.5 block">{{ $employee->account_number ?? 'N/A' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">PAN Number</span>
                    <strong class="text-white mt-0.5 block">{{ $employee->pan_number ?? 'N/A' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">UAN / PF Number</span>
                    <strong class="text-white mt-0.5 block">{{ $employee->uan_number ?? 'N/A' }}</strong>
                </div>
            </div>
        </div>

        <!-- Address Information -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 space-y-4">
            <h3 class="text-sm font-bold text-white border-b border-slate-800 pb-3">Address Details</h3>
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-500 block">Current Address</span>
                    <p class="text-white mt-0.5 leading-relaxed">{{ $employee->current_address ?? 'N/A' }}</p>
                </div>
                <div>
                    <span class="text-slate-500 block">Permanent Address</span>
                    <p class="text-white mt-0.5 leading-relaxed">{{ $employee->permanent_address ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

    </div>

    <!-- TAB 2: ATTENDANCE CALCULATION -->
    <div x-show="activeTab === 'attendance'" class="space-y-6">
        <!-- Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-3xl">
                <span class="text-xs text-slate-400 uppercase tracking-wider">Total Present Days</span>
                <h4 class="text-2xl font-bold text-emerald-400 mt-1">{{ $totalPresent }}</h4>
            </div>
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-3xl">
                <span class="text-xs text-slate-400 uppercase tracking-wider">Late Arrivals Count</span>
                <h4 class="text-2xl font-bold text-amber-400 mt-1">{{ $totalLate }}</h4>
            </div>
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-3xl">
                <span class="text-xs text-slate-400 uppercase tracking-wider">Absents / Penalties</span>
                <h4 class="text-2xl font-bold text-rose-400 mt-1">{{ $totalAbsent }}</h4>
            </div>
        </div>

        <!-- Attendance Logs Table -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 overflow-hidden">
            <h3 class="text-sm font-bold text-white mb-4">Detailed Attendance Calculation & History</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 font-bold uppercase border-b border-slate-800 text-[10px]">
                        <tr>
                            <th class="p-3">Date</th>
                            <th class="p-3">Clock In</th>
                            <th class="p-3">Clock Out</th>
                            <th class="p-3">Working Hours</th>
                            <th class="p-3">Status & Flags</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($attendances as $att)
                            <tr>
                                <td class="p-3 font-bold text-white">{{ $att->date }}</td>
                                <td class="p-3 text-emerald-400">{{ $att->clock_in ?? '--' }}</td>
                                <td class="p-3 text-rose-400">{{ $att->clock_out ?? 'Running' }}</td>
                                <td class="p-3 text-indigo-300">{{ $att->total_working_hours ?? 'Active' }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                        @if($att->status == 'present') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 
                                        @else bg-amber-500/10 text-amber-400 border border-amber-500/20 @endif">
                                        {{ ucfirst($att->status) }}
                                    </span>
                                    @if($att->is_late)
                                        <span class="ml-1 px-1.5 py-0.5 bg-orange-500/10 text-orange-400 rounded text-[9px]">Late</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6 text-center text-slate-500">No attendance history found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 3: LEAVE CALENDAR & HISTORY VIEW -->
    <div x-show="activeTab === 'leaves'" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 space-y-4">
        <h3 class="text-sm font-bold text-white border-b border-slate-800 pb-3">Leave Calendar & Applications List</h3>
        <p class="text-xs text-slate-400">Track all your leave applications and their current approval status.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
            @forelse($leaves as $leave)
                <div class="bg-slate-950 border border-slate-800 p-4 rounded-2xl space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-indigo-400">{{ $leave->leave_type }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border 
                            @if($leave->status == 'approved') bg-emerald-500/10 text-emerald-400 border-emerald-500/20 
                            @elseif($leave->status == 'rejected') bg-rose-500/10 text-rose-400 border-rose-500/20 
                            @else bg-amber-500/10 text-amber-400 border-amber-500/20 @endif">
                            {{ strtoupper($leave->status) }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-300"><strong>Duration:</strong> {{ $leave->start_date }} to {{ $leave->end_date }}</p>
                    <p class="text-xs text-slate-400"><strong>Reason:</strong> {{ $leave->reason }}</p>
                </div>
            @empty
                <div class="col-span-2 py-8 text-center text-slate-500 text-xs">No leave records available.</div>
            @endforelse
        </div>
    </div>

    <!-- TAB 4: ALLOWED DOCUMENTS -->
    <div x-show="activeTab === 'documents'" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 space-y-4">
        <h3 class="text-sm font-bold text-white border-b border-slate-800 pb-3">Allowed Official Documents</h3>
        <p class="text-xs text-slate-400">Here are the documents uploaded and permitted for your profile view or download.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
            @forelse($documents as $doc)
                <div class="bg-slate-950 border border-slate-800 p-4 rounded-2xl flex items-center justify-between">
                    <div>
                        <h4 class="text-xs font-bold text-white">{{ $doc->document_type }}</h4>
                        <p class="text-[10px] text-slate-500">No: {{ $doc->document_number ?? 'N/A' }}</p>
                    </div>
                    @if($doc->document_file_path)
                        <a href="{{ Storage::disk('s3')->url($doc->document_file_path) }}" target="_blank" class="text-xs text-indigo-400 font-semibold hover:underline">
                            View File
                        </a>
                    @else
                        <span class="text-xs text-slate-600">No File</span>
                    @endif
                </div>
            @empty
                <div class="col-span-3 py-8 text-center text-slate-500 text-xs">No documents available for your profile.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection