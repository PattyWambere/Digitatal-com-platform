<x-app-layout>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Resident Dashboard</h1>
                
                <!-- Welcome Message -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold mb-2">Welcome, {{ $user->full_name }}!</h2>
                    <p class="text-gray-600">Stay connected with your community and local leaders.</p>
                    <div class="mt-2 text-sm text-gray-500">
                        <p>Phone: {{ $user->phone }}</p>
                        <p>Location: {{ $user->village->village ?? 'N/A' }}, {{ $user->cell->cell ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-blue-800">Submitted Reports</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['submitted_reports'] }}</p>
                    </div>
                    
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-yellow-800">Pending Reports</h3>
                        <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_reports'] }}</p>
                    </div>
                    
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-green-800">Resolved Reports</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['resolved_reports'] }}</p>
                    </div>
                    
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-purple-800">Submitted Ideas</h3>
                        <p class="text-3xl font-bold text-purple-600">{{ $stats['submitted_ideas'] }}</p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('resident.reports.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-center transition duration-200">
                            Submit Report
                        </a>
                        <a href="{{ route('resident.ideas.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-center transition duration-200">
                            Send Idea
                        </a>
                        <a href="{{ route('resident.announcements.index') }}" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-center transition duration-200">
                            View Announcements
                        </a>
                    </div>
                </div>

                <!-- My Reports -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4">My Reports</h3>
                    @if(isset($reports) && $reports->count() > 0)
                        <div class="space-y-3">
                            @foreach($reports->take(5) as $report)
                                <div class="bg-white border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $report->title }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($report->description, 100) }}</p>
                                            <p class="text-xs text-gray-500 mt-2">Submitted: {{ $report->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <span class="px-2 py-1 text-xs rounded-full 
                                            @if($report->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($report->status === 'resolved') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                            <div class="text-center mt-4">
                                <a href="{{ route('resident.reports.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    View All Reports →
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600">No reports submitted yet.</p>
                            <a href="{{ route('resident.reports.create') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium mt-2 inline-block">
                                Submit your first report →
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Recent Announcements -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Recent Announcements</h3>
                    @if(isset($announcements) && $announcements->count() > 0)
                        <div class="space-y-3">
                            @foreach($announcements->take(3) as $announcement)
                                <div class="bg-white border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $announcement->title }}</h4>
                                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($announcement->content, 100) }}</p>
                                            <p class="text-xs text-gray-500 mt-2">Posted: {{ $announcement->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <a href="{{ route('resident.announcements.show', $announcement) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Read More →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                            <div class="text-center mt-4">
                                <a href="{{ route('resident.announcements.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    View All Announcements →
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600">No recent announcements to display.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout> 