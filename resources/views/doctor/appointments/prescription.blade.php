<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('doctor.appointments.show', $appointment) }}" class="p-2 rounded-xl bg-white/5 text-slate-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-white tracking-tight">Prescription Terminal</h2>
                <p class="text-slate-400 text-sm">Consultation for <strong>{{ $appointment->patient->user->name }}</strong></p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        <form action="{{ route('doctor.appointments.prescription.store', $appointment) }}" method="POST" class="space-y-8" id="prescriptionForm">
            @csrf
            
            <!-- Diagnosis Section -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/10 flex items-center justify-center text-teal-400 border border-teal-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white uppercase text-[10px] tracking-widest">Clinical Diagnosis</h3>
                </div>
                <textarea name="diagnosis" rows="3" class="w-full bg-[#1e293b]/50 border-slate-700/50 rounded-2xl text-white placeholder-slate-500 focus:ring-teal-500 focus:border-teal-500 p-6" placeholder="Document your primary findings and diagnosis here..."></textarea>
            </div>

            <!-- Medicines Section -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl" x-data="{ medicines: [{name: '', dosage: '', duration: ''}] }">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86 1.055l-1.636 1.144a2 2 0 01-2.599-.107l-2.73-2.73a2 2 0 01-.107-2.599l1.144-1.636a6 6 0 001.055-3.86l-.477-2.387a2 2 0 00-.547-1.022L7.33 3.67a1 1 0 00-1.577.293l-1.12 2.21a11.96 11.96 0 002.324 12.324 11.96 11.96 0 0012.324 2.324l2.21-1.12a1 1 0 00.293-1.577l-2.353-2.353z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white uppercase text-[10px] tracking-widest">Medication Plan</h3>
                    </div>
                    <button type="button" @click="medicines.push({name: '', dosage: '', duration: ''})" class="px-4 py-2 rounded-xl bg-teal-500/10 text-teal-400 border border-teal-500/20 text-xs font-black uppercase tracking-widest hover:bg-teal-500 hover:text-white transition-all">
                        + Add Medicine
                    </button>
                </div>

                <div class="space-y-4">
                    <template x-for="(med, index) in medicines" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 p-6 rounded-3xl bg-white/5 border border-white/10 group">
                            <div class="md:col-span-5">
                                <label class="text-[9px] text-slate-500 font-bold uppercase tracking-widest block mb-1">Medicine Name</label>
                                <input type="text" :name=\"'medicines[' + index + '][name]'\" class="w-full bg-slate-800 border-none rounded-xl text-white text-sm" placeholder="e.g., Paracetamol 500mg">
                            </div>
                            <div class="md:col-span-3">
                                <label class="text-[9px] text-slate-500 font-bold uppercase tracking-widest block mb-1">Dosage</label>
                                <input type="text" :name=\"'medicines[' + index + '][dosage]'\" class="w-full bg-slate-800 border-none rounded-xl text-white text-sm" placeholder="e.g., 1-0-1 After Food">
                            </div>
                            <div class="md:col-span-3">
                                <label class="text-[9px] text-slate-500 font-bold uppercase tracking-widest block mb-1">Duration</label>
                                <input type="text" :name=\"'medicines[' + index + '][duration]'\" class="w-full bg-slate-800 border-none rounded-xl text-white text-sm" placeholder="e.g., 5 Days">
                            </div>
                            <div class="md:col-span-1 flex items-end">
                                <button type="button" @click="medicines.splice(index, 1)" class="w-full h-[38px] flex items-center justify-center text-rose-500 hover:bg-rose-500 hover:text-white rounded-xl transition-all border border-rose-500/30">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Additional Instructions -->
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2.5rem] shadow-2xl">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-400 border border-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white uppercase text-[10px] tracking-widest">Medical Instructions</h3>
                </div>
                <textarea name="instructions" rows="3" class="w-full bg-[#1e293b]/50 border-slate-700/50 rounded-2xl text-white placeholder-slate-500 focus:ring-amber-500 focus:border-amber-500 p-6" placeholder="Any dietary restrictions, lifestyle advice or follow-up notes..."></textarea>
            </div>

            <!-- Submission Panel -->
            <div class="sticky bottom-8 p-1 rounded-[2.5rem] bg-gradient-to-r from-teal-500 via-blue-500 to-indigo-600 shadow-2xl shadow-blue-500/40">
                <div class="bg-[#0f172a] rounded-[2.2rem] px-8 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Action Required</p>
                        <p class="text-white text-sm font-black">Digital Signature & Record Finalization</p>
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-400 hover:to-blue-500 text-white px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl transition-all active:scale-95">
                        Submit & Complete Consult
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
