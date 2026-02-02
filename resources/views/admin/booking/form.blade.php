<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-black text-white tracking-tight">Proxy Booking Interface</h2>
        <p class="text-slate-400 mt-2">Manual entry for walk-in patients or telephonic reservations.</p>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        <form method="POST" action="{{ route('admin.booking.store') }}" class="space-y-10">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="lg:col-span-2 space-y-10">
                    <!-- Patient Selection -->
                    <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1 mb-6 block">Target Patient</label>
                        <select name="patient_id" class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold">
                            <option value="">Select Patient Protocol...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->user->name }} ({{ $patient->user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Medical Logic -->
                    <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1 mb-6 block">Provider & Logistics</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <select name="branch_id" class="bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 font-bold">
                                <option value="">Select Medical Unit...</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>

                            <select name="doctor_id" class="bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 font-bold">
                                <option value="">Assign Practitioner...</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">Dr. {{ $doctor->user->name }} ({{ $doctor->specialization }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Scheduling -->
                    <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1 mb-6 block">Temporal Alignment</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" class="bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 font-bold">
                            <input type="text" name="time_slot" placeholder="Manual Time (e.g., 09:30 AM)" class="bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 font-bold">
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="bg-indigo-600 p-8 rounded-[2.5rem] shadow-2xl shadow-indigo-500/20">
                        <label class="text-white/60 text-[10px] uppercase font-black tracking-widest ml-1 mb-6 block">Protocol Metadata</label>
                        <div class="space-y-6">
                            <select name="appointment_type" class="w-full bg-white/10 border-white/20 rounded-xl px-4 py-3 text-white font-bold focus:ring-0">
                                <option value="Direct">Direct Consultation</option>
                                <option value="AI">AI Referred</option>
                                <option value="Follow-up">Follow-up Protocol</option>
                            </select>
                            <textarea name="symptoms" rows="4" placeholder="Registry Notes / Symptoms..." class="w-full bg-white/10 border-white/20 rounded-xl px-4 py-3 text-white font-medium focus:ring-0"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-black py-6 rounded-[2.5rem] shadow-xl shadow-emerald-500/20 transition-all active:scale-95 text-xl uppercase tracking-widest">
                        Verify & Commit
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
