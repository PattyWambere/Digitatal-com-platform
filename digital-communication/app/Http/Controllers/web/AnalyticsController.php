<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Idea;
use App\Models\ProblemReport;
use App\Models\Announcement;
use App\Models\Resident;
use App\Models\Leader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PDF;
use Illuminate\Support\Facades\Response;

class AnalyticsController extends Controller
{
    public function __construct()
    {
        // No middleware in constructor - apply directly in methods that need it
    }

    /**
     * Display the analytics dashboard for leaders.
     */
    public function dashboard()
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = Leader::find($leaderId);

        if (!$leader) {
            return redirect('login');
        }

        // Get date range for analytics (last 30 days by default)
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays(30);

        // Get analytics data based on leader's jurisdiction
        $analytics = $this->getAnalyticsData($leader, $startDate, $endDate);

        return view('web.analytics.dashboard', compact('analytics', 'leader'));
    }

    /**
     * Generate analytics data based on leader's jurisdiction.
     */
    private function getAnalyticsData($leader, $startDate, $endDate)
    {
        $analytics = [];

        // Filter by leader's jurisdiction
        $jurisdictionFilter = $this->getJurisdictionFilter($leader);

        // 1. Problem Reports Analytics
        $reportsQuery = ProblemReport::whereBetween('created_at', [$startDate, $endDate]);
        $this->applyJurisdictionFilter($reportsQuery, $jurisdictionFilter);
        
        $analytics['reports'] = [
            'total' => $reportsQuery->count(),
            'resolved' => (clone $reportsQuery)->where('status', 'resolved')->count(),
            'pending' => (clone $reportsQuery)->where('status', 'pending')->count(),
            'escalated' => (clone $reportsQuery)->where('status', 'escalated')->count(),
            'by_type' => (clone $reportsQuery)->select('problem_type', DB::raw('count(*) as count'))
                ->groupBy('problem_type')
                ->pluck('count', 'problem_type')
                ->toArray(),
            'daily_trend' => $this->getDailyTrend((clone $reportsQuery), 'created_at'),
        ];

        // 2. Ideas Analytics
        $ideasQuery = Idea::whereBetween('created_at', [$startDate, $endDate]);
        $this->applyJurisdictionFilter($ideasQuery, $jurisdictionFilter);
        
        $analytics['ideas'] = [
            'total' => $ideasQuery->count(),
            'reviewed' => (clone $ideasQuery)->whereNotNull('reviewed_at')->count(),
            'unreviewed' => (clone $ideasQuery)->whereNull('reviewed_at')->count(),
            'anonymous' => (clone $ideasQuery)->where('anonymous', true)->count(),
            'daily_trend' => $this->getDailyTrend((clone $ideasQuery), 'created_at'),
        ];

        // 3. Announcements Analytics
        $announcementsQuery = Announcement::whereBetween('created_at', [$startDate, $endDate]);
        $this->applyJurisdictionFilter($announcementsQuery, $jurisdictionFilter);
        
        $analytics['announcements'] = [
            'total' => $announcementsQuery->count(),
            'sent' => (clone $announcementsQuery)->whereNotNull('sent_at')->count(),
            'pending' => (clone $announcementsQuery)->whereNull('sent_at')->count(),
            'daily_trend' => $this->getDailyTrend((clone $announcementsQuery), 'created_at'),
        ];

        // 4. Resident Analytics
        $residentsQuery = Resident::whereBetween('created_at', [$startDate, $endDate]);
        $this->applyJurisdictionFilter($residentsQuery, $jurisdictionFilter);
        
        $analytics['residents'] = [
            'total' => $residentsQuery->count(),
            'approved' => (clone $residentsQuery)->where('is_approved', true)->count(),
            'pending' => (clone $residentsQuery)->where('is_approved', false)->count(),
            'daily_trend' => $this->getDailyTrend((clone $residentsQuery), 'created_at'),
        ];

        // 5. Engagement Metrics
        $analytics['engagement'] = [
            'total_submissions' => $analytics['reports']['total'] + $analytics['ideas']['total'],
            'response_rate' => $analytics['reports']['total'] > 0 ? 
                round(($analytics['reports']['resolved'] / $analytics['reports']['total']) * 100, 2) : 0,
            'review_rate' => $analytics['ideas']['total'] > 0 ? 
                round(($analytics['ideas']['reviewed'] / $analytics['ideas']['total']) * 100, 2) : 0,
        ];

        return $analytics;
    }

    /**
     * Get jurisdiction filter based on leader's level.
     */
    private function getJurisdictionFilter($leader)
    {
        switch ($leader->level) {
            case 'province':
                return ['province_id' => $leader->level_id];
            case 'district':
                return ['district_id' => $leader->level_id];
            case 'sector':
                return ['sector_id' => $leader->level_id];
            case 'cell':
                return ['cell_id' => $leader->level_id];
            case 'village':
                return ['village_id' => $leader->level_id];
            default:
                return [];
        }
    }

    /**
     * Apply jurisdiction filter to query.
     */
    private function applyJurisdictionFilter($query, $filter)
    {
        if (empty($filter)) return;

        // Get the model class name to determine the filtering strategy
        $modelClass = get_class($query->getModel());
        
        // For problem reports and ideas, we need to filter through the village relationship
        // since they don't have direct district_id, sector_id, etc. columns
        if ($modelClass === \App\Models\ProblemReport::class || 
            $modelClass === \App\Models\Idea::class) {
            
            foreach ($filter as $field => $value) {
                switch ($field) {
                    case 'province_id':
                        $query->whereHas('village.cell.sector.district.province', function($q) use ($value) {
                            $q->where('id', $value);
                        });
                        break;
                    case 'district_id':
                        $query->whereHas('village.cell.sector.district', function($q) use ($value) {
                            $q->where('id', $value);
                        });
                        break;
                    case 'sector_id':
                        $query->whereHas('village.cell.sector', function($q) use ($value) {
                            $q->where('id', $value);
                        });
                        break;
                    case 'cell_id':
                        $query->whereHas('village.cell', function($q) use ($value) {
                            $q->where('id', $value);
                        });
                        break;
                    case 'village_id':
                        $query->where('village_id', $value);
                        break;
                }
            }
        } else {
            // For other models (announcements, residents), apply direct filters
            foreach ($filter as $field => $value) {
                $query->where($field, $value);
            }
        }
    }

    /**
     * Get daily trend data for charts.
     */
    private function getDailyTrend($query, $dateField)
    {
        return $query->select(DB::raw("DATE($dateField) as date"), DB::raw('count(*) as count'))
            ->groupBy(DB::raw("DATE($dateField)"))
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();
    }

    /**
     * Generate PDF report.
     */
    public function generatePdf(Request $request)
    {
        // Debug logging
        \Log::info('PDF generation started', [
            'user_type' => session('user_type'),
            'leader_id' => session('leader_id'),
            'request_params' => $request->all()
        ]);

        if (session('user_type') !== 'leader') {
            \Log::warning('User is not a leader, redirecting to login');
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = Leader::find($leaderId);

        if (!$leader) {
            \Log::warning('Leader not found, redirecting to login');
            return redirect('login');
        }

        $reportType = $request->get('report_type', 'overview');
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        \Log::info('Generating PDF with params', [
            'report_type' => $reportType,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);

        try {
            $analytics = $this->getAnalyticsData($leader, Carbon::parse($startDate), Carbon::parse($endDate));
            
            \Log::info('Analytics data generated successfully', [
                'reports_total' => $analytics['reports']['total'],
                'ideas_total' => $analytics['ideas']['total']
            ]);

            $pdf = PDF::loadView('web.analytics.pdf.report', compact('analytics', 'leader', 'reportType', 'startDate', 'endDate'));
            
            \Log::info('PDF generated successfully');
            
            return $pdf->download("analytics_report_{$reportType}_{$startDate}_to_{$endDate}.pdf");
        } catch (\Exception $e) {
            \Log::error('PDF generation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json(['error' => 'PDF generation failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Generate Excel report.
     */
    public function generateExcel(Request $request)
    {
        // Debug logging
        \Log::info('Excel generation started', [
            'user_type' => session('user_type'),
            'leader_id' => session('leader_id'),
            'request_params' => $request->all()
        ]);

        if (session('user_type') !== 'leader') {
            \Log::warning('User is not a leader, redirecting to login');
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = Leader::find($leaderId);

        if (!$leader) {
            \Log::warning('Leader not found, redirecting to login');
            return redirect('login');
        }

        $reportType = $request->get('report_type', 'overview');
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $startDateCarbon = Carbon::parse($startDate);
        $endDateCarbon = Carbon::parse($endDate);

        // Get jurisdiction filter
        $jurisdictionFilter = $this->getJurisdictionFilter($leader);

        // Set headers for CSV download
        $filename = "analytics_report_{$reportType}_{$startDate}_to_{$endDate}.csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        return response()->stream(function () use ($reportType, $startDateCarbon, $endDateCarbon, $jurisdictionFilter) {
            $file = fopen('php://output', 'w');

            switch ($reportType) {
                case 'problems':
                    // Export detailed problem reports
                    fputcsv($file, ['ID', 'Problem Type', 'Description', 'Status', 'Escalated', 'Resident Name', 'Resident Phone', 'Village', 'Cell', 'Sector', 'District', 'Created Date', 'Updated Date']);
                    
                    $problemsQuery = ProblemReport::with(['resident', 'village.cell.sector.district'])
                        ->whereBetween('created_at', [$startDateCarbon, $endDateCarbon]);
                    $this->applyJurisdictionFilter($problemsQuery, $jurisdictionFilter);
                    
                    $problems = $problemsQuery->get();
                    
                    foreach ($problems as $problem) {
                        fputcsv($file, [
                            $problem->id,
                            $problem->problem_type,
                            $problem->description,
                            $problem->status,
                            $problem->escalated ? 'Yes' : 'No',
                            $problem->resident ? $problem->resident->full_name : 'Anonymous',
                            $problem->resident ? $problem->resident->phone : 'N/A',
                            $problem->village ? $problem->village->name : 'N/A',
                            $problem->village && $problem->village->cell ? $problem->village->cell->name : 'N/A',
                            $problem->village && $problem->village->cell && $problem->village->cell->sector ? $problem->village->cell->sector->name : 'N/A',
                            $problem->village && $problem->village->cell && $problem->village->cell->sector && $problem->village->cell->sector->district ? $problem->village->cell->sector->district->name : 'N/A',
                            $problem->created_at->format('Y-m-d H:i:s'),
                            $problem->updated_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;

                case 'ideas':
                    // Export detailed ideas
                    fputcsv($file, ['ID', 'Idea Description', 'Anonymous', 'Reviewed', 'Reviewed Date', 'Resident Name', 'Resident Phone', 'Village', 'Cell', 'Sector', 'District', 'Created Date', 'Updated Date']);
                    
                    $ideasQuery = Idea::with(['resident', 'village.cell.sector.district'])
                        ->whereBetween('created_at', [$startDateCarbon, $endDateCarbon]);
                    $this->applyJurisdictionFilter($ideasQuery, $jurisdictionFilter);
                    
                    $ideas = $ideasQuery->get();
                    
                    foreach ($ideas as $idea) {
                        fputcsv($file, [
                            $idea->id,
                            $idea->idea,
                            $idea->anonymous ? 'Yes' : 'No',
                            $idea->reviewed_at ? 'Yes' : 'No',
                            $idea->reviewed_at ? $idea->reviewed_at->format('Y-m-d H:i:s') : 'Not Reviewed',
                            $idea->resident ? $idea->resident->full_name : 'Anonymous',
                            $idea->resident ? $idea->resident->phone : 'N/A',
                            $idea->village ? $idea->village->name : 'N/A',
                            $idea->village && $idea->village->cell ? $idea->village->cell->name : 'N/A',
                            $idea->village && $idea->village->cell && $idea->village->cell->sector ? $idea->village->cell->sector->name : 'N/A',
                            $idea->village && $idea->village->cell && $idea->village->cell->sector && $idea->village->cell->sector->district ? $idea->village->cell->sector->district->name : 'N/A',
                            $idea->created_at->format('Y-m-d H:i:s'),
                            $idea->updated_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;

                case 'announcements':
                    // Export detailed announcements
                    fputcsv($file, ['ID', 'Title', 'Date', 'Time', 'Location', 'Details', 'Helpline', 'Sent', 'Sent Date', 'Village', 'Cell', 'Sector', 'District', 'Province', 'Created Date', 'Updated Date']);
                    
                    $announcementsQuery = Announcement::with(['village.cell.sector.district.province'])
                        ->whereBetween('created_at', [$startDateCarbon, $endDateCarbon]);
                    $this->applyJurisdictionFilter($announcementsQuery, $jurisdictionFilter);
                    
                    $announcements = $announcementsQuery->get();
                    
                    foreach ($announcements as $announcement) {
                        fputcsv($file, [
                            $announcement->id,
                            $announcement->title,
                            $announcement->date,
                            $announcement->time,
                            $announcement->location,
                            $announcement->details,
                            $announcement->helpline ?? 'N/A',
                            $announcement->sent_at ? 'Yes' : 'No',
                            $announcement->sent_at ? $announcement->sent_at->format('Y-m-d H:i:s') : 'Not Sent',
                            $announcement->village ? $announcement->village->name : 'N/A',
                            $announcement->cell ? $announcement->cell->name : 'N/A',
                            $announcement->sector ? $announcement->sector->name : 'N/A',
                            $announcement->district ? $announcement->district->name : 'N/A',
                            $announcement->province ? $announcement->province->name : 'N/A',
                            $announcement->created_at->format('Y-m-d H:i:s'),
                            $announcement->updated_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;

                case 'residents':
                    // Export detailed residents
                    fputcsv($file, ['ID', 'Full Name', 'National ID', 'Phone', 'Language', 'Approved', 'Approved Date', 'Village', 'Cell', 'Sector', 'District', 'Province', 'Created Date', 'Updated Date']);
                    
                    $residentsQuery = Resident::with(['village.cell.sector.district.province'])
                        ->whereBetween('created_at', [$startDateCarbon, $endDateCarbon]);
                    $this->applyJurisdictionFilter($residentsQuery, $jurisdictionFilter);
                    
                    $residents = $residentsQuery->get();
                    
                    foreach ($residents as $resident) {
                        fputcsv($file, [
                            $resident->id,
                            $resident->full_name,
                            $resident->national_id,
                            $resident->phone,
                            $resident->language,
                            $resident->is_approved ? 'Yes' : 'No',
                            $resident->is_approved ? $resident->updated_at->format('Y-m-d H:i:s') : 'Not Approved',
                            $resident->village ? $resident->village->name : 'N/A',
                            $resident->village && $resident->village->cell ? $resident->village->cell->name : 'N/A',
                            $resident->village && $resident->village->cell && $resident->village->cell->sector ? $resident->village->cell->sector->name : 'N/A',
                            $resident->village && $resident->village->cell && $resident->village->cell->sector && $resident->village->cell->sector->district ? $resident->village->cell->sector->district->name : 'N/A',
                            $resident->village && $resident->village->cell && $resident->village->cell->sector && $resident->village->cell->sector->district && $resident->village->cell->sector->district->province ? $resident->village->cell->sector->district->province->name : 'N/A',
                            $resident->created_at->format('Y-m-d H:i:s'),
                            $resident->updated_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;

                default: // overview
                    // Export summary statistics
                    $analytics = $this->getAnalyticsData($leader, $startDateCarbon, $endDateCarbon);
                    
                    fputcsv($file, ['Metric', 'Value']);
                    fputcsv($file, ['Total Problem Reports', $analytics['reports']['total']]);
                    fputcsv($file, ['Pending Problem Reports', $analytics['reports']['pending']]);
                    fputcsv($file, ['Resolved Problem Reports', $analytics['reports']['resolved']]);
                    fputcsv($file, ['Total Ideas', $analytics['ideas']['total']]);
                    fputcsv($file, ['Reviewed Ideas', $analytics['ideas']['reviewed']]);
                    fputcsv($file, ['Total Announcements', $analytics['announcements']['total']]);
                    fputcsv($file, ['Sent Announcements', $analytics['announcements']['sent']]);
                    fputcsv($file, ['Total Residents', $analytics['residents']['total']]);
                    fputcsv($file, ['Approved Residents', $analytics['residents']['approved']]);
                    fputcsv($file, ['Report Period', $startDateCarbon->format('Y-m-d') . ' to ' . $endDateCarbon->format('Y-m-d')]);
                    break;
            }

            fclose($file);
        }, 200, $headers);
    }

    /**
     * Get trend analysis data.
     */
    public function trendAnalysis(Request $request)
    {
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = Leader::find($leaderId);

        if (!$leader) {
            return redirect('login');
        }

        $period = $request->get('period', '30'); // days
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($period);

        $jurisdictionFilter = $this->getJurisdictionFilter($leader);

        // Get trend data
        $trends = [
            'problem_types' => $this->getProblemTypeTrends($jurisdictionFilter, $startDate, $endDate),
            'submission_times' => $this->getSubmissionTimeTrends($jurisdictionFilter, $startDate, $endDate),
            'escalation_patterns' => $this->getEscalationPatterns($jurisdictionFilter, $startDate, $endDate),
        ];

        return view('web.analytics.trends', compact('trends', 'leader', 'period'));
    }

    /**
     * Get problem type trends.
     */
    private function getProblemTypeTrends($filter, $startDate, $endDate)
    {
        $query = ProblemReport::whereBetween('created_at', [$startDate, $endDate]);
        $this->applyJurisdictionFilter($query, $filter);

        return $query->select('problem_type', DB::raw('count(*) as count'))
            ->groupBy('problem_type')
            ->orderBy('count', 'desc')
            ->get();
    }

    /**
     * Get submission time trends.
     */
    private function getSubmissionTimeTrends($filter, $startDate, $endDate)
    {
        $query = ProblemReport::whereBetween('created_at', [$startDate, $endDate]);
        $this->applyJurisdictionFilter($query, $filter);

        return $query->select(DB::raw('HOUR(created_at) as hour'), DB::raw('count(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
    }

    /**
     * Get escalation patterns.
     */
    private function getEscalationPatterns($filter, $startDate, $endDate)
    {
        $query = ProblemReport::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'escalated');
        $this->applyJurisdictionFilter($query, $filter);

        return $query->select('current_level', DB::raw('count(*) as count'))
            ->groupBy('current_level')
            ->orderBy('count', 'desc')
            ->get();
    }
} 