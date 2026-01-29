<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white tracking-tight">AI Analysis Results</h2>
        <p class="text-slate-400 mt-1">Based on your symptoms, here is our assessment</p>
    </x-slot>

    <div class="space-y-8 max-w-5xl mx-auto">
        <!-- AI Prediction Card -->
        <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 overflow-hidden shadow-2xl rounded-3xl relative p-8">
            <div class="absolute top-0 right-0 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row gap-8 items-center">
                <div class="w-32 h-32 rounded-3xl bg-teal-500/20 flex items-center justify-center text-teal-400 border border-teal-500/30">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <div class="text-teal-400 font-bold text-sm uppercase tracking-widest mb-2">Likely Condition</div>
                    <h3 class="text-4xl font-extrabold text-white leading-tight">{{ $prediction }}</h3>
                    <p class="text-slate-400 mt-4 text-lg italic">"{{ $symptoms }}"</p>
                </div>
            </div>
        </div>

        <!-- Recommended Doctors -->
        <div class="space-y-6">
            <h3 class="text-2xl font-bold text-white ml-2 flex items-center gap-3">
                <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Recommended Specialists
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($doctors as $doctor)
                    <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 p-6 rounded-3xl relative overflow-hidden group hover:border-teal-500/50 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-teal-500/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                        
                        <div class="relative z-10 space-y-4">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center text-teal-400 font-bold text-2xl border border-teal-500/20">
                                    {{ strtoupper(substr($doctor->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-white group-hover:text-teal-400 transition-colors">{{ $doctor->user->name }}</h4>
                                    <p class="text-teal-500/80 text-xs font-semibold">{{ $doctor->specialization }}</p>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <div class="flex items-center gap-2 text-slate-400 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    {{ $doctor->branches->first()->name ?? 'N/A' }}
                                </div>
                                <div class="flex items-center gap-2 text-slate-400 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $doctor->experience_years }} Years Experience
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-700/50 flex items-center justify-between">
                                <div class="text-white font-bold text-sm">৳{{ $doctor->consultation_fee }}</div>
                                <a href="{{ route('patient.booking.form', ['doctor' => $doctor->id, 'branch' => $branch_id, 'prediction' => $prediction, 'symptoms' => $symptoms]) }}" 
                                   class="bg-teal-500 hover:bg-teal-600 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all shadow-lg shadow-teal-500/20">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-12 bg-slate-800/20 border border-dashed border-slate-700 rounded-3xl text-center">
                        <p class="text-slate-500">No matching specialists found in this center. Try another center or consult a General Physician.</p>
                        <a href="{{ route('patient.symptoms.index') }}" class="text-teal-400 font-bold mt-4 inline-block">Go Back</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
