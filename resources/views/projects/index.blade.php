@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $isAdmin = method_exists($user, 'hasRole') 
        ? ($user->hasRole('admin') || $user->hasRole('hr')) 
        : (in_array(strtolower($user->role ?? ''), ['admin', 'hr', 'administrator']) || ($user->is_admin ?? 0) == 1);
@endphp

<div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" x-data="{ openModal: false, activeTab: 'tasks' }">
    
    <!-- Top Header & Navigation -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-500/20 flex items-center justify-center border border-indigo-500/30">
                    <span class="text-indigo-400 font-bold text-sm">✦</span>
                </div>
                <h2 class="text-xl font-bold text-white tracking-tight">Project Management Workspace</h2>
            </div>
            <p class="text-xs text-slate-400 mt-1.5 flex items-center gap-2">
                <span>Access Level:</span>
                <span class="px-2 py-0.5 rounded-md font-semibold text-[11px] {{ $isAdmin ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' }}">
                    {{ $isAdmin ? 'Admin (Full Control)' : 'Employee (Collaborator)' }}
                </span>
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button @click="openModal = true" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-all shadow-lg shadow-indigo-600/25 flex items-center gap-2">
                <span class="text-sm leading-none">+</span> New Task / Project
            </button>
        </div>
    </div>

    <!-- Sub-Navigation Bar -->
    <div class="flex flex-wrap border-b border-slate-800 text-xs font-semibold gap-8 text-slate-400 px-2">
        <button @click="activeTab = 'dashboard'" :class="activeTab == 'dashboard' ? 'border-b-2 border-indigo-500 text-indigo-400 pb-3 -mb-px' : 'pb-3 hover:text-white transition'">Overview</button>
        <button @click="activeTab = 'tasks'" :class="activeTab == 'tasks' ? 'border-b-2 border-indigo-500 text-indigo-400 pb-3 -mb-px' : 'pb-3 hover:text-white transition'">
            {{ $isAdmin ? 'All Workspace Tasks' : 'My Tasks & Assigned' }}
        </button>
        <button @click="activeTab = 'milestones'" :class="activeTab == 'milestones' ? 'border-b-2 border-indigo-500 text-indigo-400 pb-3 -mb-px' : 'pb-3 hover:text-white transition'">Milestones</button>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-3.5 rounded-xl text-xs flex items-center gap-2">
            <span>✓</span> {{ session('success') }}
        </div>
    @endif

    <!-- TAB: TASKS & SUBTASKS -->
    <div x-show="activeTab == 'tasks'" class="space-y-4">
        
<div class="flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-950 p-3.5 rounded-2xl border border-slate-800/80 text-xs shadow-md gap-3">
    <div class="flex items-center gap-3 text-slate-400">
        <span>View: <strong class="text-white">Task List</strong></span>
        <span class="text-slate-600">•</span>
        <span>Filter: <strong class="text-indigo-400">All Open</strong></span>
    </div>

    <!-- Combined Search & Admin Filter Form -->
    <form method="GET" action="" class="flex flex-wrap items-center gap-2 w-full md:w-auto">
        <!-- Search Input -->
        <div class="relative flex-1 md:w-64">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Project And Task" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 pl-8 text-xs text-white focus:outline-none focus:border-indigo-500">
            <span class="absolute left-2.5 top-2 text-slate-500 text-xs">🔍</span>
        </div>

        <!-- Admin Filter Dropdown -->
        @if($isAdmin)
        <select name="filter_user" class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-indigo-500">
            <option value="">All Assignees</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" {{ request('filter_user') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
            @endforeach
        </select>
        @endif

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-1.5 rounded-xl font-bold transition">Apply</button>

        @if(request('search') || request('filter_user'))
            <a href="{{ url()->current() }}" class="bg-slate-900 hover:bg-slate-800 text-slate-400 hover:text-white px-3 py-1.5 rounded-xl border border-slate-800 transition">Reset</a>
        @endif
    </form>

    <span class="text-[11px] text-slate-500 font-medium">Logged in as: <span class="text-slate-300">{{ auth()->user()->name }}</span></span>
</div>

        <!-- Data Table -->
        <div class="bg-slate-950 rounded-2xl border border-slate-800/80 overflow-hidden shadow-2xl">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-900/80 text-slate-400 border-b border-slate-800 text-[10px] uppercase tracking-wider font-semibold">
                    <tr>
                        <th class="p-3.5 w-12">#</th>
                        <th class="p-3.5">Project / Task Name</th>
                        <th class="p-3.5">Assignee</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5">Priority</th>
                        <th class="p-3.5">Deadline</th>
                        <th class="p-3.5">Progress</th>
                        <th class="p-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/40 text-xs text-slate-300">
                    @forelse($projects as $index => $project)
                        @php
                            $isOverdue = $project->deadline && \Carbon\Carbon::parse($project->deadline)->isPast() && $project->status != 'completed';
                        @endphp
                        <tr class="hover:bg-slate-900/30 transition-colors {{ $isOverdue ? 'bg-rose-950/10' : '' }}">
                            <td class="p-3.5 text-slate-500 font-mono text-[11px]">PJ-{{ str_pad($project->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="p-3.5">
                                <span class="font-bold text-white block text-xs">{{ $project->title }}</span>
                                <span class="text-[10px] text-slate-400">Client: {{ $project->client_name ?? 'Internal' }}</span>
                            </td>
                            <td class="p-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 flex items-center justify-center font-bold text-[10px]">
                                        {{ substr($project->assignedUser->name ?? 'U', 0, 1) }}
                                    </div>
                                    <span class="text-slate-200 font-medium">{{ $project->assignedUser->name ?? 'Unassigned' }}</span>
                                </div>
                            </td>
                            <td class="p-3.5">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider
                                    @if($project->status == 'completed') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($project->status == 'in_progress') bg-amber-500/10 text-amber-400 border border-amber-500/20
                                    @else bg-blue-500/10 text-blue-400 border border-blue-500/20 @endif">
                                    {{ str_replace('_', ' ', $project->status) }}
                                </span>
                            </td>
                            <td class="p-3.5">
                                <span class="text-[10px] font-bold uppercase tracking-wide
                                    @if($project->priority == 'high') text-rose-400 @elseif($project->priority == 'medium') text-amber-400 @else text-blue-400 @endif">
                                    ⚡ {{ $project->priority }}
                                </span>
                            </td>
                            <td class="p-3.5 font-mono text-[11px]">
                                @if($isOverdue)
                                    <span class="px-2 py-0.5 bg-rose-500/20 border border-rose-500/40 text-rose-400 font-bold rounded flex items-center gap-1 w-max">
                                        ⚠️ {{ \Carbon\Carbon::parse($project->deadline)->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">
                                        {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : 'N/A' }}
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 w-32">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 bg-slate-900 rounded-full h-1.5 overflow-hidden border border-slate-800">
                                        <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $project->status == 'completed' ? '100%' : ($project->status == 'in_progress' ? '50%' : '15%') }}"></div>
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $project->status == 'completed' ? '100%' : ($project->status == 'in_progress' ? '50%' : '15%') }}</span>
                                </div>
                            </td>
                            <td class="p-3.5 text-right">
                                <button onclick="toggleDetails({{ $project->id }})" class="bg-slate-900 hover:bg-slate-800 text-indigo-400 border border-slate-800 px-3 py-1.5 rounded-xl text-[11px] font-semibold transition shadow-sm">
                                    Details
                                </button>
                            </td>
                        </tr>

                        <!-- Expandable Drawer -->
                        <tr id="details-{{ $project->id }}" class="hidden bg-slate-900/40">
                            <td colspan="8" class="p-4 space-y-3">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    
                                    <!-- Left Column: Description & Status Update Form -->
                                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800/80 space-y-4 shadow-inner flex flex-col justify-between">
                                        <div class="space-y-2">
                                            <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Project Description</h4>
                                            <p class="text-slate-300 text-xs leading-relaxed">{{ $project->description ?? 'No description provided.' }}</p>
                                        </div>

                                        <!-- Status Update Section -->
                                        @if($isAdmin || $project->assigned_to == $user->id)
                                            <div class="pt-3 border-t border-slate-800 space-y-2">
                                                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Change Status</h4>
                                                <form action="{{ route('projects.updateStatus', $project->id) }}" method="POST" class="flex items-center gap-2">
                                                    @csrf
                                                    <select name="status" class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-indigo-500 flex-1">
                                                        <option value="pending" {{ $project->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="in_progress" {{ $project->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                        <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                    </select>
                                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white text-[11px] font-bold px-3 py-1.5 rounded-xl transition shadow-sm">Update</button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Right Column: Comments & Updates -->
<div class="bg-slate-950 p-4 rounded-xl border border-slate-800/80 space-y-3 shadow-inner flex flex-col justify-between">
    <div class="space-y-3">
        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Updates & Comments & Documents</h4>
        
        <!-- Comments & Documents List -->
        <div class="space-y-2 max-h-48 overflow-y-auto pr-1 text-xs">
            @forelse($project->comments as $cmt)
                <div class="p-2.5 bg-slate-900/80 rounded-lg border border-slate-800 space-y-2">
                    <div class="flex justify-between text-[10px] text-slate-400">
                        <span class="text-indigo-400 font-bold">{{ $cmt->user->name ?? 'User' }}</span>
                        <span class="font-mono">{{ $cmt->created_at->format('d M, h:i A') }}</span>
                    </div>
                    
                    @if($cmt->comment)
                        <p class="text-slate-300 leading-relaxed">{{ $cmt->comment }}</p>
                    @endif

                    @if($cmt->document_path)
                        <div class="pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px]">
                            <span class="text-slate-300 flex items-center gap-1.5 truncate">
                                📎 <a href="{{ Storage::disk('s3')->url($cmt->document_path) }}" target="_blank" class="text-indigo-400 hover:underline truncate font-medium">{{ basename($cmt->document_path) }}</a>
                            </span>
                            <span class="text-[10px] text-slate-500 font-mono bg-slate-900 px-2 py-0.5 rounded border border-slate-800">S3 File</span>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-slate-500 text-[11px] italic">No updates or documents available yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Add Update / Document Form -->
    <form action="{{ route('projects.addComment', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 pt-3 border-t border-slate-800">
        @csrf
        <textarea name="comment" rows="2" placeholder="Add an update, note, or comment..." class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500 transition resize-none"></textarea>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2">
            <input type="file" name="document" class="text-[10px] text-slate-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-indigo-600/20 file:text-indigo-400 hover:file:bg-indigo-600/30 file:cursor-pointer truncate">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white text-[11px] font-bold px-3.5 py-1.5 rounded-lg transition shadow-sm shrink-0">Post Update</button>
        </div>
    </form>
</div>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-slate-500 text-xs">No tasks or projects found. Create a new one using the button above.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB: DASHBOARD / OVERVIEW -->
    <div x-show="activeTab == 'dashboard'" class="grid grid-cols-1 md:grid-cols-3 gap-5" x-cloak>
        <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800/80 space-y-2 shadow-xl">
            <span class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">Total Tasks</span>
            <h3 class="text-3xl font-extrabold text-white">{{ count($projects) }}</h3>
        </div>
        <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800/80 space-y-2 shadow-xl">
            <span class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">In Progress</span>
            <h3 class="text-3xl font-extrabold text-amber-400">{{ $projects->where('status', 'in_progress')->count() }}</h3>
        </div>
        <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800/80 space-y-2 shadow-xl">
            <span class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">Completed</span>
            <h3 class="text-3xl font-extrabold text-emerald-400">{{ $projects->where('status', 'completed')->count() }}</h3>
        </div>
    </div>

    <!-- TAB: MILESTONES -->
<div x-show="activeTab == 'milestones'" class="space-y-6" x-cloak>
    <!-- Top Bar: Header & Add Milestone Button -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-slate-900/50 p-4 rounded-2xl border border-slate-800">
        <div>
            <h2 class="text-lg font-bold text-white">Project Milestones</h2>
            <p class="text-xs text-slate-400">Track major deliverables, phases, and target completion dates.</p>
        </div>
        @if($isAdmin)
        <button @click="document.getElementById('milestoneModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold px-4 py-2 rounded-xl transition flex items-center gap-2 shadow-lg shadow-indigo-600/20">
            <span>+ Add Milestone</span>
        </button>
        @endif
    </div>

    <!-- Milestones List Grid / Cards -->
    <div class="grid grid-cols-1 gap-4">
        @forelse($milestones ?? [] as $milestone)
            <div class="bg-slate-950 border border-slate-800/80 rounded-2xl p-5 hover:border-slate-700 transition shadow-md flex flex-col gap-4">
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <!-- Left: Title & Description -->
                    <div class="space-y-1.5 flex-1">
                        <div class="flex items-center gap-3">
                            <h3 class="text-sm font-bold text-white">{{ $milestone->title }}</h3>
                            <!-- Status Badge -->
                            @php
                                $statusColors = [
                                    'Completed' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                    'In Progress' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                    'Delayed' => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
                                    'Upcoming' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                ];
                            @endphp
                            <span class="text-[10px] px-2.5 py-0.5 rounded-full border font-medium {{ $statusColors[$milestone->status] ?? 'bg-slate-800 text-slate-400' }}">
                                {{ $milestone->status }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">{{ $milestone->description ?? 'No description provided.' }}</p>
                        <p class="text-[11px] text-indigo-400 font-medium">Assigned To: {{ $milestone->assignedUser->name ?? 'Unassigned' }}</p>
                    </div>

                    <!-- Middle: Timeline / Dates -->
                    <div class="flex items-center gap-6 text-xs text-slate-400 border-y md:border-y-0 md:border-x border-slate-800 py-2 md:py-0 md:px-6 w-full md:w-auto justify-between md:justify-start">
                        <div>
                            <span class="block text-[10px] text-slate-500 uppercase tracking-wider">Start Date</span>
                            <span class="font-medium text-slate-300">{{ $milestone->start_date ? \Carbon\Carbon::parse($milestone->start_date)->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] text-slate-500 uppercase tracking-wider">Due Date</span>
                            <span class="font-medium text-slate-300">{{ \Carbon\Carbon::parse($milestone->end_date)->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <!-- Right: Progress Bar -->
                    <div class="w-full md:w-48 space-y-1.5">
                        <div class="flex justify-between text-[11px]">
                            <span class="text-slate-400">Progress</span>
                            <span class="font-bold text-white">{{ $milestone->progress_percentage }}%</span>
                        </div>
                        <div class="w-full bg-slate-900 h-2 rounded-full overflow-hidden border border-slate-800">
                            <div class="bg-indigo-500 h-full rounded-full transition-all duration-500" style="width: {{ $milestone->progress_percentage }}%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Bar: Status Update & Admin Actions -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-800/80">
                    
                    <!-- Employee / Admin Status Update Form -->
                        <form action="{{ route('milestones.updateStatus', $milestone->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <span class="text-[11px] text-slate-400 font-medium">Update Status:</span>
                            <select name="status" onchange="this.form.submit()" class="bg-slate-900 border border-slate-800 rounded-xl px-2.5 py-1 text-xs text-white focus:outline-none focus:border-indigo-500">
                                <option value="Upcoming" {{ $milestone->status == 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
                                <option value="In Progress" {{ $milestone->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ $milestone->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Delayed" {{ $milestone->status == 'Delayed' ? 'selected' : '' }}>Delayed</option>
                            </select>
                        </form>

                    <!-- Admin Controls: Edit & Delete -->
                    @if($isAdmin)
                        <div class="flex items-center gap-2">
                            <button onclick="document.getElementById('editMilestoneModal-{{ $milestone->id }}').classList.remove('hidden')" class="bg-slate-900 hover:bg-slate-800 text-indigo-400 border border-slate-800 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                                Edit
                            </button>
                            <form action="{{ route('milestones.destroy', $milestone->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this milestone?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-slate-900 hover:bg-rose-950/50 text-rose-400 border border-slate-800 hover:border-rose-500/30 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @else
                                            <div class="flex items-center gap-2">
                            <button onclick="document.getElementById('editMilestoneModal-{{ $milestone->id }}').classList.remove('hidden')" class="bg-slate-900 hover:bg-slate-800 text-indigo-400 border border-slate-800 px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                                Edit
                            </button>
                        </div>
                    @endif

                </div>

            </div>

            <div id="editMilestoneModal-{{ $milestone->id }}" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center z-50 p-4">
                <div class="bg-slate-950 border border-slate-800 w-full max-w-lg rounded-3xl p-6 shadow-2xl space-y-4 text-xs">
                    <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                        <h3 class="text-sm font-bold text-white">Edit Milestone: {{ $milestone->title }}</h3>
                        <button onclick="document.getElementById('editMilestoneModal-{{ $milestone->id }}').classList.add('hidden')" class="text-slate-400 hover:text-white">✕</button>
                    </div>
                    <form action="{{ route('milestones.update', $milestone->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-slate-400 mb-1 font-medium">Milestone Title</label>
                            <input type="text" name="title" value="{{ $milestone->title }}" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-slate-400 mb-1 font-medium">Assign To</label>
                            <select name="assigned_to" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                                <option value="">Select Team Member</option>
                                @foreach($users ?? [] as $u)
                                    <option value="{{ $u->id }}" {{ $milestone->assigned_to == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-400 mb-1 font-medium">Status</label>
                            <select name="status" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                                <option value="Upcoming" {{ $milestone->status == 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
                                <option value="In Progress" {{ $milestone->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ $milestone->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Delayed" {{ $milestone->status == 'Delayed' ? 'selected' : '' }}>Delayed</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-400 mb-1 font-medium">Progress Percentage (%)</label>
                            <input type="number" name="progress_percentage" min="0" max="100" value="{{ $milestone->progress_percentage }}" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-slate-400 mb-1 font-medium">Description</label>
                            <textarea name="description" rows="3" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">{{ $milestone->description }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-400 mb-1 font-medium">Start Date</label>
                                <input type="date" name="start_date" value="{{ $milestone->start_date ? \Carbon\Carbon::parse($milestone->start_date)->format('Y-m-d') : '' }}" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-slate-400 mb-1 font-medium">Due Date</label>
                                <input type="date" name="end_date" value="{{ \Carbon\Carbon::parse($milestone->end_date)->format('Y-m-d') }}" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="document.getElementById('editMilestoneModal-{{ $milestone->id }}').classList.add('hidden')" class="bg-slate-900 text-slate-300 px-4 py-2.5 rounded-xl hover:bg-slate-800 transition font-medium">Cancel</button>
                            <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/25">Update Milestone</button>
                        </div>
                    </form>
                </div>
            </div>

        @empty
            <div class="text-center py-12 bg-slate-950 rounded-2xl border border-dashed border-slate-800">
                <p class="text-xs text-slate-500">No milestones found. Create your first milestone to start tracking.</p>
            </div>
        @endforelse
    </div>

    <!-- Add Milestone Modal -->
    <div id="milestoneModal" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-slate-950 border border-slate-800 w-full max-w-lg rounded-3xl p-6 shadow-2xl space-y-4">
            <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold text-white">Create New Milestone</h3>
                <button onclick="document.getElementById('milestoneModal').classList.add('hidden')" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <form action="{{ route('milestones.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-400 mb-1 font-medium">Milestone Title</label>
                    <input type="text" name="title" required placeholder="e.g., Sprint 2 Release" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-slate-400 mb-1 font-medium">Assign To (Optional)</label>
                    <select name="assigned_to" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                        <option value="">Select Team Member</option>
                        @foreach($users ?? [] as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-400 mb-1 font-medium">Description</label>
                    <textarea name="description" rows="3" placeholder="Brief summary of goals..." class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-400 mb-1 font-medium">Start Date</label>
                        <input type="date" name="start_date" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1 font-medium">Due Date</label>
                        <input type="date" name="end_date" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('milestoneModal').classList.add('hidden')" class="bg-slate-900 text-slate-300 px-4 py-2.5 rounded-xl hover:bg-slate-800 transition font-medium">Cancel</button>
                    <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/25">Save Milestone</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Create Task / Project Modal -->
    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-4" x-cloak>
        <div @click.away="openModal = false" class="bg-slate-950 border border-slate-800 rounded-3xl w-full max-w-lg p-6 space-y-5 shadow-2xl">
            <div class="flex justify-between items-center border-b border-slate-800 pb-3.5">
                <h3 class="text-base font-bold text-white tracking-wide">Create New Task / Project</h3>
                <button @click="openModal = false" class="text-slate-400 hover:text-white transition">✕</button>
            </div>

            <form action="{{ route('projects.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-400 mb-1.5 font-medium">Task / Project Title</label>
                    <input type="text" name="title" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500 transition">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-400 mb-1.5 font-medium">Client / Reference</label>
                        <input type="text" name="client_name" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500 transition">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1.5 font-medium">Assign To Employee</label>
                        <select name="assigned_to" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500 transition">
                            <option value="">Select Team Member</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-400 mb-1.5 font-medium">Priority</label>
                        <select name="priority" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500 transition">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1.5 font-medium">Deadline</label>
                        <input type="date" name="deadline" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-slate-400 mb-1.5 font-medium">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500 transition"></textarea>
                </div>

                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" @click="openModal = false" class="bg-slate-900 hover:bg-slate-800 text-slate-300 px-4 py-2.5 rounded-xl transition font-medium">Cancel</button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-5 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/25">Save & Assign</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    function toggleDetails(id) {
        const row = document.getElementById(`details-${id}`);
        if(row) {
            row.classList.toggle('hidden');
        }
    }
</script>
@endsection