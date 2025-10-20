<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h1 class="text-2xl font-bold">Report Details</h1>
                                <p class="text-gray-600 mt-2">View details of your submitted report.</p>
                            </div>
                            <a href="{{ route('resident.reports.index') }}" class="text-blue-600 hover:text-blue-800">
                                ← Back to Reports
                            </a>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Report Information</h3>
                                
                                <div class="space-y-3">
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Problem Type:</span>
                                        <p class="text-gray-900">{{ $report->problem_type }}</p>
                                    </div>
                                    
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Location:</span>
                                        <p class="text-gray-900">{{ $report->location }}</p>
                                    </div>
                                    
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Time:</span>
                                        <p class="text-gray-900">{{ $report->time }}</p>
                                    </div>
                                    
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Village:</span>
                                        <p class="text-gray-900">{{ $report->village->village ?? 'N/A' }}</p>
                                    </div>
                                    
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Submitted:</span>
                                        <p class="text-gray-900">{{ $report->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                    
                                    @if($report->anonymous)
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
                                        @if($report->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($report->status === 'resolved') bg-green-100 text-green-800
                                        @elseif($report->status === 'escalated') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($report->status) }}
                                    </span>
                                </div>
                                
                                <div class="text-sm text-gray-600">
                                    @if($report->status === 'pending')
                                        <p>Your report is being reviewed by local leaders.</p>
                                    @elseif($report->status === 'resolved')
                                        <p>This issue has been resolved.</p>
                                    @elseif($report->status === 'escalated')
                                        <p>Your report has been escalated to higher authorities.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                            <div class="bg-white p-4 rounded border">
                                <p class="text-gray-900">{{ $report->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 