<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">Appointment Portal</h2>
                <p class="text-slate-400 mt-2">Manage your clinical schedule and patient consultations.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-4 py-2 rounded-full bg-teal-500/10 text-teal-400 border border-teal-500/20 text-xs font-bold uppercase tracking-widest">
                    {{ $appointments->where('status', 'pending')->count() }} New Requests
                </span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Appointment Table -->
        <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
            <div class="p-8 border-b border-white/5 flex justify-between items-center bg-slate-900/20">
                <h3 class="text-xl font-bold text-white">Upcoming & Recent Appointments</h3>
                <div class="flex gap-2">
                    <button class="px-4 py-2 rounded-xl bg-teal-500 text-white text-xs font-bold shadow-lg shadow-teal-500/20 hover:scale-105 transition-transform">All</button>
                    <button class="px-4 py-2 rounded-xl bg-white/5 text-slate-400 text-xs font-bold hover:bg-white/10 transition-colors">Pending</button>
                    <button class="px-4 py-2 rounded-xl bg-white/5 text-slate-400 text-xs font-bold hover:bg-white/10 transition-colors">Completed</button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/5">
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Patient</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Schedule</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Center</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Status</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($appointments as $appointment)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-lg group-hover:scale-110 transition-transform">
                                            {{ strtoupper(substr($appointment->patient->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-white font-bold text-base">{{ $appointment->patient->user->name }}</p>
                                            <p class="text-slate-500 text-xs mt-0.5">ID: #PT-{{ 1000 + $appointment->patient_id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="space-y-1">
                                        <p class="text-slate-300 font-bold text-sm flex items-center gap-2">
                                            <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ $appointment->appointment_date->format('M d, Y') }}
                                        </p>
                                        <p class="text-slate-500 text-xs font-bold pl-6">
                                            {{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }}
                                        </p>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-slate-400 text-sm font-medium">{{ $appointment->branch->name }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                            'confirmed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                            'completed' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                            'cancelled' => 'bg-rose-500/10 text-rose-500 border-rose-500/20',
                                        ];
                                        $class = $statusClasses[$appointment->status] ?? $statusClasses['pending'];
                                    @endphp
                                    <span class="px-4 py-1.5 rounded-full border text-[10px] font-black uppercase tracking-widest {{ $class }}">
                                        {{ $appointment->status }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <a href="{{ route('doctor.appointments.show', $appointment) }}" class="flex items-center gap-2 text-white bg-white/5 hover:bg-teal-500 px-4 py-2 rounded-xl text-xs font-bold transition-all hover:-translate-y-0.5 active:scale-95">
                                        Open Profile
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 rounded-full bg-slate-800 flex items-center justify-center text-slate-600 mb-4">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-bold">No appointments found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
