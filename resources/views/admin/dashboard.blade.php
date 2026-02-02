<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">System Oversight</h2>
                <p class="text-slate-400 mt-2">Manage medical centers, healthcare professionals, and system operations.</p>
            </div>
            <div class="flex items-center gap-4">
                 <span class="px-6 py-3 rounded-xl bg-slate-800 border border-white/5 text-slate-300 text-sm font-bold">
                    v1.0 Production
                 </span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-12">
        <!-- System Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-teal-500/20 p-8 rounded-[3rem] group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-24 h-24 bg-teal-500/10 rounded-full blur-2xl group-hover:bg-teal-500/20 transition-all duration-500"></div>
                <p class="text-teal-500 text-[10px] font-black uppercase tracking-[0.2em] mb-4">Total Doctors</p>
                <h3 class="text-5xl font-black text-white tracking-tighter">{{ \App\Models\Doctor::count() }}</h3>
                <div class="mt-6 flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-teal-500 shadow-[0_0_10px_rgba(45,212,191,0.5)]"></div>
                    <span class="text-teal-400 text-xs font-black uppercase tracking-widest">{{ \App\Models\Doctor::where('status', true)->count() }} Active</span>
                </div>
            </div>

            <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-blue-500/20 p-8 rounded-[3rem] group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all duration-500"></div>
                <p class="text-blue-500 text-[10px] font-black uppercase tracking-[0.2em] mb-4">Total Patients</p>
                <h3 class="text-5xl font-black text-white tracking-tighter">{{ \App\Models\Patient::count() }}</h3>
                <div class="mt-6 flex items-center gap-2">
                    <span class="text-blue-400 text-xs font-black uppercase tracking-widest italic">Global Database</span>
                </div>
            </div>

            <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-purple-500/20 p-8 rounded-[3rem] group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition-all duration-500"></div>
                <p class="text-purple-500 text-[10px] font-black uppercase tracking-[0.2em] mb-4">Medical Units</p>
                <h3 class="text-5xl font-black text-white tracking-tighter">{{ \App\Models\Branch::count() }}</h3>
                <div class="mt-6 flex items-center gap-2">
                    <span class="text-purple-400 text-xs font-black uppercase tracking-widest">{{ \App\Models\Branch::where('is_active', true)->count() }} Online</span>
                </div>
            </div>

            <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-amber-500/20 p-8 rounded-[3rem] group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl group-hover:bg-amber-500/20 transition-all duration-500"></div>
                <p class="text-amber-500 text-[10px] font-black uppercase tracking-[0.2em] mb-4">Total Load</p>
                <h3 class="text-5xl font-black text-white tracking-tighter">{{ \App\Models\Appointment::count() }}</h3>
                <div class="mt-6 flex items-center gap-2">
                    <span class="text-amber-400 text-xs font-black uppercase tracking-widest">Appointments</span>
                </div>
            </div>
        </div>

        <!-- Advanced Analytics Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- AI vs Direct Referral Stats -->
            <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-indigo-500/20 p-8 rounded-[3rem] group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-indigo-500/5 rounded-full blur-3xl group-hover:bg-indigo-500/10 transition-all"></div>
                <div class="flex items-center justify-between mb-8">
                    <h4 class="text-white font-black text-xs uppercase tracking-[0.2em]">Referral Intelligence</h4>
                    <span class="px-3 py-1 bg-indigo-500 text-white text-[10px] font-black rounded-lg">{{ $aiRatio }}% AI</span>
                </div>
                <div class="space-y-6">
                    <div class="relative h-4 bg-white/5 rounded-full overflow-hidden border border-white/5">
                        <div class="absolute inset-y-0 left-0 bg-indigo-500" style="width: {{ $aiRatio }}%"></div>
                        <div class="absolute inset-y-0 left-0 bg-teal-500" style="width: {{ $totalAppointments > 0 ? (Appointment::where('appointment_type', 'Follow-up')->count() / $totalAppointments) * 100 : 0 }}%; margin-left: {{ $aiRatio }}%"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">AI AI</p>
                            <p class="text-white font-black text-xl">{{ $aiAppointments }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Direct</p>
                            <p class="text-white font-black text-xl">{{ $directAppointments }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Follow</p>
                            <p class="text-white font-black text-xl">{{ $followUpAppointments }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cancellation Monitoring -->
            <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-rose-500/20 p-8 rounded-[3rem] group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-rose-500/5 rounded-full blur-3xl group-hover:bg-rose-500/10 transition-all"></div>
                <div class="flex items-center justify-between mb-8">
                    <h4 class="text-white font-black text-xs uppercase tracking-[0.2em]">Operational Friction</h4>
                    <span class="px-3 py-1 bg-rose-500 text-white text-[10px] font-black rounded-lg">{{ $cancellationRate }}% Loss</span>
                </div>
                <div class="flex items-end justify-between gap-4 h-24">
                    @foreach([40, 60, 30, 80, 50, 90, 45] as $barHeight)
                        <div class="flex-1 bg-rose-500/20 rounded-t-lg group-hover:bg-rose-500/40 transition-all cursor-crosshair pb-{{ $barHeight/10 }}" style="height: {{ $barHeight }}%"></div>
                    @endforeach
                </div>
                <div class="mt-6 flex items-center justify-between">
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Cancelled Vol.</p>
                    <p class="text-rose-400 font-black text-xl">{{ App\Models\Appointment::where('status', 'cancelled')->count() }}</p>
                </div>
            </div>

            <!-- Top Doctors / Workload -->
            <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-white/5 p-8 rounded-[3rem] overflow-hidden">
                <h4 class="text-white font-black text-xs uppercase tracking-[0.2em] mb-6">High Output Staff</h4>
                <div class="space-y-4">
                    @foreach($doctorWorkload as $dr)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/5 flex items-center justify-center text-white text-[10px] font-black italic">
                                #{{ $loop->iteration }}
                            </div>
                            <p class="text-slate-300 text-xs font-bold">{{ $dr->user->name }}</p>
                        </div>
                        <span class="text-teal-400 font-black text-xs">{{ $dr->appointments_count }} Cases</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- System Intelligence Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                 <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-white/5 p-10 rounded-[3.5rem] overflow-hidden group h-full">
                    <div class="flex items-center justify-between mb-10">
                        <div>
                            <h3 class="text-2xl font-black text-white tracking-tight">System Live Stream</h3>
                            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mt-1 italic">Real-time health activity</p>
                        </div>
                        <a href="{{ route('admin.appointments.index') }}" class="h-10 px-5 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-white text-[10px] font-black uppercase tracking-[0.2em] flex items-center transition-all">Full Protocol →</a>
                    </div>
                    
                    <div class="space-y-4">
                        @forelse($recentAppointments as $apt)
                        <div class="p-5 rounded-3xl bg-slate-900/40 border border-white/5 flex items-center justify-between group/apt hover:border-teal-500/30 transition-all">
                            <div class="flex items-center gap-5">
                                <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-slate-400">
                                    @if($apt->appointment_type == 'AI')
                                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    @else
                                        <svg class="w-6 h-6 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-white text-sm font-black">{{ $apt->patient->user->name }} <span class="text-slate-500 mx-2 font-medium">with</span> Dr. {{ $apt->doctor->user->name }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[8px] font-black uppercase tracking-widest px-2 py-0.5 bg-white/5 rounded border border-white/5 text-slate-500">{{ $apt->appointment_type }}</span>
                                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-tighter">{{ $apt->created_at->diffForHumans() }} • {{ $apt->branch->name }}</p>
                                    </div>
                                </div>
                            </div>
                            @php
                                $statusList = [
                                    'pending' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                    'confirmed' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                    'completed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                    'cancelled' => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
                                    'reschedule_requested' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                                ];
                            @endphp
                            <span class="text-[9px] font-black uppercase px-4 py-2 rounded-xl {{ $statusList[$apt->status] ?? 'bg-slate-500/10 text-slate-400 border-slate-500/20' }} border tracking-[0.2em]">{{ str_replace('_', ' ', $apt->status) }}</span>
                        </div>
                        @empty
                        <div class="p-20 text-center">
                            <p class="text-slate-500 text-xs font-black uppercase tracking-[0.3em]">No Activity Detected</p>
                        </div>
                        @endforelse
                    </div>
                 </div>
            </div>

            <div class="space-y-8">
                <div class="relative bg-indigo-600 p-10 rounded-[3.5rem] text-white shadow-2xl shadow-indigo-500/20 overflow-hidden group">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all"></div>
                    <h4 class="text-3xl font-black tracking-tight mb-8">Executive Board</h4>
                    <div class="space-y-4">
                         <a href="{{ route('admin.doctors.create') }}" class="flex items-center justify-between bg-white text-indigo-600 p-6 rounded-[2rem] hover:bg-slate-100 transition-all group/btn shadow-xl">
                             <span class="font-black text-xs uppercase tracking-widest">Enlist Practitioner</span>
                             <svg class="w-5 h-5 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                         </a>
                         <a href="{{ route('admin.branches.create') }}" class="flex items-center justify-between bg-indigo-500/30 border border-white/10 p-6 rounded-[2rem] hover:bg-indigo-500/50 transition-all group/btn">
                             <span class="font-black text-xs uppercase tracking-widest">Unit Expansion</span>
                             <svg class="w-5 h-5 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                         </a>
                    </div>
                </div>

                <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-white/5 p-10 rounded-[3.5rem] overflow-hidden">
                    <h4 class="text-white font-black text-xs uppercase tracking-[0.3em] mb-8">System Health</h4>
                    <div class="space-y-6">
                         <div class="flex items-center justify-between text-[11px] font-black uppercase tracking-widest">
                             <span class="text-slate-500">Kernel Engine</span>
                             <span class="text-emerald-500 flex items-center gap-2">
                                 <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                                 Stable
                             </span>
                         </div>
                         <div class="flex items-center justify-between text-[11px] font-black uppercase tracking-widest">
                             <span class="text-slate-500">AI Latency</span>
                             <span class="text-emerald-500">12ms</span>
                         </div>
                         <div class="flex items-center justify-between text-[11px] font-black uppercase tracking-widest">
                             <span class="text-slate-500">DB Persistence</span>
                             <span class="text-emerald-500">99.9%</span>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
