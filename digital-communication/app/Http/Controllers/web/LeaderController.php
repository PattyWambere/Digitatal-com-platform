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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LeaderController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view-leaders')->only(['index', 'show']);
        $this->middleware('permission:create-leaders')->only(['create', 'store']);
        $this->middleware('permission:edit-leaders')->only(['edit', 'update']);
        $this->middleware('permission:delete-leaders')->only(['destroy']);
        $this->middleware('permission:assign-leaders')->only(['assignLocation']);
    }

    /**
     * Display a listing of leaders.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Leader::query();

        // Filter by level
        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        // Filter by location based on user role
        if ($user->hasRole('district-leader')) {
            $query->where('level', 'district')->where('level_id', $user->district_id ?? 0);
        } elseif ($user->hasRole('sector-leader')) {
            $query->where('level', 'sector')->where('level_id', $user->sector_id ?? 0);
        } elseif ($user->hasRole('cell-leader')) {
            $query->where('level', 'cell')->where('level_id', $user->cell_id ?? 0);
        } elseif ($user->hasRole('village-leader')) {
            $query->where('level', 'village')->where('level_id', $user->village_id ?? 0);
        }

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $leaders = $query->latest()->paginate(15);

        return view('web.leaders.index', compact('leaders'));
    }

    /**
     * Show the form for creating a new leader.
     */
    public function create()
    {
        $provinces = Province::orderBy('province')->get();
        return view('web.leaders.create', compact('provinces'));
    }

    /**
     * Store a newly created leader in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|unique:leaders',
            'password' => 'required|string|min:6',
            'level' => 'required|in:village,cell,sector,district',
            'level_id' => 'required|string',
        ]);

        $leader = Leader::create([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'level' => $request->level,
            'level_id' => $request->level_id,
        ]);

        return redirect()->route('leaders.index')
            ->with('success', 'Leader created successfully.');
    }

    /**
     * Display the specified leader.
     */
    public function show(Leader $leader)
    {
        return view('web.leaders.show', compact('leader'));
    }

    /**
     * Show the form for editing the specified leader.
     */
    public function edit(Leader $leader)
    {
        $provinces = Province::orderBy('province')->get();
        return view('web.leaders.edit', compact('leader', 'provinces'));
    }

    /**
     * Update the specified leader in storage.
     */
    public function update(Request $request, Leader $leader)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|unique:leaders,phone,' . $leader->id,
            'level' => 'required|in:village,cell,sector,district',
            'level_id' => 'required|string',
        ]);

        $leader->update($request->only(['full_name', 'phone', 'level', 'level_id']));

        if ($request->filled('password')) {
            $leader->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('leaders.index')
            ->with('success', 'Leader updated successfully.');
    }

    /**
     * Remove the specified leader from storage.
     */
    public function destroy(Leader $leader)
    {
        $leader->delete();
        return redirect()->route('leaders.index')
            ->with('success', 'Leader deleted successfully.');
    }

    /**
     * Assign leader to a specific location.
     */
    public function assignLocation(Request $request, Leader $leader)
    {
        $request->validate([
            'level' => 'required|in:village,cell,sector,district',
            'level_id' => 'required|string',
        ]);

        $leader->update([
            'level' => $request->level,
            'level_id' => $request->level_id,
        ]);

        return redirect()->route('leaders.index')
            ->with('success', 'Leader location assigned successfully.');
    }
} 