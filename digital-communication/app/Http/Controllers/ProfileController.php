<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Resident;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        // Check if user is a resident
        if (session('user_type') === 'resident') {
            $residentId = session('resident_id');
            $resident = Resident::find($residentId);
            
            return view('profile.edit', [
                'user' => $resident,
                'userType' => 'resident'
            ]);
        }
        
        // Check if user is a leader
        if (session('user_type') === 'leader') {
            $leaderId = session('leader_id');
            $leader = \App\Models\Leader::find($leaderId);
            
            return view('profile.edit', [
                'user' => $leader,
                'userType' => 'leader'
            ]);
        }
        
        // Regular user
        return view('profile.edit', [
            'user' => $request->user(),
            'userType' => 'user'
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Check if user is a leader
        if (session('user_type') === 'leader') {
            $leaderId = session('leader_id');
            $leader = \App\Models\Leader::find($leaderId);
            
            if ($leader) {
                $leader->update([
                    'full_name' => $request->full_name,
                    'phone' => $request->phone,
                ]);
                
                return Redirect::route('profile.edit')->with('status', 'profile-updated');
            }
        }
        
        // Regular user update
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the resident's password.
     */
    public function updateResidentPassword(Request $request): RedirectResponse
    {
        $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', 'min:4'],
        ]);

        $residentId = session('resident_id');
        $resident = Resident::find($residentId);

        if (!$resident) {
            return Redirect::back()->withErrors(['current_password' => 'Resident not found.'], 'updatePassword');
        }

        // Verify current password
        if (!Hash::check($request->current_password, $resident->password)) {
            return Redirect::back()->withErrors(['current_password' => 'The provided password does not match your current password.'], 'updatePassword');
        }

        // Update password
        $resident->password = Hash::make($request->password);
        $resident->save();

        return Redirect::back()->with('status', 'password-updated');
    }

    /**
     * Delete the resident's account.
     */
    public function destroyResident(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'string'],
        ]);

        $residentId = session('resident_id');
        $resident = Resident::find($residentId);

        if (!$resident) {
            return Redirect::back()->withErrors(['password' => 'Resident not found.'], 'userDeletion');
        }

        // Verify password
        if (!Hash::check($request->password, $resident->password)) {
            return Redirect::back()->withErrors(['password' => 'The provided password does not match your current password.'], 'userDeletion');
        }

        // Clear session data
        session()->forget(['resident_id', 'user_type', 'resident_name', 'resident_phone']);

        // Delete the resident
        $resident->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Update the leader's password.
     */
    public function updateLeaderPassword(Request $request): RedirectResponse
    {
        $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', 'min:4'],
        ]);

        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);

        if (!$leader) {
            return Redirect::back()->withErrors(['current_password' => 'Leader not found.'], 'updatePassword');
        }

        // Verify current password
        if (!Hash::check($request->current_password, $leader->password)) {
            return Redirect::back()->withErrors(['current_password' => 'The provided password does not match your current password.'], 'updatePassword');
        }

        // Update password
        $leader->password = Hash::make($request->password);
        $leader->save();

        return Redirect::back()->with('status', 'password-updated');
    }

    /**
     * Delete the leader's account.
     */
    public function destroyLeader(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'string'],
        ]);

        $leaderId = session('leader_id');
        $leader = \App\Models\Leader::find($leaderId);

        if (!$leader) {
            return Redirect::back()->withErrors(['password' => 'Leader not found.'], 'userDeletion');
        }

        // Verify password
        if (!Hash::check($request->password, $leader->password)) {
            return Redirect::back()->withErrors(['password' => 'The provided password does not match your current password.'], 'userDeletion');
        }

        // Delete leader
        $leader->delete();

        // Clear session
        session()->forget([
            'leader_id', 
            'user_type', 
            'leader_name', 
            'leader_phone', 
            'leader_level', 
            'leader_level_id'
        ]);

        return Redirect::to('/');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
