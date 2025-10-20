<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trend Analysis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">Trend Analysis</h2>
                        <a href="{{ route('analytics.dashboard') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Back to Dashboard
                        </a>
                    </div>

                    <!-- Period Filter -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <form method="GET" class="flex space-x-4 items-end">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Analysis Period</label>
                                <select name="period" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="7" {{ $period == 7 ? 'selected' : '' }}>Last 7 days</option>
                                    <option value="30" {{ $period == 30 ? 'selected' : '' }}>Last 30 days</option>
                                    <option value="90" {{ $period == 90 ? 'selected' : '' }}>Last 90 days</option>
                                    <option value="180" {{ $period == 180 ? 'selected' : '' }}>Last 6 months</option>
                                </select>
                            </div>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Analysis
                            </button>
                        </form>
                    </div>

                    <!-- Problem Types Analysis -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Problem Types Distribution</h3>
                            <canvas id="problemTypesChart" width="400" height="300"></canvas>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Submission Time Patterns</h3>
                            <canvas id="submissionTimesChart" width="400" height="300"></canvas>
                        </div>
                    </div>

                    <!-- Escalation Patterns -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Escalation Patterns</h3>
                            <div class="space-y-3">
                                @foreach($trends['escalation_patterns'] as $pattern)
                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span class="capitalize">{{ str_replace('_', ' ', $pattern->current_level) }}</span>
                                        <span class="font-semibold">{{ $pattern->count }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                        @php
                                            $total = $trends['escalation_patterns']->sum('count');
                                            $percentage = $total > 0 ? ($pattern->count / $total) * 100 : 0;
                                        @endphp
                                        <div class="bg-orange-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Distribution</h3>
                            <div class="space-y-3">
                                @php
                                    $statuses = ['pending', 'escalated', 'resolved'];
                                    $statusCounts = [];
                                    foreach($statuses as $status) {
                                        $statusCounts[$status] = $trends['problem_types']->where('problem_type', $status)->first()->count ?? 0;
                                    }
                                @endphp
                                @foreach($statuses as $status)
                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span class="capitalize">{{ $status }}</span>
                                        <span class="font-semibold">{{ $statusCounts[$status] }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                        @php
                                            $total = array_sum($statusCounts);
                                            $percentage = $total > 0 ? ($statusCounts[$status] / $total) * 100 : 0;
                                        @endphp
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Insights -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Key Insights</h3>
                            <div class="space-y-4">
                                @php
                                    $mostCommonProblem = $trends['problem_types']->first();
                                    $peakHour = $trends['submission_times']->sortByDesc('count')->first();
                                @endphp
                                
                                <div class="p-3 bg-blue-50 rounded-lg">
                                    <p class="text-sm font-medium text-blue-900">Most Common Issue</p>
                                    <p class="text-lg font-semibold text-blue-700 capitalize">
                                        {{ $mostCommonProblem ? str_replace('_', ' ', $mostCommonProblem->problem_type) : 'N/A' }}
                                    </p>
                                    <p class="text-sm text-blue-600">{{ $mostCommonProblem ? $mostCommonProblem->count : 0 }} reports</p>
                                </div>

                                <div class="p-3 bg-green-50 rounded-lg">
                                    <p class="text-sm font-medium text-green-900">Peak Submission Time</p>
                                    <p class="text-lg font-semibold text-green-700">
                                        {{ $peakHour ? $peakHour->hour . ':00' : 'N/A' }}
                                    </p>
                                    <p class="text-sm text-green-600">{{ $peakHour ? $peakHour->count : 0 }} submissions</p>
                                </div>

                                <div class="p-3 bg-purple-50 rounded-lg">
                                    <p class="text-sm font-medium text-purple-900">Total Reports Analyzed</p>
                                    <p class="text-lg font-semibold text-purple-700">
                                        {{ $trends['problem_types']->sum('count') }}
                                    </p>
                                    <p class="text-sm text-purple-600">in the last {{ $period }} days</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recommendations</h3>
                            <div class="space-y-3">
                                @if($mostCommonProblem && $mostCommonProblem->count > 5)
                                <div class="p-3 bg-yellow-50 rounded-lg">
                                    <p class="text-sm font-medium text-yellow-900">High Priority Issue</p>
                                    <p class="text-sm text-yellow-700">
                                        {{ str_replace('_', ' ', $mostCommonProblem->problem_type) }} appears frequently. 
                                        Consider implementing preventive measures.
                                    </p>
                                </div>
                                @endif

                                @if($peakHour && $peakHour->count > 3)
                                <div class="p-3 bg-blue-50 rounded-lg">
                                    <p class="text-sm font-medium text-blue-900">Peak Activity Time</p>
                                    <p class="text-sm text-blue-700">
                                        Most reports are submitted around {{ $peakHour->hour }}:00. 
                                        Consider increasing support during this time.
                                    </p>
                                </div>
                                @endif

                                @if($trends['escalation_patterns']->sum('count') > 0)
                                <div class="p-3 bg-orange-50 rounded-lg">
                                    <p class="text-sm font-medium text-orange-900">Escalation Trend</p>
                                    <p class="text-sm text-orange-700">
                                        {{ $trends['escalation_patterns']->sum('count') }} reports were escalated. 
                                        Review escalation procedures.
                                    </p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow border">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Metrics</h3>
                            <div class="space-y-4">
                                @php
                                    $totalReports = $trends['problem_types']->sum('count');
                                    $resolvedReports = $trends['problem_types']->where('problem_type', 'resolved')->first()->count ?? 0;
                                    $resolutionRate = $totalReports > 0 ? round(($resolvedReports / $totalReports) * 100, 1) : 0;
                                @endphp

                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span>Resolution Rate</span>
                                        <span class="font-semibold">{{ $resolutionRate }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $resolutionRate }}%"></div>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span>Average Daily Reports</span>
                                        <span class="font-semibold">{{ round($totalReports / $period, 1) }}</span>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span>Escalation Rate</span>
                                        <span class="font-semibold">
                                            {{ $totalReports > 0 ? round(($trends['escalation_patterns']->sum('count') / $totalReports) * 100, 1) : 0 }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Problem Types Chart
        const problemTypesCtx = document.getElementById('problemTypesChart').getContext('2d');
        new Chart(problemTypesCtx, {
            type: 'doughnut',
            data: {
                labels: @json($trends['problem_types']->pluck('problem_type')),
                datasets: [{
                    data: @json($trends['problem_types']->pluck('count')),
                    backgroundColor: [
                        '#ef4444', '#f97316', '#eab308', '#84cc16', '#22c55e',
                        '#14b8a6', '#06b6d4', '#3b82f6', '#8b5cf6', '#ec4899'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Submission Times Chart
        const submissionTimesCtx = document.getElementById('submissionTimesChart').getContext('2d');
        new Chart(submissionTimesCtx, {
            type: 'bar',
            data: {
                labels: @json($trends['submission_times']->pluck('hour')->map(function($hour) { return $hour . ':00'; })),
                datasets: [{
                    label: 'Submissions',
                    data: @json($trends['submission_times']->pluck('count')),
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 1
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
    });
    </script>
    @endpush
</x-app-layout> 