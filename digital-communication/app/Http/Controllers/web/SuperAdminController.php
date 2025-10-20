<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Leader;
use App\Models\Resident;
use App\Models\Announcement;
use App\Models\ProblemReport;
use App\Models\Idea;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        // No middleware in constructor - apply directly in methods that need it
    }

    /**
     * Display the super admin dashboard.
     */
    public function dashboard()
    {
        try {
            // Check if user is a province leader using session
            if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
                return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
            }
            
            $provinceId = session('leader_level_id');
            
            // Use lightweight caching for better performance (5 minutes)
            $cacheKey = "super_admin_dashboard_{$provinceId}";
            $cachedData = cache()->remember($cacheKey, 300, function() use ($provinceId) {
                $province = Province::find($provinceId);
                
                if (!$province) {
                    return null;
                }

                // Get province statistics
                $stats = $this->getProvinceStats($provinceId);
                
                // Get recent activity
                $recentActivity = $this->getRecentActivity($provinceId);
                
                // Get leader distribution
                $leaderDistribution = $this->getLeaderDistribution($provinceId);
                
                // Get top performing districts
                $topDistricts = $this->getTopPerformingDistricts($provinceId);

                return [
                    'province' => [
                        'id' => $province->id,
                        'province' => $province->province,
                        'created_at' => $province->created_at,
                        'updated_at' => $province->updated_at
                    ],
                    'stats' => $stats,
                    'recentActivity' => $recentActivity,
                    'leaderDistribution' => $leaderDistribution,
                    'topDistricts' => $topDistricts
                ];
            });
            
            if (!$cachedData) {
                return redirect()->route('login')->with('error', 'Province not found.');
            }

            // Extract data from cache and convert arrays back to objects for views
            $province = (object) $cachedData['province']; // Convert back to object for view
            $stats = $cachedData['stats'];
            $recentActivity = $cachedData['recentActivity'];
            $leaderDistribution = $cachedData['leaderDistribution'];
            $topDistricts = $cachedData['topDistricts'];

            // Get recent leaders for the dashboard
            $recentLeaders = Leader::where(function($q) use ($provinceId) {
                // Province leaders
                $q->where('level', 'province')->where('level_id', $provinceId);
            })
            ->orWhere(function($q) use ($provinceId) {
                // District leaders in this province
                $q->where('level', 'district')
                  ->whereIn('level_id', District::where('province_id', $provinceId)->pluck('id'));
            })
            ->orWhere(function($q) use ($provinceId) {
                // Sector leaders in this province
                $q->where('level', 'sector')
                  ->whereIn('level_id', Sector::whereHas('district', function($subQ) use ($provinceId) {
                      $subQ->where('province_id', $provinceId);
                  })->pluck('id'));
            })
            ->orWhere(function($q) use ($provinceId) {
                // Cell leaders in this province
                $q->where('level', 'cell')
                  ->whereIn('level_id', Cell::whereHas('sector.district', function($subQ) use ($provinceId) {
                      $subQ->where('province_id', $provinceId);
                  })->pluck('id'));
            })
            ->orWhere(function($q) use ($provinceId) {
                // Village leaders in this province
                $q->where('level', 'village')
                  ->whereIn('level_id', Village::whereHas('cell.sector.district', function($subQ) use ($provinceId) {
                      $subQ->where('province_id', $provinceId);
                  })->pluck('id'));
            })
            ->with(['province', 'district', 'sector', 'cell', 'village'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

            return view('web.super-admin.dashboard', compact(
                'province', 
                'stats', 
                'recentActivity', 
                'leaderDistribution', 
                'topDistricts',
                'recentLeaders'
            ));
            
        } catch (\Exception $e) {
            \Log::error('Dashboard Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response('Error: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get province-wide statistics.
     */
    private function getProvinceStats($provinceId)
    {
        $stats = [
            'total_districts' => District::where('province_id', $provinceId)->count(),
            'total_sectors' => Sector::whereHas('district', function($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })->count(),
            'total_cells' => Cell::whereHas('sector.district', function($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })->count(),
            'total_villages' => Village::whereHas('cell.sector.district', function($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })->count(),
            'total_leaders' => Leader::where(function($q) use ($provinceId) {
                $q->where('level', 'province')->where('level_id', $provinceId)
                  ->orWhere('level', 'district')->whereIn('level_id', District::where('province_id', $provinceId)->pluck('id'))
                  ->orWhere('level', 'sector')->whereIn('level_id', Sector::whereHas('district', function($subQ) use ($provinceId) {
                      $subQ->where('province_id', $provinceId);
                  })->pluck('id'))
                  ->orWhere('level', 'cell')->whereIn('level_id', Cell::whereHas('sector.district', function($subQ) use ($provinceId) {
                      $subQ->where('province_id', $provinceId);
                  })->pluck('id'))
                  ->orWhere('level', 'village')->whereIn('level_id', Village::whereHas('cell.sector.district', function($subQ) use ($provinceId) {
                      $subQ->where('province_id', $provinceId);
                  })->pluck('id'));
            })->count(),
            'escalated_reports' => ProblemReport::whereHas('village.cell.sector.district', function($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })->where('status', 'escalated')->count(),
            'pending_escalations' => ProblemReport::whereHas('village.cell.sector.district', function($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })->where('current_level', 'province')->where('status', 'pending')->count(),
        ];

        return $stats;
    }

    /**
     * Get recent activity across the province.
     */
    private function getRecentActivity($provinceId)
    {
        $activity = [];

        // Recent announcements
        $recentAnnouncements = Announcement::whereHas('village.cell.sector.district.province', function($q) use ($provinceId) {
            $q->where('id', $provinceId);
        })
        ->with(['village.cell.sector.district'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

        foreach ($recentAnnouncements as $announcement) {
            $activity[] = [
                'type' => 'announcement',
                'title' => $announcement->title,
                'location' => $announcement->village->village ?? 'N/A',
                'date' => $announcement->created_at,
                'icon' => 'megaphone',
                'color' => 'blue'
            ];
        }

        // Recent reports
        $recentReports = ProblemReport::whereHas('village.cell.sector.district.province', function($q) use ($provinceId) {
            $q->where('id', $provinceId);
        })
        ->with(['village.cell.sector.district', 'resident'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

        foreach ($recentReports as $report) {
            $activity[] = [
                'type' => 'report',
                'title' => Str::limit($report->problem_description, 50),
                'location' => $report->village->village ?? 'N/A',
                'date' => $report->created_at,
                'status' => $report->status,
                'icon' => 'exclamation-triangle',
                'color' => $report->status === 'resolved' ? 'green' : 'red'
            ];
        }

        // Recent ideas
        $recentIdeas = Idea::whereHas('village.cell.sector.district.province', function($q) use ($provinceId) {
            $q->where('id', $provinceId);
        })
        ->with(['village.cell.sector.district', 'resident'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

        foreach ($recentIdeas as $idea) {
            $activity[] = [
                'type' => 'idea',
                'title' => Str::limit($idea->idea, 50),
                'location' => $idea->village->village ?? 'N/A',
                'date' => $idea->created_at,
                'reviewed' => $idea->reviewed_at ? true : false,
                'icon' => 'light-bulb',
                'color' => $idea->reviewed_at ? 'green' : 'yellow'
            ];
        }

        // Sort by date and limit to 10 most recent
        usort($activity, function($a, $b) {
            return $b['date']->timestamp - $a['date']->timestamp;
        });

        return array_slice($activity, 0, 10);
    }

    /**
     * Get leader distribution across the province.
     */
    private function getLeaderDistribution($provinceId)
    {
        $distribution = [];

        // Count leaders by level - properly filtered by province
        $levels = ['province', 'district', 'sector', 'cell', 'village'];
        
        foreach ($levels as $level) {
            if ($level === 'province') {
                // Province leaders for this specific province
                $count = Leader::where('level', $level)->where('level_id', $provinceId)->count();
            } elseif ($level === 'district') {
                // District leaders in this province
                $count = Leader::where('level', $level)
                    ->whereIn('level_id', District::where('province_id', $provinceId)->pluck('id'))
                    ->count();
            } elseif ($level === 'sector') {
                // Sector leaders in this province
                $count = Leader::where('level', $level)
                    ->whereIn('level_id', Sector::whereHas('district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->pluck('id'))
                    ->count();
            } elseif ($level === 'cell') {
                // Cell leaders in this province
                $count = Leader::where('level', $level)
                    ->whereIn('level_id', Cell::whereHas('sector.district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->pluck('id'))
                    ->count();
            } elseif ($level === 'village') {
                // Village leaders in this province
                $count = Leader::where('level', $level)
                    ->whereIn('level_id', Village::whereHas('cell.sector.district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->pluck('id'))
                    ->count();
            }
                
            $distribution[$level] = $count;
        }

        return $distribution;
    }

    /**
     * Get top performing districts based on activity.
     */
    private function getTopPerformingDistricts($provinceId)
    {
        // Use lightweight queries to avoid massive data caching
        $districtStats = District::where('province_id', $provinceId)
            ->get()
            ->map(function($district) {
                // Get counts directly without loading relationships
                $residentCount = Resident::whereHas('village.cell.sector.district', function($q) use ($district) {
                    $q->where('id', $district->id);
                })->count();
                
                $reportCount = ProblemReport::whereHas('village.cell.sector.district', function($q) use ($district) {
                    $q->where('id', $district->id);
                })->count();
                
                $ideaCount = Idea::whereHas('village.cell.sector.district', function($q) use ($district) {
                    $q->where('id', $district->id);
                })->count();
                
                $announcementCount = Announcement::whereHas('village.cell.sector.district', function($q) use ($district) {
                    $q->where('id', $district->id);
                })->count();

                return [
                    'district' => [
                        'id' => $district->id,
                        'district' => $district->district,
                        'created_at' => $district->created_at,
                        'updated_at' => $district->updated_at
                    ],
                    'resident_count' => $residentCount,
                    'report_count' => $reportCount,
                    'idea_count' => $ideaCount,
                    'announcement_count' => $announcementCount,
                    'activity_score' => $residentCount + ($reportCount * 2) + ($ideaCount * 2) + ($announcementCount * 3)
                ];
            })
            ->sortByDesc('activity_score')
            ->take(5)
            ->values()
            ->toArray();

        return $districtStats;
    }

    /**
     * Display province management page.
     */
    public function provinceManagement()
    {
        try {
            // Check if user is a province leader using session
            if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
                return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
            }
            
            $provinceId = session('leader_level_id');
            
            // Use caching for better performance
            $cacheKey = "province_stats_{$provinceId}";
            $cachedData = cache()->remember($cacheKey, 300, function() use ($provinceId) {
                $province = Province::find($provinceId);
                
                if (!$province) {
                    return null;
                }

                // Get counts efficiently with single queries
                $districts = District::where('province_id', $provinceId)->count();
                $sectors = Sector::whereHas('district', function($q) use ($provinceId) {
                    $q->where('province_id', $provinceId);
                })->count();
                $villages = Village::whereHas('cell.sector.district', function($q) use ($provinceId) {
                    $q->where('province_id', $provinceId);
                })->count();

                return [
                    'province' => [
                        'id' => $province->id,
                        'province' => $province->province,
                        'created_at' => $province->created_at,
                        'updated_at' => $province->updated_at
                    ],
                    'districts' => $districts,
                    'sectors' => $sectors,
                    'villages' => $villages
                ];
            });
            
            if (!$cachedData) {
                return redirect()->route('login')->with('error', 'Province not found.');
            }

            // Extract data from cache and convert arrays back to objects for views
            $province = (object) $cachedData['province']; // Convert back to object for view
            $districts = $cachedData['districts'];
            $sectors = $cachedData['sectors'];
            $villages = $cachedData['villages'];

            // Debug information
            \Log::info('Province Management Debug', [
                'user_type' => session('user_type'),
                'leader_level' => session('leader_level'),
                'province_id' => $provinceId,
                'province' => $province,
                'districts_count' => $districts,
                'sectors_count' => $sectors,
                'villages_count' => $villages
            ]);

            // Check if view exists
            if (!view()->exists('web.super-admin.province-management')) {
                \Log::error('View not found: web.super-admin.province-management');
                return response('View not found', 500);
            }

            return view('web.super-admin.province-management', compact('province', 'districts', 'sectors', 'villages'));
            
        } catch (\Exception $e) {
            \Log::error('Province Management Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response('Error: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display leader management page.
     */
    public function leaderManagement()
    {
        try {
            // Check if user is a province leader using session
            if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
                return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
            }
            
            $provinceId = session('leader_level_id');
            
            // Use lightweight caching for better performance
            $cacheKey = "province_leaders_{$provinceId}";
            $leaders = cache()->remember($cacheKey, 300, function() use ($provinceId) {
                // Simplified query - get leaders by level with basic filtering
                return Leader::where(function($q) use ($provinceId) {
                    // Province leaders
                    $q->where('level', 'province')->where('level_id', $provinceId);
                })
                ->orWhere(function($q) use ($provinceId) {
                    // District leaders in this province
                    $q->where('level', 'district')
                      ->whereIn('level_id', District::where('province_id', $provinceId)->pluck('id'));
                })
                ->orWhere(function($q) use ($provinceId) {
                    // Sector leaders in this province
                    $q->where('level', 'sector')
                      ->whereIn('level_id', Sector::whereHas('district', function($subQ) use ($provinceId) {
                          $subQ->where('province_id', $provinceId);
                      })->pluck('id'));
                })
                ->orWhere(function($q) use ($provinceId) {
                    // Cell leaders in this province
                    $q->where('level', 'cell')
                      ->whereIn('level_id', Cell::whereHas('sector.district', function($subQ) use ($provinceId) {
                          $subQ->where('province_id', $provinceId);
                      })->pluck('id'));
                })
                ->orWhere(function($q) use ($provinceId) {
                    // Village leaders in this province
                    $q->where('level', 'village')
                      ->whereIn('level_id', Village::whereHas('cell.sector.district', function($subQ) use ($provinceId) {
                          $subQ->where('province_id', $provinceId);
                      })->pluck('id'));
                })
                ->select('id', 'full_name', 'level', 'phone', 'created_at', 'updated_at')
                ->orderBy('level')
                ->orderBy('full_name')
                ->get()
                ->map(function($leader) {
                    return [
                        'id' => $leader->id,
                        'full_name' => $leader->full_name,
                        'level' => $leader->level,
                        'phone' => $leader->phone,
                        'created_at' => $leader->created_at,
                        'updated_at' => $leader->updated_at
                    ];
                })
                ->toArray();
            });

            // Convert array back to collection of objects for the view
            $leaders = collect($leaders)->map(function($leader) {
                return (object) $leader;
            });

            return view('web.super-admin.leader-management', compact('leaders'));
            
        } catch (\Exception $e) {
            \Log::error('Leader Management Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response('Error: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display province analytics page.
     */
    public function analytics()
    {
        try {
            // Check if user is a province leader using session
            if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
                return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
            }
            
            $provinceId = session('leader_level_id');
            $province = Province::find($provinceId);
            
            if (!$province) {
                return redirect()->route('login')->with('error', 'Province not found.');
            }

            return view('web.super-admin.analytics', compact('province'));
            
        } catch (\Exception $e) {
            \Log::error('Analytics Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response('Error: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get detailed province analytics.
     */
    private function getProvinceAnalytics($provinceId)
    {
        $analytics = [];

        // Monthly trends
        $analytics['monthly_reports'] = ProblemReport::whereHas('village.cell.sector.district.province', function($q) use ($provinceId) {
            $q->where('id', $provinceId);
        })
        ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $analytics['monthly_ideas'] = Idea::whereHas('village.cell.sector.district.province', function($q) use ($provinceId) {
            $q->where('id', $provinceId);
        })
        ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // District comparison
        $analytics['district_comparison'] = District::where('province_id', $provinceId)
            ->with(['sectors.cells.villages'])
            ->get()
            ->map(function($district) {
                $residentCount = 0;
                $reportCount = 0;
                $ideaCount = 0;

                foreach ($district->sectors as $sector) {
                    foreach ($sector->cells as $cell) {
                        foreach ($cell->villages as $village) {
                            $residentCount += $village->residents()->count();
                            $reportCount += $village->problemReports()->count();
                            $ideaCount += $village->ideas()->count();
                        }
                    }
                }

                return [
                    'district' => $district->district,
                    'resident_count' => $residentCount,
                    'report_count' => $reportCount,
                    'idea_count' => $ideaCount
                ];
            });

        return $analytics;
    }

    /**
     * Clear all caches for a specific province
     */
    private function clearProvinceCaches($provinceId)
    {
        $cacheKeys = [
            "super_admin_dashboard_{$provinceId}",
            "province_management_{$provinceId}",
            "province_leaders_{$provinceId}",
            "province_stats_{$provinceId}"
        ];
        
        foreach ($cacheKeys as $key) {
            cache()->forget($key);
        }
        
        \Log::info("Cleared caches for province: {$provinceId}");
    }
} 