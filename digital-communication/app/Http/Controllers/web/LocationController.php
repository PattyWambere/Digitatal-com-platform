<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display location management page.
     */
    public function index()
    {
        $provinces = Province::withCount(['districts', 'residents'])->get();
        return view('web.locations.index', compact('provinces'));
    }

    /**
     * Get all provinces.
     */
    public function provinces()
    {
        $provinces = Province::orderBy('province')->get();
        return response()->json($provinces);
    }

    /**
     * Get districts for a specific province.
     */
    public function districts($provinceId)
    {
        try {
            $districts = District::where('province_id', $provinceId)
                ->orderBy('district')
                ->get();
            
            return response()->json($districts);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load districts'], 500);
        }
    }

    /**
     * Get sectors for a specific district.
     */
    public function sectors($districtId)
    {
        try {
            $sectors = Sector::where('district_id', $districtId)
                ->orderBy('sector')
                ->get();
            
            return response()->json($sectors);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load sectors'], 500);
        }
    }

    /**
     * Get cells for a specific sector.
     */
    public function cells($sectorId)
    {
        try {
            $cells = Cell::where('sector_id', $sectorId)
                ->orderBy('cell')
                ->get();
            
            return response()->json($cells);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load cells'], 500);
        }
    }

    /**
     * Get villages for a specific cell.
     */
    public function villages($cellId)
    {
        try {
            $villages = Village::where('cell_id', $cellId)
                ->orderBy('village')
                ->get();
            
            return response()->json($villages);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load villages'], 500);
        }
    }
} 