<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">Appointment Center</h2>
                <p class="text-slate-400 mt-2">Choose your preferred way to connect with our specialists.</p>
            </div>
            <a href="{{ route('patient.dashboard') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4">
        <!-- Booking Options -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- AI Consultant -->
            <a href="{{ route('patient.symptoms.index') }}" class="group relative bg-gradient-to-br from-teal-500 to-emerald-600 p-10 rounded-[3rem] overflow-hidden shadow-2xl shadow-teal-500/20 hover:-translate-y-2 transition-all duration-500">
                <div class="absolute right-0 top-0 w-48 h-48 bg-white/10 rounded-full -translate-y-16 translate-x-16 blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10 space-y-8">
                    <div class="w-24 h-24 rounded-[2rem] bg-white/20 backdrop-blur-md flex items-center justify-center text-white flex-shrink-0 border border-white/20">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-4xl font-black text-white leading-tight">AI Consultant</h3>
                        <p class="text-teal-50/90 text-lg font-bold mt-4 leading-relaxed">
                            Check symptoms, get a preliminary assessment, and discover the best specialist for your condition.
                        </p>
                    </div>
                    <div class="flex items-center gap-2 text-white font-black text-sm uppercase tracking-widest pt-4">
                        Start Assessment
                        <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </div>
            </a>

            <!-- Direct Booking -->
            <a href="{{ route('patient.booking.direct.index') }}" class="group relative bg-gradient-to-br from-blue-500 to-indigo-600 p-10 rounded-[3rem] overflow-hidden shadow-2xl shadow-blue-500/20 hover:-translate-y-2 transition-all duration-500">
                <div class="absolute right-0 top-0 w-48 h-48 bg-white/10 rounded-full -translate-y-16 translate-x-16 blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10 space-y-8">
                    <div class="w-24 h-24 rounded-[2rem] bg-white/20 backdrop-blur-md flex items-center justify-center text-white flex-shrink-0 border border-white/20">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-4xl font-black text-white leading-tight">Direct Booking</h3>
                        <p class="text-blue-50/80 text-lg font-bold mt-4 leading-relaxed">
                            Skip the analysis and directly choose your preferred medical center, specialty, and specialist.
                        </p>
                    </div>
                    <div class="flex items-center gap-2 text-white font-black text-sm uppercase tracking-widest pt-4">
                        Pick Specialist
                        <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </div>
            </a>
        </div>

        <!-- Info Section -->
        <div class="mt-12 p-8 bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] flex items-center gap-6">
            <div class="w-12 h-12 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20 flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <p class="text-slate-400 text-sm leading-relaxed">
                Both booking methods ensure your security and privacy. AI-assisted booking is recommended for new or unclear symptoms, while direct booking is ideal for follow-ups or specific specialist requests.
            </p>
        </div>
    </div>
</x-app-layout>
