<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Resident;
use App\Models\Leader;

class AuthenticateAny
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated as a regular User
        if (Auth::check()) {
            return $next($request);
        }

        // Check if user is authenticated as a Resident
        if (session('user_type') === 'resident') {
            $residentId = session('resident_id');
            $resident = Resident::find($residentId);

            if ($resident && $resident->is_approved) {
                // Add resident to request for easy access
                $request->merge(['resident' => $resident]);
                return $next($request);
            }
        }

        // Check if user is authenticated as a Leader
        if (session('user_type') === 'leader') {
            $leaderId = session('leader_id');
            $leader = Leader::find($leaderId);

            if ($leader) {
                // Check if leader is active
                if (!$leader->is_active) {
                    // Do not clear session; redirect to access denied page
                    return redirect()->route('access.denied');
                }
                
                // Add leader to request for easy access
                $request->merge(['leader' => $leader]);
                return $next($request);
            }
        }

        // If neither authenticated, redirect to login
        return redirect('login');
    }
} 