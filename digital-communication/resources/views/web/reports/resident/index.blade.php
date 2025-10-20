<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold">My Reports</h1>
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('export.my-reports') }}?{{ http_build_query(request()->all()) }}" 
                               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Export PDF
                            </a>
                            <a href="{{ route('resident.reports.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                                Submit New Report
                            </a>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($reports->count() > 0)
                        <div class="space-y-4">
                            @foreach($reports as $report)
                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h3 class="text-lg font-semibold text-gray-900">{{ $report->problem_type }}</h3>
                                            <p class="text-sm text-gray-600 mt-2">{{ $report->description }}</p>
                                            <div class="mt-3 text-xs text-gray-500">
                                                <p><strong>Location:</strong> {{ $report->location }}</p>
                                                <p><strong>Time:</strong> {{ $report->time }}</p>
                                                <p><strong>Submitted:</strong> {{ $report->created_at->format('M d, Y H:i') }}</p>
                                                @if($report->anonymous)
                                                    <p class="text-blue-600"><strong>Submitted Anonymously</strong></p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <span class="px-3 py-1 text-xs rounded-full 
                                                @if($report->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($report->status === 'resolved') bg-green-100 text-green-800
                                                @elseif($report->status === 'escalated') bg-blue-100 text-blue-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($report->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <a href="{{ route('resident.reports.show', $report) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            View Details →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $reports->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-gray-500 mb-4">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Reports Yet</h3>
                            <p class="text-gray-500 mb-6">You haven't submitted any reports yet. Submit your first report to get started.</p>
                            <a href="{{ route('resident.reports.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg">
                                Submit Your First Report
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 