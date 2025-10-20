<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h1 class="text-2xl font-bold">Announcement Details</h1>
                                <p class="text-gray-600 mt-2">View full details of this announcement.</p>
                            </div>
                            <a href="{{ route('resident.announcements.index') }}" class="text-purple-600 hover:text-purple-800">
                                ← Back to Announcements
                            </a>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="mb-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ $announcement->title }}</h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Event Information</h3>
                                    
                                    <div class="space-y-3">
                                        <div>
                                            <span class="text-sm font-medium text-gray-500">Date:</span>
                                            <p class="text-gray-900">{{ $announcement->date->format('M d, Y') }}</p>
                                        </div>
                                        
                                        <div>
                                            <span class="text-sm font-medium text-gray-500">Time:</span>
                                            <p class="text-gray-900">{{ $announcement->time }}</p>
                                        </div>
                                        
                                        <div>
                                            <span class="text-sm font-medium text-gray-500">Location:</span>
                                            <p class="text-gray-900">{{ $announcement->location }}</p>
                                        </div>
                                        
                                        @if($announcement->helpline)
                                            <div>
                                                <span class="text-sm font-medium text-gray-500">Helpline:</span>
                                                <p class="text-gray-900">{{ $announcement->helpline }}</p>
                                            </div>
                                        @endif
                                        
                                        <div>
                                            <span class="text-sm font-medium text-gray-500">Posted:</span>
                                            <p class="text-gray-900">{{ $announcement->created_at->format('M d, Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Coverage Area</h3>
                                    
                                    <div class="text-sm text-gray-600">
                                        @if($announcement->province)
                                            <p><strong>Province:</strong> {{ $announcement->province->province }}</p>
                                        @endif
                                        @if($announcement->district)
                                            <p><strong>District:</strong> {{ $announcement->district->district }}</p>
                                        @endif
                                        @if($announcement->sector)
                                            <p><strong>Sector:</strong> {{ $announcement->sector->sector }}</p>
                                        @endif
                                        @if($announcement->cell)
                                            <p><strong>Cell:</strong> {{ $announcement->cell->cell }}</p>
                                        @endif
                                        @if($announcement->village)
                                            <p><strong>Village:</strong> {{ $announcement->village->village }}</p>
                                        @endif
                                        @if(!$announcement->province && !$announcement->district && !$announcement->sector && !$announcement->cell && !$announcement->village)
                                            <p><strong>Global Announcement</strong></p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Details</h3>
                            <div class="bg-white p-4 rounded border">
                                <p class="text-gray-900 whitespace-pre-wrap">{{ $announcement->details }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 