<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Community Ideas') }}
            </h2>
            @if(session('user_type') === 'leader')
                <a href="{{ route('export.ideas') }}?{{ http_build_query(request()->all()) }}" 
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Search and Filter Section -->
                    <div class="mb-6">
                        <form method="GET" action="{{ route('ideas.index') }}" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="Search ideas...">
                                </div>

                                <div>
                                    <label for="review_status" class="block text-sm font-medium text-gray-700">Review Status</label>
                                    <select name="review_status" id="review_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Reviews</option>
                                        <option value="reviewed" {{ request('review_status') === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                        <option value="unreviewed" {{ request('review_status') === 'unreviewed' ? 'selected' : '' }}>Not Reviewed</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="date_from" class="block text-sm font-medium text-gray-700">From Date</label>
                                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="date_to" class="block text-sm font-medium text-gray-700">To Date</label>
                                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                            
                            @if(session('user_type') === 'leader')
                            <!-- Location Filters for Leaders -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @if(session('leader_level') === 'province')
                                <div>
                                    <label for="district_filter" class="block text-sm font-medium text-gray-700">Filter by District</label>
                                    <select name="district_filter" id="district_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Districts</option>
                                        @foreach($locationData['districts'] ?? [] as $district)
                                            <option value="{{ $district->id }}" {{ request('district_filter') == $district->id ? 'selected' : '' }}>
                                                {{ $district->district }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="sector_filter" class="block text-sm font-medium text-gray-700">Filter by Sector</label>
                                    <select name="sector_filter" id="sector_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Sectors</option>
                                        @foreach($locationData['sectors'] ?? [] as $sector)
                                            <option value="{{ $sector->id }}" {{ request('sector_filter') == $sector->id ? 'selected' : '' }}>
                                                {{ $sector->sector }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="cell_filter" class="block text-sm font-medium text-gray-700">Filter by Cell</label>
                                    <select name="cell_filter" id="cell_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Cells</option>
                                        @foreach($locationData['cells'] ?? [] as $cell)
                                            <option value="{{ $cell->id }}" {{ request('cell_filter') == $cell->id ? 'selected' : '' }}>
                                                {{ $cell->cell }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="village_filter" class="block text-sm font-medium text-gray-700">Filter by Village</label>
                                    <select name="village_filter" id="village_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Villages</option>
                                        @foreach($locationData['villages'] ?? [] as $village)
                                            <option value="{{ $village->id }}" {{ request('village_filter') == $village->id ? 'selected' : '' }}>
                                                {{ $village->village }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @elseif(session('leader_level') === 'district')
                                <div>
                                    <label for="sector_filter" class="block text-sm font-medium text-gray-700">Filter by Sector</label>
                                    <select name="sector_filter" id="sector_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Sectors</option>
                                        @foreach($locationData['sectors'] ?? [] as $sector)
                                            <option value="{{ $sector->id }}" {{ request('sector_filter') == $sector->id ? 'selected' : '' }}>
                                                {{ $sector->sector }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="cell_filter" class="block text-sm font-medium text-gray-700">Filter by Cell</label>
                                    <select name="cell_filter" id="cell_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Cells</option>
                                        @foreach($locationData['cells'] ?? [] as $cell)
                                            <option value="{{ $cell->id }}" data-sector="{{ $cell->sector_id }}" {{ request('cell_filter') == $cell->id ? 'selected' : '' }}>
                                                {{ $cell->cell }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="village_filter" class="block text-sm font-medium text-gray-700">Filter by Village</label>
                                    <select name="village_filter" id="village_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Villages</option>
                                        @foreach($locationData['villages'] ?? [] as $village)
                                            <option value="{{ $village->id }}" data-cell="{{ $village->cell_id }}" {{ request('village_filter') == $village->id ? 'selected' : '' }}>
                                                {{ $village->village }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @elseif(session('leader_level') === 'sector')
                                <div>
                                    <label for="cell_filter" class="block text-sm font-medium text-gray-700">Filter by Cell</label>
                                    <select name="cell_filter" id="cell_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Cells</option>
                                        @foreach($locationData['cells'] ?? [] as $cell)
                                            <option value="{{ $cell->id }}" {{ request('cell_filter') == $cell->id ? 'selected' : '' }}>
                                                {{ $cell->cell }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="village_filter" class="block text-sm font-medium text-gray-700">Filter by Village</label>
                                    <select name="village_filter" id="village_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Villages</option>
                                        @foreach($locationData['villages'] ?? [] as $village)
                                            <option value="{{ $village->id }}" data-cell="{{ $village->cell_id }}" {{ request('village_filter') == $village->id ? 'selected' : '' }}>
                                                {{ $village->village }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @elseif(session('leader_level') === 'cell')
                                <div>
                                    <label for="village_filter" class="block text-sm font-medium text-gray-700">Filter by Village</label>
                                    <select name="village_filter" id="village_filter" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">All Villages</option>
                                        @foreach($locationData['villages'] ?? [] as $village)
                                            <option value="{{ $village->id }}" {{ request('village_filter') == $village->id ? 'selected' : '' }}>
                                                {{ $village->village }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                            </div>
                            @endif
                            
                            <div class="flex justify-end space-x-2">
                                <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                    {{ __('Filter') }}
                                </button>
                                <a href="{{ route('ideas.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    {{ __('Clear') }}
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Ideas Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('Idea') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('Resident') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('Location') }}
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('Review') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('Date') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('Actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($ideas as $idea)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ Str::limit($idea->idea, 100) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $idea->anonymous ? 'Anonymous' : $idea->resident->full_name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $idea->resident->phone }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $idea->village->village ?? 'N/A' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($idea->reviewed_at)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ __('Reviewed') }}
                                                </span>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $idea->reviewed_at->format('M d, Y') }}
                                                </div>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ __('Not Reviewed') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $idea->created_at->format('M d, Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('ideas.show', $idea) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                                {{ __('View') }}
                                            </a>
                                                                                                                                      @if(session('user_type') === 'leader' && session('leader_level') === 'village')
                                                 @if(!$idea->reviewed_at)
                                                     <form method="POST" action="{{ route('ideas.mark-reviewed', $idea) }}" class="inline">
                                                         @csrf
                                                         @method('PATCH')
                                                         <button type="submit" class="text-blue-600 hover:text-blue-900">
                                                             {{ __('Mark Reviewed') }}
                                                         </button>
                                                     </form>
                                                 @endif
                                             @elseif(session('user_type') === 'leader' && session('leader_level') !== 'village' && !$idea->reviewed_at)
                                                 <span class="text-gray-500 text-sm">Only village leaders can review</span>
                                             @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            {{ __('No ideas found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $ideas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('user_type') === 'leader')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sectorFilter = document.getElementById('sector_filter');
            const cellFilter = document.getElementById('cell_filter');
            const villageFilter = document.getElementById('village_filter');

            // Function to filter cells based on selected sector
            function filterCells() {
                if (!sectorFilter || !cellFilter) return;
                
                const selectedSectorId = sectorFilter.value;
                const cellOptions = cellFilter.querySelectorAll('option');
                
                cellOptions.forEach(option => {
                    if (option.value === '') {
                        // Always show "All Cells" option
                        option.style.display = '';
                    } else {
                        const sectorId = option.getAttribute('data-sector');
                        if (selectedSectorId === '' || sectorId === selectedSectorId) {
                            option.style.display = '';
                        } else {
                            option.style.display = 'none';
                        }
                    }
                });
                
                // Reset cell selection if current selection is not valid
                if (selectedSectorId !== '' && cellFilter.value !== '') {
                    const selectedCellOption = cellFilter.querySelector(`option[value="${cellFilter.value}"]`);
                    if (selectedCellOption && selectedCellOption.getAttribute('data-sector') !== selectedSectorId) {
                        cellFilter.value = '';
                    }
                }
                
                // Trigger village filter update
                filterVillages();
            }

            // Function to filter villages based on selected cell
            function filterVillages() {
                if (!cellFilter || !villageFilter) return;
                
                const selectedCellId = cellFilter.value;
                const villageOptions = villageFilter.querySelectorAll('option');
                
                villageOptions.forEach(option => {
                    if (option.value === '') {
                        // Always show "All Villages" option
                        option.style.display = '';
                    } else {
                        const cellId = option.getAttribute('data-cell');
                        if (selectedCellId === '' || cellId === selectedCellId) {
                            option.style.display = '';
                        } else {
                            option.style.display = 'none';
                        }
                    }
                });
                
                // Reset village selection if current selection is not valid
                if (selectedCellId !== '' && villageFilter.value !== '') {
                    const selectedVillageOption = villageFilter.querySelector(`option[value="${villageFilter.value}"]`);
                    if (selectedVillageOption && selectedVillageOption.getAttribute('data-cell') !== selectedCellId) {
                        villageFilter.value = '';
                    }
                }
            }

            // Add event listeners
            if (sectorFilter) {
                sectorFilter.addEventListener('change', filterCells);
            }
            
            if (cellFilter) {
                cellFilter.addEventListener('change', filterVillages);
            }

            // Initialize filters on page load
            filterCells();
        });
    </script>
    @endif
</x-app-layout> 