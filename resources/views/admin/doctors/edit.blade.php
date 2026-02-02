<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">Edit Doctor Profile</h2>
                <p class="text-slate-400 mt-1">Manage professional details and operational status for Dr. {{ $doctor->user->name }}</p>
            </div>
            <a href="{{ route('admin.doctors.index') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-10 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-teal-500/5 rounded-full blur-3xl"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                    <div class="space-y-2">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $doctor->user->name) }}" 
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $doctor->user->email) }}" 
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Specialization</label>
                        <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" 
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Experience (Years)</label>
                        <input type="number" name="experience_years" value="{{ old('experience_years', $doctor->experience_years) }}" 
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold" required min="0">
                    </div>

                    <div class="space-y-2">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Consultation Fee (৳)</label>
                        <input type="number" name="consultation_fee" value="{{ old('consultation_fee', $doctor->consultation_fee) }}" 
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold" required min="0">
                    </div>

                    <div class="space-y-2">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1">Max Daily Appointments</label>
                        <input type="number" name="max_daily_appointments" value="{{ old('max_daily_appointments', $doctor->max_daily_appointments) }}" 
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white focus:border-teal-500/50 focus:ring-0 transition-all font-bold" required min="1">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2rem] shadow-xl">
                    <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1 mb-4 block">Medical Centers</label>
                    <div class="grid grid-cols-1 gap-3">
                        @foreach($branches as $branch)
                            <label class="flex items-center gap-3 p-4 bg-white/5 border border-white/5 rounded-xl cursor-pointer hover:bg-white/10 transition-all">
                                <input type="checkbox" name="branches[]" value="{{ $branch->id }}" 
                                       class="rounded border-white/10 text-teal-500 focus:ring-teal-500/20 bg-slate-800"
                                       {{ in_array($branch->id, $doctor->branches->pluck('id')->toArray()) ? 'checked' : '' }}>
                                <span class="text-white font-bold text-sm">{{ $branch->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-8 rounded-[2rem] shadow-xl">
                        <label class="text-slate-500 text-[10px] uppercase font-black tracking-widest ml-1 mb-4 block">Operation Status</label>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-white/5 border border-white/5 rounded-xl">
                                <div>
                                    <p class="text-white font-bold text-sm">Account Activation</p>
                                    <p class="text-slate-500 text-[10px]">Allow doctor to login and work</p>
                                </div>
                                <select name="status" class="bg-slate-800 border-white/10 text-white rounded-lg text-xs font-bold focus:border-teal-500">
                                    <option value="1" {{ $doctor->status ? 'selected' : '' }}>ACTIVE</option>
                                    <option value="0" {{ !$doctor->status ? 'selected' : '' }}>INACTIVE</option>
                                </select>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-rose-500/5 border border-rose-500/10 rounded-xl">
                                <div>
                                    <p class="text-rose-400 font-bold text-sm">Suspension Policy</p>
                                    <p class="text-slate-500 text-[10px]">Temporarily stop new bookings</p>
                                </div>
                                <select name="is_suspended" class="bg-slate-800 border-white/10 text-white rounded-lg text-xs font-bold focus:border-rose-500">
                                    <option value="0" {{ !$doctor->is_suspended ? 'selected' : '' }}>NORMAL</option>
                                    <option value="1" {{ $doctor->is_suspended ? 'selected' : '' }}>SUSPENDED</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-teal-500 hover:bg-teal-600 text-white font-black py-6 rounded-[2rem] shadow-xl shadow-teal-500/20 transition-all active:scale-95 text-lg uppercase tracking-widest">
                        Commit Variations
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
