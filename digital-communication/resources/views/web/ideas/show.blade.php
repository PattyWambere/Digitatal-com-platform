<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Idea Details') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('ideas.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <!-- Idea Header -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $idea->idea }}</h1>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span><strong>Resident:</strong> {{ $idea->anonymous ? 'Anonymous' : $idea->resident->full_name }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span><strong>Location:</strong> {{ $idea->village->village ?? 'N/A' }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span><strong>Submitted:</strong> {{ $idea->created_at->format('l, F d, Y \a\t g:i A') }}</span>
                            </div>
                                                         <div class="flex items-center">
                                 <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                 </svg>
                                 <span><strong>Review Status:</strong> 
                                     @if($idea->reviewed_at)
                                         <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                             {{ __('Reviewed') }}
                                         </span>
                                     @else
                                         <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                             {{ __('Not Reviewed') }}
                                         </span>
                                     @endif
                                 </span>
                             </div>
                        </div>
                    </div>

                    <!-- Idea Details -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Idea Description</h3>
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $idea->idea }}</p>
                        </div>
                    </div>

                    <!-- Resident Information (if not anonymous) -->
                    @if(!$idea->anonymous)
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Resident Information</h3>
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="font-medium text-blue-800">Name:</span>
                                    <span class="text-blue-700">{{ $idea->resident->full_name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-blue-800">Phone:</span>
                                    <span class="text-blue-700">{{ $idea->resident->phone }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-blue-800">Village:</span>
                                    <span class="text-blue-700">{{ $idea->village->village ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-blue-800">Email:</span>
                                    <span class="text-blue-700">{{ $idea->resident->email ?? 'Not provided' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Metadata -->
                    <div class="border-t border-gray-200 pt-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
                            <div>
                                <span class="font-medium">Created:</span>
                                <span>{{ $idea->created_at->format('M d, Y \a\t g:i A') }}</span>
                            </div>
                            <div>
                                <span class="font-medium">Last Updated:</span>
                                <span>{{ $idea->updated_at->format('M d, Y \a\t g:i A') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="border-t border-gray-200 pt-6 mt-6">
                        <div class="flex justify-between items-center">
                            <div class="flex space-x-2">
                                @if(session('user_type') === 'leader' && session('leader_level') === 'village')
                                @if(!$idea->reviewed_at)
                                <form method="POST" action="{{ route('ideas.mark-reviewed', $idea) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                        {{ __('Mark as Reviewed') }}
                                    </button>
                                </form>
                                @endif
                                @elseif(session('user_type') === 'leader' && session('leader_level') !== 'village' && !$idea->reviewed_at)
                                <span class="text-gray-500 text-sm">Only village leaders can mark ideas as reviewed</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 