<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#0f172a] text-slate-300">
    <div class="min-h-screen flex" id="app-container">
        
        <!-- Mobile Sidebar Overlay -->
        <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden backdrop-blur-sm" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-[#020617] border-r border-[#1e293b] transition-transform duration-300 transform -translate-x-full lg:translate-x-0 lg:static lg:block flex flex-col">
            <!-- Brand -->
            <div class="h-20 flex items-center px-8 border-b border-[#1e293b]/50">
                <a href="#" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-bold shadow-lg shadow-teal-500/20">
                        H
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-white">Health<span class="text-teal-400">AI</span></span>
                </a>
            </div>

            <!-- Nav -->
            <nav class="flex-1 mt-8 px-4 space-y-8 overflow-y-auto">
                <div>
                    <h3 class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Overview</h3>
                    <div class="space-y-1">
                        @php
                            $role = auth()->user()->role;
                            $dashboardRoute = match($role) {
                                'admin' => 'admin.dashboard',
                                'doctor' => 'doctor.dashboard',
                                'patient' => 'patient.dashboard',
                                default => 'login'
                            };
                        @endphp
                        
                        <a href="{{ route($dashboardRoute) }}" class="flex items-center group px-4 py-3 rounded-xl bg-[#1e293b] text-white border-l-4 border-teal-400 shadow-lg shadow-black/20 transition-all duration-200">
                            <span class="flex-1 font-medium">Dashboard</span>
                            <span class="bg-teal-500/10 text-teal-400 text-[10px] font-bold px-2 py-0.5 rounded-full border border-teal-500/20">Active</span>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Management</h3>
                    <div class="space-y-1">
                        @if ($role === 'admin')
                            <!-- Doctor Management Submenu -->
                            <div x-data="{ open: {{ request()->routeIs('admin.doctors.*') ? 'true' : 'false' }} }" class="mb-1">
                                <button @click="open = !open" class="flex items-center justify-between w-full px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-[#1e293b]/50 transition-colors group">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-slate-500 group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <span>Doctor Management</span>
                                    </div>
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-11 pr-2 space-y-1 mt-1">
                                    <a href="{{ route('admin.doctors.index') }}" 
                                       class="block px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.doctors.index') ? 'text-teal-400 bg-[#1e293b] font-medium' : 'text-slate-400 hover:text-white hover:bg-[#1e293b]' }}">
                                        All Doctors
                                    </a>
                                    <a href="{{ route('admin.doctors.create') }}" 
                                       class="block px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.doctors.create') ? 'text-teal-400 bg-[#1e293b] font-medium' : 'text-slate-400 hover:text-white hover:bg-[#1e293b]' }}">
                                        Add New Doctor
                                    </a>
                                </div>
                            </div>

                            <!-- Branch Management Submenu -->
                            <div x-data="{ open: {{ request()->routeIs('admin.branches.*') ? 'true' : 'false' }} }" class="mb-1">
                                <button @click="open = !open" class="flex items-center justify-between w-full px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-[#1e293b]/50 transition-colors group">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-slate-500 group-hover:text-yellow-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        <span>Branch Management</span>
                                    </div>
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-11 pr-2 space-y-1 mt-1">
                                    <a href="{{ route('admin.branches.index') }}" 
                                       class="block px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.branches.index') ? 'text-teal-400 bg-[#1e293b] font-medium' : 'text-slate-400 hover:text-white hover:bg-[#1e293b]' }}">
                                        All Branches
                                    </a>
                                    <a href="{{ route('admin.branches.create') }}" 
                                       class="block px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.branches.create') ? 'text-teal-400 bg-[#1e293b] font-medium' : 'text-slate-400 hover:text-white hover:bg-[#1e293b]' }}">
                                        Add New Branch
                                    </a>
                                </div>
                            </div>
                        @endif

                        <a href="#" class="flex items-center justify-between px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-[#1e293b]/50 transition-colors group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-slate-500 group-hover:text-purple-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                <span>{{ $role === 'doctor' ? 'My Patients' : 'Profile' }}</span>
                            </div>
                            @if($role === 'doctor')
                                <span class="bg-purple-500/20 text-purple-400 text-xs font-bold px-2 py-0.5 rounded-md">12</span>
                            @endif
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-[#1e293b]/50 transition-colors group">
                            <svg class="w-5 h-5 text-slate-500 group-hover:text-pink-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>appointments</span>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">System</h3>
                    <div class="space-y-1">
                        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-[#1e293b]/50 transition-colors group">
                            <svg class="w-5 h-5 text-slate-500 group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Settings</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- User Menu -->
            <div class="p-4 border-t border-[#1e293b]/50">
                <form method="POST" action="{{ auth()->user()->role === 'admin' ? route('admin.logout') : route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-slate-400 hover:bg-red-500/10 hover:text-red-400 transition-all group">
                         <svg class="w-5 h-5 group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen transition-all duration-300 bg-[#0f172a] relative overflow-hidden">
            <!-- Background Glow FX -->
            <div class="absolute top-0 left-0 w-full h-[500px] bg-gradient-to-r from-blue-900/20 via-purple-900/20 to-teal-900/20 blur-3xl pointer-events-none"></div>

            <!-- Top Header -->
            <header class="h-20 flex items-center justify-between px-8 relative z-10">
                <!-- Mobile Menu Button -->
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white focus:outline-none">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <!-- Search (Visual Only) -->
                <div class="hidden md:flex items-center bg-[#1e293b] rounded-full px-4 py-2 border border-slate-700/50 w-96">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Search for patients, reports..." class="bg-transparent border-none text-sm text-slate-300 placeholder-slate-500 focus:ring-0 w-full">
                </div>

                <!-- User Profile -->
                <div class="flex items-center gap-4">
                    <button class="p-2 rounded-full text-slate-400 hover:bg-[#1e293b] hover:text-white transition-colors relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-pink-500 rounded-full"></span>
                    </button>
                    
                    <div class="flex items-center gap-3 pl-4 border-l border-slate-700/50">
                        <div class="text-right hidden sm:block">
                            <div class="text-sm font-bold text-white tracking-wide">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-slate-400 font-medium uppercase tracking-wider">{{ auth()->user()->role }}</div>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-blue-600 to-purple-600 p-[2px]">
                            <div class="h-full w-full rounded-full bg-[#0f172a] flex items-center justify-center">
                                <span class="font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-8 relative z-10 overflow-x-hidden">
                {{ $slot }}
            </main>
        </div>
    </div>
    
    <style>
        /* Custom scrollbar for sidebar */
        aside nav::-webkit-scrollbar {
            width: 4px;
        }
        aside nav::-webkit-scrollbar-track {
            background: rgba(30, 41, 59, 0.5); 
        }
        aside nav::-webkit-scrollbar-thumb {
            background: rgba(71, 85, 105, 0.8); 
            border-radius: 4px;
        }
        aside nav::-webkit-scrollbar-thumb:hover {
            background: rgba(100, 116, 139, 1); 
        }
    </style>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>
