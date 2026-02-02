<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">Time Off Registry</h2>
                <p class="text-slate-400 mt-2">Overseeing professional availability and leave protocols.</p>
            </div>
            <button @click="$dispatch('open-modal', 'add-leave-modal')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-[1.5rem] font-black transition-all shadow-xl shadow-indigo-500/20 flex items-center gap-3">
                <svg class="w-5 h-5 font-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Record Off-Time
            </button>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 gap-10">
        <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[3rem] overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left order-collapse">
                    <thead>
                        <tr class="bg-white/5 text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">
                            <th class="px-10 py-6">Medical Professional</th>
                            <th class="px-10 py-6">Temporal Window</th>
                            <th class="px-10 py-6">Context / Reason</th>
                            <th class="px-10 py-6 text-center">Protocol Status</th>
                            <th class="px-10 py-6 text-right">Operations</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($leaves as $leave)
                        <tr class="hover:bg-white/[0.02] transition-all group">
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 font-black">
                                        {{ strtoupper(substr($leave->doctor->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-white font-black text-sm">Dr. {{ $leave->doctor->user->name }}</p>
                                        <p class="text-slate-500 text-[10px] font-bold">{{ $leave->doctor->specialization }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-10 py-6">
                                <div class="text-slate-300 text-sm font-black">{{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} — {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}</div>
                                <p class="text-slate-500 text-[9px] font-bold mt-1 uppercase tracking-tighter">
                                    {{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }} Days total
                                </p>
                            </td>
                            <td class="px-10 py-6">
                                <p class="text-slate-400 text-xs italic font-medium">"{{ $leave->reason ?? 'No context provided.' }}"</p>
                            </td>
                            <td class="px-10 py-6 text-center">
                                @php
                                    $colors = [
                                        'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                        'approved' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                        'rejected' => 'bg-rose-500/10 text-rose-500 border-rose-500/20',
                                    ];
                                @endphp
                                <span class="px-4 py-1.5 rounded-lg border text-[9px] font-black uppercase tracking-widest {{ $colors[$leave->status] }}">
                                    {{ $leave->status }}
                                </span>
                            </td>
                            <td class="px-10 py-6 text-right">
                                @if($leave->status === 'pending')
                                <div class="flex items-center justify-end gap-3">
                                    <form action="{{ route('admin.leaves.approve', $leave) }}" method="POST">
                                        @csrf
                                        <button class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.leaves.reject', $leave) }}" method="POST">
                                        @csrf
                                        <button class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-500 border border-rose-500/20 flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-10 py-32 text-center">
                                <div class="max-w-xs mx-auto opacity-20">
                                    <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <p class="text-sm font-black uppercase tracking-[0.3em] mt-6">Registry Empty</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($leaves->hasPages())
                <div class="p-10 border-t border-white/5">
                    {{ $leaves->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Add Leave Modal -->
    <div x-data="{ open: false }" 
         @open-modal.window="if ($event.detail == 'add-leave-modal') open = true"
         x-show="open" 
         class="fixed inset-0 z-[100] overflow-y-auto" 
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div @click="open = false" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md transition-opacity"></div>
            
            <div class="relative bg-slate-900 border border-white/10 w-full max-w-xl rounded-[3rem] overflow-hidden shadow-2xl transform transition-all">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-transparent pointer-events-none"></div>
                
                <div class="relative p-10">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-black text-white uppercase tracking-tighter">Record professional absence</h3>
                        <button @click="open = false" class="text-slate-500 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.leaves.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-2">
                            <label class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] ml-2">Medical Practitioner</label>
                            <select name="doctor_id" class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white font-bold focus:border-indigo-500/50 focus:ring-0 transition-all">
                                <option value="">Select Practitioner...</option>
                                @foreach(\App\Models\Doctor::with('user')->get() as $dr)
                                    <option value="{{ $dr->id }}">Dr. {{ $dr->user->name }} ({{ $dr->specialization }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] ml-2">Window Start</label>
                                <input type="date" name="start_date" min="{{ date('Y-m-d') }}" class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white font-bold focus:border-indigo-500/50 focus:ring-0 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] ml-2">Window End</label>
                                <input type="date" name="end_date" min="{{ date('Y-m-d') }}" class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white font-bold focus:border-indigo-500/50 focus:ring-0 transition-all">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] ml-2">Absence Context / Reason</label>
                            <textarea name="reason" rows="3" placeholder="Context for this off-time entry..." class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white font-medium focus:border-indigo-500/50 focus:ring-0 transition-all"></textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all active:scale-[0.98] uppercase tracking-[0.2em]">Commit to Registry</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
