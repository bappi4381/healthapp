<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-4xl font-black text-white tracking-tight">AI Symptom Checker</h2>
                <p class="text-slate-400 mt-2">Intelligent assessment to recommend the right specialist for you.</p>
            </div>
            <a href="{{ route('patient.dashboard') }}" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2 font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 overflow-hidden shadow-2xl rounded-[2.5rem] relative p-10">
            <!-- Professional Header -->
            <div class="mb-10 text-center relative z-10">
                <div class="w-20 h-20 bg-teal-500/10 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-teal-500/20">
                    <svg class="w-10 h-10 text-teal-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                </div>
                <h3 class="text-2xl font-black text-white">How are you feeling today?</h3>
                <p class="text-slate-500 mt-2 italic px-10">"AI analysis provides a preliminary assessment and recommends the most suitable specialist based on your description."</p>
            </div>
            
            <form method="POST" action="{{ route('patient.symptoms.predict') }}" class="space-y-10 relative z-10">
                @csrf

                <!-- Step 1 -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <span class="w-8 h-8 rounded-full bg-teal-500 text-white flex items-center justify-center font-black text-sm shadow-lg shadow-teal-500/20">1</span>
                        <label class="text-xl font-black text-white">Select Diagnostic Center</label>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($branches as $branch)
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="branch_id" value="{{ $branch->id }}" class="peer hidden" required>
                                <div class="p-6 bg-white/5 border border-white/5 rounded-[2rem] transition-all peer-checked:border-teal-500/50 peer-checked:bg-teal-500/10 group-hover:bg-white/10 group-hover:scale-[1.02] active:scale-95 transform duration-300">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-400 group-hover:text-teal-400 transition-colors border border-white/5">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        </div>
                                        <div>
                                            <div class="font-black text-white text-sm tracking-tight">{{ $branch->name }}</div>
                                            <div class="text-slate-500 text-[10px] mt-1 font-bold uppercase tracking-wider">{{ Str::limit($branch->address, 25) }}</div>
                                        </div>
                                    </div>
                                    <!-- Indicator -->
                                    <div class="absolute top-4 right-4 opacity-0 peer-checked:opacity-100 transition-opacity">
                                        <div class="w-6 h-6 rounded-full bg-teal-500 flex items-center justify-center shadow-lg">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <span class="w-8 h-8 rounded-full bg-teal-500 text-white flex items-center justify-center font-black text-sm shadow-lg shadow-teal-500/20">2</span>
                        <label class="text-xl font-black text-white">Describe Your Condition</label>
                    </div>
                    <div class="relative group">
                        <textarea name="symptoms" rows="6" 
                                  class="w-full bg-white/5 border border-white/5 rounded-[2.5rem] px-8 py-8 text-white placeholder-slate-600 focus:border-teal-500/50 focus:ring-0 transition-all shadow-2xl resize-none text-lg leading-relaxed font-medium" 
                                  placeholder="Describe your symptoms in detail..."></textarea>
                        
                        <div class="absolute bottom-6 right-8 flex items-center gap-2 text-slate-600 text-[10px] font-black uppercase tracking-[0.2em] group-focus-within:text-teal-500/50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A10.003 10.003 0 0012 20.354c4.876 0 9-3.491 9-9.624V9a7.003 7.003 0 00-7-7H9a7.003 7.003 0 00-7 7v2.376c0 1.543.526 2.962 1.405 4.095m18.737-7.693l-3.974-5.07M18 9l-3.974-5.07M18 9l2 2m-2-2l-2 2m3 4v-2.1c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5V13m3 0c.83 0 1.5.67 1.5 1.5v3a1.5 1.5 0 01-1.5 1.5h-3a1.5 1.5 0 01-1.5-1.5v-3c0-.83.67-1.5 1.5-1.5m3 0h-3"></path></svg>
                            Expert AI Analysis Enabled
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="pt-6">
                    <button type="submit" class="w-full bg-gradient-to-r from-teal-500 to-blue-500 text-white font-black py-6 rounded-[2.5rem] shadow-[0_20px_50px_rgba(20,184,166,0.3)] hover:shadow-[0_20px_50px_rgba(20,184,166,0.5)] active:scale-95 transition-all duration-500 flex items-center justify-center gap-4 text-xl tracking-tighter group overflow-hidden relative">
                        <div class="absolute inset-0 bg-white/20 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000 skew-x-12"></div>
                        <svg class="w-8 h-8 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                        Initiate Health Assessment
                    </button>
                    <p class="text-center text-slate-500 text-[10px] uppercase font-black tracking-widest mt-6 opacity-50">Confidential • Secure • Powered by HealthAI</p>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
