<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Locations') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Statistics Overview -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-800">Provinces</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ $provinces->count() }}</p>
                        </div>
                        <div class="bg-green-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-green-800">Total Districts</h3>
                            <p class="text-3xl font-bold text-green-600">{{ $provinces->sum('districts_count') }}</p>
                        </div>
                        <div class="bg-purple-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-purple-800">Total Residents</h3>
                            <p class="text-3xl font-bold text-purple-600">{{ $provinces->sum('residents_count') }}</p>
                        </div>
                        <div class="bg-yellow-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-yellow-800">Avg Residents/Province</h3>
                            <p class="text-3xl font-bold text-yellow-600">{{ $provinces->count() > 0 ? round($provinces->sum('residents_count') / $provinces->count(), 1) : 0 }}</p>
                        </div>
                    </div>

                    <!-- Provinces List -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Provinces Overview') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($provinces as $province)
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <h4 class="text-lg font-semibold text-gray-900">{{ $province->province }}</h4>
                                        <div class="flex space-x-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $province->districts_count }} Districts
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-2 mb-4">
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-500">Districts:</span>
                                            <span class="font-medium">{{ $province->districts_count }}</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-500">Residents:</span>
                                            <span class="font-medium">{{ $province->residents_count }}</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-500">Created:</span>
                                            <span class="font-medium">{{ $province->created_at->format('M Y') }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="border-t pt-4">
                                        <div class="text-xs text-gray-500">
                                            {{ __('Last updated') }}: {{ $province->updated_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Administrative Hierarchy Info -->
                    <div class="mt-8 bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Administrative Hierarchy') }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 text-center">
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <div class="text-2xl font-bold text-blue-600 mb-2">{{ __('Provinces') }}</div>
                                <div class="text-sm text-gray-600">{{ __('Top Level') }}</div>
                            </div>
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <div class="text-2xl font-bold text-green-600 mb-2">{{ __('Districts') }}</div>
                                <div class="text-sm text-gray-600">{{ __('Second Level') }}</div>
                            </div>
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <div class="text-2xl font-bold text-purple-600 mb-2">{{ __('Sectors') }}</div>
                                <div class="text-sm text-gray-600">{{ __('Third Level') }}</div>
                            </div>
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <div class="text-2xl font-bold text-yellow-600 mb-2">{{ __('Cells') }}</div>
                                <div class="text-sm text-gray-600">{{ __('Fourth Level') }}</div>
                            </div>
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <div class="text-2xl font-bold text-red-600 mb-2">{{ __('Villages') }}</div>
                                <div class="text-sm text-gray-600">{{ __('Fifth Level') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- System Information -->
                    <div class="mt-8 bg-blue-50 rounded-lg p-6">
                        <h3 class="text-lg font-medium text-blue-900 mb-4">{{ __('System Information') }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-blue-800">{{ __('Total Provinces') }}:</span>
                                <span class="text-blue-600">{{ $provinces->count() }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">{{ __('Total Districts') }}:</span>
                                <span class="text-blue-600">{{ $provinces->sum('districts_count') }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">{{ __('Total Residents') }}:</span>
                                <span class="text-blue-600">{{ $provinces->sum('residents_count') }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">{{ __('Data Last Updated') }}:</span>
                                <span class="text-blue-600">{{ now()->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 