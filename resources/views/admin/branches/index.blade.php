<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Branch Management') }}
            </h2>
            <a href="{{ route('admin.branches.create') }}" class="px-4 py-2 bg-gradient-to-r from-teal-500 to-blue-600 text-white text-sm font-medium rounded-lg shadow-lg shadow-teal-500/20 hover:from-teal-600 hover:to-blue-700 transition-all">
                + Add New Branch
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
                                    <th class="p-4">Name</th>
                                    <th class="p-4">Address</th>
                                    <th class="p-4">Phone</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse($branches as $branch)
                                    <tr class="hover:bg-gray-800/50 transition-colors">
                                        <td class="p-4 font-medium text-white">{{ $branch->name }}</td>
                                        <td class="p-4 text-gray-400">{{ Str::limit($branch->address, 50) }}</td>
                                        <td class="p-4 text-gray-400">{{ $branch->phone }}</td>
                                        <td class="p-4">
                                            @if($branch->is_active)
                                                <span class="px-2 py-1 text-xs font-bold bg-green-500/10 text-green-400 rounded-full border border-green-500/20">Active</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-bold bg-red-500/10 text-red-400 rounded-full border border-red-500/20">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-right space-x-2">
                                            <a href="{{ route('admin.branches.edit', $branch) }}" class="text-blue-400 hover:text-blue-300 font-medium text-sm">Edit</a>
                                            <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this branch?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-400 hover:text-red-300 font-medium text-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-8 text-center text-gray-500">
                                            No branches found. <a href="{{ route('admin.branches.create') }}" class="text-teal-400 hover:underline">Create one now</a>.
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
