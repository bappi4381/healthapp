<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight italic">Work Schedule</h2>
                <p class="text-slate-400 mt-2 font-medium">Fine-tune your availability and consultation windows.</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-10 pb-20">
        <!-- Weekly Availability -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
            <!-- Configuration Panel -->
            <div class="xl:col-span-1">
                <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] sticky top-8 shadow-2xl overflow-hidden group">
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl group-hover:bg-teal-500/15 transition-all"></div>
                    
                    <h3 class="text-2xl font-black text-white mb-8 flex items-center gap-3 relative z-10">
                        <span class="w-10 h-10 rounded-2xl bg-teal-500/20 flex items-center justify-center text-teal-400 border border-teal-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </span>
                        Define Working Hours
                    </h3>

                    <form action="{{ route('doctor.schedule.store') }}" method="POST" class="space-y-6 relative z-10">
                        @csrf
                        <div class="space-y-4">
                            <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Select Branch</label>
                            <select name="branch_id" class="w-full bg-white/5 border border-white/5 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold appearance-none shadow-inner" required>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" class="bg-slate-900">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-4">
                            <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Day of Week</label>
                            <select name="day_of_week" class="w-full bg-white/5 border border-white/5 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold appearance-none shadow-inner" required>
                                @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                                    <option value="{{ $day }}" class="bg-slate-900">{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-4">
                                <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Start Time</label>
                                <input type="time" name="start_time" class="w-full bg-white/5 border border-white/5 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold shadow-inner" required>
                            </div>
                            <div class="space-y-4">
                                <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">End Time</label>
                                <input type="time" name="end_time" class="w-full bg-white/5 border border-white/5 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold shadow-inner" required>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Slot Duration (Min)</label>
                            <input type="number" name="slot_duration" value="20" min="5" max="60" class="w-full bg-white/5 border border-white/5 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold shadow-inner" required>
                        </div>

                        <button type="submit" class="w-full py-5 bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-400 hover:to-blue-500 text-white font-black rounded-2xl shadow-xl shadow-teal-500/20 transform active:scale-95 transition-all text-sm uppercase tracking-widest">
                            Save Schedule
                        </button>
                    </form>
                </div>
            </div>

            <!-- Schedule Preview -->
            <div class="xl:col-span-2 space-y-8">
                <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
                    <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
                    
                    <h3 class="text-2xl font-black text-white mb-8 relative z-10 flex items-center justify-between">
                        <span>Active Schedules</span>
                        <span class="text-xs font-black text-slate-500 uppercase tracking-widest px-4 py-2 bg-white/5 rounded-full">{{ $schedules->count() }} Configured</span>
                    </h3>

                    <div class="space-y-4 relative z-10">
                        @forelse($schedules as $schedule)
                            <div class="group flex flex-col md:flex-row md:items-center justify-between p-6 bg-white/5 border border-white/5 rounded-[1.5rem] hover:bg-white/[0.08] hover:border-teal-500/30 transition-all gap-6">
                                <div class="flex items-center gap-6">
                                    <div class="w-14 h-14 rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 border border-teal-500/20 group-hover:scale-110 transition-transform">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <div>
                                        <div class="text-white font-black text-lg">{{ $schedule->day_of_week }}</div>
                                        <div class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">{{ $schedule->branch->name }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex flex-wrap items-center gap-4">
                                    <div class="px-4 py-2 bg-slate-950/50 rounded-xl border border-white/5">
                                        <span class="text-slate-500 text-[10px] font-black uppercase tracking-widest block mb-1">Interval</span>
                                        <span class="text-white font-black">{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}</span>
                                    </div>
                                    <div class="px-4 py-2 bg-slate-950/50 rounded-xl border border-white/5 text-center min-w-[100px]">
                                        <span class="text-slate-500 text-[10px] font-black uppercase tracking-widest block mb-1">Slot</span>
                                        <span class="text-teal-400 font-black">{{ $schedule->slot_duration }} Min</span>
                                    </div>
                                    
                                    <form action="{{ route('doctor.schedule.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Remove this schedule?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="p-4 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white rounded-2xl border border-red-500/20 transition-all active:scale-90">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white/5 border border-dashboard border-white/5 p-12 rounded-[2rem] text-center">
                                <div class="w-20 h-20 bg-slate-800 rounded-full mx-auto mb-6 flex items-center justify-center text-slate-600">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h4 class="text-white font-black text-xl mb-2">No Schedules Configured</h4>
                                <p class="text-slate-500 font-medium max-w-xs mx-auto">Set your availability on the left to start receiving appointments.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Break Management -->
                <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
                    <div class="absolute -left-20 -top-20 w-64 h-64 bg-amber-500/5 rounded-full blur-3xl"></div>
                    
                    <h3 class="text-2xl font-black text-white mb-8 relative z-10 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-2xl bg-amber-500/20 flex items-center justify-center text-amber-500 border border-amber-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </span>
                        Daily System Breaks
                    </h3>

                    <form action="{{ route('doctor.break.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 p-6 bg-white/5 border border-white/5 rounded-3xl relative z-10">
                        @csrf
                        <div class="space-y-2">
                            <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest">Day</label>
                            <select name="day_of_week" class="w-full bg-slate-950 border-none rounded-xl text-white focus:ring-amber-500/50 transition-all font-bold">
                                @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                                    <option value="{{ $day }}">{{ $day }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest">From</label>
                            <input type="time" name="break_start" class="w-full bg-slate-950 border-none rounded-xl text-white focus:ring-amber-500/50 transition-all font-bold" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest">Until</label>
                            <input type="time" name="break_end" class="w-full bg-slate-950 border-none rounded-xl text-white focus:ring-amber-500/50 transition-all font-bold" required>
                        </div>
                        <div class="pt-6">
                            <button type="submit" class="w-full h-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-black rounded-xl transition-all active:scale-95 shadow-lg shadow-amber-500/20">
                                Log Break
                            </button>
                        </div>
                    </form>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 relative z-10">
                        @foreach($breaks as $break)
                            <div class="flex items-center justify-between p-4 bg-white/5 border border-white/5 rounded-2xl group hover:border-amber-500/30 transition-all">
                                <div>
                                    <div class="text-white font-black">{{ $break->day_of_week }}</div>
                                    <div class="text-amber-500 text-xs font-bold uppercase tracking-wider">{{ \Carbon\Carbon::parse($break->break_start)->format('h:i A') }} - {{ \Carbon\Carbon::parse($break->break_end)->format('h:i A') }}</div>
                                </div>
                                <form action="{{ route('doctor.break.destroy', $break) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-slate-500 hover:text-red-500 transition-colors p-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
