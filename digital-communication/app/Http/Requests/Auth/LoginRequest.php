<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Resident;
use App\Models\User;
use App\Models\Leader;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $identifier = $this->string('identifier');
        $password = $this->string('password');

        // First, try to authenticate as a Resident
        $resident = Resident::where('phone', $identifier)
            ->orWhere('national_id', $identifier)
            ->first();

        if ($resident) {
            // Check if resident is approved
            if (!$resident->is_approved) {
                throw ValidationException::withMessages([
                    'identifier' => 'Your account is pending leader approval.',
                ]);
            }

            // Verify password
            if (!Hash::check($password, $resident->password)) {
                RateLimiter::hit($this->throttleKey());
                throw ValidationException::withMessages([
                    'identifier' => trans('auth.failed'),
                ]);
            }

            // Store resident in session for role-based access
            session(['resident_id' => $resident->id]);
            session(['user_type' => 'resident']);
            session(['resident_name' => $resident->full_name]);
            session(['resident_phone' => $resident->phone]);
            
            // Get resident's village name for form display
            $residentWithVillage = Resident::with('village')->find($resident->id);
            session(['resident_village_name' => $residentWithVillage->village->village ?? 'Your Village']);
            
            \Log::info('Resident authenticated successfully', [
                'resident_id' => $resident->id,
                'resident_name' => $resident->full_name,
                'session_user_type' => session('user_type')
            ]);
            
            RateLimiter::clear($this->throttleKey());
            return;
        }

        // If not a resident, try to authenticate as a Leader
        $leader = Leader::where('phone', $identifier)
            ->orWhere('full_name', $identifier)
            ->first();

        if ($leader) {
            // Verify password
            if (!Hash::check($password, $leader->password)) {
                RateLimiter::hit($this->throttleKey());
                throw ValidationException::withMessages([
                    'identifier' => trans('auth.failed'),
                ]);
            }

            // Store leader in session for role-based access
            session(['leader_id' => $leader->id]);
            session(['user_type' => 'leader']);
            session(['leader_name' => $leader->full_name]);
            session(['leader_phone' => $leader->phone]);
            session(['leader_level' => $leader->level]);
            session(['leader_level_id' => $leader->level_id]);
            
            \Log::info('Leader authenticated successfully', [
                'leader_id' => $leader->id,
                'leader_name' => $leader->full_name,
                'session_user_type' => session('user_type')
            ]);
            
            RateLimiter::clear($this->throttleKey());
            return;
        }

        // If not a leader, try to authenticate as a User (Super Admin)
        $user = User::where('email', $identifier)
            ->orWhere('name', $identifier)
            ->first();

        if ($user) {
            // Try to authenticate with the found user
            if (Auth::attempt(['email' => $user->email, 'password' => $password], $this->boolean('remember'))) {
                session(['user_type' => 'user']);
                RateLimiter::clear($this->throttleKey());
                return;
            }
        }

        // If neither resident nor user found, or password incorrect
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            'identifier' => trans('auth.failed'),
        ]);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'identifier' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('identifier')).'|'.$this->ip());
    }
}
