<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Doctor Workspace') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">
             <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Stat Card 1 -->
                <div class="bg-gray-900 overflow-hidden shadow-lg sm:rounded-xl p-6 border border-gray-800">
                    <div class="text-sm font-medium text-gray-400 truncate">Total Patients</div>
                    <div class="mt-1 text-3xl font-bold text-white">1,234</div>
                </div>
                 <!-- Stat Card 2 -->
                <div class="bg-gray-900 overflow-hidden shadow-lg sm:rounded-xl p-6 border border-gray-800">
                    <div class="text-sm font-medium text-gray-400 truncate">Today's Appointments</div>
                    <div class="mt-1 text-3xl font-bold text-teal-400">8</div>
                </div>
                 <!-- Stat Card 3 -->
                <div class="bg-gray-900 overflow-hidden shadow-lg sm:rounded-xl p-6 border border-gray-800">
                    <div class="text-sm font-medium text-gray-400 truncate">Pending Reports</div>
                    <div class="mt-1 text-3xl font-bold text-orange-500">3</div>
                </div>
                <!-- Stat Card 4 -->
                 <div class="bg-gray-900 overflow-hidden shadow-lg sm:rounded-xl p-6 border border-gray-800">
                    <div class="text-sm font-medium text-gray-400 truncate">Average Rating</div>
                    <div class="mt-1 text-3xl font-bold text-yellow-500">4.9</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-gray-900 overflow-hidden shadow-lg sm:rounded-xl border border-gray-800">
                     <div class="p-6">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center justify-between">
                            <span>Upcoming Appointments</span>
                            <span class="text-sm text-teal-400 cursor-pointer hover:underline">View All</span>
                        </h3>
                        <ul class="divide-y divide-gray-800">
                            @foreach([1, 2, 3] as $i)
                            <li class="py-4 flex items-center justify-between hover:bg-gray-800/50 rounded-lg px-2 transition-colors">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-gray-700 flex items-center justify-center text-gray-300 font-bold">
                                        P{{$i}}
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-white">Patient Name {{$i}}</p>
                                        <p class="text-sm text-gray-400">10:{{30 + ($i * 15)}} AM - General Checkup</p>
                                    </div>
                                </div>
                                <button class="text-xs text-teal-400 font-medium hover:text-teal-300 border border-teal-500/30 px-3 py-1 rounded-full">View</button>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="bg-gray-900 overflow-hidden shadow-lg sm:rounded-xl border border-gray-800">
                    <div class="p-6 text-white">
                         <h3 class="text-lg font-bold text-white mb-4">Quick Actions</h3>
                         <div class="grid grid-cols-2 gap-4">
                            <button class="p-4 border-2 border-dashed border-gray-700 bg-gray-800/20 rounded-xl text-center hover:border-teal-500 hover:text-teal-400 hover:bg-gray-800 transition-all">
                                <span class="block text-2xl mb-1 text-gray-300 group-hover:text-white">+</span>
                                <span class="text-sm font-medium text-gray-400">New Record</span>
                            </button>
                            <button class="p-4 border-2 border-dashed border-gray-700 bg-gray-800/20 rounded-xl text-center hover:border-teal-500 hover:text-teal-400 hover:bg-gray-800 transition-all">
                                <span class="block text-2xl mb-1">📝</span>
                                <span class="text-sm font-medium text-gray-400">Write Prescription</span>
                            </button>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
