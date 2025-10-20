<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create New Leader') }}
            </h2>
            <a href="{{ route('leader-management.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                {{ __('Back to Leaders') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('leader-management.store') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Leader Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Leader Information') }}</h3>
                            
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-700">{{ __('Full Name') }}</label>
                                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('full_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('Phone Number (Username)') }}</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="+250788123456">
                                <p class="mt-1 text-sm text-gray-500">{{ __('This will be used as the username for login') }}</p>
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Leader Level and Location -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Position and Location') }}</h3>
                            
                            <div>
                                <label for="level" class="block text-sm font-medium text-gray-700">{{ __('Leader Level') }}</label>
                                <select name="level" id="level" required onchange="updateLocationFields()"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('Select Level') }}</option>
                                    <option value="district" {{ old('level') === 'district' ? 'selected' : '' }}>{{ __('District Leader') }}</option>
                                    <option value="sector" {{ old('level') === 'sector' ? 'selected' : '' }}>{{ __('Sector Leader') }}</option>
                                    <option value="cell" {{ old('level') === 'cell' ? 'selected' : '' }}>{{ __('Cell Leader') }}</option>
                                    <option value="village" {{ old('level') === 'village' ? 'selected' : '' }}>{{ __('Village Leader') }}</option>
                                </select>
                                @error('level')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- District Selection (always required) -->
                            <div>
                                <label for="district_id" class="block text-sm font-medium text-gray-700">{{ __('District') }}</label>
                                <select name="district_id" id="district_id" required onchange="updateSectors()"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('Select District') }}</option>
                                    @foreach($locationData['districts'] as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                            {{ $district->district }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('district_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Sector Selection -->
                            <div id="sector_field" class="hidden">
                                <label for="sector_id" class="block text-sm font-medium text-gray-700">{{ __('Sector') }}</label>
                                <select name="sector_id" id="sector_id" onchange="updateCells()"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('Select Sector') }}</option>
                                </select>
                                @error('sector_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Cell Selection -->
                            <div id="cell_field" class="hidden">
                                <label for="cell_id" class="block text-sm font-medium text-gray-700">{{ __('Cell') }}</label>
                                <select name="cell_id" id="cell_id" onchange="updateVillages()"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('Select Cell') }}</option>
                                </select>
                                @error('cell_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Village Selection -->
                            <div id="village_field" class="hidden">
                                <label for="village_id" class="block text-sm font-medium text-gray-700">{{ __('Village') }}</label>
                                <select name="village_id" id="village_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">{{ __('Select Village') }}</option>
                                </select>
                                @error('village_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Default Password Notice -->
                        <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">{{ __('Default Password') }}</h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <p>{{ __('The new leader will be created with the default password:') }} <strong>password123</strong></p>
                                        <p class="mt-1">{{ __('They can change this password after their first login.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('leader-management.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Create Leader') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const locationData = @json($locationData);
        
        function updateLocationFields() {
            const level = document.getElementById('level').value;
            const sectorField = document.getElementById('sector_field');
            const cellField = document.getElementById('cell_field');
            const villageField = document.getElementById('village_field');
            
            sectorField.classList.add('hidden');
            cellField.classList.add('hidden');
            villageField.classList.add('hidden');
            
            if (level === 'sector' || level === 'cell' || level === 'village') {
                sectorField.classList.remove('hidden');
            }
            if (level === 'cell' || level === 'village') {
                cellField.classList.remove('hidden');
            }
            if (level === 'village') {
                villageField.classList.remove('hidden');
            }
            
            if (document.getElementById('district_id').value) {
                updateSectors();
            }
        }
        
        function updateSectors() {
            const districtId = document.getElementById('district_id').value;
            const sectorSelect = document.getElementById('sector_id');
            const level = document.getElementById('level').value;
            
            sectorSelect.innerHTML = '<option value="">{{ __("Select Sector") }}</option>';
            
            if (districtId && (level === 'sector' || level === 'cell' || level === 'village')) {
                const sectors = locationData.sectors.filter(sector => sector.district_id === districtId);
                sectors.forEach(sector => {
                    const option = document.createElement('option');
                    option.value = sector.id;
                    option.textContent = sector.sector;
                    sectorSelect.appendChild(option);
                });
                
                if (level === 'cell' || level === 'village') {
                    updateCells();
                }
            }
        }
        
        function updateCells() {
            const sectorId = document.getElementById('sector_id').value;
            const cellSelect = document.getElementById('cell_id');
            const level = document.getElementById('level').value;
            
            cellSelect.innerHTML = '<option value="">{{ __("Select Cell") }}</option>';
            
            if (sectorId && (level === 'cell' || level === 'village')) {
                const cells = locationData.cells.filter(cell => cell.sector_id === sectorId);
                cells.forEach(cell => {
                    const option = document.createElement('option');
                    option.value = cell.id;
                    option.textContent = cell.cell;
                    cellSelect.appendChild(option);
                });
                
                if (level === 'village') {
                    updateVillages();
                }
            }
        }
        
        function updateVillages() {
            const cellId = document.getElementById('cell_id').value;
            const villageSelect = document.getElementById('village_id');
            const level = document.getElementById('level').value;
            
            villageSelect.innerHTML = '<option value="">{{ __("Select Village") }}</option>';
            
            if (cellId && level === 'village') {
                const villages = locationData.villages.filter(village => village.cell_id === cellId);
                villages.forEach(village => {
                    const option = document.createElement('option');
                    option.value = village.id;
                    option.textContent = village.village;
                    villageSelect.appendChild(option);
                });
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            updateLocationFields();
        });
    </script>
    @endpush
</x-app-layout>