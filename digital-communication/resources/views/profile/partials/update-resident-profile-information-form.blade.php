<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("View your account's profile information.") }}
        </p>
    </header>

    <div class="mt-6 space-y-6">
        <div>
            <x-input-label for="full_name" :value="__('Full Name')" />
            <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name', $user->full_name)" disabled />
            <p class="text-sm text-gray-500 mt-1">Contact your local leader to update your name.</p>
        </div>

        <div>
            <x-input-label for="national_id" :value="__('National ID')" />
            <x-text-input id="national_id" name="national_id" type="text" class="mt-1 block w-full" :value="old('national_id', $user->national_id)" disabled />
            <p class="text-sm text-gray-500 mt-1">Contact your local leader to update your national ID.</p>
        </div>

        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" disabled />
            <p class="text-sm text-gray-500 mt-1">Contact your local leader to update your phone number.</p>
        </div>

        <div>
            <x-input-label for="language" :value="__('Language')" />
            <x-text-input id="language" name="language" type="text" class="mt-1 block w-full" :value="old('language', $user->language)" disabled />
            <p class="text-sm text-gray-500 mt-1">Contact your local leader to update your language preference.</p>
        </div>

        <div>
            <x-input-label for="location" :value="__('Location')" />
            <div class="mt-1 block w-full p-3 bg-gray-50 border border-gray-300 rounded-md">
                <p class="text-sm text-gray-700">
                    <strong>Province:</strong> {{ $user->province->province ?? 'N/A' }}<br>
                    <strong>District:</strong> {{ $user->district->district ?? 'N/A' }}<br>
                    <strong>Sector:</strong> {{ $user->sector->sector ?? 'N/A' }}<br>
                    <strong>Cell:</strong> {{ $user->cell->cell ?? 'N/A' }}<br>
                    <strong>Village:</strong> {{ $user->village->village ?? 'N/A' }}
                </p>
            </div>
            <p class="text-sm text-gray-500 mt-1">Contact your local leader to update your location.</p>
        </div>

        <div>
            <x-input-label for="status" :value="__('Account Status')" />
            <div class="mt-1 block w-full p-3 bg-gray-50 border border-gray-300 rounded-md">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $user->is_approved ? 'Approved' : 'Pending Approval' }}
                </span>
            </div>
        </div>
    </div>
</section> 