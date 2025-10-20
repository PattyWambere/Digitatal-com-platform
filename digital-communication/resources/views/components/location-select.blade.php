<!-- Province -->
<div>
    <x-input-label for="province_id" :value="__('Province')" />
    <select id="province_id" name="province_id" required
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <option value="">Select Province</option>
        @foreach (\App\Models\Province::orderBy('province')->get() as $province)
            <option value="{{ $province->id }}" {{ old('province_id') == $province->id ? 'selected' : '' }}>
                {{ $province->province }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('province_id')" class="mt-2" />
</div>

<!-- District -->
<div>
    <x-input-label for="district_id" :value="__('District')" />
    <select id="district_id" name="district_id" required
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <option value="">Select District</option>
        @if(old('province_id'))
            @foreach (\App\Models\District::where('province_id', old('province_id'))->orderBy('district')->get() as $district)
                <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                    {{ $district->district }}
                </option>
            @endforeach
        @endif
    </select>
    <x-input-error :messages="$errors->get('district_id')" class="mt-2" />
</div>

<!-- Sector -->
<div>
    <x-input-label for="sector_id" :value="__('Sector')" />
    <select id="sector_id" name="sector_id" required
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <option value="">Select Sector</option>
        @if(old('district_id'))
            @foreach (\App\Models\Sector::where('district_id', old('district_id'))->orderBy('sector')->get() as $sector)
                <option value="{{ $sector->id }}" {{ old('sector_id') == $sector->id ? 'selected' : '' }}>
                    {{ $sector->sector }}
                </option>
            @endforeach
        @endif
    </select>
    <x-input-error :messages="$errors->get('sector_id')" class="mt-2" />
</div>

<!-- Cell -->
<div>
    <x-input-label for="cell_id" :value="__('Cell')" />
    <select id="cell_id" name="cell_id" required
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <option value="">Select Cell</option>
        @if(old('sector_id'))
            @foreach (\App\Models\Cell::where('sector_id', old('sector_id'))->orderBy('cell')->get() as $cell)
                <option value="{{ $cell->id }}" {{ old('cell_id') == $cell->id ? 'selected' : '' }}>
                    {{ $cell->cell }}
                </option>
            @endforeach
        @endif
    </select>
    <x-input-error :messages="$errors->get('cell_id')" class="mt-2" />
</div>

<!-- Village -->
<div>
    <x-input-label for="village_id" :value="__('Village')" />
    <select id="village_id" name="village_id" required
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <option value="">Select Village</option>
        @if(old('cell_id'))
            @foreach (\App\Models\Village::where('cell_id', old('cell_id'))->orderBy('village')->get() as $village)
                <option value="{{ $village->id }}" {{ old('village_id') == $village->id ? 'selected' : '' }}>
                    {{ $village->village }}
                </option>
            @endforeach
        @endif
    </select>
    <x-input-error :messages="$errors->get('village_id')" class="mt-2" />
</div>
