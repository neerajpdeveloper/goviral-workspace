@extends('layouts.app')

@section('title', 'Roles & Permissions - Goviral Workspace')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-wide">Roles & Permissions Management</h1>
            <p class="text-slate-400 text-xs mt-1">Manage system user roles and granular access control matrix.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Forms for Roles & Permissions -->
        <div class="lg:col-span-1 space-y-6">
            <!-- 1. Add New Role Form -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl space-y-4">
                <h3 class="text-base font-bold text-white tracking-wide">Add New Role</h3>
                
                <form action="{{ route('roles.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Role Slug (Key) *</label>
                        <input type="text" name="name" placeholder="e.g. manager" required
                               class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-indigo-500">
                        <span class="text-[10px] text-slate-500 mt-1 block">Use lowercase words, e.g. 'team_lead'</span>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Display Label</label>
                        <input type="text" name="label" placeholder="e.g. Team Leader"
                               class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Initial Permissions</label>
                        <div class="space-y-2 max-h-48 overflow-y-auto bg-slate-950 p-3 border border-slate-800 rounded-xl">
                            @forelse($permissions as $permission)
                                <label class="flex items-center space-x-2 text-xs text-slate-300 cursor-pointer hover:text-white">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="rounded bg-slate-900 border-slate-700 text-indigo-600 focus:ring-0">
                                    <span>{{ ucwords(str_replace(['-', '_'], ' ', $permission->name)) }}</span>
                                </label>
                            @empty
                                <p class="text-[11px] text-slate-500">No permissions found in DB.</p>
                            @endforelse
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs py-3 rounded-xl transition shadow-lg shadow-indigo-600/20">
                        Create Role
                    </button>
                </form>
            </div>

            <!-- 2. Add New Permission Form -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl space-y-4">
                <h3 class="text-base font-bold text-white tracking-wide">Add New Permission</h3>
                
                <form action="{{ route('permissions.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Permission Name *</label>
                        <input type="text" name="name" placeholder="e.g. Create Designations" required
                               class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-indigo-500">
                        <span class="text-[10px] text-slate-500 mt-1 block">Slug will be generated automatically.</span>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Module Name</label>
                        <input type="text" name="module" placeholder="e.g. Designations"
                               class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-indigo-500">
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs py-3 rounded-xl transition shadow-lg shadow-emerald-600/20">
                        Create Permission
                    </button>
                </form>
            </div>

            <!-- 3. Manage Existing Permissions (CRUD List) -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl space-y-4">
                <h3 class="text-base font-bold text-white tracking-wide">Manage Permissions</h3>
                
                <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                    @forelse($permissions as $permission)
                        <div class="bg-slate-950 border border-slate-800 p-3 rounded-2xl space-y-2">
                            <form action="{{ route('permissions.update', $permission->id) }}" method="POST" class="space-y-2">
                                @csrf
                                @method('PUT')
                                <div class="flex gap-2">
                                    <input type="text" name="name" value="{{ $permission->name }}" required 
                                           class="w-1/2 bg-slate-900 border border-slate-800 text-white px-2.5 py-1.5 rounded-xl text-[11px] focus:outline-none focus:border-indigo-500" placeholder="Name">
                                    <input type="text" name="module" value="{{ $permission->module }}" 
                                           class="w-1/2 bg-slate-900 border border-slate-800 text-slate-300 px-2.5 py-1.5 rounded-xl text-[11px] focus:outline-none focus:border-indigo-500" placeholder="Module">
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] text-slate-500">Module: {{ $permission->module }}</span>
                                    <button type="submit" class="bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white px-2.5 py-1 rounded-lg text-[10px] font-semibold transition">Update</button>
                                </div>
                            </form>
                            
                            <div class="flex justify-end pt-1 border-t border-slate-800/60">
                                <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this permission?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300 text-[10px] font-semibold transition">Delete Permission</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No permissions found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Role Permissions Matrix -->
        <div class="lg:col-span-2">
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-6">
                <div>
                    <h3 class="text-base font-bold text-white tracking-wide">Role Permission Matrix</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Toggle checkboxes to grant or revoke specific privileges for each role.</p>
                </div>
                
                <div class="space-y-4 max-h-[600px] overflow-y-auto pr-1">
                    @forelse($roles as $role)
                        <div class="bg-slate-950 border border-slate-800 p-4 rounded-2xl">
                            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-800/80">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm font-bold text-indigo-400 uppercase tracking-wider">{{ $role->name }}</span>
                                        @if($role->label)
                                            <span class="text-[10px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded-md">({{ $role->label }})</span>
                                        @endif
                                    </div>
                                    <button type="submit" class="text-xs bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white px-3 py-1.5 rounded-lg border border-indigo-500/30 transition font-semibold">
                                        Save Changes
                                    </button>
                                </div>
                                
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                    @foreach($permissions as $permission)
                                        <label class="flex items-center space-x-2 text-[11px] text-slate-300 hover:text-white cursor-pointer bg-slate-900/50 p-2 rounded-lg border border-slate-800/50">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                                                {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}
                                                class="rounded bg-slate-950 border-slate-700 text-indigo-600 focus:ring-0">
                                            <span>{{ ucwords(str_replace(['-', '_'], ' ', $permission->name)) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-500 text-xs">
                            No roles defined yet. Run seeders or create one on the left.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection