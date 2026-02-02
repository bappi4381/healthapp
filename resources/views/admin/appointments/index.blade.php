<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">Global Appointments</h2>
                <p class="text-slate-400 mt-2">Monitor all medical bookings across the healthcare network.</p>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('admin.appointments.reports') }}" class="px-6 py-3 rounded-xl bg-teal-500/10 text-teal-400 border border-teal-500/20 text-sm font-bold flex items-center gap-2 hover:bg-teal-500 hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    View Analytics
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Filters Bar -->
        <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-6 rounded-[2rem] flex flex-wrap items-center gap-6">
            <form action="{{ route('admin.appointments.index') }}" method="GET" class="flex flex-wrap items-center gap-6 w-full">
                <div class="flex-1 min-w-[200px]">
                    <label class="text-[10px] text-slate-500 font-bold uppercase tracking-widest block mb-2">Medical Center</label>
                    <select name="branch_id" class="w-full bg-slate-800 border-none rounded-xl text-white text-sm focus:ring-teal-500">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="text-[10px] text-slate-500 font-bold uppercase tracking-widest block mb-2">System Status</label>
                    <select name="status" class="w-full bg-slate-800 border-none rounded-xl text-white text-sm focus:ring-teal-500">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-white/5 hover:bg-white/10 text-white px-8 py-3 rounded-xl text-sm font-bold transition-all border border-white/10">
                        Apply Filters
                    </button>
                </div>
            </form>
        </div>

        <!-- Master Table -->
        <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/5">
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">ID</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Patient</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Doctor</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Schedule</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest">Status</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-black uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($appointments as $apt)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="px-8 py-6 text-slate-500 font-mono text-xs">#{{ 7000 + $apt->id }}</td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-[10px] font-black text-slate-400">
                                            {{ strtoupper(substr($apt->patient->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-white font-bold text-sm">{{ $apt->patient->user->name }}</p>
                                            <p class="text-slate-500 text-[10px] uppercase font-black tracking-tighter">{{ $apt->appointment_type }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-slate-300 font-medium text-sm">Dr. {{ $apt->doctor->user->name }}</p>
                                    <p class="text-teal-500/80 text-[10px] font-bold uppercase">{{ $apt->doctor->specialization }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-slate-300 font-bold text-xs">{{ $apt->appointment_date->format('M d, H:i') }}</p>
                                    <p class="text-slate-500 text-[10px]">{{ $apt->branch->name }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                            'confirmed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                            'reschedule_requested' => 'bg-indigo-500/10 text-indigo-500 border-indigo-500/20',
                                            'completed' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                            'cancelled' => 'bg-rose-500/10 text-rose-500 border-rose-500/20',
                                            'rejected' => 'bg-slate-500/10 text-slate-500 border-slate-500/20',
                                        ];
                                        $class = $statusClasses[$apt->status] ?? 'bg-slate-500/10 text-slate-500 border-slate-500/20';
                                    @endphp
                                    <span class="px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-widest {{ $class }} border">
                                        {{ str_replace('_', ' ', $apt->status) }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    @if($apt->status === 'reschedule_requested')
                                    <div class="flex items-center justify-end gap-3">
                                        <form action="{{ route('admin.appointments.approve_reschedule', $apt) }}" method="POST">
                                            @csrf
                                            <button class="px-3 py-1.5 rounded-lg bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 text-[9px] font-black uppercase tracking-widest hover:bg-emerald-500 hover:text-white transition-all">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.appointments.reject_reschedule', $apt) }}" method="POST">
                                            @csrf
                                            <button class="px-3 py-1.5 rounded-lg bg-rose-500/10 text-rose-500 border border-rose-500/20 text-[9px] font-black uppercase tracking-widest hover:bg-rose-500 hover:text-white transition-all">Reject</button>
                                        </form>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-8 py-20 text-center">
                                <p class="text-slate-500 text-xs font-black uppercase tracking-[0.3em]">No activity detected across system.</p>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-white/5">
                {{ $appointments->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
