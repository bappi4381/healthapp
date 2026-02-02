<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Doctor Management') }}
            </h2>
            <a href="{{ route('admin.doctors.create') }}" class="px-4 py-2 bg-gradient-to-r from-teal-500 to-blue-600 text-white text-sm font-medium rounded-lg shadow-lg shadow-teal-500/20 hover:from-teal-600 hover:to-blue-700 transition-all">
                + Add New Doctor
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-white">
                    
                    @if(session('success'))
                        <div class="mb-4 bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                                    <th class="p-4">Doctor Name</th>
                                    <th class="p-4">Specialization</th>
                                    <th class="p-4">Branches</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse($doctors as $doctor)
                                    <tr class="hover:bg-gray-800/50 transition-colors">
                                        <td class="p-4">
                                            <div class="flex items-center gap-3">
                                                <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-blue-600 to-purple-600 p-[2px]">
                                                    <div class="h-full w-full rounded-full bg-[#0f172a] flex items-center justify-center text-xs font-bold">
                                                        {{ strtoupper(substr($doctor->user->name, 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div class="font-medium text-white">{{ $doctor->user->name }}</div>
                                            </div>
                                            <div class="text-xs text-gray-500 ml-11">{{ $doctor->user->email }}</div>
                                        </td>
                                        <td class="p-4 text-gray-400">{{ $doctor->specialization }} <br> <span class="text-xs text-gray-600">{{ $doctor->qualification }}</span></td>
                                        <td class="p-4 text-gray-400">
                                            @foreach($doctor->branches as $branch)
                                                <span class="inline-block bg-gray-700/50 rounded px-2 py-0.5 text-xs mb-1">{{ $branch->name }}</span>
                                            @endforeach
                                        </td>
                                        <td class="p-4">
                                            @if($doctor->status)
                                                <span class="px-2 py-1 text-xs font-bold bg-green-500/10 text-green-400 rounded-full border border-green-500/20">Active</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-bold bg-red-500/10 text-red-400 rounded-full border border-red-500/20">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-right space-x-3">
                                            <a href="{{ route('admin.doctors.edit', $doctor) }}" class="text-teal-500 hover:text-teal-400 font-bold text-xs uppercase tracking-widest border border-teal-500/20 px-3 py-1.5 rounded-lg bg-teal-500/5 transition-all">Edit</a>
                                            <a href="{{ route('admin.doctors.schedule', $doctor) }}" class="text-amber-500 hover:text-amber-400 font-bold text-xs uppercase tracking-widest border border-amber-500/20 px-3 py-1.5 rounded-lg bg-amber-500/5 transition-all">Schedule</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-8 text-center text-gray-500">
                                            No doctors found. <a href="{{ route('admin.doctors.create') }}" class="text-teal-400 hover:underline">Create one now</a>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
