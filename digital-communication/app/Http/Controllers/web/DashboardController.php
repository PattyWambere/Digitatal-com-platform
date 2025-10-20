<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Resident;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     */
    public function index()
    {
        // Check if user is authenticated as a Resident
        if (session('user_type') === 'resident') {
            $residentId = session('resident_id');
            $resident = Resident::find($residentId);
            
            if (!$resident) {
                return redirect('login');
            }
            
            return $this->residentDashboard($resident);
        }
        
        // Check if user is authenticated as a Leader
        if (session('user_type') === 'leader') {
            $leaderId = session('leader_id');
            $leader = \App\Models\Leader::find($leaderId);
            
            if (!$leader) {
                return redirect('login');
            }
            
            return $this->leaderDashboard($leader);
        }
        
        // Check if user is authenticated as a User (Super Admin)
        $user = Auth::user();
        
        if (!$user) {
            return redirect('login');
        }

        // Determine which dashboard to show based on role
        if ($user->hasRole('super-admin')) {
            return $this->superAdminDashboard();
        } else {
            // Default dashboard for users without specific roles
            return $this->defaultDashboard();
        }
    }

    /**
     * Super Admin Dashboard
     */
    private function superAdminDashboard()
    {
        $stats = [
            'total_residents' => \App\Models\Resident::count(),
            'total_leaders' => \App\Models\Leader::count(),
            'pending_reports' => \App\Models\ProblemReport::where('status', 'pending')->count(),
            'total_announcements' => \App\Models\Announcement::count(),
        ];

        return view('dashboard.super-admin', [
            'user' => Auth::user(),
            'role' => 'Super Admin',
            'stats' => $stats
        ]);
    }

    /**
     * Leader Dashboard (District, Sector, Cell, Village)
     */
    private function leaderDashboard($leader = null)
    {
        if (!$leader) {
            $leaderId = session('leader_id');
            $leader = \App\Models\Leader::find($leaderId);
        }
        
        // Security check: Ensure the leader can only access their own data
        if (!$leader) {
            return redirect('login')->with('error', 'Access denied or invalid leader data.');
        }
        
        // Check if leader is deactivated
        if (!$leader->is_active) {
            return redirect()->route('access.denied');
        }
        
        if (!$this->validateLeaderAccess($leader)) {
            return redirect('login')->with('error', 'Access denied or invalid leader data.');
        }
        
        $role = ucfirst($leader->level) . ' Leader';

        // Get location-based statistics
        $stats = $this->getLeaderStats($leader);
        
        // Get recent data for dashboard
        $recentData = $this->getLeaderRecentData($leader);
        
        // Get top performing districts for province and district leaders
        $topDistricts = collect();
        if (in_array($leader->level, ['province', 'district'])) {
            $topDistricts = $this->getTopPerformingDistricts($leader);
        }

        return view('dashboard.leader', [
            'user' => $leader,
            'role' => $role,
            'stats' => $stats,
            'recentData' => $recentData,
            'topDistricts' => $topDistricts
        ]);
    }

    /**
     * Resident Dashboard
     */
    private function residentDashboard($resident = null)
    {
        if (!$resident) {
            $residentId = session('resident_id');
            $resident = Resident::find($residentId);
        }
        
        $stats = [
            'submitted_reports' => \App\Models\ProblemReport::where('resident_id', $resident->id)->count(),
            'pending_reports' => \App\Models\ProblemReport::where('resident_id', $resident->id)->where('status', 'pending')->count(),
            'resolved_reports' => \App\Models\ProblemReport::where('resident_id', $resident->id)->where('status', 'resolved')->count(),
            'submitted_ideas' => \App\Models\Idea::where('resident_id', $resident->id)->count(),
        ];

        // Get resident's reports (latest 5)
        $reports = \App\Models\ProblemReport::where('resident_id', $resident->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get recent announcements for the resident's location
        $announcements = \App\Models\Announcement::where(function($query) use ($resident) {
            // Village-level announcements for resident's village (check first)
            $query->where(function($subQ) use ($resident) {
                $subQ->whereNotNull('village_id')
                     ->where('village_id', $resident->village_id);
            })
            // Cell-level announcements for resident's cell
            ->orWhere(function($subQ) use ($resident) {
                $subQ->whereNotNull('cell_id')
                     ->whereNull('village_id')
                     ->where('cell_id', $resident->cell_id);
            })
            // Sector-level announcements for resident's sector
            ->orWhere(function($subQ) use ($resident) {
                $subQ->whereNotNull('sector_id')
                     ->whereNull('cell_id')
                     ->where('sector_id', $resident->sector_id);
            })
            // District-level announcements for resident's district
            ->orWhere(function($subQ) use ($resident) {
                $subQ->whereNotNull('district_id')
                     ->whereNull('sector_id')
                     ->where('district_id', $resident->district_id);
            })
            // Province-level announcements for resident's province
            ->orWhere(function($subQ) use ($resident) {
                $subQ->whereNotNull('province_id')
                     ->whereNull('district_id')
                     ->where('province_id', $resident->province_id);
            })
            // Global announcements (no specific location)
            ->orWhereNull('province_id');
        })
        ->orderBy('created_at', 'desc')
        ->take(3)
        ->get();

        return view('dashboard.resident', [
            'user' => $resident,
            'role' => 'Resident',
            'stats' => $stats,
            'reports' => $reports,
            'announcements' => $announcements
        ]);
    }

    /**
     * Default Dashboard
     */
    private function defaultDashboard()
    {
        return view('dashboard.default', [
            'user' => Auth::user(),
            'role' => 'User',
        ]);
    }

    /**
     * Get leader statistics based on leader's location
     */
    private function getLeaderStats($leader)
    {
        $stats = [
            'total_residents' => 0,
            'pending_reports' => 0,
            'resolved_reports' => 0,
            'total_announcements' => 0,
        ];

        // Filter by location based on leader level
        switch ($leader->level) {
            case 'province':
                $stats['total_residents'] = \App\Models\Resident::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                })->count();
                $stats['pending_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                })->where('status', 'pending')->count();
                $stats['resolved_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                })->where('status', 'resolved')->count();
                $stats['total_announcements'] = \App\Models\Announcement::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                })->count();
                break;
                
            case 'district':
                $stats['total_residents'] = \App\Models\Resident::where('district_id', $leader->level_id)->count();
                $stats['pending_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->where('status', 'pending')->count();
                $stats['resolved_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->where('status', 'resolved')->count();
                $stats['total_announcements'] = \App\Models\Announcement::where('district_id', $leader->level_id)->count();
                break;
                
            case 'sector':
                $stats['total_residents'] = \App\Models\Resident::where('sector_id', $leader->level_id)->count();
                $stats['pending_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->where('status', 'pending')->count();
                $stats['resolved_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->where('status', 'resolved')->count();
                $stats['total_announcements'] = \App\Models\Announcement::where('sector_id', $leader->level_id)->count();
                break;
                
            case 'cell':
                $stats['total_residents'] = \App\Models\Resident::where('cell_id', $leader->level_id)->count();
                $stats['pending_reports'] = \App\Models\ProblemReport::whereHas('village.cell', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->where('status', 'pending')->count();
                $stats['resolved_reports'] = \App\Models\ProblemReport::whereHas('village.cell', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->where('status', 'resolved')->count();
                $stats['total_announcements'] = \App\Models\Announcement::where('cell_id', $leader->level_id)->count();
                break;
                
            case 'village':
                $stats['total_residents'] = \App\Models\Resident::where('village_id', $leader->level_id)->count();
                $stats['pending_reports'] = \App\Models\ProblemReport::where('village_id', $leader->level_id)->where('status', 'pending')->count();
                $stats['resolved_reports'] = \App\Models\ProblemReport::where('village_id', $leader->level_id)->where('status', 'resolved')->count();
                $stats['total_announcements'] = \App\Models\Announcement::where('village_id', $leader->level_id)->count();
                break;
        }

        return $stats;
    }

    /**
     * Get recent data for leader dashboard
     */
    private function getLeaderRecentData($leader)
    {
        $data = [
            'recent_reports' => collect(),
            'recent_announcements' => collect(),
            'recent_ideas' => collect(),
            'pending_residents' => collect(),
        ];

        // Get recent reports based on leader level
        switch ($leader->level) {
            case 'province':
                $data['recent_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                })->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                
                $data['recent_announcements'] = \App\Models\Announcement::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                })->orderBy('created_at', 'desc')->take(5)->get();
                    
                $data['pending_residents'] = \App\Models\Resident::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                })->where('is_approved', false)->orderBy('created_at', 'desc')->take(5)->get();
                break;
                
            case 'district':
                $data['recent_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                
                $data['recent_announcements'] = \App\Models\Announcement::where('district_id', $leader->level_id)
                    ->orderBy('created_at', 'desc')->take(5)->get();
                    
                $data['pending_residents'] = \App\Models\Resident::where('district_id', $leader->level_id)
                    ->where('is_approved', false)->orderBy('created_at', 'desc')->take(5)->get();
                break;
                
            case 'sector':
                $data['recent_reports'] = \App\Models\ProblemReport::whereHas('village.cell.sector', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                
                $data['recent_announcements'] = \App\Models\Announcement::where('sector_id', $leader->level_id)
                    ->orderBy('created_at', 'desc')->take(5)->get();
                    
                $data['pending_residents'] = \App\Models\Resident::where('sector_id', $leader->level_id)
                    ->where('is_approved', false)->orderBy('created_at', 'desc')->take(5)->get();
                break;
                
            case 'cell':
                $data['recent_reports'] = \App\Models\ProblemReport::whereHas('village.cell', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                
                $data['recent_announcements'] = \App\Models\Announcement::where('cell_id', $leader->level_id)
                    ->orderBy('created_at', 'desc')->take(5)->get();
                    
                $data['pending_residents'] = \App\Models\Resident::where('cell_id', $leader->level_id)
                    ->where('is_approved', false)->orderBy('created_at', 'desc')->take(5)->get();
                break;
                
            case 'village':
                $data['recent_reports'] = \App\Models\ProblemReport::where('village_id', $leader->level_id)
                    ->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                
                $data['recent_announcements'] = \App\Models\Announcement::where('village_id', $leader->level_id)
                    ->orderBy('created_at', 'desc')->take(5)->get();
                    
                $data['pending_residents'] = \App\Models\Resident::where('village_id', $leader->level_id)
                    ->where('is_approved', false)->orderBy('created_at', 'desc')->take(5)->get();
                break;
        }

        // Get recent ideas based on leader level
        switch ($leader->level) {
            case 'province':
                $data['recent_ideas'] = \App\Models\Idea::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                })->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                break;
            case 'district':
                $data['recent_ideas'] = \App\Models\Idea::whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                break;
            case 'sector':
                $data['recent_ideas'] = \App\Models\Idea::whereHas('village.cell.sector', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                break;
            case 'cell':
                $data['recent_ideas'] = \App\Models\Idea::whereHas('village.cell', function ($q) use ($leader) {
                    $q->where('id', $leader->level_id);
                })->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                break;
            case 'village':
                $data['recent_ideas'] = \App\Models\Idea::where('village_id', $leader->level_id)
                    ->with(['resident', 'village'])->orderBy('created_at', 'desc')->take(5)->get();
                break;
        }

        return $data;
    }

    /**
     * Get top performing districts based on activity.
     */
    private function getTopPerformingDistricts($leader)
    {
        $districts = collect();
        
        if ($leader->level === 'province') {
            // For province leaders, get all districts in their province
            $districts = \App\Models\District::where('province_id', $leader->level_id)->get();
        } elseif ($leader->level === 'district') {
            // For district leaders, only show their own district
            $districts = \App\Models\District::where('id', $leader->level_id)->get();
        }
        
        if ($districts->isEmpty()) {
            return collect();
        }

        $districtStats = $districts->map(function($district) {
            // Get counts directly without loading relationships
            $residentCount = \App\Models\Resident::whereHas('village.cell.sector.district', function($q) use ($district) {
                $q->where('id', $district->id);
            })->count();
            
            $reportCount = \App\Models\ProblemReport::whereHas('village.cell.sector.district', function($q) use ($district) {
                $q->where('id', $district->id);
            })->count();
            
            $ideaCount = \App\Models\Idea::whereHas('village.cell.sector.district', function($q) use ($district) {
                $q->where('id', $district->id);
            })->count();
            
            $announcementCount = \App\Models\Announcement::whereHas('village.cell.sector.district', function($q) use ($district) {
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
        ->values();

        return $districtStats;
    }

    /**
     * Validate that the leader can only access their own province's data
     */
    private function validateLeaderAccess($leader)
    {
        // Ensure the leader exists and has valid session data
        if (!$leader || !session('leader_id') || session('leader_id') !== $leader->id) {
            return false;
        }

        // Check if leader is active
        if (!$leader->is_active) {
            return false;
        }

        // For province leaders, ensure they can only access their own province
        if ($leader->level === 'province') {
            $provinceId = session('leader_level_id');
            if ($provinceId !== $leader->level_id) {
                return false;
            }
        }

        // For other leader levels, ensure they're within the province hierarchy
        if (in_array($leader->level, ['district', 'sector', 'cell', 'village'])) {
            $provinceId = session('leader_level_id');
            if ($provinceId && $provinceId !== $leader->level_id) {
                // Check if the leader's location is within the province
                $isInProvince = $this->isLeaderInProvince($leader, $provinceId);
                if (!$isInProvince) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Check if a leader's location is within a specific province
     */
    private function isLeaderInProvince($leader, $provinceId)
    {
        switch ($leader->level) {
            case 'district':
                return \App\Models\District::where('id', $leader->level_id)
                    ->where('province_id', $provinceId)
                    ->exists();
            case 'sector':
                return \App\Models\Sector::where('id', $leader->level_id)
                    ->whereHas('district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->exists();
            case 'cell':
                return \App\Models\Cell::where('id', $leader->level_id)
                    ->whereHas('sector.district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->exists();
            case 'village':
                return \App\Models\Village::where('id', $leader->level_id)
                    ->whereHas('cell.sector.district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->exists();
            default:
                return false;
        }
    }
}
