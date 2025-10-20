<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h1 class="text-2xl font-bold">Idea Details</h1>
                                <p class="text-gray-600 mt-2">View details of your submitted idea.</p>
                            </div>
                            <a href="{{ route('resident.ideas.index') }}" class="text-green-600 hover:text-green-800">
                                ← Back to Ideas
                            </a>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Idea Information</h3>
                                
                                <div class="space-y-3">
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Village:</span>
                                        <p class="text-gray-900">{{ $idea->village->village ?? 'N/A' }}</p>
                                    </div>
                                    
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Submitted:</span>
                                        <p class="text-gray-900">{{ $idea->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                    
                                    @if($idea->anonymous)
                                        <div>
                                            <span class="text-sm font-medium text-blue-600">Submitted Anonymously</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Status</h3>
                                
                                <div class="mb-4">
                                    <span class="px-3 py-2 text-sm rounded-full 
                                        @if($idea->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($idea->status === 'approved') bg-green-100 text-green-800
                                        @elseif($idea->status === 'rejected') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($idea->status) }}
                                    </span>
                                </div>
                                
                                <div class="text-sm text-gray-600">
                                    @if($idea->status === 'pending')
                                        <p>Your idea is being reviewed by local leaders.</p>
                                    @elseif($idea->status === 'approved')
                                        <p>Your idea has been approved and will be considered for implementation.</p>
                                    @elseif($idea->status === 'rejected')
                                        <p>Your idea was not approved at this time.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Your Idea</h3>
                            <div class="bg-white p-4 rounded border">
                                <p class="text-gray-900">{{ $idea->idea }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 