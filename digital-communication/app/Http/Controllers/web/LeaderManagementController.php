<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Leader;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LeaderManagementController extends Controller
{
    public function __construct()
    {
        // No middleware needed - authentication is handled by authenticate.any middleware
    }

    /**
     * Display a listing of all leaders in the province.
     */
    public function index(Request $request)
    {
        // Check if user is a province leader
        if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
            return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
        }
        
        $provinceId = session('leader_level_id');
        $currentLeaderId = session('leader_id');
        
        // Get leaders in this province first
        $query = Leader::where(function($q) use ($provinceId) {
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
        });

        // Apply filters after province-specific queries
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
        ->paginate(15);

        // Add location path to each leader
        $leaders->getCollection()->transform(function ($leader) {
            $leader->full_location_path = $this->getLeaderLocationPath($leader);
            return $leader;
        });

        // Get location data for filters
        $locationData = $this->getLocationData($provinceId);

        // Leader distribution stats for header cards
        $leaderDistribution = $this->getLeaderDistribution($provinceId);
        $totalLeaders = array_sum($leaderDistribution);

        return view('web.leader-management.index', compact('leaders', 'locationData', 'leaderDistribution', 'totalLeaders', 'currentLeaderId'));
    }

    /**
     * Compute leader distribution by level within the province.
     */
    private function getLeaderDistribution(string $provinceId): array
    {
        $distribution = [];
        $levels = ['province', 'district', 'sector', 'cell', 'village'];

        foreach ($levels as $level) {
            if ($level === 'province') {
                $count = Leader::where('level', $level)->where('level_id', $provinceId)->count();
            } elseif ($level === 'district') {
                $count = Leader::where('level', $level)
                    ->whereIn('level_id', District::where('province_id', $provinceId)->pluck('id'))
                    ->count();
            } elseif ($level === 'sector') {
                $count = Leader::where('level', $level)
                    ->whereIn('level_id', Sector::whereHas('district', function ($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->pluck('id'))
                    ->count();
            } elseif ($level === 'cell') {
                $count = Leader::where('level', $level)
                    ->whereIn('level_id', Cell::whereHas('sector.district', function ($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->pluck('id'))
                    ->count();
            } else { // village
                $count = Leader::where('level', $level)
                    ->whereIn('level_id', Village::whereHas('cell.sector.district', function ($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->pluck('id'))
                    ->count();
            }

            $distribution[$level] = $count;
        }

        return $distribution;
    }

    /**
     * Get the full location path for a leader.
     */
    private function getLeaderLocationPath($leader)
    {
        switch ($leader->level) {
            case 'province':
                return $leader->province ? $leader->province->province : 'Unknown Province';
            case 'district':
                return $leader->district ? $leader->district->district : 'Unknown District';
            case 'sector':
                if ($leader->sector) {
                    $district = $leader->sector->district;
                    return $district ? $district->district . ' → ' . $leader->sector->sector : 'Unknown Sector';
                }
                return 'Unknown Sector';
            case 'cell':
                if ($leader->cell) {
                    $sector = $leader->cell->sector;
                    $district = $sector ? $sector->district : null;
                    if ($district && $sector) {
                        return $district->district . ' → ' . $sector->sector . ' → ' . $leader->cell->cell;
                    }
                }
                return 'Unknown Cell';
            case 'village':
                if ($leader->village) {
                    $cell = $leader->village->cell;
                    $sector = $cell ? $cell->sector : null;
                    $district = $sector ? $sector->district : null;
                    if ($district && $sector && $cell) {
                        return $district->district . ' → ' . $sector->sector . ' → ' . $cell->cell . ' → ' . $leader->village->village;
                    }
                }
                return 'Unknown Village';
            default:
                return 'Unknown Location';
        }
    }

    /**
     * Show the form for creating a new leader.
     */
    public function create()
    {
        // Check if user is a province leader
        if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
            return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
        }
        
        $provinceId = session('leader_level_id');
        $locationData = $this->getLocationData($provinceId);

        return view('web.leader-management.create', compact('locationData'));
    }

    /**
     * Store a newly created leader in storage.
     */
    public function store(Request $request)
    {
        // Check if user is a province leader
        if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
            return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|unique:leaders,phone|max:255',
            'level' => 'required|in:district,sector,cell,village',
            'district_id' => 'required|exists:districts,id',
            'sector_id' => 'required_if:level,sector,cell,village|exists:sectors,id',
            'cell_id' => 'required_if:level,cell,village|exists:cells,id',
            'village_id' => 'required_if:level,village|exists:villages,id',
        ]);

        // Verify the location is within the province leader's jurisdiction
        $provinceId = session('leader_level_id');
        if (!$this->isLocationInProvince($request, $provinceId)) {
            return back()->with('error', 'Selected location is not within your province jurisdiction.');
        }

        // Check if there's already a leader for this location
        if ($this->hasExistingLeader($request)) {
            return back()->with('error', 'A leader already exists for this location.');
        }

        // Create the leader
        $leader = Leader::create([
            'id' => (string) Str::uuid(),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'password' => Hash::make('password123'), // Default password
            'level' => $request->level,
            'level_id' => $this->getLevelId($request),
            'is_active' => true,
            'created_by' => session('leader_id'),
        ]);

        return redirect()->route('leader-management.index')
            ->with('success', 'Leader created successfully with default password: password123');
    }

    /**
     * Show the form for editing the specified leader.
     */
    public function edit(Leader $leader)
    {
        // Debug: Log the request
        \Log::info('Edit method called for leader: ' . $leader->id);
        
        // Check if user is a province leader
        if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
            return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
        }

        // Check if leader is within the province leader's jurisdiction
        $provinceId = session('leader_level_id');
        if (!$this->isLeaderInProvince($leader, $provinceId)) {
            return redirect()->route('leader-management.index')
                ->with('error', 'You can only edit leaders within your province.');
        }

        $locationData = $this->getLocationData($provinceId);

        return view('web.leader-management.edit', compact('leader', 'locationData'));
    }

    /**
     * Update the specified leader in storage.
     */
    public function update(Request $request, Leader $leader)
    {
        // Check if user is a province leader
        if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
            return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
        }

        // Check if leader is within the province leader's jurisdiction
        $provinceId = session('leader_level_id');
        if (!$this->isLeaderInProvince($leader, $provinceId)) {
            return redirect()->route('leader-management.index')
                ->with('error', 'You can only edit leaders within your province.');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|unique:leaders,phone,' . $leader->id . '|max:255',
            'level' => 'required|in:district,sector,cell,village',
            'district_id' => 'required|exists:districts,id',
            'sector_id' => 'required_if:level,sector,cell,village|exists:sectors,id',
            'cell_id' => 'required_if:level,cell,village|exists:cells,id',
            'village_id' => 'required_if:level,village|exists:villages,id',
        ]);

        // Verify the new location is within the province leader's jurisdiction
        if (!$this->isLocationInProvince($request, $provinceId)) {
            return back()->with('error', 'Selected location is not within your province jurisdiction.');
        }

        // Check if there's already another leader for the new location
        if ($this->hasExistingLeader($request, $leader->id)) {
            return back()->with('error', 'Another leader already exists for this location.');
        }

        // Update the leader
        $leader->update([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'level' => $request->level,
            'level_id' => $this->getLevelId($request),
        ]);

        return redirect()->route('leader-management.index')
            ->with('success', 'Leader updated successfully.');
    }

    /**
     * Toggle leader active status.
     */
    public function toggleStatus(Leader $leader)
    {
        // Check if user is a province leader
        if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
            return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
        }

        // Check if leader is within the province leader's jurisdiction
        $provinceId = session('leader_level_id');
        if (!$this->isLeaderInProvince($leader, $provinceId)) {
            return redirect()->route('leader-management.index')
                ->with('error', 'You can only manage leaders within your province.');
        }

        $leader->update([
            'is_active' => !$leader->is_active
        ]);

        $status = $leader->is_active ? 'activated' : 'deactivated';
        return redirect()->route('leader-management.index')
            ->with('success', "Leader {$status} successfully.");
    }

    /**
     * Reset leader password to default.
     */
    public function resetPassword(Leader $leader)
    {
        // Check if user is a province leader
        if (session('user_type') !== 'leader' || session('leader_level') !== 'province') {
            return redirect()->route('login')->with('error', 'Access denied. Province leaders only.');
        }

        // Check if leader is within the province leader's jurisdiction
        $provinceId = session('leader_level_id');
        if (!$this->isLeaderInProvince($leader, $provinceId)) {
            return redirect()->route('leader-management.index')
                ->with('error', 'You can only manage leaders within your province.');
        }

        $leader->update([
            'password' => Hash::make('password123')
        ]);

        return redirect()->route('leader-management.index')
            ->with('success', 'Leader password reset to default: password123');
    }

    /**
     * Get location data for the province.
     */
    private function getLocationData($provinceId)
    {
        return [
            'districts' => District::where('province_id', $provinceId)->orderBy('district')->get(),
            'sectors' => Sector::whereHas('district', function($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })->orderBy('sector')->get(),
            'cells' => Cell::whereHas('sector.district', function($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })->orderBy('cell')->get(),
            'villages' => Village::whereHas('cell.sector.district', function($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })->orderBy('village')->get(),
        ];
    }

    /**
     * Check if a location is within the province.
     */
    private function isLocationInProvince($request, $provinceId)
    {
        // Check district is in province
        $district = District::find($request->district_id);
        if (!$district || $district->province_id !== $provinceId) {
            return false;
        }

        // Check sector is in district
        if ($request->filled('sector_id')) {
            $sector = Sector::find($request->sector_id);
            if (!$sector || $sector->district_id !== $request->district_id) {
                return false;
            }
        }

        // Check cell is in sector
        if ($request->filled('cell_id')) {
            $cell = Cell::find($request->cell_id);
            if (!$cell || $cell->sector_id !== $request->sector_id) {
                return false;
            }
        }

        // Check village is in cell
        if ($request->filled('village_id')) {
            $village = Village::find($request->village_id);
            if (!$village || $village->cell_id !== $request->cell_id) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if there's already a leader for the specified location.
     */
    private function hasExistingLeader($request, $excludeLeaderId = null)
    {
        $query = Leader::where('level', $request->level);
        
        if ($excludeLeaderId) {
            $query->where('id', '!=', $excludeLeaderId);
        }

        switch ($request->level) {
            case 'district':
                return $query->where('level_id', $request->district_id)->exists();
            case 'sector':
                return $query->where('level_id', $request->sector_id)->exists();
            case 'cell':
                return $query->where('level_id', $request->cell_id)->exists();
            case 'village':
                return $query->where('level_id', $request->village_id)->exists();
            default:
                return false;
        }
    }

    /**
     * Get the appropriate level_id based on the leader level.
     */
    private function getLevelId($request)
    {
        switch ($request->level) {
            case 'district':
                return $request->district_id;
            case 'sector':
                return $request->sector_id;
            case 'cell':
                return $request->cell_id;
            case 'village':
                return $request->village_id;
            default:
                return null;
        }
    }

    /**
     * Check if a leader is within the province.
     */
    private function isLeaderInProvince($leader, $provinceId)
    {
        switch ($leader->level) {
            case 'province':
                return $leader->level_id === $provinceId;
            case 'district':
                return District::where('id', $leader->level_id)
                    ->where('province_id', $provinceId)
                    ->exists();
            case 'sector':
                return Sector::where('id', $leader->level_id)
                    ->whereHas('district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->exists();
            case 'cell':
                return Cell::where('id', $leader->level_id)
                    ->whereHas('sector.district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->exists();
            case 'village':
                return Village::where('id', $leader->level_id)
                    ->whereHas('cell.sector.district', function($q) use ($provinceId) {
                        $q->where('province_id', $provinceId);
                    })->exists();
            default:
                return false;
        }
    }
} 