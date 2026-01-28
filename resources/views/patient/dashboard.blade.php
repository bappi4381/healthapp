<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Patient Dashboard') }}
        </h2>
    </x-slot>

    <!-- Welcome Banner with Glassmorphism -->
    <div class="mb-8 relative rounded-3xl overflow-hidden bg-gradient-to-r from-blue-900/60 to-purple-900/60 border border-white/5 p-8 lg:p-12 shadow-2xl">
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <div class="text-xs font-bold text-teal-400 tracking-wider uppercase mb-2">Welcome Back, {{ explode(' ', auth()->user()->name)[0] }}!</div>
                <h1 class="text-3xl md:text-5xl font-bold text-white mb-2 leading-tight">Your Health, <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-blue-400">Powered by AI.</span></h1>
                <p class="text-slate-300 max-w-xl text-sm md:text-base">We've analyzed your latest vitals. Everything looks normal, but keep hydrated!</p>
            </div>
            
            <!-- Floating Widget -->
            <div class="bg-[#0f172a]/80 backdrop-blur-xl border border-teal-500/30 p-4 rounded-2xl shadow-[0_0_30px_rgba(45,212,191,0.15)] max-w-xs w-full">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-xs font-bold text-slate-400">VITALS MONITOR</span>
                    <span class="h-2 w-2 rounded-full bg-teal-400 animate-pulse"></span>
                </div>
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between text-xs text-slate-300 mb-1">
                            <span>Heart Rate</span>
                            <span class="text-teal-400 font-bold">72 BPM</span>
                        </div>
                        <div class="h-1.5 bg-slate-700/50 rounded-full overflow-hidden">
                            <div class="h-full w-3/4 bg-gradient-to-r from-teal-400 to-blue-500 rounded-full"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-slate-300 mb-1">
                            <span>Oxygen</span>
                            <span class="text-purple-400 font-bold">98%</span>
                        </div>
                        <div class="h-1.5 bg-slate-700/50 rounded-full overflow-hidden">
                            <div class="h-full w-[98%] bg-gradient-to-r from-purple-400 to-pink-500 rounded-full"></div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-[10px] text-slate-500 text-center">All systems normal</div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-[#1baa80]/5 md:bg-[#1e293b]/50 border border-slate-700/50 rounded-2xl p-6 relative overflow-hidden group hover:border-teal-500/50 transition-all duration-300">
            <div class="absolute top-0 right-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                <div class="w-10 h-10 rounded-full bg-teal-500/10 flex items-center justify-center text-teal-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div class="text-slate-400 text-xs font-medium uppercase tracking-wider mb-1">Appointments</div>
            <div class="text-4xl font-bold text-white mb-2 group-hover:text-teal-400 transition-colors">3</div>
            <div class="flex items-center gap-2">
                <span class="text-[10px] bg-teal-500/10 text-teal-400 px-2 py-0.5 rounded-full border border-teal-500/20">▲ 1 New</span>
                <span class="text-[10px] text-slate-500">Updated 2h ago</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-[#1e293b]/50 border border-slate-700/50 rounded-2xl p-6 relative overflow-hidden group hover:border-purple-500/50 transition-all duration-300">
            <div class="absolute top-0 right-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                <div class="w-10 h-10 rounded-full bg-purple-500/10 flex items-center justify-center text-purple-400">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
            </div>
            <div class="text-slate-400 text-xs font-medium uppercase tracking-wider mb-1">Prescriptions</div>
            <div class="text-4xl font-bold text-white mb-2 group-hover:text-purple-400 transition-colors">5</div>
            <div class="flex items-center gap-2">
                <span class="text-[10px] bg-purple-500/10 text-purple-400 px-2 py-0.5 rounded-full border border-purple-500/20">Active</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-[#1e293b]/50 border border-slate-700/50 rounded-2xl p-6 relative overflow-hidden group hover:border-blue-500/50 transition-all duration-300">
            <div class="absolute top-0 right-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                <div class="w-10 h-10 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
            </div>
            <div class="text-slate-400 text-xs font-medium uppercase tracking-wider mb-1">Results</div>
            <div class="text-4xl font-bold text-white mb-2 group-hover:text-blue-400 transition-colors">117</div>
             <div class="flex items-center gap-2">
                <span class="text-[10px] text-slate-500">+2 today</span>
            </div>
        </div>

         <!-- Card 4 -->
         <div class="bg-[#1e293b]/50 border border-slate-700/50 rounded-2xl p-6 relative overflow-hidden group hover:border-pink-500/50 transition-all duration-300">
            <div class="absolute top-0 right-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                <div class="w-10 h-10 rounded-full bg-pink-500/10 flex items-center justify-center text-pink-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
            </div>
            <div class="text-slate-400 text-xs font-medium uppercase tracking-wider mb-1">Health Score</div>
            <div class="text-4xl font-bold text-white mb-2 group-hover:text-pink-400 transition-colors">94%</div>
             <div class="flex items-center gap-2">
                <span class="text-[10px] bg-pink-500/10 text-pink-400 px-2 py-0.5 rounded-full border border-pink-500/20">Excellent</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Chart -->
        <div class="lg:col-span-2 bg-[#1e293b]/50 border border-slate-700/50 rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-white">Health Pipeline</h3>
                    <p class="text-xs text-slate-400">Overview of the last 30 days</p>
                </div>
                <button class="text-xs bg-[#0f172a] border border-slate-700 text-slate-300 px-3 py-1.5 rounded-lg flex items-center gap-2 hover:border-teal-500/50 transition-colors">
                    Last 30 Days <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
            </div>
            
            <div class="space-y-6">
                <!-- Data Point 1 -->
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-300">Activity Level</span>
                        <span class="text-teal-400 font-bold">2,450 steps</span>
                    </div>
                    <div class="h-3 bg-[#0f172a] rounded-full overflow-hidden border border-slate-700/30 shadow-inner">
                        <div class="h-full w-[70%] bg-gradient-to-r from-teal-400 to-teal-600 rounded-full shadow-[0_0_10px_rgba(45,212,191,0.5)]"></div>
                    </div>
                </div>

                <!-- Data Point 2 -->
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-300">Sleep Quality</span>
                        <span class="text-purple-400 font-bold">8.5 hrs</span>
                    </div>
                    <div class="h-3 bg-[#0f172a] rounded-full overflow-hidden border border-slate-700/30 shadow-inner">
                         <div class="h-full w-[85%] bg-gradient-to-r from-purple-400 to-pink-500 rounded-full shadow-[0_0_10px_rgba(236,72,153,0.5)]"></div>
                    </div>
                </div>

                <!-- Data Point 3 -->
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-300">Calories Burned</span>
                        <span class="text-blue-400 font-bold">456 cal</span>
                    </div>
                    <div class="h-3 bg-[#0f172a] rounded-full overflow-hidden border border-slate-700/30 shadow-inner">
                         <div class="h-full w-[45%] bg-gradient-to-r from-blue-400 to-indigo-500 rounded-full shadow-[0_0_10px_rgba(99,102,241,0.5)]"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Side List -->
        <div class="bg-[#1e293b]/50 border border-slate-700/50 rounded-2xl p-6">
             <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-white">Upcoming</h3>
                <span class="text-xs text-slate-500">Target vs Actual</span>
            </div>
            
            <div class="space-y-6">
                <div class="flex items-center gap-4 group">
                    <div class="relative h-12 w-12 flex items-center justify-center">
                        <svg class="w-full h-full text-slate-700 rotate-[-90deg]" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2" />
                            <path class="text-blue-500 drop-shadow-[0_0_4px_rgba(59,130,246,0.5)]" stroke-dasharray="94, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2" />
                        </svg>
                        <span class="absolute text-[10px] font-bold text-white">94%</span>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-white group-hover:text-blue-400 transition-colors">Cardiology</div>
                        <div class="text-xs text-teal-400">Target met</div>
                    </div>
                </div>
                 <div class="flex items-center gap-4 group">
                    <div class="relative h-12 w-12 flex items-center justify-center">
                        <svg class="w-full h-full text-slate-700 rotate-[-90deg]" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2" />
                            <path class="text-teal-400 drop-shadow-[0_0_4px_rgba(45,212,191,0.5)]" stroke-dasharray="82, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2" />
                        </svg>
                        <span class="absolute text-[10px] font-bold text-white">82%</span>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-white group-hover:text-teal-400 transition-colors">Neurology</div>
                        <div class="text-xs text-blue-400">On track</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
