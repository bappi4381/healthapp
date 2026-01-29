<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white tracking-tight">AI Symptom Checker</h2>
        <p class="text-slate-400 mt-1">Describe your symptoms for an AI-powered health assessment</p>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 overflow-hidden shadow-2xl rounded-3xl relative p-8">
            <!-- Decorative Glows -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            
            <form method="POST" action="{{ route('patient.symptoms.predict') }}" class="space-y-8 relative z-10">
                @csrf

                <div class="space-y-4">
                    <label class="block text-lg font-bold text-white ml-1">Step 1: Select Your Preferred Center</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($branches as $branch)
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="branch_id" value="{{ $branch->id }}" class="peer hidden" required>
                                <div class="p-6 bg-slate-800/50 border border-slate-700/50 rounded-2xl transition-all peer-checked:border-teal-500 peer-checked:bg-teal-500/10 group-hover:bg-slate-800">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-slate-700/50 flex items-center justify-center text-slate-400 group-hover:text-white transition-colors">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        </div>
                                        <div>
                                            <div class="font-bold text-white">{{ $branch->name }}</div>
                                            <div class="text-slate-400 text-xs mt-0.5">{{ Str::limit($branch->address, 30) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-4">
                    <label class="block text-lg font-bold text-white ml-1">Step 2: Describe Your Symptoms</label>
                    <div class="relative group">
                        <textarea name="symptoms" rows="6" 
                                  class="w-full bg-slate-800/50 border border-slate-700/50 rounded-2xl px-6 py-5 text-white placeholder-slate-500 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-all shadow-inner resize-none text-lg" 
                                  placeholder="E.g. I have a high fever, persistent dry cough, and mild chest pain for the last 2 days..." required></textarea>
                    </div>
                    <p class="text-slate-500 text-sm italic ml-1 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Be specific for better AI prediction accuracy.
                    </p>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-gradient-to-r from-teal-500 to-blue-500 text-white font-bold py-5 rounded-2xl shadow-xl shadow-teal-500/20 hover:shadow-teal-500/40 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3 text-lg">
                        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                        Analyze Symptoms with AI
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
