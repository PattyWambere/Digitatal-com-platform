<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Resident;

class ResidentAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated as a Resident
        if (session('user_type') !== 'resident') {
            return redirect('login');
        }

        $residentId = session('resident_id');
        $resident = Resident::find($residentId);

        if (!$resident) {
            return redirect('login');
        }

        // Check if resident is approved
        if (!$resident->is_approved) {
            return redirect('login')->with('error', 'Your account is pending leader approval.');
        }

        // Add resident to request for easy access
        $request->merge(['resident' => $resident]);

        return $next($request);
    }
}
