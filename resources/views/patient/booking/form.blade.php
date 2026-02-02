<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">{{ isset($isReschedule) ? 'Reschedule Appointment' : 'Finalize Appointment' }}</h2>
                <p class="text-slate-400 mt-2">{{ isset($isReschedule) ? 'Selecting a new consultation window.' : 'Securing your consultation with our specialist.' }}</p>
            </div>
            <a href="{{ route('patient.symptoms.index') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Change Specialist
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Form Section -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-10 rounded-[2.5rem] relative overflow-hidden shadow-2xl">
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-teal-500/5 rounded-full blur-3xl"></div>
                    
                    <form method="POST" action="{{ isset($isReschedule) ? route('patient.appointments.reschedule.store', $appointment) : route('patient.booking.store') }}" class="space-y-8 relative z-10">
                        @csrf
                        <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                        <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                        <input type="hidden" name="symptoms" value="{{ $appointment->symptoms ?? request('symptoms') }}">
                        <input type="hidden" name="ai_prediction" value="{{ $appointment->ai_prediction ?? request('prediction') }}">

                        <!-- Date & Slot Selection -->
                        <div class="space-y-8" x-data="{ 
                            date: '{{ date('Y-m-d') }}', 
                            slots: [], 
                            selectedSlot: null,
                            loading: false,
                            message: '',
                            fetchSlots() {
                                if(!this.date) return;
                                this.loading = true;
                                this.slots = [];
                                this.selectedSlot = null;
                                fetch(`/api/slots?doctor_id={{ $doctor->id }}&branch_id={{ $branch->id }}&date=${this.date}`)
                                    .then(res => res.json())
                                    .then(data => {
                                        this.slots = data.slots || [];
                                        this.message = data.message || '';
                                        this.loading = false;
                                    });
                            }
                        }" x-init="fetchSlots()">
                            
                            <div class="space-y-6">
                                <div class="flex items-center gap-4">
                                    <span class="w-8 h-8 rounded-full bg-teal-500 text-white flex items-center justify-center font-black text-sm shadow-lg shadow-teal-500/20">3</span>
                                    <label class="text-xl font-black text-white">Select Visit Date</label>
                                </div>
                                
                                <div class="relative group">
                                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-teal-500 group-focus-within:scale-110 transition-transform">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <input type="date" name="appointment_date" x-model="date" @change="fetchSlots()"
                                           class="w-full bg-white/5 border border-white/5 rounded-2xl pl-16 pr-8 py-6 text-white focus:border-teal-500/50 focus:ring-0 transition-all shadow-inner text-lg font-bold" 
                                           required min="{{ date('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div class="flex items-center gap-4">
                                    <span class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center font-black text-sm shadow-lg shadow-blue-500/20">4</span>
                                    <label class="text-xl font-black text-white">Available Time Slots</label>
                                </div>

                                <div x-show="loading" class="py-10 text-center">
                                    <div class="w-10 h-10 border-4 border-teal-500/20 border-t-teal-500 rounded-full animate-spin mx-auto"></div>
                                    <p class="text-slate-500 text-sm mt-4 font-bold">Scanning availability...</p>
                                </div>

                                <div x-show="!loading && !slots.length" class="p-8 bg-red-500/5 border border-red-500/10 rounded-2xl text-center">
                                    <p class="text-red-400 font-bold" x-text="message || 'No slots available for this date.'"></p>
                                </div>

                                <div x-show="!loading && slots.length" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                    <template x-for="slot in slots" :key="slot.start_raw">
                                        <button type="button" 
                                                @click="if(slot.status === 'available') selectedSlot = slot"
                                                :disabled="slot.status !== 'available'"
                                                :class="{
                                                    'bg-teal-500 border-teal-400 text-white shadow-lg shadow-teal-500/30': selectedSlot && selectedSlot.start_raw === slot.start_raw,
                                                    'bg-white/5 border-white/5 text-slate-400 hover:bg-white/10': slot.status === 'available' && !(selectedSlot && selectedSlot.start_raw === slot.start_raw),
                                                    'bg-rose-500/10 border-rose-500/20 text-rose-500/50 cursor-not-allowed': slot.status === 'booked',
                                                    'bg-slate-800 border-white/5 text-slate-600 cursor-not-allowed opacity-50': slot.status === 'closed'
                                                }"
                                                class="px-3 py-4 rounded-xl border font-black text-xs transition-all transform active:scale-95 flex flex-col items-center gap-1">
                                            <span x-text="slot.start"></span>
                                            <span class="text-[8px] uppercase tracking-widest font-black" x-text="slot.status"></span>
                                        </button>
                                    </template>
                                </div>

                                <input type="hidden" name="start_time" :value="selectedSlot ? selectedSlot.start_raw : ''">
                                <input type="hidden" name="end_time" :value="selectedSlot ? selectedSlot.end_raw : ''">
                            </div>
                        </div>

                        <!-- Notes Preview -->
                        <div class="space-y-4">
                            <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Case Summary</label>
                            <div class="bg-white/5 p-6 rounded-2xl border border-white/5 italic text-slate-400 leading-relaxed">
                                "{{ request('symptoms') ?? 'General consultation requested.' }}"
                            </div>
                        </div>

                        <!-- Appointment Type -->
                        @if(!isset($isReschedule))
                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <span class="w-8 h-8 rounded-full bg-indigo-500 text-white flex items-center justify-center font-black text-sm shadow-lg shadow-indigo-500/20">5</span>
                                <label class="text-xl font-black text-white">Appointment Type</label>
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                @foreach(['Direct', 'AI', 'Follow-up'] as $type)
                                <label class="relative group cursor-pointer">
                                    <input type="radio" name="appointment_type" value="{{ $type }}" class="peer hidden" {{ (request('prediction') && $type == 'AI') || (!request('prediction') && $type == 'Direct') ? 'checked' : '' }}>
                                    <div class="p-4 bg-white/5 border border-white/5 rounded-2xl text-center peer-checked:bg-indigo-500 peer-checked:border-indigo-400 transition-all">
                                        <span class="text-white font-bold text-sm">{{ $type }} Booking</span>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Confirm Button -->
                        <div class="pt-6">
                            <button type="submit" 
                                    :disabled="!selectedSlot"
                                    class="w-full bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-black py-6 rounded-2xl shadow-[0_20px_50px_rgba(20,184,166,0.3)] hover:shadow-[0_20px_50px_rgba(20,184,166,0.5)] active:scale-95 transition-all duration-500 flex items-center justify-center gap-4 text-xl tracking-tighter group overflow-hidden relative disabled:opacity-50 disabled:cursor-not-allowed">
                                <div class="absolute inset-0 bg-white/20 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000 skew-x-12"></div>
                                <svg class="w-6 h-6 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ isset($isReschedule) ? 'Confirm Reschedule' : 'Secure My Appointment' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="space-y-6">
                <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] relative overflow-hidden shadow-2xl">
                    <h3 class="text-xl font-black text-white mb-8 border-b border-white/5 pb-4">Consultation Summary</h3>
                    
                    <div class="space-y-8">
                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-teal-500/10 flex items-center justify-center text-teal-400 border border-teal-500/20 flex-shrink-0">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <div class="text-slate-500 text-[10px] font-black uppercase tracking-widest">Specialist</div>
                                <div class="text-white font-black text-lg">Dr. {{ $doctor->user->name }}</div>
                                <div class="text-teal-400 text-xs font-bold">{{ $doctor->specialization }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20 flex-shrink-0">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <div class="text-slate-500 text-[10px] font-black uppercase tracking-widest">Medical Center</div>
                                <div class="text-white font-black text-lg">{{ $branch->name }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-amber-500/10 flex items-center justify-center text-amber-500 border border-amber-500/20 flex-shrink-0">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <div class="text-slate-500 text-[10px] font-black uppercase tracking-widest">AI Assessment</div>
                                <div class="text-white font-black text-lg">{{ request('prediction') ?? 'General Analysis' }}</div>
                            </div>
                        </div>

                        <div class="pt-8 border-t border-white/5">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-slate-500 text-sm font-bold tracking-tight">Consultation Fee</span>
                                <span class="text-slate-400 text-xs line-through tracking-wider">৳{{ $doctor->consultation_fee + 200 }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-white font-black text-sm uppercase tracking-widest">Total Payable</span>
                                <span class="text-3xl font-black text-white tracking-tighter italic">৳{{ $doctor->consultation_fee }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-blue-500/10 rounded-[2rem] border border-blue-500/20">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-blue-400 text-[11px] font-bold leading-relaxed">
                            Booking priority is managed by diagnostic center capacity. Confirmation normally arrives within 15 minutes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
