<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function __construct()
    {
        // No middleware in constructor - apply directly in methods that need it
    }

    /**
     * Display a listing of announcements.
     */
    public function index(Request $request)
    {
        $query = Announcement::with(['province', 'district', 'sector', 'cell', 'village']);

        // Check if user is a leader (session-based) or regular user (Auth-based)
        if (session('user_type') === 'leader') {
            // Leader authentication - filter by leader's location hierarchy
            $leaderId = session('leader_id');
            $leader = \App\Models\Leader::find($leaderId);
            
            if ($leader) {
                switch ($leader->level) {
                    case 'province':
                        // Province leaders see all announcements within their province
                        $query->where(function($q) use ($leader) {
                            $q->where('province_id', $leader->level_id)
                              ->orWhereHas('village.cell.sector.district', function ($subQ) use ($leader) {
                                  $subQ->where('province_id', $leader->level_id);
                              });
                        });
                        break;
                    case 'district':
                        // District leaders see announcements for their district and all lower levels within it
                        $query->where(function($q) use ($leader) {
                            $q->where('district_id', $leader->level_id)
                              ->orWhereHas('village.cell.sector', function ($subQ) use ($leader) {
                                  $subQ->where('district_id', $leader->level_id);
                              });
                        });
                        break;
                    case 'sector':
                        // Sector leaders see announcements for their sector and all lower levels within it
                        $query->where(function($q) use ($leader) {
                            $q->where('sector_id', $leader->level_id)
                              ->orWhereHas('village.cell', function ($subQ) use ($leader) {
                                  $subQ->where('sector_id', $leader->level_id);
                              });
                        });
                        break;
                    case 'cell':
                        // Cell leaders see announcements for their cell and all villages within it
                        $query->where(function($q) use ($leader) {
                            $q->where('cell_id', $leader->level_id)
                              ->orWhereHas('village', function ($subQ) use ($leader) {
                                  $subQ->where('cell_id', $leader->level_id);
                              });
                        });
                        break;
                    case 'village':
                        // Village leaders see only their own village announcements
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
                    $query->where('district_id', $user->district_id ?? 0);
                } elseif ($user->hasRole('sector-leader')) {
                    $query->where('sector_id', $user->sector_id ?? 0);
                } elseif ($user->hasRole('cell-leader')) {
                    $query->where('cell_id', $user->cell_id ?? 0);
                } elseif ($user->hasRole('village-leader')) {
                    $query->where('village_id', $user->village_id ?? 0);
                }
            }
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $announcements = $query->latest('date')->paginate(15);

        return view('web.announcements.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create()
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader' && !Auth::user()) {
            return redirect('login');
        }
        
        return view('web.announcements.create');
    }

    /**
     * Store a newly created announcement in storage.
     */
    public function store(Request $request)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader' && !Auth::user()) {
            return redirect('login');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'location' => 'required|string|max:255',
            'details' => 'required|string',
            'helpline' => 'nullable|string|max:255',
        ]);

        // Get leader's jurisdiction data
        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);
        
        $announcementData = $request->only(['title', 'date', 'time', 'location', 'details', 'helpline']);
        
        // Automatically assign leader's jurisdiction based on their level
        if ($leader) {
            switch ($leader->level) {
                case 'village':
                    $announcementData['village_id'] = $leader->level_id;
                    // Get village details to populate parent hierarchy
                    $village = \App\Models\Village::find($leader->level_id);
                    if ($village) {
                        $announcementData['cell_id'] = $village->cell_id;
                        $announcementData['sector_id'] = $village->cell->sector_id;
                        $announcementData['district_id'] = $village->cell->sector->district_id;
                        $announcementData['province_id'] = $village->cell->sector->district->province_id;
                    }
                    break;
                case 'cell':
                    $announcementData['cell_id'] = $leader->level_id;
                    // Get cell details to populate parent hierarchy
                    $cell = \App\Models\Cell::find($leader->level_id);
                    if ($cell) {
                        $announcementData['sector_id'] = $cell->sector_id;
                        $announcementData['district_id'] = $cell->sector->district_id;
                        $announcementData['province_id'] = $cell->sector->district->province_id;
                    }
                    break;
                case 'sector':
                    $announcementData['sector_id'] = $leader->level_id;
                    // Get sector details to populate parent hierarchy
                    $sector = \App\Models\Sector::find($leader->level_id);
                    if ($sector) {
                        $announcementData['district_id'] = $sector->district_id;
                        $announcementData['province_id'] = $sector->district->province_id;
                    }
                    break;
                case 'district':
                    $announcementData['district_id'] = $leader->level_id;
                    // Get district details to populate parent hierarchy
                    $district = \App\Models\District::find($leader->level_id);
                    if ($district) {
                        $announcementData['province_id'] = $district->province_id;
                    }
                    break;
                case 'province':
                    $announcementData['province_id'] = $leader->level_id;
                    break;
            }
            
            // Track who created the announcement
            $announcementData['created_by'] = $leader->id;
        }

        $announcement = Announcement::create($announcementData);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    /**
     * Display the specified announcement.
     */
    public function show(Announcement $announcement)
    {
        $announcement->load(['province', 'district', 'sector', 'cell', 'village']);
        return view('web.announcements.show', compact('announcement'));
    }

    /**
     * Show the form for editing the specified announcement.
     */
    public function edit(Announcement $announcement)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);

        if (!$leader) {
            return redirect('login');
        }

        // Check if leader can edit this announcement (only their own announcements)
        if (!$this->canLeaderEditAnnouncement($leader, $announcement)) {
            return redirect()->route('announcements.index')
                ->with('error', 'You can only edit your own announcements.');
        }

        return view('web.announcements.edit', compact('announcement'));
    }

    /**
     * Update the specified announcement in storage.
     */
    public function update(Request $request, Announcement $announcement)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);

        if (!$leader) {
            return redirect('login');
        }

        // Check if leader can edit this announcement (only their own announcements)
        if (!$this->canLeaderEditAnnouncement($leader, $announcement)) {
            return redirect()->route('announcements.index')
                ->with('error', 'You can only edit your own announcements.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'location' => 'required|string|max:255',
            'details' => 'required|string',
            'helpline' => 'nullable|string|max:255',
        ]);

        // Only update the content fields, not the jurisdiction fields
        $announcement->update($request->only(['title', 'date', 'time', 'location', 'details', 'helpline']));

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    /**
     * Remove the specified announcement from storage.
     */
    public function destroy(Announcement $announcement)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);

        if (!$leader) {
            return redirect('login');
        }

        // Check if leader can delete this announcement (only their own announcements)
        if (!$this->canLeaderEditAnnouncement($leader, $announcement)) {
            return redirect()->route('announcements.index')
                ->with('error', 'You can only delete your own announcements.');
        }

        $announcement->delete();
        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    /**
     * Send announcement to residents.
     */
    public function send(Announcement $announcement)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);

        if (!$leader) {
            return redirect('login');
        }

        // Check if leader can send this announcement (only their own announcements)
        if (!$this->canLeaderEditAnnouncement($leader, $announcement)) {
            return redirect()->route('announcements.index')
                ->with('error', 'You can only send your own announcements.');
        }

        // This would integrate with SMS/USSD service to send to residents
        // For now, we'll just mark it as sent
        $announcement->update(['sent_at' => now()]);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement sent successfully.');
    }

    // Resident-specific methods
    public function residentIndex(Request $request)
    {
        $residentId = session('resident_id');
        $resident = Resident::find($residentId);
        
        $query = Announcement::query();
        
        // Filter by location hierarchy - resident should see announcements for their location and all parent levels
        $query->where(function($q) use ($resident) {
            // Village-level announcements for resident's village (check first)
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
        
        // Filter by date range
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
        
        // Filter by level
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
        
        // Search functionality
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
                              ->paginate(15);

        return view('web.announcements.resident.index', compact('announcements', 'resident'));
    }

    public function residentShow(Announcement $announcement)
    {
        $residentId = session('resident_id');
        $resident = Resident::find($residentId);
        
        // Check if announcement is accessible to this resident
        $isAccessible = $announcement->province_id === $resident->province_id ||
                       $announcement->district_id === $resident->district_id ||
                       $announcement->sector_id === $resident->sector_id ||
                       $announcement->cell_id === $resident->cell_id ||
                       $announcement->village_id === $resident->village_id ||
                       is_null($announcement->province_id); // Global announcements

        if (!$isAccessible) {
            abort(403, 'Unauthorized access.');
        }

        return view('web.announcements.resident.show', compact('announcement'));
    }

    /**
     * Check if a leader can edit/delete an announcement.
     * Leaders can only edit/delete their own announcements, not those created by lower-level leaders.
     */
    private function canLeaderEditAnnouncement($leader, $announcement)
    {
        // Leaders can only edit announcements they created
        return $announcement->created_by === $leader->id;
    }
} 