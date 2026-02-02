<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">My Appointments</h2>
                <p class="text-slate-400 mt-1">Manage and track your scheduled visits</p>
            </div>
            <a href="{{ route('patient.symptoms.index') }}" class="bg-teal-500/10 text-teal-400 hover:bg-teal-500 hover:text-white border border-teal-500/20 px-6 py-3 rounded-2xl font-bold transition-all shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                New Appointment
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 overflow-hidden shadow-2xl rounded-3xl relative">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/40 border-b border-slate-700/50 text-slate-400 text-[11px] uppercase tracking-[0.1em] font-bold">
                        <th class="px-8 py-5"># Booking ID</th>
                        <th class="px-8 py-5">Doctor</th>
                        <th class="px-6 py-5">Diagnostic Center</th>
                        <th class="px-6 py-5">Date & Time</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-8 py-5 text-right">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/50">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-teal-500/[0.02] transition-all group">
                            <td class="px-8 py-5">
                                <span class="bg-slate-800 text-slate-300 px-3 py-1 rounded-lg text-xs font-mono font-bold tracking-wider">
                                    BK-{{ str_pad($appointment->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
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
                                <div class="text-slate-300 text-sm font-medium">{{ $appointment->branch->name }}</div>
                                <div class="text-slate-500 text-[10px] mt-0.5">{{ Str::limit($appointment->branch->address, 30) }}</div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-slate-300 text-sm font-bold">{{ $appointment->appointment_date->format('d M, Y') }}</div>
                                <div class="text-slate-500 text-[10px] mt-0.5">{{ $appointment->appointment_date->format('h:i A') }}</div>
                            </td>
                            <td class="px-6 py-5 text-center">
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
                                <span class="inline-flex px-3 py-1.5 text-[10px] font-black uppercase tracking-widest rounded-lg border {{ $statusClasses[$appointment->status] ?? 'bg-slate-500/10 text-slate-500 border-slate-500/20' }}">
                                    {{ str_replace('_', ' ', $appointment->status) }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('patient.appointments.show', $appointment) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-800/50 text-slate-400 hover:text-white transition-all transform hover:-translate-y-0.5" title="View Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    @if($appointment->status === 'completed')
                                        <a href="{{ route('patient.prescription.download', $appointment) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-teal-500/10 text-teal-400 hover:bg-teal-500 hover:text-white transition-all transform hover:-translate-y-0.5 shadow-lg shadow-teal-500/10" title="Download Prescription">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-20 text-center">
                                <div class="max-w-xs mx-auto space-y-4">
                                    <div class="w-20 h-20 bg-slate-800/50 rounded-full flex items-center justify-center mx-auto text-slate-600 border border-slate-700/50">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-bold">No Appointments Yet</h4>
                                        <p class="text-slate-500 text-sm mt-1">Ready to start your health journey? Book your first visit now.</p>
                                    </div>
                                    <a href="{{ route('patient.symptoms.index') }}" class="inline-block bg-teal-500 text-white px-6 py-2 rounded-xl font-bold text-sm shadow-xl shadow-teal-500/20">Book Now</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($appointments->hasPages())
            <div class="px-8 py-6 border-t border-slate-700/50">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
