<x-app-layout>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Super Admin Dashboard</h1>
                
                <!-- Welcome Message -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold mb-2">Welcome, {{ $user->name }}!</h2>
                    <p class="text-gray-600">You have full access to manage the entire system.</p>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-blue-800">Total Residents</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_residents'] }}</p>
                    </div>
                    
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-green-800">Total Leaders</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['total_leaders'] }}</p>
                    </div>
                    
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-yellow-800">Pending Reports</h3>
                        <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_reports'] }}</p>
                    </div>
                    
                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-purple-800">Announcements</h3>
                        <p class="text-3xl font-bold text-purple-600">{{ $stats['total_announcements'] }}</p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        @can('view-residents')
                        <a href="{{ route('residents.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-center">
                            Manage Residents
                        </a>
                        @endcan
                        @can('view-leaders')
                        <a href="{{ route('leaders.index') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-center">
                            Manage Leaders
                        </a>
                        @endcan
                        @can('view-announcements')
                        <a href="{{ route('announcements.index') }}" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-center">
                            Manage Announcements
                        </a>
                        @endcan
                        @can('view-reports')
                        <a href="{{ route('reports.index') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-center">
                            View Reports
                        </a>
                        @endcan
                    </div>
                </div>

                <!-- Recent Activity -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">No recent activity to display.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout> 