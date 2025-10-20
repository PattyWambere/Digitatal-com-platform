<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Leaders') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Resident Location Info -->
                    <div class="mb-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-blue-900 mb-2">Your Location</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-blue-800">Village:</span>
                                <span class="text-blue-700">{{ $resident->village->village ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">Cell:</span>
                                <span class="text-blue-700">{{ $resident->village->cell->cell ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">Sector:</span>
                                <span class="text-blue-700">{{ $resident->village->cell->sector->sector ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">District:</span>
                                <span class="text-blue-700">{{ $resident->village->cell->sector->district->district ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-800">Province:</span>
                                <span class="text-blue-700">{{ $resident->village->cell->sector->district->province->province ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Leaders Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        
                        <!-- Village Leader -->
                        @if(isset($leaders['village']))
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="bg-green-100 rounded-full p-3 mr-4">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-green-900">Village Leader</h3>
                                    <p class="text-sm text-green-700">Your immediate leader</p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div>
                                    <span class="font-medium text-green-800">Name:</span>
                                    <span class="text-green-700">{{ $leaders['village']->full_name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-green-800">Phone:</span>
                                    <a href="tel:{{ $leaders['village']->phone }}" class="text-green-700 hover:text-green-900 underline">{{ $leaders['village']->phone }}</a>
                                </div>
                                <div>
                                    <span class="font-medium text-green-800">Location:</span>
                                    <span class="text-green-700">{{ $resident->village->village ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Cell Leader -->
                        @if(isset($leaders['cell']))
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="bg-blue-100 rounded-full p-3 mr-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-blue-900">Cell Leader</h3>
                                    <p class="text-sm text-blue-700">Manages your cell area</p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div>
                                    <span class="font-medium text-blue-800">Name:</span>
                                    <span class="text-blue-700">{{ $leaders['cell']->full_name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-blue-800">Phone:</span>
                                    <a href="tel:{{ $leaders['cell']->phone }}" class="text-blue-700 hover:text-blue-900 underline">{{ $leaders['cell']->phone }}</a>
                                </div>
                                <div>
                                    <span class="font-medium text-blue-800">Location:</span>
                                    <span class="text-blue-700">{{ $resident->village->cell->cell ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Sector Leader -->
                        @if(isset($leaders['sector']))
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="bg-purple-100 rounded-full p-3 mr-4">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-purple-900">Sector Leader</h3>
                                    <p class="text-sm text-purple-700">Manages your sector area</p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div>
                                    <span class="font-medium text-purple-800">Name:</span>
                                    <span class="text-purple-700">{{ $leaders['sector']->full_name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-purple-800">Phone:</span>
                                    <a href="tel:{{ $leaders['sector']->phone }}" class="text-purple-700 hover:text-purple-900 underline">{{ $leaders['sector']->phone }}</a>
                                </div>
                                <div>
                                    <span class="font-medium text-purple-800">Location:</span>
                                    <span class="text-purple-700">{{ $resident->village->cell->sector->sector ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- District Leader -->
                        @if(isset($leaders['district']))
                        <div class="bg-orange-50 border border-orange-200 rounded-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="bg-orange-100 rounded-full p-3 mr-4">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-orange-900">District Leader</h3>
                                    <p class="text-sm text-orange-700">Manages your district area</p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div>
                                    <span class="font-medium text-orange-800">Name:</span>
                                    <span class="text-orange-700">{{ $leaders['district']->full_name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-orange-800">Phone:</span>
                                    <a href="tel:{{ $leaders['district']->phone }}" class="text-orange-700 hover:text-orange-900 underline">{{ $leaders['district']->phone }}</a>
                                </div>
                                <div>
                                    <span class="font-medium text-orange-800">Location:</span>
                                    <span class="text-orange-700">{{ $resident->village->cell->sector->district->district ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Province Leader -->
                        @if(isset($leaders['province']))
                        <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="bg-red-100 rounded-full p-3 mr-4">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-red-900">Province Leader</h3>
                                    <p class="text-sm text-red-700">Manages your province area</p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div>
                                    <span class="font-medium text-red-800">Name:</span>
                                    <span class="text-red-700">{{ $leaders['province']->full_name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-red-800">Phone:</span>
                                    <a href="tel:{{ $leaders['province']->phone }}" class="text-red-700 hover:text-red-900 underline">{{ $leaders['province']->phone }}</a>
                                </div>
                                <div>
                                    <span class="font-medium text-red-800">Location:</span>
                                    <span class="text-red-700">{{ $resident->village->cell->sector->district->province->province ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>

                    <!-- No Leaders Message -->
                    @if(empty($leaders))
                    <div class="text-center py-12">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Leaders Found</h3>
                            <p class="text-gray-500">No leaders have been assigned to your area yet. Please contact your local authorities for assistance.</p>
                        </div>
                    </div>
                    @endif

                    <!-- Contact Information -->
                    <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <h3 class="text-lg font-semibold text-yellow-900 mb-2">Need Help?</h3>
                        <p class="text-yellow-800 mb-2">You can contact any of the leaders above for assistance with:</p>
                        <ul class="list-disc list-inside text-yellow-700 space-y-1">
                            <li>Submitting problem reports</li>
                            <li>Sharing community ideas</li>
                            <li>Getting information about announcements</li>
                            <li>General community concerns</li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout> 