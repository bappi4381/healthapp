<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('doctor.appointments.index') }}" class="p-2 rounded-xl bg-white/5 text-slate-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-white tracking-tight">Consultation Details</h2>
                <p class="text-slate-400 text-sm">ID: #APT-{{ 5000 + $appointment->id }}</p>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Left: Patient info & AI Report -->
        <div class="xl:col-span-2 space-y-8">
            <!-- Patient Profile Card -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden group">
                <div class="absolute -right-16 -top-16 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl group-hover:bg-blue-500/10 transition-colors"></div>
                <div class="relative z-10">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-6">
                            <div class="w-20 h-20 rounded-[2rem] bg-gradient-to-tr from-teal-400 to-blue-500 flex items-center justify-center text-white text-3xl font-black shadow-xl">
                                {{ strtoupper(substr($appointment->patient->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-white">{{ $appointment->patient->user->name }}</h3>
                                <div class="flex gap-4 mt-2">
                                    <span class="text-slate-400 text-xs font-bold uppercase tracking-widest border-r border-white/10 pr-4">Age: {{ $appointment->patient->age ?? 'N/A' }} yrs</span>
                                    <span class="text-slate-400 text-xs font-bold uppercase tracking-widest border-r border-white/10 pr-4">Gender: {{ ucfirst($appointment->patient->gender ?? 'N/A') }}</span>
                                    <span class="text-slate-400 text-xs font-bold uppercase tracking-widest">Blood: {{ $appointment->patient->blood_group ?? '??' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-1">Status</p>
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                    'confirmed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                    'completed' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                    'cancelled' => 'bg-rose-500/10 text-rose-500 border-rose-500/20',
                                ];
                                $class = $statusClasses[$appointment->status] ?? $statusClasses['pending'];
                            @endphp
                            <span class="px-6 py-2 rounded-full border text-xs font-black uppercase tracking-widest {{ $class }}">
                                {{ $appointment->status }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-10">
                        <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">Weight</p>
                            <p class="text-white font-bold">{{ $appointment->patient->weight ?? '--' }} kg</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">Height</p>
                            <p class="text-white font-bold">{{ $appointment->patient->height ?? '--' }} cm</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">Allergies</p>
                            <p class="text-rose-400 font-bold truncate">{{ $appointment->patient->allergies ?? 'None' }}</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">History</p>
                            <p class="text-blue-400 font-bold truncate">{{ $appointment->patient->chronic_diseases ?? 'None' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clinical Assessment (AI Summary) -->
            <div class="bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950/20 border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 border border-indigo-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Pre-Consultation Clinical Summary</h3>
                </div>

                <div class="space-y-6">
                    <div>
                        <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-3">Reported Symptoms</p>
                        <div class="flex flex-wrap gap-2">
                             @foreach(explode(',', $appointment->symptoms) as $symptom)
                                <span class="px-4 py-2 rounded-xl bg-white/5 border border-white/10 text-slate-300 text-sm font-medium">
                                    {{ trim($symptom) }}
                                </span>
                             @endforeach
                        </div>
                    </div>

                    @if($appointment->ai_prediction && $appointment->ai_prediction !== 'Not Applied')
                    <div class="p-6 rounded-3xl bg-indigo-500/5 border border-indigo-500/10">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-indigo-400 text-[10px] font-black uppercase tracking-widest">AI Prediction Insight</p>
                            <span class="text-indigo-300 text-xs font-bold px-3 py-1 bg-indigo-500/10 rounded-full border border-indigo-500/20 italic">Machine Learning Result</span>
                        </div>
                        <div class="flex items-end gap-6">
                            <div>
                                <p class="text-slate-500 text-xs mb-1">Likely Condition</p>
                                <h4 class="text-3xl font-black text-white leading-none">{{ $appointment->ai_prediction }}</h4>
                            </div>
                            <div class="pb-1">
                                <p class="text-slate-400 text-xs mb-1 font-bold">Confidence</p>
                                <div class="flex items-center gap-2">
                                    <div class="w-32 h-2 bg-slate-800 rounded-full overflow-hidden">
                                        <div class="h-full bg-indigo-500 w-[85%] shadow-[0_0_10px_rgba(99,102,241,0.5)]"></div>
                                    </div>
                                    <span class="text-indigo-400 text-sm font-black">85%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="p-6 rounded-3xl bg-slate-800/20 border border-white/5 italic text-slate-500 text-sm font-medium">
                        Patient bypassed AI consultation and booked directly.
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right: Actions & Schedule -->
        <div class="space-y-8">
            <!-- Appointment Info -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                <h4 class="text-white font-bold mb-6 flex items-center gap-3">
                    <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Schedule Information
                </h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-white/5">
                        <span class="text-slate-500 text-xs font-bold uppercase tracking-widest">Date</span>
                        <span class="text-white font-bold">{{ $appointment->appointment_date->format('l, M d') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-white/5">
                        <span class="text-slate-500 text-xs font-bold uppercase tracking-widest">Time Slot</span>
                        <span class="text-white font-bold">{{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($appointment->end_time)->format('h:i A') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3">
                        <span class="text-slate-500 text-xs font-bold uppercase tracking-widest">Medical Center</span>
                        <span class="text-white font-bold">{{ $appointment->branch->name }}</span>
                    </div>
                </div>
            </div>

            <!-- Contextual Actions -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                <h4 class="text-white font-bold mb-6 uppercase text-[10px] tracking-[0.2em] text-center">Consultation Controls</h4>
                
                <div class="space-y-4">
                    @if($appointment->status === 'pending')
                    <form action="{{ route('doctor.appointments.update-status', $appointment) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-400 text-white font-black py-4 rounded-2xl shadow-xl shadow-emerald-500/20 transition-all active:scale-95">
                            APPROVE APPOINTMENT
                        </button>
                    </form>
                    @endif

                    @if($appointment->status === 'confirmed')
                    <a href="{{ route('doctor.appointments.prescription', $appointment) }}" class="flex items-center justify-center gap-3 w-full bg-teal-500 hover:bg-teal-400 text-white font-black py-4 rounded-2xl shadow-xl shadow-teal-500/20 transition-all active:scale-95 group">
                        <svg class="w-6 h-6 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        START CONSULTATION
                    </a>
                    @endif

                    @if($appointment->status !== 'completed' && $appointment->status !== 'cancelled')
                    <form action="{{ route('doctor.appointments.update-status', $appointment) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="w-full bg-rose-500/10 hover:bg-rose-500/20 text-rose-500 border border-rose-500/30 font-bold py-4 rounded-2xl transition-all">
                            CANCEL REQUEST
                        </button>
                    </form>
                    @endif

                    @if($appointment->status === 'completed')
                    <div class="p-6 rounded-3xl bg-blue-500/10 border border-blue-500/20 text-center">
                        <p class="text-blue-400 font-black text-sm uppercase tracking-widest mb-1">Phase Completed</p>
                        <p class="text-slate-400 text-xs">Consultation records archived.</p>
                        <a href="{{ route('patient.prescription.download', $appointment) }}" class="mt-4 flex items-center justify-center gap-2 text-white bg-slate-800 hover:bg-slate-700 py-3 rounded-xl text-xs font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            View Prescription
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
