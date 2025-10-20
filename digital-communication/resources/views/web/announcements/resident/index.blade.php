<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                                    <div class="mb-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold">Announcements</h1>
                            <p class="text-gray-600 mt-2">Stay updated with announcements from your local leaders.</p>
                        </div>
                                                    <a href="{{ route('export.my-announcements') }}?{{ http_build_query(request()->all()) }}" 
                               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Export PDF
                            </a>
                    </div>
                </div>

                    <!-- Filters -->
                    <div class="mb-6 bg-gray-50 p-4 rounded-lg">
                        <form method="GET" action="{{ route('resident.announcements.index') }}" class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <!-- Search -->
                                <div>
                                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                           placeholder="Search announcements..." 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>

                                <!-- Date Filter -->
                                <div>
                                    <label for="date_filter" class="block text-sm font-medium text-gray-700 mb-1">Filter by Date</label>
                                    <select name="date_filter" id="date_filter" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="">All Dates</option>
                                        <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
                                        <option value="this_week" {{ request('date_filter') == 'this_week' ? 'selected' : '' }}>This Week</option>
                                        <option value="this_month" {{ request('date_filter') == 'this_month' ? 'selected' : '' }}>This Month</option>
                                    </select>
                                </div>

                                <!-- Level Filter -->
                                <div>
                                    <label for="level_filter" class="block text-sm font-medium text-gray-700 mb-1">Filter by Level</label>
                                    <select name="level_filter" id="level_filter" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="">All Levels</option>
                                        <option value="global" {{ request('level_filter') == 'global' ? 'selected' : '' }}>Global</option>
                                        <option value="province" {{ request('level_filter') == 'province' ? 'selected' : '' }}>Province</option>
                                        <option value="district" {{ request('level_filter') == 'district' ? 'selected' : '' }}>District</option>
                                        <option value="sector" {{ request('level_filter') == 'sector' ? 'selected' : '' }}>Sector</option>
                                        <option value="cell" {{ request('level_filter') == 'cell' ? 'selected' : '' }}>Cell</option>
                                        <option value="village" {{ request('level_filter') == 'village' ? 'selected' : '' }}>Village</option>
                                    </select>
                                </div>

                                <!-- Filter Button -->
                                <div class="flex items-end">
                                    <button type="submit" 
                                            class="w-full bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        Filter
                                    </button>
                                </div>
                            </div>

                            <!-- Clear Filters -->
                            @if(request('search') || request('date_filter') || request('level_filter'))
                                <div class="flex justify-end">
                                    <a href="{{ route('resident.announcements.index') }}" 
                                       class="text-sm text-gray-600 hover:text-gray-800 underline">
                                        Clear all filters
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>

                    @if($announcements->count() > 0)
                        <div class="space-y-4">
                            @foreach($announcements as $announcement)
                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <h3 class="text-lg font-semibold text-gray-900">{{ $announcement->title }}</h3>
                                                @php
                                                    $level = 'Global';
                                                    $levelColor = 'bg-gray-100 text-gray-800';
                                                    if ($announcement->village_id) {
                                                        $level = 'Village';
                                                        $levelColor = 'bg-purple-100 text-purple-800';
                                                    } elseif ($announcement->cell_id) {
                                                        $level = 'Cell';
                                                        $levelColor = 'bg-blue-100 text-blue-800';
                                                    } elseif ($announcement->sector_id) {
                                                        $level = 'Sector';
                                                        $levelColor = 'bg-green-100 text-green-800';
                                                    } elseif ($announcement->district_id) {
                                                        $level = 'District';
                                                        $levelColor = 'bg-yellow-100 text-yellow-800';
                                                    } elseif ($announcement->province_id) {
                                                        $level = 'Province';
                                                        $levelColor = 'bg-orange-100 text-orange-800';
                                                    }
                                                @endphp
                                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $levelColor }}">
                                                    {{ $level }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-2">{{ Str::limit($announcement->details, 200) }}</p>
                                            <div class="mt-3 text-xs text-gray-500">
                                                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($announcement->date)->format('M d, Y') }}</p>
                                                <p><strong>Time:</strong> {{ $announcement->time }}</p>
                                                <p><strong>Location:</strong> {{ $announcement->location }}</p>
                                                @if($announcement->helpline)
                                                    <p><strong>Helpline:</strong> {{ $announcement->helpline }}</p>
                                                @endif
                                                <p><strong>Posted:</strong> {{ $announcement->created_at->format('M d, Y H:i') }}</p>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <a href="{{ route('resident.announcements.show', $announcement) }}" 
                                                class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                                                Read More →
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $announcements->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-gray-500 mb-4">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Announcements</h3>
                            <p class="text-gray-500">No announcements are available at this time.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 