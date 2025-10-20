<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'size:16', 'unique:residents,national_id'],
            'phone' => ['required', 'string', 'unique:residents,phone'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
            'language' => ['required', 'in:English,Ikinyarwanda'],
            'province_id' => ['required', 'exists:provinces,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'sector_id' => ['required', 'exists:sectors,id'],
            'cell_id' => ['required', 'exists:cells,id'],
            'village_id' => ['required', 'exists:villages,id'],
            'terms' => ['required', 'accepted'],
        ]);

        // Create resident record
        $resident = \App\Models\Resident::create([
            'id' => Str::uuid(),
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
            'is_approved' => false, // Pending approval by village leader
        ]);

        // Show success message
        return redirect()->route('login')
            ->with('success', 'Registration submitted successfully! Please wait for your village leader to approve your account.');
    }
}
