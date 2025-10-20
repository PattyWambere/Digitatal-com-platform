<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ResidentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view-residents')->only(['index', 'show']);
        $this->middleware('permission:create-residents')->only(['create', 'store']);
        $this->middleware('permission:edit-residents')->only(['edit', 'update']);
        $this->middleware('permission:delete-residents')->only(['destroy']);
        $this->middleware('permission:approve-residents')->only(['approve', 'reject']);
    }

    /**
     * Display a listing of residents.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Resident::with(['province', 'district', 'sector', 'cell', 'village']);

        // Filter by approval status
        if ($request->has('status')) {
            $query->where('is_approved', $request->status === 'approved');
        }

        // Filter by location based on user role
        if ($user->hasRole('district-leader')) {
            $query->where('district_id', $user->district_id ?? 0);
        } elseif ($user->hasRole('sector-leader')) {
            $query->where('sector_id', $user->sector_id ?? 0);
        } elseif ($user->hasRole('cell-leader')) {
            $query->where('cell_id', $user->cell_id ?? 0);
        } elseif ($user->hasRole('village-leader')) {
            $query->where('village_id', $user->village_id ?? 0);
        }

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        $residents = $query->latest()->paginate(15);

        return view('web.residents.index', compact('residents'));
    }

    /**
     * Show the form for creating a new resident.
     */
    public function create()
    {
        $provinces = Province::orderBy('province')->get();
        return view('web.residents.create', compact('provinces'));
    }

    /**
     * Store a newly created resident in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'national_id' => 'required|string|size:16|unique:residents',
            'phone' => 'required|string|unique:residents',
            'password' => 'required|string|min:4|max:4',
            'language' => 'required|in:English,Ikinyarwanda',
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'sector_id' => 'required|exists:sectors,id',
            'cell_id' => 'required|exists:cells,id',
            'village_id' => 'required|exists:villages,id',
        ]);

        $resident = Resident::create([
            'full_name' => $request->full_name,
            'national_id' => $request->national_id,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'language' => $request->language,
            'province_id' => $request->province_id,
            'district_id' => $request->district_id,
            'sector_id' => $request->sector_id,
            'cell_id' => $request->cell_id,
            'village_id' => $request->village_id,
            'is_approved' => Auth::user()->hasRole('super-admin') ? true : false,
        ]);

        return redirect()->route('residents.index')
            ->with('success', 'Resident created successfully.');
    }

    /**
     * Display the specified resident.
     */
    public function show(Resident $resident)
    {
        $resident->load(['province', 'district', 'sector', 'cell', 'village']);
        return view('web.residents.show', compact('resident'));
    }

    /**
     * Show the form for editing the specified resident.
     */
    public function edit(Resident $resident)
    {
        $provinces = Province::orderBy('province')->get();
        $districts = District::where('province_id', $resident->province_id)->orderBy('district')->get();
        $sectors = Sector::where('district_id', $resident->district_id)->orderBy('sector')->get();
        $cells = Cell::where('sector_id', $resident->sector_id)->orderBy('cell')->get();
        $villages = Village::where('cell_id', $resident->cell_id)->orderBy('village')->get();

        return view('web.residents.edit', compact('resident', 'provinces', 'districts', 'sectors', 'cells', 'villages'));
    }

    /**
     * Update the specified resident in storage.
     */
    public function update(Request $request, Resident $resident)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'national_id' => 'required|string|size:16|unique:residents,national_id,' . $resident->id,
            'phone' => 'required|string|unique:residents,phone,' . $resident->id,
            'language' => 'required|in:English,Ikinyarwanda',
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'sector_id' => 'required|exists:sectors,id',
            'cell_id' => 'required|exists:cells,id',
            'village_id' => 'required|exists:villages,id',
        ]);

        $resident->update($request->only([
            'full_name', 'national_id', 'phone', 'language',
            'province_id', 'district_id', 'sector_id', 'cell_id', 'village_id'
        ]));

        return redirect()->route('residents.index')
            ->with('success', 'Resident updated successfully.');
    }

    /**
     * Remove the specified resident from storage.
     */
    public function destroy(Resident $resident)
    {
        $resident->delete();
        return redirect()->route('residents.index')
            ->with('success', 'Resident deleted successfully.');
    }

    /**
     * Approve a resident registration.
     */
    public function approve(Resident $resident)
    {
        $resident->update(['is_approved' => true]);
        return redirect()->route('residents.index')
            ->with('success', 'Resident approved successfully.');
    }

    /**
     * Reject a resident registration.
     */
    public function reject(Resident $resident)
    {
        $resident->update(['is_approved' => false]);
        return redirect()->route('residents.index')
            ->with('success', 'Resident rejected successfully.');
    }
} 