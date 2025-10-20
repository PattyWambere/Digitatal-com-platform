<x-app-layout>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Dashboard</h1>
                
                <!-- Welcome Message -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold mb-2">Welcome, {{ $user->name }}!</h2>
                    <p class="text-gray-600">Your account is being reviewed. Please contact an administrator for role assignment.</p>
                </div>

                <!-- Status Card -->
                <div class="bg-yellow-50 p-6 rounded-lg mb-8">
                    <h3 class="text-lg font-semibold text-yellow-800 mb-2">Account Status</h3>
                    <p class="text-yellow-700">Your account is pending role assignment. You will have access to appropriate features once your role is assigned.</p>
                </div>

                <!-- Contact Information -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Need Help?</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">Please contact your system administrator to assign you the appropriate role for your position.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout> 