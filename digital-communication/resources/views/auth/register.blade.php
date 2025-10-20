<x-guest-layout>
    <div class="text-center my-8">
        <h2 class="text-3xl font-bold text-gray-800">Resident Registration</h2>
        <p class="text-gray-500 mt-2">Join your community on the Digital Communication Platform</p>
    </div>

    <form method="POST" action="{{ route('register') }}" x-data="{ step: 1 }" class="space-y-6">
        @csrf

        <!-- Step Indicator -->
        <div class="flex justify-center mb-4 space-x-2">
            <template x-for="n in 3" :key="n">
                <div :class="step === n ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700'"
                     class="rounded-full w-8 h-8 flex items-center justify-center font-semibold text-sm">
                    <span x-text="n"></span>
                </div>
            </template>
        </div>

        <!-- ✅ Step Container with fixed min-height -->
        <div class="relative min-h-[500px]">
            <!-- Step 1: Basic Information -->
            <div x-show="step === 1" x-transition class="absolute inset-0">
                <div>
                    <x-input-label for="full_name" :value="__('Full Name')" />
                    <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full"
                        value="{{ old('full_name') }}" required autofocus placeholder="e.g. Jane Doe" />
                    <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="national_id" :value="__('National ID (16 digits)')" />
                    <x-text-input id="national_id" name="national_id" type="text" maxlength="16" pattern="\d{16}"
                        class="mt-1 block w-full" placeholder="e.g. 1234567890123456"
                        value="{{ old('national_id') }}" required />
                    <x-input-error :messages="$errors->get('national_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" :value="__('Phone Number')" />
                    <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full"
                        placeholder="e.g. +2507XXXXXXX" value="{{ old('phone') }}" required />
                    <p class="text-sm text-gray-500">Used for USSD access</p>
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="language" :value="__('Language')" />
                    <select id="language" name="language" required class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Choose language</option>
                        <option value="English" {{ old('language') == 'English' ? 'selected' : '' }}>English</option>
                        <option value="Ikinyarwanda" {{ old('language') == 'Ikinyarwanda' ? 'selected' : '' }}>Ikinyarwanda</option>
                    </select>
                    <x-input-error :messages="$errors->get('language')" class="mt-2" />
                </div>
            </div>

            <!-- Step 2: Password -->
            <div x-show="step === 2" x-transition class="absolute inset-0">
                <div>
                    <x-input-label for="password" :value="__('Password (4-digit PIN or strong password)')" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                        required autocomplete="new-password" placeholder="•••• or Password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                        class="mt-1 block w-full" required placeholder="Re-enter password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
            </div>

            <!-- Step 3: Location & Agreement -->
            <div x-show="step === 3" x-transition class="absolute inset-0">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Location Information</h3>

                @include('components.location-select')

                <div class="flex items-start mt-4">
                    <input id="terms" name="terms" type="checkbox" required
                        class="w-4 h-4 mt-1 text-blue-600 border-gray-300 rounded" />
                    <label for="terms" class="ml-2 text-sm text-gray-600">
                        I agree to the <a href="#" class="underline">terms and conditions</a>.
                    </label>
                </div>
            </div>
        </div>

        <!-- Step Navigation -->
        <div class="flex justify-between">
            <button type="button" x-show="step > 1"
                @click="step--"
                class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                Back
            </button>

            <button type="button" x-show="step < 3"
                @click="step++"
                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Next
            </button>

            <x-primary-button x-show="step === 3">
                {{ __('Register as Resident') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Location Dropdown Logic -->
    @include('components.location-scripts')

    <!-- Redirect to Login -->
    <div class="text-center mt-6">
        <p class="text-sm text-gray-600">
            Already registered?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                Click here to log in
            </a>
        </p>
    </div>
</x-guest-layout>
