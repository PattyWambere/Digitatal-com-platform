<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Resident;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // Proactively clear any stale custom session from previous role logins
        if (session('user_type') === 'leader') {
            session()->forget([
                'leader_id',
                'leader_name',
                'leader_phone',
                'leader_level',
                'leader_level_id',
                'user_type',
            ]);
        }

        if (session('user_type') === 'resident') {
            session()->forget([
                'resident_id',
                'resident_name',
                'resident_phone',
                'resident_village_name',
                'user_type',
            ]);
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Check user type and redirect accordingly
        $userType = session('user_type');
        
        // Debug information
        \Log::info('Login successful', [
            'user_type' => $userType,
            'resident_id' => session('resident_id'),
            'leader_id' => session('leader_id'),
            'user_id' => Auth::id()
        ]);

        if ($userType === 'resident') {
            // Resident login - redirect to resident dashboard
            \Log::info('Redirecting resident to dashboard');
            return redirect()->intended(route('dashboard', absolute: false));
        } elseif ($userType === 'leader') {
            // Leader login - redirect to leader dashboard
            \Log::info('Redirecting leader to dashboard');
            return redirect()->intended(route('dashboard', absolute: false));
        } elseif ($userType === 'user') {
            // Super Admin login - redirect to admin dashboard
            $user = Auth::user();
            
            if ($user->hasRole('super-admin')) {
                return redirect()->intended(route('dashboard', absolute: false));
            } else {
                return redirect()->intended(route('dashboard', absolute: false));
            }
        }

        // Fallback to dashboard
        \Log::info('Fallback redirect to dashboard');
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Store user type before clearing session
        $userType = session('user_type');
        
        // Clear all session data based on user type
        if ($userType === 'resident') {
            session()->forget([
                'resident_id', 
                'user_type', 
                'resident_name', 
                'resident_phone', 
                'resident_village_name'
            ]);
        } elseif ($userType === 'leader') {
            session()->forget([
                'leader_id', 
                'user_type', 
                'leader_name', 
                'leader_phone', 
                'leader_level', 
                'leader_level_id'
            ]);
        }

        // Logout regular user if authenticated
        Auth::guard('web')->logout();

        // Invalidate and regenerate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
