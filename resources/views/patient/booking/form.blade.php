<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white tracking-tight">Finalize Appointment</h2>
        <p class="text-slate-400 mt-1">Schedule your visit with Dr. {{ $doctor->user->name }}</p>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Section -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 p-8 rounded-3xl relative overflow-hidden shadow-2xl">
                    <form method="POST" action="{{ route('patient.booking.store') }}" class="space-y-6 relative z-10">
                        @csrf
                        <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                        <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                        <input type="hidden" name="symptoms" value="{{ request('symptoms') }}">
                        <input type="hidden" name="ai_prediction" value="{{ request('prediction') }}">

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-slate-300 ml-1">Preferred Date & Time</label>
                            <input type="datetime-local" name="appointment_date" 
                                   class="w-full bg-slate-800/50 border border-slate-700/50 rounded-2xl px-5 py-4 text-white focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-inner" 
                                   required min="{{ date('Y-m-d\TH:i') }}">
                            @error('appointment_date') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="bg-slate-800/30 p-4 rounded-2xl border border-slate-700/50">
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Symptom Summary</h4>
                            <p class="text-slate-300 text-sm italic">"{{ request('symptoms') }}"</p>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-bold py-5 rounded-2xl shadow-xl shadow-teal-500/20 hover:shadow-teal-500/40 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Confirm Appointment
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="space-y-6">
                <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 p-6 rounded-3xl relative overflow-hidden shadow-2xl">
                    <h3 class="text-lg font-bold text-white mb-6">Booking Details</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <div class="text-slate-500 text-[10px] font-bold uppercase tracking-wider">Specialist</div>
                                <div class="text-white font-bold">Dr. {{ $doctor->user->name }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <div class="text-slate-500 text-[10px] font-bold uppercase tracking-wider">Diagnostic Center</div>
                                <div class="text-white font-bold">{{ $branch->name }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-500 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A10.003 10.003 0 0012 20.354c4.876 0 9-3.491 9-9.624V9a7.003 7.003 0 00-7-7H9a7.003 7.003 0 00-7 7v2.376c0 1.543.526 2.962 1.405 4.095m18.737-7.693l-3.974-5.07M18 9l-3.974-5.07M18 9l2 2m-2-2l-2 2m3 4v-2.1c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5V13m3 0c.83 0 1.5.67 1.5 1.5v3a1.5 1.5 0 01-1.5 1.5h-3a1.5 1.5 0 01-1.5-1.5v-3c0-.83.67-1.5 1.5-1.5m3 0h-3"></path></svg>
                            </div>
                            <div>
                                <div class="text-slate-500 text-[10px] font-bold uppercase tracking-wider">AI Prediction</div>
                                <div class="text-white font-bold">{{ request('prediction') }}</div>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-700/50 flex items-center justify-between">
                            <div class="text-slate-400 font-medium">Consultation Fee</div>
                            <div class="text-2xl font-black text-white">৳{{ $doctor->consultation_fee }}</div>
                        </div>
                    </div>
                </div>

                <p class="text-center text-slate-500 text-[11px] px-4 font-medium italic">
                    By confirming, you agree to our appointment policy. You will receive a notification via Email & SMS shortly.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
