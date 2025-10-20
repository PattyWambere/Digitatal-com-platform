<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Test Leader Edit
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="text-2xl font-bold mb-4">Edit Leader: {{ $leader->full_name }}</h1>
                    
                    <!-- Debug info -->
                    <div class="mb-4 p-4 bg-gray-100 rounded">
                        <p><strong>Leader ID:</strong> {{ $leader->id }}</p>
                        <p><strong>Leader Name:</strong> {{ $leader->full_name }}</p>
                        <p><strong>Leader Level:</strong> {{ $leader->level }}</p>
                        <p><strong>Location Data:</strong> {{ isset($locationData) ? 'Available' : 'Not Available' }}</p>
                        @if(isset($locationData) && isset($locationData['districts']))
                            <p><strong>Districts Count:</strong> {{ $locationData['districts']->count() }}</p>
                        @endif
                    </div>
                    
                    <form method="POST" action="#">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" name="full_name" value="{{ $leader->full_name }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="text" name="phone" value="{{ $leader->phone }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Level</label>
                            <select name="level" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="district" {{ $leader->level == 'district' ? 'selected' : '' }}>District</option>
                                <option value="sector" {{ $leader->level == 'sector' ? 'selected' : '' }}>Sector</option>
                                <option value="cell" {{ $leader->level == 'cell' ? 'selected' : '' }}>Cell</option>
                                <option value="village" {{ $leader->level == 'village' ? 'selected' : '' }}>Village</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">District</label>
                            <select name="district_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Select District</option>
                                @if(isset($locationData) && isset($locationData['districts']))
                                    @foreach($locationData['districts'] as $district)
                                        <option value="{{ $district->id }}" {{ $leader->district_id == $district->id ? 'selected' : '' }}>
                                            {{ $district->district }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        
                        <div class="flex justify-end space-x-4">
                            <a href="#" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                Update Leader
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 