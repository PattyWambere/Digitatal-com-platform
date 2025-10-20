<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Leader
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="text-2xl font-bold mb-4">Edit Leader: {{ $leader->full_name }}</h1>
                    
                    <!-- Current Location Info -->
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <h3 class="font-semibold text-blue-900 mb-2">Current Location</h3>
                        <p class="text-blue-800">
                            <strong>Level:</strong> {{ ucfirst($leader->level) }} Leader
                            @if($leader->level == 'village')
                                @php
                                    $village = \App\Models\Village::find($leader->level_id);
                                @endphp
                                @if($village)
                                    <br><strong>Village:</strong> {{ $village->village }}
                                    <br><strong>Cell:</strong> {{ $village->cell->cell ?? 'Unknown' }}
                                    <br><strong>Sector:</strong> {{ $village->cell->sector->sector ?? 'Unknown' }}
                                    <br><strong>District:</strong> {{ $village->cell->sector->district->district ?? 'Unknown' }}
                                @else
                                    <br><em>Location information not available</em>
                                @endif
                            @elseif($leader->level == 'cell')
                                @php
                                    $cell = \App\Models\Cell::find($leader->level_id);
                                @endphp
                                @if($cell)
                                    <br><strong>Cell:</strong> {{ $cell->cell }}
                                    <br><strong>Sector:</strong> {{ $cell->sector->sector ?? 'Unknown' }}
                                    <br><strong>District:</strong> {{ $cell->sector->district->district ?? 'Unknown' }}
                                @else
                                    <br><em>Location information not available</em>
                                @endif
                            @elseif($leader->level == 'sector')
                                @php
                                    $sector = \App\Models\Sector::find($leader->level_id);
                                @endphp
                                @if($sector)
                                    <br><strong>Sector:</strong> {{ $sector->sector }}
                                    <br><strong>District:</strong> {{ $sector->district->district ?? 'Unknown' }}
                                @else
                                    <br><em>Location information not available</em>
                                @endif
                            @elseif($leader->level == 'district')
                                @php
                                    $district = \App\Models\District::find($leader->level_id);
                                @endphp
                                @if($district)
                                    <br><strong>District:</strong> {{ $district->district }}
                                @else
                                    <br><em>Location information not available</em>
                                @endif
                            @endif
                        </p>
                    </div>
                    
                    <form method="POST" action="{{ route('leader-management.update', $leader) }}" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="full_name" 
                                       name="full_name" 
                                       value="{{ old('full_name', $leader->full_name) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('full_name') border-red-500 @enderror"
                                       required>
                                @error('full_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone Number <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', $leader->phone) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                                       required>
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Level Selection -->
                        <div>
                            <label for="level" class="block text-sm font-medium text-gray-700 mb-2">
                                Leader Level <span class="text-red-500">*</span>
                            </label>
                            <select id="level" 
                                    name="level" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('level') border-red-500 @enderror"
                                    required>
                                <option value="">Select Level</option>
                                <option value="district" {{ old('level', $leader->level) == 'district' ? 'selected' : '' }}>District</option>
                                <option value="sector" {{ old('level', $leader->level) == 'sector' ? 'selected' : '' }}>Sector</option>
                                <option value="cell" {{ old('level', $leader->level) == 'cell' ? 'selected' : '' }}>Cell</option>
                                <option value="village" {{ old('level', $leader->level) == 'village' ? 'selected' : '' }}>Village</option>
                            </select>
                            @error('level')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location Selection -->
                        <div id="location-fields" class="space-y-4">
                            <!-- District Selection -->
                            <div id="district-field">
                                <label for="district_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    District <span class="text-red-500">*</span>
                                </label>
                                <select id="district_id" 
                                        name="district_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('district_id') border-red-500 @enderror"
                                        required>
                                    <option value="">Select District</option>
                                    @foreach($locationData['districts'] as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id', $leader->district_id) == $district->id ? 'selected' : '' }}>
                                            {{ $district->district }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('district_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Sector Selection -->
                            <div id="sector-field" style="display: none;">
                                <label for="sector_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Sector <span class="text-red-500">*</span>
                                </label>
                                <select id="sector_id" 
                                        name="sector_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('sector_id') border-red-500 @enderror">
                                    <option value="">Select Sector</option>
                                </select>
                                @error('sector_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cell Selection -->
                            <div id="cell-field" style="display: none;">
                                <label for="cell_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Cell <span class="text-red-500">*</span>
                                </label>
                                <select id="cell_id" 
                                        name="cell_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('cell_id') border-red-500 @enderror">
                                    <option value="">Select Cell</option>
                                </select>
                                @error('cell_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Village Selection -->
                            <div id="village-field" style="display: none;">
                                <label for="village_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Village <span class="text-red-500">*</span>
                                </label>
                                <select id="village_id" 
                                        name="village_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('village_id') border-red-500 @enderror">
                                    <option value="">Select Village</option>
                                </select>
                                @error('village_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-4 pt-6 border-t">
                            <a href="{{ route('leader-management.index') }}" 
                               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                                Update Leader
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const levelSelect = document.getElementById('level');
        const districtField = document.getElementById('district-field');
        const sectorField = document.getElementById('sector-field');
        const cellField = document.getElementById('cell-field');
        const villageField = document.getElementById('village-field');
        
        const districtSelect = document.getElementById('district_id');
        const sectorSelect = document.getElementById('sector_id');
        const cellSelect = document.getElementById('cell_id');
        const villageSelect = document.getElementById('village_id');

        // Show/hide fields based on level selection
        function updateFieldVisibility() {
            const level = levelSelect.value;
            
            // Hide all fields first
            sectorField.style.display = 'none';
            cellField.style.display = 'none';
            villageField.style.display = 'none';
            
            // Show relevant fields based on level
            if (level === 'sector' || level === 'cell' || level === 'village') {
                sectorField.style.display = 'block';
            }
            if (level === 'cell' || level === 'village') {
                cellField.style.display = 'block';
            }
            if (level === 'village') {
                villageField.style.display = 'block';
            }
        }

        // Load sectors when district changes
        districtSelect.addEventListener('change', function() {
            const districtId = this.value;
            if (districtId) {
                fetch(`/locations/sectors/${districtId}`)
                    .then(response => response.json())
                    .then(data => {
                        sectorSelect.innerHTML = '<option value="">Select Sector</option>';
                        data.forEach(sector => {
                            sectorSelect.innerHTML += `<option value="${sector.id}">${sector.sector}</option>`;
                        });
                    })
                    .catch(error => {
                        console.error('Error loading sectors:', error);
                        sectorSelect.innerHTML = '<option value="">Error loading sectors</option>';
                    });
            }
        });

        // Load cells when sector changes
        sectorSelect.addEventListener('change', function() {
            const sectorId = this.value;
            if (sectorId) {
                fetch(`/locations/cells/${sectorId}`)
                    .then(response => response.json())
                    .then(data => {
                        cellSelect.innerHTML = '<option value="">Select Cell</option>';
                        data.forEach(cell => {
                            cellSelect.innerHTML += `<option value="${cell.id}">${cell.cell}</option>`;
                        });
                    })
                    .catch(error => {
                        console.error('Error loading cells:', error);
                        cellSelect.innerHTML = '<option value="">Error loading cells</option>';
                    });
            }
        });

        // Load villages when cell changes
        cellSelect.addEventListener('change', function() {
            const cellId = this.value;
            if (cellId) {
                fetch(`/locations/villages/${cellId}`)
                    .then(response => response.json())
                    .then(data => {
                        villageSelect.innerHTML = '<option value="">Select Village</option>';
                        data.forEach(village => {
                            villageSelect.innerHTML += `<option value="${village.id}">${village.village}</option>`;
                        });
                    })
                    .catch(error => {
                        console.error('Error loading villages:', error);
                        villageSelect.innerHTML = '<option value="">Error loading villages</option>';
                    });
            }
        });

        // Initialize field visibility
        levelSelect.addEventListener('change', updateFieldVisibility);
        updateFieldVisibility();
        
        // Pre-populate current location data if available
        function populateCurrentLocation() {
            const currentLevel = '{{ $leader->level }}';
            const currentDistrictId = '{{ $leader->district_id ?? "" }}';
            const currentSectorId = '{{ $leader->sector_id ?? "" }}';
            const currentCellId = '{{ $leader->cell_id ?? "" }}';
            const currentVillageId = '{{ $leader->village_id ?? "" }}';
            
            // Set current district if available
            if (currentDistrictId && districtSelect.value !== currentDistrictId) {
                districtSelect.value = currentDistrictId;
                // Trigger sector load
                districtSelect.dispatchEvent(new Event('change'));
            }
            
            // Set current sector after sectors are loaded
            setTimeout(() => {
                if (currentSectorId && sectorSelect.value !== currentSectorId) {
                    sectorSelect.value = currentSectorId;
                    // Trigger cell load
                    sectorSelect.dispatchEvent(new Event('change'));
                }
            }, 500);
            
            // Set current cell after cells are loaded
            setTimeout(() => {
                if (currentCellId && cellSelect.value !== currentCellId) {
                    cellSelect.value = currentCellId;
                    // Trigger village load
                    cellSelect.dispatchEvent(new Event('change'));
                }
            }, 1000);
            
            // Set current village after villages are loaded
            setTimeout(() => {
                if (currentVillageId && villageSelect.value !== currentVillageId) {
                    villageSelect.value = currentVillageId;
                }
            }, 1500);
        }
        
        // Populate current location after page loads
        populateCurrentLocation();
    });
    </script>
</x-app-layout> 