<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Models\Leader;
use App\Models\Announcement;
use App\Models\ProblemReport;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfExportController extends Controller
{
    public function __construct()
    {
        // No middleware needed - authentication is handled by authenticate.any middleware
    }

    /**
     * Export residents to PDF
     */
    public function exportResidents(Request $request)
    {
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = Leader::find($leaderId);
        
        if (!$leader) {
            return redirect('login');
        }

        $query = Resident::with(['province', 'district', 'sector', 'cell', 'village']);

        // Filter by location based on leader level
        switch ($leader->level) {
            case 'province':
                $query->whereHas('village.cell.sector.district', function ($q) use ($leader) {
                    $q->where('province_id', $leader->level_id);
                });
                break;
            case 'district':
                $query->where('district_id', $leader->level_id);
                break;
            case 'sector':
                $query->where('sector_id', $leader->level_id);
                break;
            case 'cell':
                $query->where('cell_id', $leader->level_id);
                break;
            case 'village':
                $query->where('village_id', $leader->level_id);
                break;
        }

        // Apply filters
        if ($request->has('status')) {
            if ($request->status === 'pending') {
                $query->where('is_approved', false);
            } elseif ($request->status === 'approved') {
                $query->where('is_approved', true);
            }
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        $residents = $query->orderBy('created_at', 'desc')->get();

        $pdf = PDF::loadView('exports.residents-pdf', compact('residents', 'leader'));
        return $pdf->download('residents-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export leaders to PDF (for province leaders)
     */
    public function exportLeaders(Request $request)
    {
        if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
            return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
        }

        $provinceId = session('leader_level_id');
        
        $query = Leader::where(function($q) use ($provinceId) {
            $q->where('level', 'province')->where('level_id', $provinceId);
        })
        ->orWhere(function($q) use ($provinceId) {
            $q->where('level', 'district')
              ->whereIn('level_id', \App\Models\District::where('province_id', $provinceId)->pluck('id'));
        })
        ->orWhere(function($q) use ($provinceId) {
            $q->where('level', 'sector')
              ->whereIn('level_id', \App\Models\Sector::whereHas('district', function($subQ) use ($provinceId) {
                  $subQ->where('province_id', $provinceId);
              })->pluck('id'));
        })
        ->orWhere(function($q) use ($provinceId) {
            $q->where('level', 'cell')
              ->whereIn('level_id', \App\Models\Cell::whereHas('sector.district', function($subQ) use ($provinceId) {
                  $subQ->where('province_id', $provinceId);
              })->pluck('id'));
        })
        ->orWhere(function($q) use ($provinceId) {
            $q->where('level', 'village')
              ->whereIn('level_id', \App\Models\Village::whereHas('cell.sector.district', function($subQ) use ($provinceId) {
                  $subQ->where('province_id', $provinceId);
              })->pluck('id'));
        });

        // Apply filters
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $leaders = $query->with(['province', 'district', 'sector', 'cell', 'village'])
        ->orderBy('level')
        ->orderBy('full_name')
        ->get();

        $pdf = PDF::loadView('exports.leaders-pdf', compact('leaders'));
        return $pdf->download('leaders-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export announcements to PDF
     */
    public function exportAnnouncements(Request $request)
    {
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = Leader::find($leaderId);
        
        if (!$leader) {
            return redirect('login');
        }

        $query = Announcement::with(['province', 'district', 'sector', 'cell', 'village', 'creator']);

        // Filter by leader's location hierarchy
        switch ($leader->level) {
            case 'province':
                $query->where(function($q) use ($leader) {
                    $q->where('province_id', $leader->level_id)
                      ->orWhereHas('village.cell.sector.district', function ($subQ) use ($leader) {
                          $subQ->where('province_id', $leader->level_id);
                      });
                });
                break;
            case 'district':
                $query->where(function($q) use ($leader) {
                    $q->where('district_id', $leader->level_id)
                      ->orWhereHas('village.cell.sector', function ($subQ) use ($leader) {
                          $subQ->where('district_id', $leader->level_id);
                      });
                });
                break;
            case 'sector':
                $query->where(function($q) use ($leader) {
                    $q->where('sector_id', $leader->level_id)
                      ->orWhereHas('village.cell', function ($subQ) use ($leader) {
                          $subQ->where('sector_id', $leader->level_id);
                      });
                });
                break;
            case 'cell':
                $query->where(function($q) use ($leader) {
                    $q->where('cell_id', $leader->level_id)
                      ->orWhereHas('village', function ($subQ) use ($leader) {
                          $subQ->where('cell_id', $leader->level_id);
                      });
                });
                break;
            case 'village':
                $query->where('village_id', $leader->level_id);
                break;
        }

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $announcements = $query->latest('date')->get();

        $pdf = PDF::loadView('exports.announcements-pdf', compact('announcements', 'leader'));
        return $pdf->download('announcements-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export reports to PDF
     */
    public function exportReports(Request $request)
    {
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = Leader::find($leaderId);
        
        if (!$leader) {
            return redirect('login');
        }

        $query = ProblemReport::with(['resident', 'village']);

        // Filter by leader's location hierarchy
        switch ($leader->level) {
            case 'province':
                // Get all villages in the province through the hierarchy
                $query->whereHas('village.cell.sector.district', function ($subQ) use ($leader) {
                    $subQ->where('province_id', $leader->level_id);
                });
                break;
            case 'district':
                // Get all villages in the district through the hierarchy
                $query->whereHas('village.cell.sector', function ($subQ) use ($leader) {
                    $subQ->where('district_id', $leader->level_id);
                });
                break;
            case 'sector':
                // Get all villages in the sector through the hierarchy
                $query->whereHas('village.cell', function ($subQ) use ($leader) {
                    $subQ->where('sector_id', $leader->level_id);
                });
                break;
            case 'cell':
                // Get all villages in the cell
                $query->whereHas('village.cell', function ($subQ) use ($leader) {
                    $subQ->where('cell_id', $leader->level_id);
                });
                break;
            case 'village':
                $query->where('village_id', $leader->level_id);
                break;
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('problem_type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $reports = $query->latest('created_at')->get();

        $pdf = PDF::loadView('exports.reports-pdf', compact('reports', 'leader'));
        return $pdf->download('reports-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export ideas to PDF
     */
    public function exportIdeas(Request $request)
    {
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = Leader::find($leaderId);
        
        if (!$leader) {
            return redirect('login');
        }

        $query = Idea::with(['resident', 'village']);

        // Filter by leader's location hierarchy
        switch ($leader->level) {
            case 'province':
                // Get all villages in the province through the hierarchy
                $query->whereHas('village.cell.sector.district', function ($subQ) use ($leader) {
                    $subQ->where('province_id', $leader->level_id);
                });
                break;
            case 'district':
                // Get all villages in the district through the hierarchy
                $query->whereHas('village.cell.sector', function ($subQ) use ($leader) {
                    $subQ->where('district_id', $leader->level_id);
                });
                break;
            case 'sector':
                // Get all villages in the sector through the hierarchy
                $query->whereHas('village.cell', function ($subQ) use ($leader) {
                    $subQ->where('sector_id', $leader->level_id);
                });
                break;
            case 'cell':
                // Get all villages in the cell
                $query->whereHas('village.cell', function ($subQ) use ($leader) {
                    $subQ->where('cell_id', $leader->level_id);
                });
                break;
            case 'village':
                $query->where('village_id', $leader->level_id);
                break;
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('idea', 'like', "%{$search}%");
            });
        }

        $ideas = $query->latest('created_at')->get();

        $pdf = PDF::loadView('exports.ideas-pdf', compact('ideas', 'leader'));
        return $pdf->download('ideas-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export resident's own reports to PDF
     */
    public function exportResidentReports(Request $request)
    {
        if (session('user_type') !== 'resident') {
            return redirect('login');
        }

        $residentId = session('resident_id');
        $resident = Resident::find($residentId);
        
        if (!$resident) {
            return redirect('login');
        }

        $query = ProblemReport::where('resident_id', $residentId);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('problem_type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $reports = $query->latest('created_at')->get();

        $pdf = PDF::loadView('exports.resident-reports-pdf', compact('reports', 'resident'));
        return $pdf->download('my-reports-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export resident's own ideas to PDF
     */
    public function exportResidentIdeas(Request $request)
    {
        if (session('user_type') !== 'resident') {
            return redirect('login');
        }

        $residentId = session('resident_id');
        $resident = Resident::find($residentId);
        
        if (!$resident) {
            return redirect('login');
        }

        $query = Idea::where('resident_id', $residentId);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('idea', 'like', "%{$search}%");
            });
        }

        $ideas = $query->latest('created_at')->get();

        $pdf = PDF::loadView('exports.resident-ideas-pdf', compact('ideas', 'resident'));
        return $pdf->download('my-ideas-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export resident's announcements to PDF
     */
    public function exportResidentAnnouncements(Request $request)
    {
        if (session('user_type') !== 'resident') {
            return redirect('login');
        }

        $residentId = session('resident_id');
        $resident = Resident::find($residentId);
        
        if (!$resident) {
            return redirect('login');
        }

        $query = Announcement::query();
        
        // Filter by location hierarchy - resident should see announcements for their location and all parent levels
        $query->where(function($q) use ($resident) {
            // Village-level announcements for resident's village
            $q->where(function($subQ) use ($resident) {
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
        });

        // Apply filters
        if ($request->filled('date_filter')) {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('date', today());
                    break;
                case 'this_week':
                    $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $query->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()]);
                    break;
            }
        }

        if ($request->filled('level_filter')) {
            switch ($request->level_filter) {
                case 'global':
                    $query->whereNull('province_id');
                    break;
                case 'province':
                    $query->whereNotNull('province_id')->whereNull('district_id');
                    break;
                case 'district':
                    $query->whereNotNull('district_id')->whereNull('sector_id');
                    break;
                case 'sector':
                    $query->whereNotNull('sector_id')->whereNull('cell_id');
                    break;
                case 'cell':
                    $query->whereNotNull('cell_id')->whereNull('village_id');
                    break;
                case 'village':
                    $query->whereNotNull('village_id');
                    break;
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }
        
        $announcements = $query->orderBy('date', 'desc')
                              ->orderBy('created_at', 'desc')
                              ->get();

        $pdf = PDF::loadView('exports.resident-announcements-pdf', compact('announcements', 'resident'));
        return $pdf->download('announcements-' . now()->format('Y-m-d') . '.pdf');
    }
} 