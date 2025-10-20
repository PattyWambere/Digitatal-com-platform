<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;

class UssdRouterController extends Controller
{
    public function handle(Request $request)
    {
        $phone = $request->input('phoneNumber');
        $resident = Resident::where('phone', $phone)->first();

        if (!$resident) {
            // Not registered, go to registration
            return app(ResidentRegistrationController::class)->register($request);
        } elseif (!$resident->is_approved) {
            // Registered but not approved
            $msg = ($resident->language ?? 'English') === 'Ikinyarwanda'
                ? 'Kwiyandikisha kwawe kuracyategereje kwemezwa n’umuyobozi. Tegereza.'
                : 'Your registration is pending leader approval. Please wait.';
            return response('END ' . $msg);
        } else {
            // Registered and approved, go to main menu
            return app(MainMenuController::class)->menu($request);
        }
    }
} 