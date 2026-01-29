<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">Patient Dashboard</h2>
                <p class="text-slate-400 mt-1">Welcome back, {{ auth()->user()->name }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="#" class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-3 rounded-2xl font-bold transition-all shadow-lg shadow-teal-500/20 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Check Symptoms
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center gap-3 text-emerald-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 p-6 rounded-3xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-teal-500/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 border border-teal-500/20 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Total Appointments</p>
                        <h3 class="text-2xl font-bold text-white mt-1">{{ auth()->user()->patient->appointments->count() ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 p-6 rounded-3xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Upcoming</p>
                        <h3 class="text-2xl font-bold text-white mt-1">{{ auth()->user()->patient->appointments->where('status', 'confirmed')->count() ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 p-6 rounded-3xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 border border-indigo-500/20 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Diagnostic Centers</p>
                        <h3 class="text-2xl font-bold text-white mt-1">{{ \App\Models\Branch::where('is_active', true)->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 overflow-hidden shadow-2xl rounded-3xl relative">
            <div class="p-6 border-b border-slate-700/50 flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Recent Appointments</h3>
                <a href="#" class="text-teal-400 text-sm font-bold hover:text-teal-300 transition-colors">View All</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800/40 border-b border-slate-700/50 text-slate-400 text-[11px] uppercase tracking-[0.1em] font-bold">
                            <th class="px-8 py-5">Doctor</th>
                            <th class="px-6 py-5">Center</th>
                            <th class="px-6 py-5">Date & Time</th>
                            <th class="px-6 py-5">Status</th>
                            <th class="px-8 py-5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50">
                        @forelse(auth()->user()->patient->appointments()->latest()->take(5)->get() as $appointment)
                            <tr class="hover:bg-teal-500/[0.02] transition-all group">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400 font-bold">
                                            {{ strtoupper(substr($appointment->doctor->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="text-white font-bold text-sm">{{ $appointment->doctor->user->name }}</div>
                                            <div class="text-slate-500 text-[10px]">{{ $appointment->doctor->specialization }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="text-slate-300 text-sm">{{ $appointment->branch->name }}</div>
                                </td>
                                <td class="px-6 py-5 text-sm text-slate-300">
                                    {{ $appointment->appointment_date->format('M d, Y - h:i A') }}
                                </td>
                                <td class="px-6 py-5">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                            'confirmed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                            'completed' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                            'cancelled' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                        ];
                                    @endphp
                                    <span class="inline-flex px-3 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg border {{ $statusClasses[$appointment->status] }}">
                                        {{ $appointment->status }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <a href="#" class="text-slate-400 hover:text-white transition-colors">
                                        <svg class="w-5 h-5 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-12 text-center text-slate-500 text-sm">
                                    No appointments scheduled yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
