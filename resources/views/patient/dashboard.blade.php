<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">
                    Welcome back, <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-blue-500">{{ auth()->user()->name }}</span>
                </h2>
                <p class="text-slate-400 mt-2 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Your health journey is our priority today.
                </p>
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden md:block text-right">
                    <p class="text-slate-500 text-[10px] uppercase font-bold tracking-widest">Local Time</p>
                    <p class="text-white font-mono font-bold">{{ now()->format('h:i A') }}</p>
                </div>
                <a href="{{ route('patient.appointments.center') }}" class="group bg-gradient-to-br from-teal-500 to-blue-600 hover:from-teal-400 hover:to-blue-500 text-white px-8 py-4 rounded-2xl font-black transition-all shadow-xl shadow-teal-500/20 flex items-center gap-3 transform hover:-translate-y-1 active:scale-95">
                    <svg class="w-6 h-6 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    New Appointment
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-10">
        @if(session('success'))
            <div class="p-5 rounded-3xl bg-emerald-500/10 border border-emerald-500/20 flex items-center gap-4 text-emerald-400 animate-in fade-in slide-in-from-top-4 duration-500">
                <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <p class="font-bold">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Quick Actions & Stats -->
        <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
            <!-- Stats Column -->
            <div class="xl:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat Card 1 -->
                <div class="group relative bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] overflow-hidden transition-all hover:bg-slate-900/60 hover:border-teal-500/30">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-teal-500/10 rounded-full blur-3xl group-hover:bg-teal-500/20 transition-colors"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 border border-teal-500/20 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-slate-500 text-xs uppercase font-black tracking-widest">Total Visits</p>
                        <h3 class="text-4xl font-black text-white mt-2">{{ auth()->user()->patient->appointments->count() ?? 0 }}</h3>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="group relative bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] overflow-hidden transition-all hover:bg-slate-900/60 hover:border-blue-500/30">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-colors"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-slate-500 text-xs uppercase font-black tracking-widest">Upcoming</p>
                        <h3 class="text-4xl font-black text-white mt-2">{{ auth()->user()->patient->appointments->whereIn('status', ['pending', 'confirmed'])->count() ?? 0 }}</h3>
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="group relative bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] overflow-hidden transition-all hover:bg-slate-900/60 hover:border-purple-500/30">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-purple-500/10 rounded-full blur-3xl group-hover:bg-purple-500/20 transition-colors"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-400 border border-purple-500/20 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <p class="text-slate-500 text-xs uppercase font-black tracking-widest">Prescriptions</p>
                        <h3 class="text-4xl font-black text-white mt-2">{{ auth()->user()->patient->appointments->where('status', 'completed')->count() ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Sidebar -->
            <div class="bg-gradient-to-b from-slate-800/40 to-slate-900/40 backdrop-blur-xl border border-white/5 p-6 rounded-[2.5rem] flex flex-col justify-between">
                <div>
                    <h4 class="text-white font-bold mb-4 px-2">Quick Actions</h4>
                    <div class="space-y-3">
                        <a href="{{ route('patient.appointments.index') }}" class="flex items-center gap-3 p-4 rounded-2xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white transition-all group">
                            <div class="w-10 h-10 rounded-xl bg-slate-700/50 flex items-center justify-center group-hover:bg-teal-500/20 group-hover:text-teal-400 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="font-bold text-sm">Medical Records</span>
                        </a>
                        <a href="{{ route('patient.profile.edit') }}" class="flex items-center gap-3 p-4 rounded-2xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white transition-all group">
                            <div class="w-10 h-10 rounded-xl bg-slate-700/50 flex items-center justify-center group-hover:bg-blue-500/20 group-hover:text-blue-400 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <span class="font-bold text-sm">Update Profile</span>
                        </a>
                    </div>
                </div>
                <div class="mt-4 p-4 bg-teal-500/10 rounded-2xl border border-teal-500/20">
                    <p class="text-teal-400 text-[10px] font-black uppercase tracking-tighter">Emergency Support</p>
                    <p class="text-white font-bold text-lg mt-1">+880 123 4567</p>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Center Map Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Appointments Table -->
            <div class="lg:col-span-2 bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
                <div class="p-8 border-b border-white/5 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-white">Recent Activity</h3>
                        <p class="text-slate-500 text-xs mt-1">Your latest medical consultations</p>
                    </div>
                    <a href="{{ route('patient.appointments.index') }}" class="text-teal-400 text-xs font-black uppercase tracking-widest hover:text-teal-300 transition-colors flex items-center gap-2">
                        View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white/[0.02] border-b border-white/5 text-slate-500 text-[10px] uppercase tracking-[0.2em] font-black">
                                <th class="px-8 py-5">Specialist</th>
                                <th class="px-6 py-5 text-center">Date</th>
                                <th class="px-6 py-5 text-center">Status</th>
                                <th class="px-8 py-5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse(auth()->user()->patient->appointments()->latest()->take(5)->get() as $appointment)
                                <tr class="hover:bg-white/[0.02] transition-all group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center text-teal-400 font-black border border-white/5 group-hover:border-teal-500/30 group-hover:scale-105 transition-all">
                                                {{ strtoupper(substr($appointment->doctor->user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="text-white font-black text-sm">Dr. {{ $appointment->doctor->user->name }}</div>
                                                <div class="text-slate-500 text-[10px] uppercase font-bold tracking-wider">{{ $appointment->doctor->specialization }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <div class="text-slate-300 font-bold text-sm">{{ $appointment->appointment_date->format('d M') }}</div>
                                        <div class="text-slate-500 text-[10px]">{{ $appointment->appointment_date->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                                'confirmed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                                'completed' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                                'cancelled' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                            ];
                                        @endphp
                                        <span class="inline-flex px-3 py-1.5 text-[9px] font-black uppercase tracking-[0.15em] rounded-xl border {{ $statusClasses[$appointment->status] }}">
                                            {{ $appointment->status }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <a href="{{ route('patient.appointments.show', $appointment) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/5 text-slate-400 hover:bg-teal-500 hover:text-white transition-all transform hover:-translate-y-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-20 text-center">
                                        <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 border border-white/5">
                                            <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-bold">No recent appointments found.</p>
                                        <a href="{{ route('patient.symptoms.index') }}" class="text-teal-400 text-sm mt-2 inline-block font-black hover:underline underline-offset-4">Schedule Your First Visit</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Diagnostic Centers -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] p-8 shadow-2xl">
                <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <span class="w-2 h-6 bg-blue-500 rounded-full"></span>
                    Available Centers
                </h3>
                <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                    @foreach(\App\Models\Branch::where('is_active', true)->get() as $branch)
                        <div class="p-5 bg-white/5 border border-white/5 rounded-[2rem] hover:bg-white/10 transition-all group">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20 group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-white font-bold leading-tight">{{ $branch->name }}</h4>
                                    <p class="text-slate-500 text-xs mt-1 leading-relaxed">{{ $branch->address }}</p>
                                    <div class="mt-3 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        <span class="text-[10px] text-emerald-500 font-black uppercase tracking-widest">Open Now</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(45, 212, 191, 0.2);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(45, 212, 191, 0.4);
        }
    </style>
</x-app-layout>
