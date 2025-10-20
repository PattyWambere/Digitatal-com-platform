<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Leader;
use App\Models\Resident;
use Illuminate\Http\Request;

class ResidentLeaderController extends Controller
{
    public function __construct()
    {
        // No middleware in constructor - apply directly in methods that need it
    }

    /**
     * Display the resident's leaders and their contact information.
     */
    public function index()
    {
        $residentId = session('resident_id');
        $resident = Resident::with(['village.cell.sector.district.province'])->find($residentId);
        
        if (!$resident) {
            return redirect()->route('login')->with('error', 'Resident not found.');
        }

        // Get all leaders in the resident's hierarchy
        $leaders = [];

        // Village Leader
        $villageLeader = Leader::where('level', 'village')
            ->where('level_id', $resident->village_id)
            ->first();
        if ($villageLeader) {
            $leaders['village'] = $villageLeader;
        }

        // Cell Leader
        $cellLeader = Leader::where('level', 'cell')
            ->where('level_id', $resident->village->cell_id)
            ->first();
        if ($cellLeader) {
            $leaders['cell'] = $cellLeader;
        }

        // Sector Leader
        $sectorLeader = Leader::where('level', 'sector')
            ->where('level_id', $resident->village->cell->sector_id)
            ->first();
        if ($sectorLeader) {
            $leaders['sector'] = $sectorLeader;
        }

        // District Leader
        $districtLeader = Leader::where('level', 'district')
            ->where('level_id', $resident->village->cell->sector->district_id)
            ->first();
        if ($districtLeader) {
            $leaders['district'] = $districtLeader;
        }

        // Province Leader
        $provinceLeader = Leader::where('level', 'province')
            ->where('level_id', $resident->village->cell->sector->district->province_id)
            ->first();
        if ($provinceLeader) {
            $leaders['province'] = $provinceLeader;
        }

        return view('web.resident.leaders.index', compact('leaders', 'resident'));
    }
} 