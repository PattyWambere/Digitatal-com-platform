<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Leader Management') }} - {{ $province->province }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            

            <!-- Leader Management Section Only -->
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Leader Management</h3>
                        <a href="{{ route('leader-management.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Create New Leader
                        </a>
                    </div>
                    
                    <!-- Recent Leaders Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($recentLeaders ?? [] as $leader)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $leader->full_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $leader->phone }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $leader->level === 'district' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $leader->level === 'sector' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $leader->level === 'cell' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $leader->level === 'village' ? 'bg-red-100 text-red-800' : '' }}">
                                            {{ ucfirst($leader->level) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $leader->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $leader->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('leader-management.edit', $leader) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                        <a href="{{ route('leader-management.index') }}" class="text-green-600 hover:text-green-900">View All</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                        No leaders found. <a href="{{ route('leader-management.create') }}" class="text-indigo-600 hover:text-indigo-900">Create your first leader</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- View All Leaders Link -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('leader-management.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                            View All Leaders →
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout> 