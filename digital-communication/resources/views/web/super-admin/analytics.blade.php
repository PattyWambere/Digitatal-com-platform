<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Province Analytics') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">{{ __('Analytics Overview') }}</h3>
                    
                    @if(isset($province))
                        <div class="text-center py-8">
                            <h4 class="text-xl font-semibold text-gray-700 mb-2">{{ $province->province }} Province Analytics</h4>
                            <p class="text-gray-500">{{ __('Analytics dashboard coming soon.') }}</p>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500">{{ __('No province data available.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 