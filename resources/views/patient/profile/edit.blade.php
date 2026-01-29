<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">Complete Your Profile</h2>
                <p class="text-slate-400 mt-1">Please provide your health information to continue</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('warning'))
            <div class="mb-6 p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center gap-3 text-amber-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <p class="text-sm font-medium">{{ session('warning') }}</p>
            </div>
        @endif

        <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 overflow-hidden shadow-2xl rounded-3xl relative">
            <!-- Decorative Glows -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2 pointer-events-none"></div>

            <form method="POST" action="{{ route('patient.profile.update') }}" class="p-8 space-y-8 relative z-10">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-300 ml-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                               class="w-full bg-slate-800/50 border border-slate-700/50 rounded-2xl px-5 py-4 text-white placeholder-slate-500 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-inner" required>
                        @error('name') <p class="text-red-400 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Phone -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-300 ml-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}" 
                               class="w-full bg-slate-800/50 border border-slate-700/50 rounded-2xl px-5 py-4 text-white placeholder-slate-500 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-inner" placeholder="+880..." required>
                        @error('phone') <p class="text-red-400 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Date of Birth -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-300 ml-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth) }}" 
                               class="w-full bg-slate-800/50 border border-slate-700/50 rounded-2xl px-5 py-4 text-white placeholder-slate-500 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-inner" required>
                        @error('date_of_birth') <p class="text-red-400 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Gender -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-300 ml-1">Gender</label>
                        <select name="gender" class="w-full bg-slate-800/50 border border-slate-700/50 rounded-2xl px-5 py-4 text-white focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-inner appearance-none" required>
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender', $patient->gender) == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $patient->gender) == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender', $patient->gender) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender') <p class="text-red-400 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Blood Group -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-300 ml-1">Blood Group</label>
                        <input type="text" name="blood_group" value="{{ old('blood_group', $patient->blood_group) }}" 
                               class="w-full bg-slate-800/50 border border-slate-700/50 rounded-2xl px-5 py-4 text-white placeholder-slate-500 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-inner" placeholder="O+, A-, etc." required>
                        @error('blood_group') <p class="text-red-400 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Address -->
                    <div class="space-y-2 md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-300 ml-1">Full Address</label>
                        <textarea name="address" rows="3" 
                                  class="w-full bg-slate-800/50 border border-slate-700/50 rounded-2xl px-5 py-4 text-white placeholder-slate-500 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-inner resize-none" required>{{ old('address', $patient->address) }}</textarea>
                        @error('address') <p class="text-red-400 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-700/50 flex justify-end items-center gap-4">
                    <button type="submit" class="bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-bold py-4 px-10 rounded-2xl shadow-lg shadow-teal-500/20 hover:shadow-teal-500/40 hover:-translate-y-0.5 transition-all duration-300">
                        Complete Registration
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
