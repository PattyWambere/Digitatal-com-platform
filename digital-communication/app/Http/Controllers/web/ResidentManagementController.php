<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResidentManagementController extends Controller
{
    public function __construct()
    {
        // No middleware needed - authentication is handled by authenticate.any middleware
    }

    public function index(Request $request)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }
        
        // Get leader from session
        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);
        
        if (!$leader) {
            return redirect('login');
        }
        
        $query = Resident::with(['province', 'district', 'sector', 'cell', 'village']);

        // Filter by location based on leader level
        switch ($leader->level) {
            case 'province':
                // Province leaders should see all residents within their province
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

        // Filter by approval status
        if ($request->has('status')) {
            if ($request->status === 'pending') {
                $query->where('is_approved', false);
            } elseif ($request->status === 'approved') {
                $query->where('is_approved', true);
            }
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

        $residents = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('web.residents.management.index', compact('residents'));
    }

    public function show(Resident $resident)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }
        
        // Get leader from session
        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);
        
        if (!$leader) {
            return redirect('login');
        }
        
        // Check if leader has access to this resident
        $hasAccess = false;
        switch ($leader->level) {
            case 'province':
                $hasAccess = $resident->province_id === $leader->level_id;
                break;
            case 'district':
                $hasAccess = $resident->district_id === $leader->level_id;
                break;
            case 'sector':
                $hasAccess = $resident->sector_id === $leader->level_id;
                break;
            case 'cell':
                $hasAccess = $resident->cell_id === $leader->level_id;
                break;
            case 'village':
                $hasAccess = $resident->village_id === $leader->level_id;
                break;
        }

        if (!$hasAccess) {
            abort(403, 'Unauthorized access.');
        }

        return view('web.residents.management.show', compact('resident'));
    }

    public function approve(Resident $resident)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }
        
        // Only village leaders can approve residents
        if (session('leader_level') !== 'village') {
            return back()->with('error', 'Only village leaders can approve residents.');
        }
        
        // Get leader from session
        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);
        
        if (!$leader) {
            return redirect('login');
        }
        
        // Check if leader has access to this resident (village level only)
        if ($resident->village_id !== $leader->level_id) {
            return back()->with('error', 'You do not have permission to approve this resident.');
        }

        if ($resident->is_approved) {
            return back()->with('error', 'Resident is already approved.');
        }

        $resident->update([
            'is_approved' => true,
            'approved_by' => $leader->id,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Resident approved successfully.');
    }

    public function reject(Request $request, Resident $resident)
    {
        // Check if user is a leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }
        
        // Only village leaders can reject residents
        if (session('leader_level') !== 'village') {
            return back()->with('error', 'Only village leaders can reject residents.');
        }
        
        // Get leader from session
        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);
        
        if (!$leader) {
            return redirect('login');
        }
        
        // Check if leader has access to this resident (village level only)
        if ($resident->village_id !== $leader->level_id) {
            return back()->with('error', 'You do not have permission to reject this resident.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $resident->update([
            'is_approved' => false,
            'rejected_by' => $leader->id,
            'rejected_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Resident rejected successfully.');
    }

    /**
     * Update basic resident information (village leader only): full_name, phone, language.
     */
    public function update(Request $request, Resident $resident)
    {
        // Must be leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        // Only village leaders can edit basic resident info
        if (session('leader_level') !== 'village') {
            return back()->with('error', 'Only village leaders can edit resident information.');
        }

        // Load current leader and ensure the resident is in their village
        $leader = \App\Models\Leader::find(session('leader_id'));
        if (!$leader) {
            return redirect('login');
        }
        if ($resident->village_id !== $leader->level_id) {
            return back()->with('error', 'You do not have permission to edit this resident.');
        }

        // Validate input
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'language' => ['required', 'string', 'max:50'],
        ]);

        // Optional: if phone is changed, future improvement could require OTP verification

        $resident->update($validated);

        return back()->with('success', 'Resident information updated successfully.');
    }

    /**
     * Reset resident password to default (village leader only)
     */
    public function resetPassword(Resident $resident)
    {
        // Must be leader
        if (session('user_type') !== 'leader') {
            return redirect('login');
        }

        // Only village leaders can reset resident passwords
        if (session('leader_level') !== 'village') {
            return back()->with('error', 'Only village leaders can reset resident passwords.');
        }

        // Load current leader and ensure the resident is in their village
        $leader = \App\Models\Leader::find(session('leader_id'));
        if (!$leader) {
            return redirect('login');
        }
        if ($resident->village_id !== $leader->level_id) {
            return back()->with('error', 'You do not have permission to reset this resident\'s password.');
        }

        // Reset password to default
        $resident->update([
            'password' => bcrypt('password123'),
        ]);

        return back()->with('success', 'Resident password has been reset to default (password123).');
    }
} 