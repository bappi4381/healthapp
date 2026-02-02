<x-app-layout>
    <x-slot name="header">
        <h2 class="text-4xl font-black text-white tracking-tight">System Analytics</h2>
        <p class="text-slate-400 mt-2">Performance reports and workload insights across all departments.</p>
    </x-slot>

    <div class="space-y-10">
        <!-- Highlights -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
             <div class="p-8 rounded-[2rem] bg-slate-900/40 border border-white/5">
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">Network Load</p>
                <h3 class="text-3xl font-black text-white">{{ $todayAppointments }}</h3>
                <p class="text-teal-400 text-[10px] font-bold mt-2">New Bookings Today</p>
             </div>
             <div class="p-8 rounded-[2rem] bg-slate-900/40 border border-white/5">
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">System Throughput</p>
                <h3 class="text-3xl font-black text-white">{{ $completedAppointments }}</h3>
                <p class="text-blue-400 text-[10px] font-bold mt-2">Total Success Consults</p>
             </div>
             <div class="p-8 rounded-[2rem] bg-slate-900/40 border border-white/5">
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">Revenue Pulse</p>
                <h3 class="text-3xl font-black text-white">#85.4K</h3>
                <p class="text-amber-400 text-[10px] font-bold mt-2">Est. Consultation Fees</p>
             </div>
             <div class="p-8 rounded-[2rem] bg-slate-900/40 border border-white/5">
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">Efficiency</p>
                <h3 class="text-3xl font-black text-white">92%</h3>
                <p class="text-emerald-400 text-[10px] font-bold mt-2">Completion Rate</p>
             </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Department Performance -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                <h3 class="text-xl font-bold text-white mb-8">Departmental Performance</h3>
                <div class="space-y-6">
                    @foreach($departmentPerformance as $dept)
                    <div>
                        <div class="flex items-center justify-between mb-2">
                             <p class="text-slate-300 font-bold text-sm">{{ $dept->specialization }}</p>
                             <span class="text-slate-500 text-xs font-bold">{{ $dept->appointments_count }} completed</span>
                        </div>
                        <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden">
                             @php $percent = $completedAppointments > 0 ? ($dept->appointments_count / $completedAppointments) * 100 : 0; @endphp
                             <div class="h-full bg-gradient-to-r from-teal-500 to-blue-500" style="width: {{ max(10, $percent) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Branch Load Distribution -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                <h3 class="text-xl font-bold text-white mb-8">Medical Center Distribution</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($branchStats as $branch)
                    <div class="p-6 rounded-3xl bg-white/5 border border-white/10 group hover:border-teal-500/50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400 font-bold group-hover:scale-110 transition-transform">
                                {{ $branch->appointments_count }}
                            </div>
                            <div>
                                <p class="text-white font-bold text-sm">{{ $branch->name }}</p>
                                <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest">Global Load</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
