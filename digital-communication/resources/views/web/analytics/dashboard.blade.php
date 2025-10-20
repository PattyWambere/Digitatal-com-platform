<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Analytics Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">Analytics Dashboard</h2>
                        <div class="flex space-x-2">
                            <a href="{{ route('analytics.trends') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Trend Analysis
                            </a>
                            <button onclick="generateReport('pdf')" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Export PDF
                            </button>
                            <button onclick="generateReport('excel')" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                                Export Excel
                            </button>
                        </div>
                    </div>

                    <!-- Date Range Filter -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <form id="dateRangeForm" class="flex space-x-4 items-end">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Start Date</label>
                                <input type="date" name="start_date" value="{{ date('Y-m-d', strtotime('-30 days')) }}" 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">End Date</label>
                                <input type="date" name="end_date" value="{{ date('Y-m-d') }}" 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Report Type</label>
                                <select name="report_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="overview">Overview</option>
                                    <option value="reports">Problem Reports</option>
                                    <option value="ideas">Ideas</option>
                                    <option value="announcements">Announcements</option>
                                    <option value="residents">Residents</option>
                                </select>
                            </div>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Analytics
                            </button>
                        </form>
                    </div>

                    <!-- Key Metrics -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Problem Reports -->
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-red-100 text-red-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Problem Reports</p>
                                    <p class="text-2xl font-semibold text-gray-900">{{ $analytics['reports']['total'] }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-green-600">Resolved: {{ $analytics['reports']['resolved'] }}</span>
                                    <span class="text-yellow-600">Pending: {{ $analytics['reports']['pending'] }}</span>
                                    <span class="text-red-600">Escalated: {{ $analytics['reports']['escalated'] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Ideas -->
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Ideas</p>
                                    <p class="text-2xl font-semibold text-gray-900">{{ $analytics['ideas']['total'] }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-green-600">Reviewed: {{ $analytics['ideas']['reviewed'] }}</span>
                                    <span class="text-yellow-600">Pending: {{ $analytics['ideas']['unreviewed'] }}</span>
                                    <span class="text-gray-600">Anonymous: {{ $analytics['ideas']['anonymous'] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Announcements -->
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-green-100 text-green-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Announcements</p>
                                    <p class="text-2xl font-semibold text-gray-900">{{ $analytics['announcements']['total'] }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-green-600">Sent: {{ $analytics['announcements']['sent'] }}</span>
                                    <span class="text-yellow-600">Pending: {{ $analytics['announcements']['pending'] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Residents -->
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600">Residents</p>
                                    <p class="text-2xl font-semibold text-gray-900">{{ $analytics['residents']['total'] }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-green-600">Approved: {{ $analytics['residents']['approved'] }}</span>
                                    <span class="text-yellow-600">Pending: {{ $analytics['residents']['pending'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Engagement Metrics -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Engagement Overview</h3>
                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span>Total Submissions</span>
                                        <span class="font-semibold">{{ $analytics['engagement']['total_submissions'] }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span>Response Rate</span>
                                        <span class="font-semibold">{{ $analytics['engagement']['response_rate'] }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $analytics['engagement']['response_rate'] }}%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span>Review Rate</span>
                                        <span class="font-semibold">{{ $analytics['engagement']['review_rate'] }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $analytics['engagement']['review_rate'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Problem Types Chart -->
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Problem Types</h3>
                            <div class="space-y-3">
                                @foreach($analytics['reports']['by_type'] as $type => $count)
                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span class="capitalize">{{ str_replace('_', ' ', $type) }}</span>
                                        <span class="font-semibold">{{ $count }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                        @php
                                            $percentage = $analytics['reports']['total'] > 0 ? ($count / $analytics['reports']['total']) * 100 : 0;
                                        @endphp
                                        <div class="bg-red-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Daily Trends -->
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Daily Activity</h3>
                            <div class="space-y-2">
                                @foreach(array_slice($analytics['reports']['daily_trend'], -7) as $date => $count)
                                <div class="flex justify-between text-sm">
                                    <span>{{ \Carbon\Carbon::parse($date)->format('M d') }}</span>
                                    <span class="font-semibold">{{ $count }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Problem Reports Trend -->
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Problem Reports Trend</h3>
                            <canvas id="reportsChart" width="400" height="200"></canvas>
                        </div>

                        <!-- Ideas Trend -->
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ideas Trend</h3>
                            <canvas id="ideasChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<!-- Report Generation Modal -->
<div id="reportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Generate Report</h3>
            <form id="reportForm">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date" name="start_date" value="{{ date('Y-m-d', strtotime('-30 days')) }}" 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">End Date</label>
                    <input type="date" name="end_date" value="{{ date('Y-m-d') }}" 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Report Type</label>
                    <select name="report_type" id="reportTypeSelect" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="overview">Overview (Summary Statistics)</option>
                        <option value="reports">Problem Reports (Detailed Records)</option>
                        <option value="ideas">Ideas (Detailed Records)</option>
                        <option value="announcements">Announcements (Detailed Records)</option>
                        <option value="residents">Residents (Detailed Records)</option>
                    </select>
                </div>
                
                <!-- Report Type Description -->
                <div id="reportDescription" class="mb-4 p-3 bg-gray-50 rounded-md text-sm text-gray-600">
                    <strong>Overview:</strong> Summary statistics including totals, counts by status, and problem type breakdown.
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeReportModal()" 
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Generate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
console.log('Analytics dashboard scripts loaded');

// Report generation functions - Global scope
let currentReportType = 'pdf';

function generateReport(type) {
    console.log('generateReport called with type:', type);
    currentReportType = type;
    document.getElementById('reportModal').classList.remove('hidden');
}

function closeReportModal() {
    console.log('closeReportModal called');
    document.getElementById('reportModal').classList.add('hidden');
}

// Chart data
const reportsData = @json($analytics['reports']['daily_trend']);
const ideasData = @json($analytics['ideas']['daily_trend']);

// Initialize charts
document.addEventListener('DOMContentLoaded', function() {
    // Problem Reports Chart
    const reportsCtx = document.getElementById('reportsChart').getContext('2d');
    new Chart(reportsCtx, {
        type: 'line',
        data: {
            labels: Object.keys(reportsData),
            datasets: [{
                label: 'Problem Reports',
                data: Object.values(reportsData),
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Ideas Chart
    const ideasCtx = document.getElementById('ideasChart').getContext('2d');
    new Chart(ideasCtx, {
        type: 'line',
        data: {
            labels: Object.keys(ideasData),
            datasets: [{
                label: 'Ideas',
                data: Object.values(ideasData),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Report form submission
    document.getElementById('reportForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const params = new URLSearchParams(formData);
        
        const url = currentReportType === 'pdf' 
            ? '{{ route("analytics.pdf") }}?' + params.toString()
            : '{{ route("analytics.excel") }}?' + params.toString();
        
        window.open(url, '_blank');
        closeReportModal();
    });

    // Update report description based on selection
    document.getElementById('reportTypeSelect').addEventListener('change', function() {
        const descriptions = {
            'overview': '<strong>Overview:</strong> Summary statistics including totals, counts by status, and problem type breakdown.',
            'reports': '<strong>Problem Reports:</strong> Detailed records with ID, problem type, description, location, status, resident info, and location hierarchy.',
            'ideas': '<strong>Ideas:</strong> Detailed records with ID, idea description, anonymous status, review status, resident info, and location hierarchy.',
            'announcements': '<strong>Announcements:</strong> Detailed records with ID, title, date, time, location, details, helpline, sent status, and location hierarchy.',
            'residents': '<strong>Residents:</strong> Detailed records with ID, full name, national ID, phone, language, approval status, and location hierarchy.'
        };
        
        document.getElementById('reportDescription').innerHTML = descriptions[this.value] || descriptions['overview'];
    });

    // Date range form submission
    document.getElementById('dateRangeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const params = new URLSearchParams(formData);
        window.location.href = '{{ route("analytics.dashboard") }}?' + params.toString();
    });
});
</script> 