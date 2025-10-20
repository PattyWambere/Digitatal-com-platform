<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold">Submit Problem Report</h1>
                        <p class="text-gray-600 mt-2">Report issues in your community to local leaders.</p>
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">
                                        {{ session('success') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Error Messages -->
                    @if($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">
                                        There were some errors with your submission:
                                    </h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <ul class="list-disc pl-5 space-y-1">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('resident.reports.store') }}" class="space-y-6">
                        @csrf

                        <!-- Report Type -->
                        <div>
                            <x-input-label for="problem_type" :value="__('Select report type')" />
                            <select id="problem_type" name="problem_type" required
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Select report type</option>
                                <option value="Domestic violence" {{ old('problem_type') == 'Domestic violence' ? 'selected' : '' }}>1. Domestic violence</option>
                                <option value="Family conflict" {{ old('problem_type') == 'Family conflict' ? 'selected' : '' }}>2. Family conflict</option>
                                <option value="Corruption" {{ old('problem_type') == 'Corruption' ? 'selected' : '' }}>3. Corruption</option>
                                <option value="Child neglect" {{ old('problem_type') == 'Child neglect' ? 'selected' : '' }}>4. Child neglect</option>
                                <option value="Other" {{ old('problem_type') == 'Other' ? 'selected' : '' }}>5. Other</option>
                            </select>
                            <x-input-error :messages="$errors->get('problem_type')" class="mt-2" />
                        </div>

                        <!-- Where? -->
                        <div>
                            <x-input-label for="location" :value="__('Where?')" />
                            <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" 
                                :value="old('location')" required 
                                placeholder="Where? (e.g. behind church)" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <!-- When does it happen? -->
                        <div>
                            <x-input-label for="time" :value="__('When does it happen?')" />
                            <select id="time" name="time" required
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">When does it happen?</option>
                                <option value="Morning" {{ old('time') == 'Morning' ? 'selected' : '' }}>1. Morning</option>
                                <option value="Afternoon" {{ old('time') == 'Afternoon' ? 'selected' : '' }}>2. Afternoon</option>
                                <option value="Night" {{ old('time') == 'Night' ? 'selected' : '' }}>3. Night</option>
                                <option value="Always" {{ old('time') == 'Always' ? 'selected' : '' }}>4. Always</option>
                            </select>
                            <x-input-error :messages="$errors->get('time')" class="mt-2" />
                        </div>

                        <!-- Village (Auto-filled from resident profile) -->
                        <div>
                            <x-input-label for="village_display" :value="__('Village')" />
                            <x-text-input id="village_display" class="block mt-1 w-full bg-gray-50" type="text" 
                                value="{{ session('resident_village_name', 'Your Village') }}" disabled />
                            <p class="text-sm text-gray-500 mt-1">Your village is automatically set from your profile.</p>
                        </div>

                        <!-- Describe what happens -->
                        <div>
                            <x-input-label for="description" :value="__('Describe what happens')" />
                            <textarea id="description" name="description" rows="4" required
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Describe what happens:">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Include your name? -->
                        <div class="flex items-center">
                            <input id="anonymous" type="checkbox" name="anonymous" value="1" 
                                {{ old('anonymous') ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <label for="anonymous" class="ml-2 text-sm text-gray-600">
                                Submit anonymously
                            </label>
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('resident.reports.index') }}" 
                                class="text-gray-600 hover:text-gray-800 px-4 py-2 rounded-lg border border-gray-300">
                                Cancel
                            </a>
                            <x-primary-button>
                                Submit Report
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 