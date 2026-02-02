<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">
                    Doctor Dashboard
                </h2>
                <p class="text-slate-400 mt-2 flex items-center gap-2">
                    Welcome back, Dr. {{ auth()->user()->name }}. Your schedule is ready.
                </p>
            </div>
            <a href="{{ route('doctor.appointments.index') }}" class="group bg-gradient-to-br from-teal-500 to-blue-600 hover:from-teal-400 hover:to-blue-500 text-white px-8 py-4 rounded-2xl font-black transition-all shadow-xl shadow-teal-500/20 flex items-center gap-3 transform hover:-translate-y-1 active:scale-95">
                <svg class="w-6 h-6 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Appointment List
            </a>
        </div>
    </x-slot>

    <div class="space-y-10">
        <!-- Stats Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="group relative bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] overflow-hidden transition-all hover:bg-slate-900/60 transition-all">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-teal-500/10 rounded-full blur-3xl group-hover:bg-teal-500/20 transition-colors"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 border border-teal-500/20 mb-6 font-black">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <p class="text-slate-500 text-xs uppercase font-black tracking-widest">Today's Patients</p>
                    <h3 class="text-4xl font-black text-white mt-2">{{ auth()->user()->doctor->appointments()->whereDate('appointment_date', today())->count() }}</h3>
                </div>
            </div>

            <div class="group relative bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] overflow-hidden transition-all hover:bg-slate-900/60 transition-all">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-amber-500/10 rounded-full blur-3xl group-hover:bg-amber-500/20 transition-colors"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-amber-500/10 flex items-center justify-center text-amber-400 border border-amber-500/20 mb-6 font-black">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-slate-500 text-xs uppercase font-black tracking-widest">Pending Review</p>
                    <h3 class="text-4xl font-black text-white mt-2">{{ auth()->user()->doctor->appointments()->where('status', 'pending')->count() }}</h3>
                </div>
            </div>

            <div class="group relative bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] overflow-hidden transition-all hover:bg-slate-900/60 transition-all">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-colors"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20 mb-6 font-black">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <p class="text-slate-500 text-xs uppercase font-black tracking-widest">Total Completed</p>
                    <h3 class="text-4xl font-black text-white mt-2">{{ auth()->user()->doctor->appointments()->where('status', 'completed')->count() }}</h3>
                </div>
            </div>
        </div>

        <!-- Quick Activity Section -->
        <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl overflow-hidden">
            <h3 class="text-xl font-bold text-white mb-6">Next Scheduled Consultations</h3>
            <div class="space-y-4">
                @forelse(auth()->user()->doctor->appointments()->where('status', 'confirmed')->orderBy('appointment_date', 'asc')->take(5)->get() as $apt)
                <div class="p-6 rounded-3xl bg-white/5 border border-white/10 flex items-center justify-between group hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-teal-500/20 flex items-center justify-center text-teal-400 font-bold border border-teal-500/30">
                            {{ \Carbon\Carbon::parse($apt->start_time)->format('h:i A') }}
                        </div>
                        <div>
                            <p class="text-white font-bold">{{ $apt->patient->user->name }}</p>
                            <p class="text-slate-500 text-xs">{{ $apt->branch->name }}</p>
                        </div>
                    </div>
                    <a href="{{ route('doctor.appointments.show', $apt) }}" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                @empty
                <p class="text-slate-500 text-sm font-medium italic">No upcoming confirmed appointments for today.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
