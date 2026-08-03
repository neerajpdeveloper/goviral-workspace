<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Enterprise Dashboard') - Goviral Workspace</title>
    <!-- Tailwind CSS CDN -->
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased font-sans" x-data="{ sidebarOpen: true }">

    <div class="min-h-screen flex bg-slate-950">
        
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'" 
               class="bg-slate-900 text-slate-300 transition-all duration-300 ease-in-out flex flex-col justify-between border-r border-slate-800/80 sticky top-0 h-screen z-30 shrink-0">
            <div>
                <!-- Brand Header -->
                <div class="h-16 px-4 flex items-center justify-between border-b border-slate-800/80">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center font-black text-white text-lg shrink-0 shadow-lg shadow-indigo-500/30">
                            G
                        </div>
                        <div x-show="sidebarOpen" x-transition class="font-bold text-base text-white tracking-tight whitespace-nowrap">
                            Goviral <span class="text-indigo-400 font-normal text-xs block -mt-1">Workspace</span>
                        </div>
                    </div>
                    <button @click="sidebarOpen = !sidebarOpen" 
                            class="p-1.5 rounded-lg bg-slate-800/60 hover:bg-slate-800 text-slate-400 hover:text-white transition">
                        <svg class="w-4 h-4 transition-transform duration-300" :class="!sidebarOpen && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="p-3 space-y-1.5 overflow-y-auto max-h-[calc(100vh-8rem)]">
                    <!-- Dashboard -->
                    <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-semibold rounded-xl transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap">Dashboard</span>
                    </a>
<a href="{{ Route::has('chat.index') ? route('chat.index') : '#' }}" 
   class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-semibold rounded-xl transition duration-150 {{ request()->routeIs('chat.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
    </svg>
    <span x-show="sidebarOpen" class="whitespace-nowrap">Chat Messenger</span>
</a>
                    <!-- Internal Mail / Messages -->
@if(auth()->user() && (method_exists(auth()->user(), 'hasPermission') ? auth()->user()->hasPermission('internal-mail') : true))
<a href="{{ Route::has('mail.inbox') ? route('mail.inbox') : '#' }}" 
   class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-semibold rounded-xl transition duration-150 {{ request()->routeIs('admin.mail.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
    </svg>
    <span x-show="sidebarOpen" class="whitespace-nowrap">Internal Mail</span>
</a>
@endif

                    <!-- Employee Hub (Custom Permission check: employee-hub) -->
                    @if(auth()->user()->hasPermission('employee-hub'))
                    <div x-data="{ open: {{ request()->routeIs('employees.*') || request()->routeIs('designations.*') || request()->routeIs('roles.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" 
                                class="w-full flex items-center justify-between px-3.5 py-2.5 text-xs font-semibold rounded-xl text-slate-400 hover:bg-slate-800/60 hover:text-slate-200 transition duration-150">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span x-show="sidebarOpen" class="whitespace-nowrap">Employee Hub</span>
                            </div>
                            <svg x-show="sidebarOpen" class="w-3.5 h-3.5 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="mt-1 pl-9 space-y-1">
                            <a href="{{ Route::has('employees.index') ? route('employees.index') : '#' }}" class="block py-1.5 text-xs text-slate-400 hover:text-white {{ request()->routeIs('employees.index') ? 'text-indigo-400 font-bold' : '' }}">
                                Employee Directory
                            </a>
                            @if(Route::has('designations.index'))
                                <a href="{{ route('designations.index') }}" class="block py-1.5 text-xs text-slate-400 hover:text-white {{ request()->routeIs('designations.*') ? 'text-indigo-400 font-bold' : '' }}">
                                    Designations
                                </a>
                            @endif
                            @if(Route::has('roles.index'))
                                <a href="{{ route('roles.index') }}" class="block py-1.5 text-xs text-slate-400 hover:text-white {{ request()->routeIs('roles.*') ? 'text-indigo-400 font-bold' : '' }}">
                                    Roles & Permissions
                                </a>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Attendance & Logs (Custom Permission check: attendance-logs) -->
                    @if(auth()->user()->hasPermission('attendance-logs'))
                    <a href="{{ Route::has('attendance.index') ? route('attendance.index') : '#' }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-semibold rounded-xl transition duration-150 {{ request()->routeIs('attendance.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap">Attendance & Logs</span>
                    </a>
                    @endif

                    <!-- Tasks & Projects (Custom Permission check: tasks-projects) -->
@if(auth()->user()->hasPermission('tasks-projects'))
    <!-- Projects Link -->
    <a href="{{ Route::has('projects.index') ? route('projects.index') : '#' }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-semibold rounded-xl transition duration-150 {{ request()->routeIs('projects.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
        </svg>
        <span x-show="sidebarOpen" class="whitespace-nowrap">Projects & Tasks</span>
    </a>
@endif
                </nav>
            </div>

            <!-- User Footer Profile Card -->
            <div class="p-3 border-t border-slate-800/80 bg-slate-950/40">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-400 font-bold text-xs flex items-center justify-center shrink-0 ring-1 ring-indigo-500/30">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div x-show="sidebarOpen" class="text-xs truncate">
                            <p class="font-semibold text-slate-200 truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                            <p class="text-slate-500 text-[10px] truncate">{{ auth()->user()->email ?? 'admin@goviral.com' }}</p>
                        </div>
                    </div>

                    @if(Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" x-show="sidebarOpen">
                            @csrf
                            <button type="submit" title="Logout" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 bg-slate-950">
            
            <!-- Top Navbar with Attendance Action Bar -->
            <header class="h-20 bg-slate-900/80 backdrop-blur-md border-b border-slate-800/80 px-6 flex items-center justify-between sticky top-0 z-20">
                <div>
                    <h1 class="text-lg font-bold text-white tracking-tight">@yield('title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-400 hidden sm:block">Welcome back, {{ auth()->user()->name ?? 'Admin' }}</p>
                </div>

                <!-- Right Header Tools -->
                <div class="flex items-center gap-4">
                    
                    <!-- Live Digital Timer & Attendance Check-In Button -->
                    <div class="hidden md:flex items-center gap-3 bg-slate-950/60 border border-slate-800 rounded-2xl px-3.5 py-1.5">
                        <div class="text-right border-r border-slate-800 pr-3">
                            <span class="text-[9px] uppercase tracking-wider text-slate-500 font-bold block">Live Clock</span>
                            <span id="headerClock" class="font-mono text-xs font-bold text-indigo-400">00:00:00 AM</span>
                        </div>
                        
                        <form action="{{ Route::has('portal.attendance.toggle') ? route('portal.attendance.toggle') : '#' }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold bg-emerald-500 hover:bg-emerald-600 text-slate-950 transition shadow-lg shadow-emerald-500/20">
                                <span class="w-2 h-2 rounded-full bg-slate-950 animate-ping"></span>
                                <span>Check In</span>
                            </button>
                        </form>
                    </div>

                    <!-- Role Badge -->
@php
    $role = strtoupper(auth()->user()->roles->pluck('name')->first() ?? 'Admin');
    $isAdmin = $role === 'ADMIN';
@endphp

<{{ $isAdmin ? 'span' : 'a href=' . (Route::has('employee.my-profile') ? route('employee.my-profile') : '#') }} 
    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 {{ $isAdmin ? '' : 'hover:bg-indigo-500/20 transition cursor-pointer' }}"
    @if(!$isAdmin) title="View My Profile" @endif>
    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
    <span>{{ $role }}</span>
</{{ $isAdmin ? 'span' : 'a' }}>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="p-6 flex-1 max-w-7xl w-full mx-auto">
                
                <!-- Flash Messages -->
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl flex items-center justify-between text-emerald-400 text-xs font-semibold">
                        <span>{{ session('success') }}</span>
                        <button @click="show = false" class="text-emerald-400">✕</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Live Clock Script -->
    <script>
        function runClock() {
            const now = new Date();
            const el = document.getElementById('headerClock');
            if (el) {
                el.innerText = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            }
        }
        setInterval(runClock, 1000);
        runClock();
    </script>
</body>
</html>