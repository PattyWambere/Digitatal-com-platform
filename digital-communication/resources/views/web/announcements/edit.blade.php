<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Announcement') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('announcements.update', $announcement) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $announcement->title)" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Date and Time -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="date" :value="__('Date')" />
                                <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', $announcement->date)" required />
                                <x-input-error :messages="$errors->get('date')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="time" :value="__('Time')" />
                                <x-text-input id="time" name="time" type="time" class="mt-1 block w-full" :value="old('time', $announcement->time)" required />
                                <x-input-error :messages="$errors->get('time')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Location -->
                        <div>
                            <x-input-label for="location" :value="__('Location')" />
                            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $announcement->location)" placeholder="e.g., Community Hall, Village Square" required />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <!-- Details -->
                        <div>
                            <x-input-label for="details" :value="__('Details')" />
                            <textarea id="details" name="details" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('details', $announcement->details) }}</textarea>
                            <x-input-error :messages="$errors->get('details')" class="mt-2" />
                        </div>

                        <!-- Helpline -->
                        <div>
                            <x-input-label for="helpline" :value="__('Helpline (Optional)')" />
                            <x-text-input id="helpline" name="helpline" type="text" class="mt-1 block w-full" :value="old('helpline', $announcement->helpline)" placeholder="e.g., 0788123456" />
                            <x-input-error :messages="$errors->get('helpline')" class="mt-2" />
                        </div>

                        <!-- Current Jurisdiction Info -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-sm font-medium text-blue-800 mb-2">Current Announcement Scope</h3>
                            <p class="text-sm text-blue-700">
                                This announcement is currently visible to residents under your jurisdiction:
                                <strong>{{ session('leader_level') }} level</strong>
                            </p>
                            <p class="text-xs text-blue-600 mt-2">
                                Note: The jurisdiction scope cannot be changed after creation.
                            </p>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end mt-6 space-x-4">
                            <a href="{{ route('announcements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Announcement') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 