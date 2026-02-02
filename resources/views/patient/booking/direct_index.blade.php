<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">Direct Booking</h2>
                <p class="text-slate-400 mt-2">Skip the AI and choose your doctor manually.</p>
            </div>
            <a href="{{ route('patient.dashboard') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-10 rounded-[2.5rem] relative overflow-hidden shadow-2xl">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
            
            <form method="GET" action="{{ route('patient.booking.direct.doctors') }}" class="space-y-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Branch Selection -->
                    <div class="space-y-4">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">1. Select Medical Center</label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-blue-500 group-focus-within:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <select name="branch_id" class="w-full bg-white/5 border border-white/5 rounded-2xl pl-14 pr-8 py-5 text-white focus:border-blue-500/50 focus:ring-0 transition-all shadow-inner appearance-none font-bold" required>
                                <option value="" class="bg-slate-900">Select Branch</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" class="bg-slate-900">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Specialty Selection -->
                    <div class="space-y-4">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">2. Select Vitality Area</label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-teal-500 group-focus-within:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <select name="specialization" class="w-full bg-white/5 border border-white/5 rounded-2xl pl-14 pr-8 py-5 text-white focus:border-teal-500/50 focus:ring-0 transition-all shadow-inner appearance-none font-bold" required>
                                <option value="" class="bg-slate-900">Select Specialty</option>
                                @foreach($specialties as $specialty)
                                    <option value="{{ $specialty }}" class="bg-slate-900">{{ $specialty }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-black py-6 rounded-2xl shadow-[0_20px_50px_rgba(59,130,246,0.3)] hover:shadow-[0_20px_50px_rgba(59,130,246,0.5)] active:scale-95 transition-all duration-500 flex items-center justify-center gap-4 text-xl tracking-tighter group overflow-hidden relative">
                        <div class="absolute inset-0 bg-white/20 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000 skew-x-12"></div>
                        Find Available Specialists
                        <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
