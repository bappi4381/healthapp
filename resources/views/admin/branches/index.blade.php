<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-white leading-tight flex items-center gap-3">
                    <div class="flex flex-col">
                        <span>{{ __('Branch Management') }}</span>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-slate-400 text-xs font-normal">Manage your clinic network</span>
                            <span class="w-1 h-1 rounded-full bg-slate-600"></span>
                            <span class="text-teal-400 text-xs font-bold px-2 py-0.5 bg-teal-400/10 rounded-full">{{ $branches->count() }} Total</span>
                        </div>
                    </div>
                </h2>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center bg-slate-800/50 border border-slate-700/50 rounded-xl px-3 py-2 focus-within:border-teal-500/50 transition-all">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Search branches..." class="bg-transparent border-none text-xs text-slate-300 placeholder-slate-500 focus:ring-0 w-48">
                </div>
                <a href="{{ route('admin.branches.create') }}" 
                   class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-400 hover:to-blue-500 text-white text-sm font-bold rounded-xl shadow-lg shadow-teal-500/30 transition-all transform hover:-translate-y-0.5 hover:shadow-teal-500/40 group">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    New Branch
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 relative min-h-[600px]">
        <!-- Background Glows -->
        <div class="absolute top-20 right-0 w-96 h-96 bg-teal-500/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-20 left-0 w-96 h-96 bg-blue-500/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                     class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-2xl flex items-center justify-between shadow-lg shadow-emerald-500/10 backdrop-blur-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-emerald-400/50 hover:text-emerald-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 overflow-hidden shadow-2xl sm:rounded-2xl relative">
                <!-- Top Progress Bar Decoration -->
                <div class="absolute top-0 left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-teal-500/50 to-transparent"></div>

                <div class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-800/40 border-b border-slate-700/50 text-slate-400 text-[11px] uppercase tracking-[0.1em] font-bold">
                                    <th class="px-8 py-5">Branch Identity</th>
                                    <th class="px-6 py-5">Contact Hub</th>
                                    <th class="px-6 py-5 text-center">Resources</th>
                                    <th class="px-6 py-5">Availability</th>
                                    <th class="px-8 py-5 text-right">Operations</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/50">
                                @forelse($branches as $branch)
                                    <tr class="hover:bg-teal-500/[0.02] transition-all group/row">
                                        <td class="px-8 py-5">
                                            <div class="flex items-center gap-4">
                                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500/10 to-blue-500/10 flex items-center justify-center text-indigo-400 border border-indigo-500/10 group-hover/row:border-teal-500/30 group-hover/row:shadow-[0_0_15px_-5px_rgba(45,212,191,0.2)] transition-all">
                                                    <span class="font-bold text-xl">{{ strtoupper(substr($branch->name, 0, 1)) }}</span>
                                                </div>
                                                <div class="flex flex-col">
                                                    <div class="font-bold text-[15px] text-white group-hover/row:text-teal-400 transition-colors">{{ $branch->name }}</div>
                                                    <div class="text-[10px] text-slate-500 font-mono tracking-wider mt-0.5">UID: B-{{ str_pad($branch->id, 4, '0', STR_PAD_LEFT) }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="space-y-1.5">
                                                <div class="flex items-center gap-2.5 text-xs text-slate-300">
                                                    <div class="w-5 h-5 rounded-md bg-slate-800 flex items-center justify-center">
                                                        <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                    </div>
                                                    {{ Str::limit($branch->address, 35) }}
                                                </div>
                                                <div class="flex items-center gap-2.5 text-xs text-slate-400 font-medium">
                                                    <div class="w-5 h-5 rounded-md bg-slate-800 flex items-center justify-center">
                                                        <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                                    </div>
                                                    {{ $branch->phone }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <div class="flex flex-col items-center justify-center gap-1.5">
                                                <div class="text-xs font-bold text-white bg-slate-800 px-3 py-1 rounded-full border border-slate-700">
                                                    {{ $branch->doctors_count ?? 0 }} <span class="text-slate-500 font-normal">Active Doctors</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            @if($branch->is_active)
                                                <span class="inline-flex items-center gap-2 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest bg-emerald-500/10 text-emerald-400 rounded-lg border border-emerald-500/20">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)] animate-pulse"></span>
                                                    Online
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-2 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest bg-slate-700/20 text-slate-500 rounded-lg border border-slate-700/30">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-600"></span>
                                                    Offline
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-5 text-right">
                                            <div class="flex items-center justify-end gap-1">
                                                <a href="{{ route('admin.branches.edit', $branch) }}" 
                                                   class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-800/50 text-slate-400 hover:text-blue-400 hover:bg-blue-400/10 hover:border hover:border-blue-400/30 transition-all transform hover:-translate-y-0.5" title="Edit Properties">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </a>
                                                <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST" class="inline-block" onsubmit="return confirm('Archive this branch? This action will hide it from the public view.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-800/50 text-slate-400 hover:text-red-400 hover:bg-red-400/10 hover:border hover:border-red-400/30 transition-all transform hover:-translate-y-0.5" title="Archive Branch">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-20 text-center">
                                            <div class="flex flex-col items-center gap-4 max-w-sm mx-auto">
                                                <div class="relative">
                                                    <div class="absolute inset-0 bg-teal-500/20 blur-2xl rounded-full"></div>
                                                    <div class="relative w-24 h-24 rounded-3xl bg-slate-800 border-2 border-slate-700/50 flex items-center justify-center text-slate-600">
                                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                    </div>
                                                </div>
                                                <div class="space-y-1">
                                                    <p class="text-xl font-bold text-white tracking-tight">No Active Branches</p>
                                                    <p class="text-slate-500 text-sm">Expand your healthcare network by adding your first location.</p>
                                                </div>
                                                <a href="{{ route('admin.branches.create') }}" class="mt-2 inline-flex items-center px-6 py-3 bg-teal-500/10 text-teal-400 font-bold rounded-2xl border border-teal-500/20 hover:bg-teal-500 hover:text-white transition-all shadow-lg shadow-teal-500/5">
                                                    Register First Branch
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(method_exists($branches, 'links'))
                        <div class="px-8 py-5 border-t border-slate-800/50 bg-slate-900/30">
                            {{ $branches->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
