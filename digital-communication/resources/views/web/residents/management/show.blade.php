<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-2xl font-bold">Resident Details</h1>
                            <p class="text-gray-600 mt-1">{{ session('leader_name') }} - {{ ucfirst(session('leader_level')) }} Level</p>
                        </div>
                        <a href="{{ route('leader.residents.index') }}" 
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                            Back to List
                        </a>
                    </div>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Resident Information -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Personal Information -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h2 class="text-lg font-semibold mb-4 text-gray-900">Personal Information</h2>
                            <div class="space-y-4">
                                @if(session('leader_level') === 'village')
                                    <form method="POST" action="{{ route('leader.residents.update', $resident) }}" class="space-y-4">
                                        @csrf
                                        @method('PATCH')
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Full Name</label>
                                            <input name="full_name" value="{{ old('full_name', $resident->full_name) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                                            @error('full_name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                            <input name="phone" value="{{ old('phone', $resident->phone) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                                            @error('phone')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">National ID</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $resident->national_id }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Language</label>
                                            <select name="language" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                                <option value="Ikinyarwanda" {{ old('language', $resident->language) === 'Ikinyarwanda' ? 'selected' : '' }}>Ikinyarwanda</option>
                                                <option value="English" {{ old('language', $resident->language) === 'English' ? 'selected' : '' }}>English</option>
                                                <option value="French" {{ old('language', $resident->language) === 'French' ? 'selected' : '' }}>French</option>
                                            </select>
                                            @error('language')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Registration Date</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $resident->created_at->format('M d, Y H:i') }}</p>
                                        </div>
                                        <div class="pt-2">
                                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md">Save Changes</button>
                                        </div>
                                    </form>
                                @else
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Full Name</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $resident->full_name }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $resident->phone }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">National ID</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $resident->national_id }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Language</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $resident->language }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Registration Date</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $resident->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Location Information -->
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h2 class="text-lg font-semibold mb-4 text-gray-900">Location Information</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Province</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $resident->province->province ?? 'N/A' }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">District</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $resident->district->district ?? 'N/A' }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Sector</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $resident->sector->sector ?? 'N/A' }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Cell</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $resident->cell->cell ?? 'N/A' }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Village</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $resident->village->village ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Information -->
                    <div class="mt-8 bg-gray-50 p-6 rounded-lg">
                        <h2 class="text-lg font-semibold mb-4 text-gray-900">Account Status</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Approval Status</label>
                                <div class="mt-2">
                                    @if($resident->is_approved)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Approved
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                            Pending Approval
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($resident->is_approved && $resident->approved_at)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Approved On</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $resident->approved_at->format('M d, Y H:i') }}</p>
                                </div>
                            @endif
                            
                            @if(!$resident->is_approved && $resident->rejected_at)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Rejected On</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $resident->rejected_at->format('M d, Y H:i') }}</p>
                                </div>
                                
                                @if($resident->rejection_reason)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Rejection Reason</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $resident->rejection_reason }}</p>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex justify-end space-x-4">
                        @if(!$resident->is_approved)
                            <form method="POST" action="{{ route('leader.residents.approve', $resident) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md"
                                        onclick="return confirm('Are you sure you want to approve this resident?')">
                                    Approve Resident
                                </button>
                            </form>
                            
                            <button type="button" 
                                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md"
                                    onclick="showRejectModal()">
                                Reject Resident
                            </button>
                        @else
                            <div class="text-green-600 font-medium">
                                ✓ Resident is already approved
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Reject Resident</h3>
                <p class="text-sm text-gray-500 mb-4">Are you sure you want to reject {{ $resident->full_name }}?</p>
                
                <form method="POST" action="{{ route('leader.residents.reject', $resident) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">Reason for rejection</label>
                        <textarea name="rejection_reason" id="rejection_reason" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                                  placeholder="Please provide a reason for rejection..." required></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideRejectModal()" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Reject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showRejectModal() {
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function hideRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejection_reason').value = '';
        }
    </script>
</x-app-layout> 