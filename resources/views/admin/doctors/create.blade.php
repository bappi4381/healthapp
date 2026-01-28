<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Create New Doctor') }}
        </h2>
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

                    @if(session('error'))
                        <div class="mb-4 bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.doctors.store') }}" class="space-y-6">
                        @csrf

                        <!-- Personal Info Section -->
                        <div class="border-b border-gray-800 pb-6 mb-6">
                            <h3 class="text-lg font-medium text-teal-400 mb-4">Personal Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name -->
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-400">Full Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                                           class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                                    @error('name') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-400">Email Address</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                                           class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                                    @error('email') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <!-- Password -->
                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-400">Password</label>
                                    <input type="password" name="password" id="password" required 
                                           class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                                    @error('password') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-400">Confirm Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" required 
                                           class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                                </div>
                            </div>
                        </div>

                        <!-- Professional Info Section -->
                        <div class="border-b border-gray-800 pb-6 mb-6">
                            <h3 class="text-lg font-medium text-blue-400 mb-4">Professional Details</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Specialization -->
                                <div>
                                    <label for="specialization" class="block text-sm font-medium text-gray-400">Specialization</label>
                                    <input type="text" name="specialization" id="specialization" value="{{ old('specialization') }}" required placeholder="e.g. Cardiologist"
                                           class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                                    @error('specialization') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <!-- Qualification -->
                                <div>
                                    <label for="qualification" class="block text-sm font-medium text-gray-400">Qualification</label>
                                    <input type="text" name="qualification" id="qualification" value="{{ old('qualification') }}" placeholder="e.g. MBBS, FCPS"
                                           class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                                    @error('qualification') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <!-- Experience Years -->
                                <div>
                                    <label for="experience_years" class="block text-sm font-medium text-gray-400">Experience (Years)</label>
                                    <input type="number" name="experience_years" id="experience_years" value="{{ old('experience_years') }}" min="0"
                                           class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                                    @error('experience_years') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <!-- Consultation Fee -->
                                <div>
                                    <label for="consultation_fee" class="block text-sm font-medium text-gray-400">Consultation Fee</label>
                                    <input type="number" name="consultation_fee" id="consultation_fee" value="{{ old('consultation_fee') }}" min="0" step="0.01"
                                           class="mt-1 block w-full bg-gray-800 border-gray-700 rounded-md shadow-sm text-white focus:border-teal-500 focus:ring-teal-500 sm:text-sm px-4 py-2">
                                    @error('consultation_fee') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Branch Assignment Section -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-purple-400 mb-4">Assign Branches</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($branches as $branch)
                                    <div class="relative flex items-start py-4 border border-gray-700 rounded p-4 bg-gray-800 hover:bg-gray-700/50 transition-colors">
                                        <div class="min-w-0 flex-1 text-sm">
                                            <label for="branch_{{ $branch->id }}" class="font-medium text-white select-none cursor-pointer">
                                                {{ $branch->name }}
                                            </label>
                                            <p class="text-gray-500">{{ $branch->address }}</p>
                                        </div>
                                        <div class="ml-3 flex items-center h-5">
                                            <input id="branch_{{ $branch->id }}" name="branches[]" value="{{ $branch->id }}" type="checkbox" 
                                                class="focus:ring-teal-500 h-5 w-5 text-teal-600 border-gray-600 rounded bg-gray-900"
                                                {{ (is_array(old('branches')) && in_array($branch->id, old('branches'))) ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('branches') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-800">
                             <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white mr-4 transition-colors">Cancel</a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-all shadow-lg shadow-teal-500/20">
                                Create Doctor Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
