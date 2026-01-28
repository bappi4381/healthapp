<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Branch') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-white max-w-2xl">
                    
                    <form method="POST" action="{{ route('admin.branches.update', $branch) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-400">Branch Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $branch->name) }}" required 
                                   class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                            @error('name') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-400">Address</label>
                            <textarea name="address" id="address" rows="3"
                                      class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">{{ old('address', $branch->address) }}</textarea>
                            @error('address') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-400">Phone Number</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $branch->phone) }}" 
                                   class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                            @error('phone') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Is Active -->
                        <div class="flex items-center">
                            <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $branch->is_active) ? 'checked' : '' }}
                                   class="focus:ring-teal-500 h-5 w-5 text-teal-600 border-gray-600 rounded bg-gray-900">
                            <label for="is_active" class="ml-3 block text-sm font-medium text-gray-400">
                                Active Status
                            </label>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-800">
                             <a href="{{ route('admin.branches.index') }}" class="text-gray-400 hover:text-white mr-4 transition-colors">Cancel</a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-all shadow-lg shadow-teal-500/20">
                                Update Branch
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
