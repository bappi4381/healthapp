<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('System Administration') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">
            <!-- Systems Stats -->
             <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 overflow-hidden shadow-lg sm:rounded-xl p-6 text-white border border-gray-700">
                    <div class="text-sm font-medium text-gray-400">Total Users</div>
                    <div class="mt-1 text-3xl font-bold">3,500</div>
                </div>
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 overflow-hidden shadow-lg sm:rounded-xl p-6 text-white border border-gray-700">
                    <div class="text-sm font-medium text-gray-400">Doctors</div>
                    <div class="mt-1 text-3xl font-bold">120</div>
                </div>
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 overflow-hidden shadow-lg sm:rounded-xl p-6 text-white border border-gray-700">
                    <div class="text-sm font-medium text-gray-400">System Revenue</div>
                    <div class="mt-1 text-3xl font-bold text-green-400">$120k</div>
                </div>
                <div class="bg-gradient-to-br from-gray-800 to-gray-900 overflow-hidden shadow-lg sm:rounded-xl p-6 relative border border-gray-700">
                    <div class="text-sm font-medium text-gray-400">Server Health</div>
                    <div class="mt-1 text-3xl font-bold text-green-500">99.9%</div>
                    <div class="absolute bottom-0 inset-x-0 bg-gray-700 h-1">
                        <div class="bg-green-500 h-1" style="width: 99.9%"></div>
                    </div>
                </div>
            </div>

            <!-- Recent Logs / Activity -->
            <div class="bg-gray-900 overflow-hidden shadow-lg sm:rounded-xl border border-gray-800">
                <div class="px-6 py-4 border-b border-gray-800 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white">System Logs</h3>
                    <button class="text-sm text-blue-400 hover:text-blue-300">Download Report</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-800">
                        <thead class="bg-gray-800">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">User</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Role</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Action</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Time</th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-900 divide-y divide-gray-800">
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">Dr. Smith</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900/50 text-green-400 border border-green-800">Doctor</span></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">Updated Patient Record #1023</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2 mins ago</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">John Doe</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-900/50 text-blue-400 border border-blue-800">Patient</span></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">Booked Appointment</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">15 mins ago</td>
                            </tr>
                             <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">Admin</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900/50 text-red-400 border border-red-800">Admin</span></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">Run System Maintenance</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1 hour ago</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
