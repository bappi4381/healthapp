<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Create New Doctor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-white/5 rounded-[3rem] shadow-2xl overflow-hidden group">
                <!-- Background Glows -->
                <div class="absolute -right-32 -top-32 w-80 h-80 bg-teal-500/5 rounded-full blur-[100px] group-hover:bg-teal-500/10 transition-all duration-700"></div>
                <div class="absolute -left-32 -bottom-32 w-80 h-80 bg-blue-600/5 rounded-full blur-[100px] group-hover:bg-blue-600/10 transition-all duration-700"></div>

                <div class="relative z-10 p-10 lg:p-16">
                    @if(session('success'))
                        <div class="mb-8 p-6 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 backdrop-blur-xl flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="text-emerald-400 font-bold uppercase tracking-widest text-xs">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-8 p-6 rounded-2xl bg-rose-500/10 border border-rose-500/20 backdrop-blur-xl flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-rose-500/20 flex items-center justify-center text-rose-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </div>
                            <span class="text-rose-400 font-bold uppercase tracking-widest text-xs">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.doctors.store') }}" class="space-y-12">
                        @csrf

                        <!-- Personal Info Section -->
                        <div class="space-y-8">
                            <div class="flex items-center gap-4 border-l-4 border-teal-500 pl-6">
                                <div>
                                    <h3 class="text-2xl font-black text-white tracking-tight">Personal Information</h3>
                                    <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Basic identification and access</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <label for="name" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 pl-1">Full Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                                           class="block w-full px-6 py-4 bg-slate-900/50 border border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-all shadow-inner">
                                    @error('name') <span class="text-rose-500 text-[10px] font-bold mt-2 block pl-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 pl-1">Clinical Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                                           class="block w-full px-6 py-4 bg-slate-900/50 border border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-all shadow-inner">
                                    @error('email') <span class="text-rose-500 text-[10px] font-bold mt-2 block pl-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="password" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 pl-1">Temporary Security Key</label>
                                    <input type="password" name="password" id="password" required 
                                           class="block w-full px-6 py-4 bg-slate-900/50 border border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-all shadow-inner" placeholder="••••••••">
                                    @error('password') <span class="text-rose-500 text-[10px] font-bold mt-2 block pl-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 pl-1">Verify Security Key</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" required 
                                           class="block w-full px-6 py-4 bg-slate-900/50 border border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-all shadow-inner" placeholder="••••••••">
                                </div>
                            </div>
                        </div>

                        <!-- Professional Info Section -->
                        <div class="space-y-8">
                            <div class="flex items-center gap-4 border-l-4 border-blue-500 pl-6">
                                <div>
                                    <h3 class="text-2xl font-black text-white tracking-tight">Professional Details</h3>
                                    <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Medical specialization and experience</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <label for="specialization" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 pl-1">Medical Specialty</label>
                                    <input type="text" name="specialization" id="specialization" value="{{ old('specialization') }}" required placeholder="e.g. Cardiologist"
                                           class="block w-full px-6 py-4 bg-slate-900/50 border border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all shadow-inner">
                                    @error('specialization') <span class="text-rose-500 text-[10px] font-bold mt-2 block pl-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="qualification" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 pl-1">Academic Qualification</label>
                                    <input type="text" name="qualification" id="qualification" value="{{ old('qualification') }}" placeholder="e.g. MBBS, FCPS"
                                           class="block w-full px-6 py-4 bg-slate-900/50 border border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all shadow-inner">
                                    @error('qualification') <span class="text-rose-500 text-[10px] font-bold mt-2 block pl-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="experience_years" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 pl-1">Experience (Years)</label>
                                    <input type="number" name="experience_years" id="experience_years" value="{{ old('experience_years') }}" min="0"
                                           class="block w-full px-6 py-4 bg-slate-900/50 border border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all shadow-inner">
                                    @error('experience_years') <span class="text-rose-500 text-[10px] font-bold mt-2 block pl-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="consultation_fee" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 pl-1">Consultation Fee (Global)</label>
                                    <input type="number" name="consultation_fee" id="consultation_fee" value="{{ old('consultation_fee') }}" min="0" step="0.01"
                                           class="block w-full px-6 py-4 bg-slate-900/50 border border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all shadow-inner">
                                    @error('consultation_fee') <span class="text-rose-500 text-[10px] font-bold mt-2 block pl-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Branch Assignment Section -->
                        <div class="space-y-8">
                            <div class="flex items-center gap-4 border-l-4 border-purple-500 pl-6">
                                <div>
                                    <h3 class="text-2xl font-black text-white tracking-tight">Facility Distribution</h3>
                                    <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Assign doctor to medical units</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($branches as $branch)
                                    <label class="relative flex items-center justify-between p-6 bg-slate-900/20 border border-slate-700/30 rounded-3xl cursor-pointer hover:bg-slate-900/40 transition-all group/branch">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-400 group-hover/branch:bg-purple-500 group-hover/branch:text-white transition-all">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                            </div>
                                            <div>
                                                <span class="block text-sm font-black text-white uppercase tracking-wider">{{ $branch->name }}</span>
                                                <span class="block text-[10px] text-slate-500 font-bold mt-1 max-w-[200px] truncate">{{ $branch->address }}</span>
                                            </div>
                                        </div>
                                        <input name="branches[]" value="{{ $branch->id }}" type="checkbox" 
                                               class="w-6 h-6 rounded-xl border-slate-700 bg-slate-900 text-teal-500 focus:ring-teal-500/20 focus:ring-offset-0 transition-all cursor-pointer"
                                               {{ (is_array(old('branches')) && in_array($branch->id, old('branches'))) ? 'checked' : '' }}>
                                    </label>
                                @endforeach
                            </div>
                            @error('branches') <span class="text-rose-500 text-[10px] font-bold mt-2 block pl-1 leading-relaxed">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-between pt-12 border-t border-white/5">
                            <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-white text-xs font-black uppercase tracking-[0.3em] transition-colors">Abort Process</a>
                            <button type="submit" class="h-16 px-10 bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-400 hover:to-blue-500 text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-2xl shadow-teal-500/20 transition-all hover:-translate-y-1 active:scale-95">
                                Establish Practitioner Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
