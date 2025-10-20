<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Announcement Details') }}
            </h2>
            <div class="flex space-x-2">
                @if(session('user_type') === 'leader' || (Auth::check() && Auth::user()->can('edit-announcements')))
                <a href="{{ route('announcements.edit', $announcement) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    {{ __('Edit') }}
                </a>
                @endif
                <a href="{{ route('announcements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <!-- Announcement Header -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $announcement->title }}</h1>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span><strong>Date:</strong> {{ \Carbon\Carbon::parse($announcement->date)->format('l, F d, Y') }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span><strong>Time:</strong> {{ \Carbon\Carbon::parse($announcement->time)->format('g:i A') }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span><strong>Location:</strong> {{ $announcement->location }}</span>
                            </div>
                            @if($announcement->helpline)
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span><strong>Helpline:</strong> {{ $announcement->helpline }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Announcement Details -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Details</h3>
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $announcement->details }}</p>
                        </div>
                    </div>

                    <!-- Location Scope -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Location Scope</h3>
                        <div class="bg-blue-50 p-6 rounded-lg">
                            @if($announcement->province || $announcement->district || $announcement->sector || $announcement->cell || $announcement->village)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    @if($announcement->province)
                                    <div>
                                        <span class="font-medium text-blue-800">Province:</span>
                                        <span class="text-blue-700">{{ $announcement->province->province }}</span>
                                    </div>
                                    @endif
                                    @if($announcement->district)
                                    <div>
                                        <span class="font-medium text-blue-800">District:</span>
                                        <span class="text-blue-700">{{ $announcement->district->district }}</span>
                                    </div>
                                    @endif
                                    @if($announcement->sector)
                                    <div>
                                        <span class="font-medium text-blue-800">Sector:</span>
                                        <span class="text-blue-700">{{ $announcement->sector->sector }}</span>
                                    </div>
                                    @endif
                                    @if($announcement->cell)
                                    <div>
                                        <span class="font-medium text-blue-800">Cell:</span>
                                        <span class="text-blue-700">{{ $announcement->cell->cell }}</span>
                                    </div>
                                    @endif
                                    @if($announcement->village)
                                    <div>
                                        <span class="font-medium text-blue-800">Village:</span>
                                        <span class="text-blue-700">{{ $announcement->village->village }}</span>
                                    </div>
                                    @endif
                                </div>
                            @else
                                <p class="text-blue-700 font-medium">This is a global announcement for all locations.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div class="border-t border-gray-200 pt-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-500">
                            <div>
                                <span class="font-medium">Created:</span>
                                <span>{{ $announcement->created_at->format('M d, Y \a\t g:i A') }}</span>
                            </div>
                            <div>
                                <span class="font-medium">Last Updated:</span>
                                <span>{{ $announcement->updated_at->format('M d, Y \a\t g:i A') }}</span>
                            </div>
                            @if($announcement->sent_at)
                            <div>
                                <span class="font-medium">Sent:</span>
                                <span>{{ \Carbon\Carbon::parse($announcement->sent_at)->format('M d, Y \a\t g:i A') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="border-t border-gray-200 pt-6 mt-6">
                        <div class="flex justify-between items-center">
                            <div class="flex space-x-2">
                                @if(session('user_type') === 'leader' || (Auth::check() && Auth::user()->can('send-announcements')))
                                <form method="POST" action="{{ route('announcements.send', $announcement) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                        {{ __('Send Announcement') }}
                                    </button>
                                </form>
                                @endif
                            </div>
                            <div class="flex space-x-2">
                                @if(session('user_type') === 'leader' || (Auth::check() && Auth::user()->can('delete-announcements')))
                                <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this announcement?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        {{ __('Delete') }}
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 