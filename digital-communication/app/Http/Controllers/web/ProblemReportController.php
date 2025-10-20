<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\ProblemReport;
use App\Models\Resident;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProblemReportController extends Controller
{
    public function __construct()
    {
        // No middleware in constructor - apply directly in methods that need it
    }

    /**
     * Display a listing of problem reports.
     */
    public function index(Request $request)
    {
        $query = ProblemReport::with(['resident', 'village']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Check if user is a leader (session-based) or regular user (Auth-based)
        if (session('user_type') === 'leader') {
            // Leader authentication - filter by leader's location and escalation level
            $leaderId = session('leader_id');
            $leader = \App\Models\Leader::find($leaderId);
            
            if ($leader) {
                switch ($leader->level) {
                    case 'province':
                        // Province leaders see all reports in their province (including escalated ones)
                        $query->whereHas('village.cell.sector.district.province', function ($q) use ($leader) {
                            $q->where('id', $leader->level_id);
                        });
                        break;
                    case 'district':
                        // District leaders see all reports in their district (including escalated ones)
                        $query->whereHas('village.cell.sector.district', function ($q) use ($leader) {
                            $q->where('id', $leader->level_id);
                        });
                        break;
                    case 'sector':
                        // Sector leaders see all reports in their sector (including escalated ones)
                        $query->whereHas('village.cell.sector', function ($q) use ($leader) {
                            $q->where('id', $leader->level_id);
                        });
                        break;
                    case 'cell':
                        // Cell leaders see all reports in their cell (including escalated ones)
                        $query->whereHas('village.cell', function ($q) use ($leader) {
                            $q->where('id', $leader->level_id);
                        });
                        break;
                    case 'village':
                        // Village leaders see all reports in their village (including escalated ones)
                        $query->where('village_id', $leader->level_id);
                        break;
                }
            }
        } else {
            // Regular user authentication
            $user = Auth::user();
            if ($user) {
                // Filter by location based on user role
                if ($user->hasRole('district-leader')) {
                    $query->whereHas('village.cell.sector.district', function ($q) use ($user) {
                        $q->where('id', $user->district_id ?? 0);
                    });
                } elseif ($user->hasRole('sector-leader')) {
                    $query->whereHas('village.cell.sector', function ($q) use ($user) {
                        $q->where('id', $user->sector_id ?? 0);
                    });
                } elseif ($user->hasRole('cell-leader')) {
                    $query->whereHas('village.cell', function ($q) use ($user) {
                        $q->where('id', $user->cell_id ?? 0);
                    });
                } elseif ($user->hasRole('village-leader')) {
                    $query->where('village_id', $user->village_id ?? 0);
                }
            }
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('problem_type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $reports = $query->latest()->paginate(15);

        return view('web.reports.index', compact('reports'));
    }



    /**
     * Display the specified problem report.
     */
    public function show(ProblemReport $report)
    {
        $report->load(['resident', 'village', 'currentLeader']);
        return view('web.reports.show', compact('report'));
    }



    /**
     * Remove the specified problem report from storage.
     */
    public function destroy(ProblemReport $report)
    {
        $report->delete();
        return redirect()->route('reports.index')
            ->with('success', 'Problem report deleted successfully.');
    }

    /**
     * Resolve a problem report.
     */
    public function resolve(ProblemReport $report)
    {
        $report->update(['status' => 'resolved']);
        return redirect()->route('reports.index')
            ->with('success', 'Problem report resolved successfully.');
    }

    /**
     * Escalate a problem report to the next level.
     */
    public function escalate(ProblemReport $report)
    {
        $currentLevel = $report->current_level;
        $currentLevelId = $report->current_level_id;

        // Determine next level in hierarchy and find the appropriate leader
        switch ($currentLevel) {
            case 'village':
                // Find the cell leader for this village's cell
                $cellLeader = \App\Models\Leader::where('level', 'cell')
                    ->where('level_id', $report->village->cell_id)
                    ->first();
                
                if ($cellLeader) {
                    $report->update([
                        'current_level' => 'cell',
                        'current_level_id' => $cellLeader->id,
                        'status' => 'escalated'
                    ]);
                }
                break;
                
            case 'cell':
                // Find the sector leader for this cell's sector
                $sectorLeader = \App\Models\Leader::where('level', 'sector')
                    ->where('level_id', $report->village->cell->sector_id)
                    ->first();
                
                if ($sectorLeader) {
                    $report->update([
                        'current_level' => 'sector',
                        'current_level_id' => $sectorLeader->id,
                        'status' => 'escalated'
                    ]);
                }
                break;
                
            case 'sector':
                // Find the district leader for this sector's district
                $districtLeader = \App\Models\Leader::where('level', 'district')
                    ->where('level_id', $report->village->cell->sector->district_id)
                    ->first();
                
                if ($districtLeader) {
                    $report->update([
                        'current_level' => 'district',
                        'current_level_id' => $districtLeader->id,
                        'status' => 'escalated'
                    ]);
                }
                break;
                
            case 'district':
                // Find the province leader for this district's province
                $provinceLeader = \App\Models\Leader::where('level', 'province')
                    ->where('level_id', $report->village->cell->sector->district->province_id)
                    ->first();
                
                if ($provinceLeader) {
                    $report->update([
                        'current_level' => 'province',
                        'current_level_id' => $provinceLeader->id,
                        'status' => 'escalated'
                    ]);
                }
                break;
        }

        return redirect()->route('reports.index')
            ->with('success', 'Problem report escalated successfully.');
    }

    // Resident-specific methods
    public function residentIndex()
    {
        $residentId = session('resident_id');
        $resident = Resident::find($residentId);
        
        $reports = ProblemReport::where('resident_id', $residentId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('web.reports.resident.index', compact('reports', 'resident'));
    }

    public function residentCreate()
    {
        $residentId = session('resident_id');
        $resident = Resident::with('village')->find($residentId);
        
        // Store resident's village name in session for display
        session(['resident_village_name' => $resident->village->village ?? 'Your Village']);
        
        return view('web.reports.resident.create', compact('resident'));
    }

    public function residentStore(Request $request)
    {
        $residentId = session('resident_id');
        $resident = Resident::with('village')->find($residentId);

        $request->validate([
            'problem_type' => 'required|string|max:255',
            'time' => 'required|string|in:Morning,Afternoon,Night,Always',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'anonymous' => 'boolean',
        ]);

        // Find the village leader for this resident's village
        $villageLeader = \App\Models\Leader::where('level', 'village')
            ->where('level_id', $resident->village_id)
            ->first();

        $report = ProblemReport::create([
            'resident_id' => $residentId,
            'village_id' => $resident->village_id, // Automatically use resident's village
            'problem_type' => $request->problem_type,
            'time' => $request->time,
            'location' => $request->location,
            'description' => $request->description,
            'anonymous' => $request->has('anonymous'),
            'status' => 'pending',
            'current_level' => 'village',
            'current_level_id' => $villageLeader ? $villageLeader->id : null,
        ]);

        return redirect()->route('resident.reports.index')
            ->with('success', 'Report submitted successfully. It will be reviewed by your local leaders.');
    }

    public function residentShow(ProblemReport $report)
    {
        $residentId = session('resident_id');
        
        // Ensure the report belongs to the logged-in resident
        if ($report->resident_id !== $residentId) {
            abort(403, 'Unauthorized access.');
        }

        return view('web.reports.resident.show', compact('report'));
    }
} 