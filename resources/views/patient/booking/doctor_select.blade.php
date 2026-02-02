<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">Select Specialist</h2>
                <p class="text-slate-400 mt-2">Available doctors at {{ $branch->name }}</p>
            </div>
            <a href="{{ route('patient.booking.direct.index') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Change Selection
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4">
        @if($doctors->isEmpty())
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-20 rounded-[3rem] text-center shadow-2xl">
                <div class="w-24 h-24 bg-red-500/10 rounded-full flex items-center justify-center text-red-500 mx-auto mb-8 border border-red-500/20">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-3xl font-black text-white mb-4">No Specialists Found</h3>
                <p class="text-slate-400 max-w-md mx-auto mb-10 text-lg">We couldn't find any active specialists for the selected criteria at this branch. Please try another area or medical center.</p>
                <a href="{{ route('patient.booking.direct.index') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-white/5 hover:bg-white/10 text-white rounded-2xl border border-white/10 transition-all font-bold">
                    Go Back & Adjust
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($doctors as $doctor)
                    <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-[2.5rem] p-8 hover:border-teal-500/30 transition-all duration-500 group relative overflow-hidden flex flex-col shadow-xl">
                        <div class="absolute -right-12 -top-12 w-32 h-32 bg-teal-500/5 rounded-full blur-2xl group-hover:bg-teal-500/10 transition-all"></div>
                        
                        <div class="flex items-center gap-6 mb-8">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center text-teal-400 border border-white/5 group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-white font-black text-xl leading-tight">Dr. {{ $doctor->user->name }}</h4>
                                <p class="text-teal-400 text-xs font-bold uppercase tracking-wider mt-1">{{ $doctor->specialization }}</p>
                            </div>
                        </div>

                        <div class="space-y-4 mb-8 flex-grow">
                            <div class="flex items-center justify-between text-sm py-3 border-b border-white/5">
                                <span class="text-slate-500 font-bold">Consultation Fee</span>
                                <span class="text-white font-black">৳{{ $doctor->consultation_fee }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm py-3 border-b border-white/5">
                                <span class="text-slate-500 font-bold">Experience</span>
                                <span class="text-white font-black">10+ Years</span>
                            </div>
                        </div>

                        <a href="{{ route('patient.booking.form', ['doctor' => $doctor->id, 'branch' => $branch->id]) }}" 
                           class="w-full bg-white/5 hover:bg-teal-500 text-white font-black py-5 rounded-2xl transition-all duration-500 text-center group-hover:shadow-[0_10px_30px_rgba(20,184,166,0.3)]">
                            Select Specialist
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
