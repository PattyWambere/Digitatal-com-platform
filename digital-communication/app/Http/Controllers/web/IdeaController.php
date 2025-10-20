<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Idea;
use App\Models\Resident;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    public function __construct()
    {
        // No middleware in constructor - apply directly in methods that need it
    }

    /**
     * Display a listing of ideas.
     */
    public function index(Request $request)
    {
        $query = Idea::with(['resident', 'village']);

        // Filter by review status
        if ($request->filled('review_status')) {
            if ($request->review_status === 'reviewed') {
                $query->whereNotNull('reviewed_at');
            } elseif ($request->review_status === 'unreviewed') {
                $query->whereNull('reviewed_at');
            }
        }

        // Check if user is a leader (session-based) or regular user (Auth-based)
        if (session('user_type') === 'leader') {
            // Leader authentication - filter by leader's location
            $leaderId = session('leader_id');
            $leader = \App\Models\Leader::find($leaderId);
            
            if ($leader) {
                switch ($leader->level) {
                    case 'province':
                        // Province leaders see all ideas in their province
                        $query->whereHas('village.cell.sector.district.province', function ($q) use ($leader) {
                            $q->where('id', $leader->level_id);
                        });
                        break;
                    case 'district':
                        $query->whereHas('village.cell.sector.district', function ($q) use ($leader) {
                            $q->where('id', $leader->level_id);
                        });
                        break;
                    case 'sector':
                        $query->whereHas('village.cell.sector', function ($q) use ($leader) {
                            $q->where('id', $leader->level_id);
                        });
                        break;
                    case 'cell':
                        $query->whereHas('village.cell', function ($q) use ($leader) {
                            $q->where('id', $leader->level_id);
                        });
                        break;
                    case 'village':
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
                $q->where('idea', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        // Location filters for leaders
        if (session('user_type') === 'leader') {
            if ($request->filled('district_filter') && $request->district_filter) {
                $query->whereHas('village.cell.sector.district', function ($q) use ($request) {
                    $q->where('id', $request->district_filter);
                });
            }
            if ($request->filled('sector_filter') && $request->sector_filter) {
                $query->whereHas('village.cell.sector', function ($q) use ($request) {
                    $q->where('id', $request->sector_filter);
                });
            }
            if ($request->filled('cell_filter') && $request->cell_filter) {
                $query->whereHas('village.cell', function ($q) use ($request) {
                    $q->where('id', $request->cell_filter);
                });
            }
            if ($request->filled('village_filter') && $request->village_filter) {
                $query->where('village_id', $request->village_filter);
            }
        }

        $ideas = $query->latest()->paginate(15);

        // Get location data for leaders to filter
        $locationData = [];
        if (session('user_type') === 'leader') {
            $leaderId = session('leader_id');
            $leader = \App\Models\Leader::find($leaderId);
            
            if ($leader) {
                switch ($leader->level) {
                    case 'province':
                        $locationData['districts'] = \App\Models\District::where('province_id', $leader->level_id)->orderBy('district')->get();
                        $locationData['sectors'] = \App\Models\Sector::whereHas('district', function($q) use ($leader) {
                            $q->where('province_id', $leader->level_id);
                        })->orderBy('sector')->get();
                        $locationData['cells'] = \App\Models\Cell::whereHas('sector.district', function($q) use ($leader) {
                            $q->where('province_id', $leader->level_id);
                        })->orderBy('cell')->get();
                        $locationData['villages'] = \App\Models\Village::whereHas('cell.sector.district', function($q) use ($leader) {
                            $q->where('province_id', $leader->level_id);
                        })->orderBy('village')->get();
                        break;
                    case 'district':
                        $locationData['sectors'] = \App\Models\Sector::where('district_id', $leader->level_id)->orderBy('sector')->get();
                        $locationData['cells'] = \App\Models\Cell::whereHas('sector', function($q) use ($leader) {
                            $q->where('district_id', $leader->level_id);
                        })->orderBy('cell')->get();
                        $locationData['villages'] = \App\Models\Village::whereHas('cell.sector', function($q) use ($leader) {
                            $q->where('district_id', $leader->level_id);
                        })->orderBy('village')->get();
                        break;
                    case 'sector':
                        $locationData['cells'] = \App\Models\Cell::where('sector_id', $leader->level_id)->orderBy('cell')->get();
                        $locationData['villages'] = \App\Models\Village::whereHas('cell', function($q) use ($leader) {
                            $q->where('sector_id', $leader->level_id);
                        })->orderBy('village')->get();
                        break;
                    case 'cell':
                        $locationData['villages'] = \App\Models\Village::where('cell_id', $leader->level_id)->orderBy('village')->get();
                        break;
                }
            }
        }

        return view('web.ideas.index', compact('ideas', 'locationData'));
    }



    /**
     * Display the specified idea.
     */
    public function show(Idea $idea)
    {
        $idea->load(['resident', 'village']);
        
        // Mark as reviewed when leader views it
        if (session('user_type') === 'leader' && !$idea->reviewed_at) {
            $idea->update(['reviewed_at' => now()]);
            $idea->update(['status' => 'reviewed']);
        }
        
        return view('web.ideas.show', compact('idea'));
    }



    /**
     * Remove the specified idea from storage.
     */
    public function destroy(Idea $idea)
    {
        $idea->delete();
        return redirect()->route('ideas.index')
            ->with('success', 'Idea deleted successfully.');
    }



    /**
     * Mark an idea as reviewed.
     */
    public function markAsReviewed(Idea $idea)
    {
        // Only village leaders can mark ideas as reviewed
        if (session('user_type') !== 'leader' || session('leader_level') !== 'village') {
            return redirect()->route('ideas.index')
                ->with('error', 'Only village leaders can mark ideas as reviewed.');
        }
        
        $idea->update(['reviewed_at' => now()]);
        $idea->update(['status' => 'reviewed']);
        return redirect()->route('ideas.index')
            ->with('success', 'Idea marked as reviewed.');
    }

    // Resident-specific methods
    public function residentIndex()
    {
        $residentId = session('resident_id');
        $resident = Resident::find($residentId);
        
        $ideas = Idea::where('resident_id', $residentId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('web.ideas.resident.index', compact('ideas', 'resident'));
    }

    public function residentCreate()
    {
        $residentId = session('resident_id');
        $resident = Resident::with('village')->find($residentId);
        
        // Store resident's village name in session for display
        session(['resident_village_name' => $resident->village->village ?? 'Your Village']);
        
        return view('web.ideas.resident.create', compact('resident'));
    }

    public function residentStore(Request $request)
    {
        $residentId = session('resident_id');
        $resident = Resident::with('village')->find($residentId);

        $request->validate([
            'idea' => 'required|string',
            'anonymous' => 'boolean',
        ]);

        $idea = Idea::create([
            'resident_id' => $residentId,
            'village_id' => $resident->village_id, // Automatically use resident's village
            'idea' => $request->idea,
            'current_level' => 'village',
            'current_level_id' => $resident->village_id, // Use resident's village for current level
            'anonymous' => $request->has('anonymous'),
            'status' => 'pending',
        ]);

        return redirect()->route('resident.ideas.index')
            ->with('success', 'Idea submitted successfully. It will be reviewed by your local leaders.');
    }

    public function residentShow(Idea $idea)
    {
        $residentId = session('resident_id');
        
        // Ensure the idea belongs to the logged-in resident
        if ($idea->resident_id !== $residentId) {
            abort(403, 'Unauthorized access.');
        }

        return view('web.ideas.resident.show', compact('idea'));
    }
} 