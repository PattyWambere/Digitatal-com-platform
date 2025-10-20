<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Analytics Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .section {
            margin-bottom: 20px;
        }
        .section h2 {
            font-size: 16px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .metrics-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .metric-card {
            flex: 1;
            min-width: 200px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }
        .metric-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .metric-value {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
        }
        .metric-subtitle {
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .chart-placeholder {
            border: 1px solid #ddd;
            padding: 20px;
            text-align: center;
            background-color: #f8f9fa;
            margin: 10px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Digital Communication Platform</h1>
        <p>Analytics Report - {{ ucfirst($reportType) }}</p>
        <p>Generated on: {{ now()->format('F j, Y \a\t g:i A') }}</p>
        <p>Period: {{ \Carbon\Carbon::parse($startDate)->format('M j, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M j, Y') }}</p>
        @if($leader)
        <p>Leader: {{ $leader->full_name }} ({{ ucfirst($leader->level) }})</p>
        @endif
    </div>

    <div class="section">
        <h2>Executive Summary</h2>
        <div class="metrics-grid">
            <div class="metric-card">
                <div class="metric-title">Total Problem Reports</div>
                <div class="metric-value">{{ $analytics['reports']['total'] }}</div>
                <div class="metric-subtitle">
                    Resolved: {{ $analytics['reports']['resolved'] }} | 
                    Pending: {{ $analytics['reports']['pending'] }} | 
                    Escalated: {{ $analytics['reports']['escalated'] }}
                </div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Total Ideas</div>
                <div class="metric-value">{{ $analytics['ideas']['total'] }}</div>
                <div class="metric-subtitle">
                    Reviewed: {{ $analytics['ideas']['reviewed'] }} | 
                    Pending: {{ $analytics['ideas']['unreviewed'] }} | 
                    Anonymous: {{ $analytics['ideas']['anonymous'] }}
                </div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Total Announcements</div>
                <div class="metric-value">{{ $analytics['announcements']['total'] }}</div>
                <div class="metric-subtitle">
                    Sent: {{ $analytics['announcements']['sent'] }} | 
                    Pending: {{ $analytics['announcements']['pending'] }}
                </div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Total Residents</div>
                <div class="metric-value">{{ $analytics['residents']['total'] }}</div>
                <div class="metric-subtitle">
                    Approved: {{ $analytics['residents']['approved'] }} | 
                    Pending: {{ $analytics['residents']['pending'] }}
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Engagement Metrics</h2>
        <div class="metrics-grid">
            <div class="metric-card">
                <div class="metric-title">Total Submissions</div>
                <div class="metric-value">{{ $analytics['engagement']['total_submissions'] }}</div>
                <div class="metric-subtitle">Problem reports + Ideas</div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Response Rate</div>
                <div class="metric-value">{{ $analytics['engagement']['response_rate'] }}%</div>
                <div class="metric-subtitle">Resolved reports / Total reports</div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Review Rate</div>
                <div class="metric-value">{{ $analytics['engagement']['review_rate'] }}%</div>
                <div class="metric-subtitle">Reviewed ideas / Total ideas</div>
            </div>
        </div>
    </div>

    @if($reportType === 'reports' || $reportType === 'overview')
    <div class="section">
        <h2>Problem Reports Analysis</h2>
        @if(count($analytics['reports']['by_type']) > 0)
        <table>
            <thead>
                <tr>
                    <th>Problem Type</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($analytics['reports']['by_type'] as $type => $count)
                @php
                    $percentage = $analytics['reports']['total'] > 0 ? round(($count / $analytics['reports']['total']) * 100, 1) : 0;
                @endphp
                <tr>
                    <td>{{ ucwords(str_replace('_', ' ', $type)) }}</td>
                    <td>{{ $count }}</td>
                    <td>{{ $percentage }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p>No problem reports found for the selected period.</p>
        @endif
    </div>
    @endif

    @if($reportType === 'ideas' || $reportType === 'overview')
    <div class="section">
        <h2>Ideas Analysis</h2>
        <div class="metrics-grid">
            <div class="metric-card">
                <div class="metric-title">Total Ideas</div>
                <div class="metric-value">{{ $analytics['ideas']['total'] }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Reviewed Ideas</div>
                <div class="metric-value">{{ $analytics['ideas']['reviewed'] }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Anonymous Submissions</div>
                <div class="metric-value">{{ $analytics['ideas']['anonymous'] }}</div>
            </div>
        </div>
    </div>
    @endif

    @if($reportType === 'announcements' || $reportType === 'overview')
    <div class="section">
        <h2>Announcements Analysis</h2>
        <div class="metrics-grid">
            <div class="metric-card">
                <div class="metric-title">Total Announcements</div>
                <div class="metric-value">{{ $analytics['announcements']['total'] }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Sent Announcements</div>
                <div class="metric-value">{{ $analytics['announcements']['sent'] }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Pending Announcements</div>
                <div class="metric-value">{{ $analytics['announcements']['pending'] }}</div>
            </div>
        </div>
    </div>
    @endif

    @if($reportType === 'residents' || $reportType === 'overview')
    <div class="section">
        <h2>Residents Analysis</h2>
        <div class="metrics-grid">
            <div class="metric-card">
                <div class="metric-title">Total Residents</div>
                <div class="metric-value">{{ $analytics['residents']['total'] }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Approved Residents</div>
                <div class="metric-value">{{ $analytics['residents']['approved'] }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-title">Pending Approval</div>
                <div class="metric-value">{{ $analytics['residents']['pending'] }}</div>
            </div>
        </div>
    </div>
    @endif

    <div class="section">
        <h2>Daily Trends</h2>
        <div class="chart-placeholder">
            <p><strong>Daily Activity Chart</strong></p>
            <p>This chart would show daily trends for the selected period.</p>
            <p>Data points: {{ count($analytics['reports']['daily_trend']) }} days</p>
        </div>
    </div>

    <div class="footer">
        <p>This report was automatically generated by the Digital Communication Platform.</p>
        <p>For questions or support, please contact your system administrator.</p>
    </div>
</body>
</html> 