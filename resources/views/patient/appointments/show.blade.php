<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('patient.appointments.index') }}" class="text-slate-400 hover:text-white text-xs font-medium transition-colors">Appointments</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-slate-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="ml-1 text-slate-500 text-xs font-medium md:ml-2">Details</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h2 class="text-3xl font-bold text-white tracking-tight">Appointment Details</h2>
                <p class="text-slate-400 mt-1">Booking ID: BK-{{ str_pad($appointment->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            @if($appointment->status === 'completed' && $appointment->prescription)
                <a href="{{ route('patient.prescription.download', $appointment) }}" class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-3 rounded-2xl font-bold transition-all shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Download Prescription
                </a>
            @endif
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Appointment Info -->
            <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-8 shadow-2xl">
                <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <span class="w-2 h-6 bg-teal-500 rounded-full"></span>
                    Visit Information
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="text-slate-500 text-xs uppercase tracking-widest font-bold">Doctor</label>
                        <div class="mt-2 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 text-lg font-bold">
                                {{ strtoupper(substr($appointment->doctor->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-white font-bold text-lg">Dr. {{ $appointment->doctor->user->name }}</div>
                                <div class="text-teal-400 font-medium">{{ $appointment->doctor->specialization }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="text-slate-500 text-xs uppercase tracking-widest font-bold">Location</label>
                        <div class="mt-2 text-white">
                            <div class="font-bold text-lg">{{ $appointment->branch->name }}</div>
                            <div class="text-slate-400 mt-1">{{ $appointment->branch->address }}</div>
                        </div>
                    </div>

                    <div>
                        <label class="text-slate-500 text-xs uppercase tracking-widest font-bold">Date & Time</label>
                        <div class="mt-2 text-white">
                            <div class="font-bold text-lg">{{ $appointment->appointment_date->format('l, d M Y') }}</div>
                            <div class="text-slate-400 mt-1">{{ $appointment->appointment_date->format('h:i A') }}</div>
                        </div>
                    </div>

                    <div>
                        <label class="text-slate-500 text-xs uppercase tracking-widest font-bold">Status</label>
                        <div class="mt-2">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                    'confirmed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                    'reschedule_requested' => 'bg-indigo-500/10 text-indigo-500 border-indigo-500/20',
                                    'completed' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                    'cancelled' => 'bg-rose-500/10 text-rose-500 border-rose-500/20',
                                    'rejected' => 'bg-slate-500/10 text-slate-500 border-slate-500/20',
                                ];
                            @endphp
                            <span class="inline-flex px-4 py-2 text-xs font-black uppercase tracking-widest rounded-xl border {{ $statusClasses[$appointment->status] ?? 'bg-slate-500/10 text-slate-500 border-slate-500/20' }}">
                                {{ str_replace('_', ' ', $appointment->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                @if(in_array($appointment->status, ['pending', 'confirmed']))
                <div class="mt-8 pt-8 border-t border-slate-700/30 flex flex-wrap gap-4" x-data="{ showCancelModal: false }">
                    <a href="{{ route('patient.appointments.reschedule', $appointment) }}" class="flex-1 min-w-[200px] bg-indigo-500 hover:bg-indigo-600 text-white py-4 rounded-2xl font-black text-center transition-all shadow-lg active:scale-95">
                        RESCHEDULE APPOINTMENT
                    </a>
                    
                    <button @click="showCancelModal = true" class="flex-1 min-w-[200px] bg-rose-500/10 hover:bg-rose-500/20 text-rose-500 border border-rose-500/30 py-4 rounded-2xl font-black transition-all active:scale-95">
                        CANCEL RESERVATION
                    </button>

                    <!-- Cancellation Modal -->
                    <template x-if="showCancelModal">
                        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
                            <div class="bg-slate-900 border border-white/10 p-8 rounded-[2.5rem] w-full max-w-md shadow-2xl" @click.away="showCancelModal = false">
                                <h4 class="text-2xl font-black text-white mb-4">Cancel Appointment</h4>
                                <p class="text-slate-400 text-sm mb-6 font-medium">Please provide a reason for cancelling your consultation.</p>
                                
                                <form action="{{ route('patient.appointments.cancel', $appointment) }}" method="POST" class="space-y-6">
                                    @csrf
                                    <div>
                                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Cancellation Reason</label>
                                        <textarea name="cancellation_reason" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-rose-500/50 focus:ring-0 transition-all font-medium mt-2" rows="3" placeholder="e.g. Personal emergency, Feeling better..."></textarea>
                                    </div>
                                    <div class="flex gap-4">
                                        <button type="button" @click="showCancelModal = false" class="flex-1 bg-white/5 text-slate-400 font-bold py-4 rounded-2xl border border-white/5">Go Back</button>
                                        <button type="submit" class="flex-1 bg-rose-500 text-white font-black py-4 rounded-2xl shadow-lg shadow-rose-500/20">Confirm Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </template>
                </div>
                @endif

                @if($appointment->status === 'cancelled' && $appointment->cancellation_reason)
                <div class="mt-8 p-6 bg-rose-500/5 border border-rose-500/10 rounded-2xl">
                    <label class="text-rose-500/50 text-[10px] uppercase font-black tracking-widest">Cancellation Detail</label>
                    <p class="text-rose-400 font-medium italic mt-2">"{{ $appointment->cancellation_reason }}"</p>
                </div>
                @endif
            </div>

            <!-- Medical Notes -->
            <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-8 shadow-2xl">
                <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <span class="w-2 h-6 bg-purple-500 rounded-full"></span>
                    Symptoms & AI Analysis
                </h3>

                <div class="space-y-8">
                    <div>
                        <label class="text-slate-500 text-xs uppercase tracking-widest font-bold block mb-3">Symptoms Described</label>
                        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 text-slate-300 leading-relaxed italic">
                            "{{ $appointment->symptoms }}"
                        </div>
                    </div>

                    @if($appointment->ai_prediction)
                    <div>
                        <label class="text-slate-500 text-xs uppercase tracking-widest font-bold block mb-3">AI Preliminary Analysis</label>
                        <div class="bg-purple-500/10 border border-purple-500/20 rounded-2xl p-6">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-purple-500 flex items-center justify-center text-white shadow-lg shadow-purple-500/20">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <div class="text-purple-400 font-bold text-sm uppercase tracking-wider">AI Suggestion</div>
                                    <div class="text-white text-lg font-bold mt-1">{{ $appointment->ai_prediction }}</div>
                                    <p class="text-slate-500 text-xs mt-2 italic">* This is an automated assessment based on keywords and should not be considered a clinical diagnosis.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar: Prescription Preview -->
        <div class="space-y-8">
            <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-8 shadow-2xl h-full">
                <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <span class="w-2 h-6 bg-blue-500 rounded-full"></span>
                    Prescription
                </h3>

                @if($appointment->prescription)
                    <div class="space-y-6">
                        <div>
                            <label class="text-slate-500 text-xs uppercase tracking-widest font-bold">Diagnosis</label>
                            <p class="text-white mt-2 font-medium">{{ $appointment->prescription->diagnosis }}</p>
                        </div>

                        <div>
                            <label class="text-slate-500 text-xs uppercase tracking-widest font-bold">Medicines</label>
                            <div class="mt-3 space-y-3">
                                @foreach($appointment->prescription->medicines as $medicine)
                                    <div class="bg-slate-800/40 rounded-xl p-4 border border-slate-700/50">
                                        <div class="text-teal-400 font-bold text-sm">{{ $medicine['name'] }}</div>
                                        <div class="text-slate-400 text-xs mt-1">{{ $medicine['dosage'] }}</div>
                                        <div class="text-slate-500 text-[10px] mt-2 italic">{{ $medicine['instruction'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if($appointment->prescription->instructions)
                        <div>
                            <label class="text-slate-500 text-xs uppercase tracking-widest font-bold">Instructions</label>
                            <p class="text-slate-400 mt-2 text-sm italic">{{ $appointment->prescription->instructions }}</p>
                        </div>
                        @endif
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="w-20 h-20 bg-slate-800/50 rounded-full flex items-center justify-center text-slate-600 mb-4 border border-slate-700/50">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h4 class="text-white font-bold">Not Available</h4>
                        <p class="text-slate-500 text-xs mt-2">The prescription will be available once the doctor completes the consultation.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
