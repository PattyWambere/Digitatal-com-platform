<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Leader Management') }}
            </h2>
            <a href="{{ route('leader-management.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create New Leader
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Leader Distribution Stats -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">Total Leaders</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalLeaders ?? 0) }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">District Leaders</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($leaderDistribution['district'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">Sector Leaders</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($leaderDistribution['sector'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">Cell Leaders</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($leaderDistribution['cell'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">Village Leaders</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($leaderDistribution['village'] ?? 0) }}</p>
                    </div>
                </div>
            </div>
            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('leader-management.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="level" class="block text-sm font-medium text-gray-700">Filter by Level</label>
                            <select name="level" id="level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Levels</option>
                                <option value="district" {{ request('level') === 'district' ? 'selected' : '' }}>District Leaders</option>
                                <option value="sector" {{ request('level') === 'sector' ? 'selected' : '' }}>Sector Leaders</option>
                                <option value="cell" {{ request('level') === 'cell' ? 'selected' : '' }}>Cell Leaders</option>
                                <option value="village" {{ request('level') === 'village' ? 'selected' : '' }}>Village Leaders</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Filter by Status</label>
                            <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        
                        <div class="flex items-end">
                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                            <a href="{{ route('leader-management.index') }}" class="ml-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Leaders Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Leaders in Your Province</h3>
                        <div class="flex items-center space-x-4">
                            <div class="text-sm text-gray-600">
                                <span class="text-blue-600">💡</span> 
                                Province leaders manage their profile from their profile page
                            </div>
                            <a href="{{ route('export.leaders') }}?{{ http_build_query(request()->all()) }}" 
                               class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Export PDF
                            </a>
                        </div>
                    </div>
                    
                    @if($leaders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($leaders as $leader)
                                        <tr class="{{ !$leader->is_active ? 'bg-red-50' : '' }}">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium {{ $leader->is_active ? 'text-gray-900' : 'text-gray-500 line-through' }}">
                                                    {{ $leader->full_name }}
                                                    @if(!$leader->is_active)
                                                        <span class="ml-2 text-xs text-red-600">(Deactivated)</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500">{{ $leader->phone }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                    {{ $leader->level === 'province' ? 'bg-purple-100 text-purple-800' : '' }}
                                                    {{ $leader->level === 'district' ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ $leader->level === 'sector' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $leader->level === 'cell' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $leader->level === 'village' ? 'bg-red-100 text-red-800' : '' }}">
                                                    {{ ucfirst($leader->level) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500">{{ $leader->full_location_path }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                    {{ $leader->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $leader->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $leader->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    @if($leader->id !== $currentLeaderId)
                                                        <a href="{{ route('leader-management.edit', $leader) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                                        
                                                        <form method="POST" action="{{ route('leader-management.toggle-status', $leader) }}" class="inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="text-{{ $leader->is_active ? 'red' : 'green' }}-600 hover:text-{{ $leader->is_active ? 'red' : 'green' }}-900">
                                                                {{ $leader->is_active ? 'Deactivate' : 'Activate' }}
                                                            </button>
                                                        </form>
                                                        
                                                        <form method="POST" action="{{ route('leader-management.reset-password', $leader) }}" class="inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="text-orange-600 hover:text-orange-900" onclick="return confirm('Reset password to default (password123)?')">
                                                                Reset Password
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-gray-400 italic">Manage from Profile</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $leaders->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-lg">No leaders found in your province.</p>
                            <a href="{{ route('leader-management.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Create Your First Leader
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 