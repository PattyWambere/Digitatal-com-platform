<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\web\DashboardController;
use App\Http\Controllers\web\ResidentController;
use App\Http\Controllers\web\LeaderController;
use App\Http\Controllers\web\AnnouncementController;
use App\Http\Controllers\web\ProblemReportController;
use App\Http\Controllers\web\IdeaController;
use App\Http\Controllers\web\LocationController;
use App\Http\Controllers\web\ResidentManagementController;
use App\Http\Controllers\web\AnalyticsController;
use App\Http\Controllers\web\ResidentLeaderController;
use App\Http\Controllers\web\SuperAdminController;
use App\Http\Controllers\web\PdfExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return view('test');
});



// Access Denied Route (for deactivated leaders)
Route::get('/access-denied', function () {
    return view('access-denied');
})->name('access.denied');

// Clean login route to fully reset any custom session state then show login
Route::get('/clean-login', function() {
    // Clear all custom session keys safely without affecting CSRF
    session()->forget([
        'leader_id', 'leader_name', 'leader_phone', 'leader_level', 'leader_level_id',
        'resident_id', 'resident_name', 'resident_phone', 'resident_village_name',
        'user_type'
    ]);
    return redirect()->route('login');
})->name('clean.login');

// Session-only logout route (works even if not authenticated via 'auth' guard)
Route::post('/session-logout', function () {
    // Clear custom session keys for leader/resident flows
    session()->forget([
        'leader_id', 'leader_name', 'leader_phone', 'leader_level', 'leader_level_id',
        'resident_id', 'resident_name', 'resident_phone', 'resident_village_name',
        'user_type'
    ]);
    // Also logout web guard if any and reset session
    \Illuminate\Support\Facades\Auth::guard('web')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('session.logout');

// Test route to check deactivated leader access
Route::get('/test-deactivated-leader', function () {
    $leader = \App\Models\Leader::where('is_active', 0)->first();
    if ($leader) {
        return response()->json([
            'message' => 'Deactivated leader found',
            'leader' => [
                'id' => $leader->id,
                'name' => $leader->full_name,
                'phone' => $leader->phone,
                'is_active' => $leader->is_active
            ]
        ]);
    }
    return response()->json(['message' => 'No deactivated leaders found']);
});

// Location AJAX endpoints (public - needed for registration)
Route::get('/locations/provinces', [LocationController::class, 'provinces'])->name('locations.provinces');
Route::get('/locations/districts/{province}', [LocationController::class, 'districts'])->name('locations.districts');
Route::get('/locations/sectors/{district}', [LocationController::class, 'sectors'])->name('locations.sectors');
Route::get('/locations/cells/{sector}', [LocationController::class, 'cells'])->name('locations.cells');
Route::get('/locations/villages/{cell}', [LocationController::class, 'villages'])->name('locations.villages');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['authenticate.any', 'prevent.back.history'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Resident Management
    Route::resource('residents', ResidentController::class);
    Route::patch('/residents/{resident}/approve', [ResidentController::class, 'approve'])->name('residents.approve');
    Route::patch('/residents/{resident}/reject', [ResidentController::class, 'reject'])->name('residents.reject');
    
    // Leader Management
    Route::resource('leaders', LeaderController::class);
    Route::patch('/leaders/{leader}/assign-location', [LeaderController::class, 'assignLocation'])->name('leaders.assign-location');
    
    // Location Management (admin interface)
    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
});

// Leader-specific routes (accessible by leaders via session)
Route::middleware(['authenticate.any', 'prevent.back.history'])->group(function () {
    // Announcement Management for Leaders
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::post('/announcements/{announcement}/send', [AnnouncementController::class, 'send'])->name('announcements.send');
    
    // Problem Report Management for Leaders
    Route::get('/reports', [ProblemReportController::class, 'index'])->name('reports.index');

    Route::get('/reports/{report}', [ProblemReportController::class, 'show'])->name('reports.show');

    Route::delete('/reports/{report}', [ProblemReportController::class, 'destroy'])->name('reports.destroy');
    Route::patch('/reports/{report}/resolve', [ProblemReportController::class, 'resolve'])->name('reports.resolve');
    Route::patch('/reports/{report}/escalate', [ProblemReportController::class, 'escalate'])->name('reports.escalate');
    
    // Idea Management for Leaders
    Route::get('/ideas', [IdeaController::class, 'index'])->name('ideas.index');

    Route::get('/ideas/{idea}', [IdeaController::class, 'show'])->name('ideas.show');

    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('ideas.destroy');

    Route::patch('/ideas/{idea}/mark-reviewed', [IdeaController::class, 'markAsReviewed'])->name('ideas.mark-reviewed');
    
    // Analytics and Reporting
    Route::get('/analytics', [AnalyticsController::class, 'dashboard'])->name('analytics.dashboard');
    Route::get('/analytics/trends', [AnalyticsController::class, 'trendAnalysis'])->name('analytics.trends');
    Route::get('/analytics/pdf', [AnalyticsController::class, 'generatePdf'])->name('analytics.pdf');
    Route::get('/analytics/excel', [AnalyticsController::class, 'generateExcel'])->name('analytics.excel');
    
    // Super Admin route now redirects to Leader Management
    Route::get('/super-admin', function () {
        return redirect()->route('leader-management.index');
    })->name('super-admin.dashboard');
    Route::get('/super-admin/province', [SuperAdminController::class, 'provinceManagement'])->name('super-admin.province');
    Route::get('/super-admin/leaders', [SuperAdminController::class, 'leaderManagement'])->name('super-admin.leaders');
    Route::get('/super-admin/analytics', [SuperAdminController::class, 'analytics'])->name('super-admin.analytics');
    
    // Leader Management Routes (for province leaders)
    Route::get('/leader-management', [\App\Http\Controllers\web\LeaderManagementController::class, 'index'])->name('leader-management.index');
    Route::get('/leader-management/create', [\App\Http\Controllers\web\LeaderManagementController::class, 'create'])->name('leader-management.create');
    Route::post('/leader-management', [\App\Http\Controllers\web\LeaderManagementController::class, 'store'])->name('leader-management.store');
    Route::get('/leader-management/{leader}/edit', [\App\Http\Controllers\web\LeaderManagementController::class, 'edit'])->name('leader-management.edit');
    Route::put('/leader-management/{leader}', [\App\Http\Controllers\web\LeaderManagementController::class, 'update'])->name('leader-management.update');
    Route::patch('/leader-management/{leader}/toggle-status', [\App\Http\Controllers\web\LeaderManagementController::class, 'toggleStatus'])->name('leader-management.toggle-status');
    Route::patch('/leader-management/{leader}/reset-password', [\App\Http\Controllers\web\LeaderManagementController::class, 'resetPassword'])->name('leader-management.reset-password');
});

// Leader Resident Management (accessible by leaders via session)
Route::middleware(['authenticate.any', 'prevent.back.history'])->group(function () {
    Route::get('/leader/residents', [ResidentManagementController::class, 'index'])->name('leader.residents.index');
    Route::get('/leader/residents/{resident}', [ResidentManagementController::class, 'show'])->name('leader.residents.show');
    Route::patch('/leader/residents/{resident}/approve', [ResidentManagementController::class, 'approve'])->name('leader.residents.approve');
    Route::patch('/leader/residents/{resident}/reject', [ResidentManagementController::class, 'reject'])->name('leader.residents.reject');
    Route::patch('/leader/residents/{resident}/update-basic', [ResidentManagementController::class, 'update'])
        ->name('leader.residents.update');
    Route::patch('/leader/residents/{resident}/reset-password', [ResidentManagementController::class, 'resetPassword'])->name('leader.residents.reset-password');
});

// PDF Export Routes
Route::middleware(['authenticate.any', 'prevent.back.history'])->group(function () {
    // Leader exports
    Route::get('/export/residents', [PdfExportController::class, 'exportResidents'])->name('export.residents');
    Route::get('/export/leaders', [PdfExportController::class, 'exportLeaders'])->name('export.leaders');
    Route::get('/export/announcements', [PdfExportController::class, 'exportAnnouncements'])->name('export.announcements');
    Route::get('/export/reports', [PdfExportController::class, 'exportReports'])->name('export.reports');
    Route::get('/export/ideas', [PdfExportController::class, 'exportIdeas'])->name('export.ideas');
    
    // Resident exports
    Route::get('/export/my-reports', [PdfExportController::class, 'exportResidentReports'])->name('export.my-reports');
    Route::get('/export/my-ideas', [PdfExportController::class, 'exportResidentIdeas'])->name('export.my-ideas');
    Route::get('/export/my-announcements', [PdfExportController::class, 'exportResidentAnnouncements'])->name('export.my-announcements');
});

// Profile routes (accessible by both users and residents)
Route::middleware(['authenticate.any', 'prevent.back.history'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Resident-specific password update
    Route::put('/resident/password', [ProfileController::class, 'updateResidentPassword'])->name('resident.password.update');
    
    // Resident-specific account deletion
    Route::delete('/resident/profile', [ProfileController::class, 'destroyResident'])->name('resident.profile.destroy');
    
    // Leader-specific password update
    Route::put('/leader/password', [ProfileController::class, 'updateLeaderPassword'])->name('leader.password.update');
    
    // Leader-specific account deletion
    Route::delete('/leader/profile', [ProfileController::class, 'destroyLeader'])->name('leader.profile.destroy');
    
    // Resident-specific routes
    Route::get('/resident/reports', [ProblemReportController::class, 'residentIndex'])->name('resident.reports.index');
    Route::get('/resident/reports/create', [ProblemReportController::class, 'residentCreate'])->name('resident.reports.create');
    Route::post('/resident/reports', [ProblemReportController::class, 'residentStore'])->name('resident.reports.store');
    Route::get('/resident/reports/{report}', [ProblemReportController::class, 'residentShow'])->name('resident.reports.show');
    
    Route::get('/resident/ideas', [IdeaController::class, 'residentIndex'])->name('resident.ideas.index');
    Route::get('/resident/ideas/create', [IdeaController::class, 'residentCreate'])->name('resident.ideas.create');
    Route::post('/resident/ideas', [IdeaController::class, 'residentStore'])->name('resident.ideas.store');
    Route::get('/resident/ideas/{idea}', [IdeaController::class, 'residentShow'])->name('resident.ideas.show');
    
    Route::get('/resident/announcements', [AnnouncementController::class, 'residentIndex'])->name('resident.announcements.index');
    Route::get('/resident/announcements/{announcement}', [AnnouncementController::class, 'residentShow'])->name('resident.announcements.show');
    
    // Resident Leaders
    Route::get('/resident/leaders', [ResidentLeaderController::class, 'index'])->name('resident.leaders.index');
});

// Test routes for debugging Blade compilation




// Simple test route for Blade compilation
Route::get('/test-simple', function () {
    return '<h1>Simple Test</h1><p>Current time: ' . now() . '</p>';
});



// Direct HTML test route
Route::get('/test-html', function () {
    return response('<h1>Direct HTML Test</h1><p>Time: ' . date('Y-m-d H:i:s') . '</p>');
});

// Test route for debugging leader management
Route::get('/test-leader-edit', function () {
    $leader = \App\Models\Leader::find('a36f8f9b-0df3-427d-a02b-0582a3bede39');
    $locationData = [
        'districts' => \App\Models\District::where('province_id', '6dabdfa0-6fd2-4ce7-ade9-5dbc380bca85')->orderBy('district')->get(),
    ];
    return view('test-leader-edit', compact('leader', 'locationData'));
});

// Test route for debugging leader management controller
Route::get('/test-controller-edit', function () {
    $controller = new \App\Http\Controllers\web\LeaderManagementController();
    $leader = \App\Models\Leader::find('a36f8f9b-0df3-427d-a02b-0582a3bede39');
    
    // Mock the session data that the controller expects
    session(['user_type' => 'leader']);
    session(['leader_level' => 'province']);
    session(['leader_level_id' => '6dabdfa0-6fd2-4ce7-ade9-5dbc380bca85']);
    
    return $controller->edit($leader);
});

// Debug route to check session data
Route::get('/debug-session', function () {
    echo "<h1>Session Debug</h1>";
    echo "<p><strong>user_type:</strong> " . (session('user_type') ?? 'NOT SET') . "</p>";
    echo "<p><strong>leader_level:</strong> " . (session('leader_level') ?? 'NOT SET') . "</p>";
    echo "<p><strong>leader_level_id:</strong> " . (session('leader_level_id') ?? 'NOT SET') . "</p>";
    echo "<p><strong>leader_id:</strong> " . (session('leader_id') ?? 'NOT SET') . "</p>";
    echo "<p><strong>All session data:</strong></p>";
    echo "<pre>" . print_r(session()->all(), true) . "</pre>";
});

// Debug route to test isLeaderInProvince method
Route::get('/debug-leader-province', function () {
    $controller = new \App\Http\Controllers\web\LeaderManagementController();
    $leader = \App\Models\Leader::find('a36f8f9b-0df3-427d-a02b-0582a3bede39');
    $provinceId = '47241b13-7662-4b76-9fe4-2b3e06f88e2b';
    
    // Use reflection to access private method
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('isLeaderInProvince');
    $method->setAccessible(true);
    
    $result = $method->invoke($controller, $leader, $provinceId);
    
    echo "<h1>Debug isLeaderInProvince</h1>";
    echo "<p><strong>Leader ID:</strong> " . $leader->id . "</p>";
    echo "<p><strong>Leader Name:</strong> " . $leader->full_name . "</p>";
    echo "<p><strong>Leader Level:</strong> " . $leader->level . "</p>";
    echo "<p><strong>Leader Level ID:</strong> " . $leader->level_id . "</p>";
    echo "<p><strong>Province ID:</strong> " . $provinceId . "</p>";
    echo "<p><strong>isLeaderInProvince Result:</strong> " . ($result ? 'TRUE' : 'FALSE') . "</p>";
    
    // Test the query manually
    $village = \App\Models\Village::where('id', $leader->level_id)
        ->whereHas('cell.sector.district', function($q) use ($provinceId) {
            $q->where('province_id', $provinceId);
        })->first();
    
    echo "<p><strong>Manual Query Result:</strong> " . ($village ? 'FOUND' : 'NOT FOUND') . "</p>";
    if ($village) {
        echo "<p><strong>Village Name:</strong> " . $village->village . "</p>";
    }
});

// Test route that bypasses authentication check
Route::get('/test-edit-bypass', function () {
    $leader = \App\Models\Leader::find('a36f8f9b-0df3-427d-a02b-0582a3bede39');
    $provinceId = '47241b13-7662-4b76-9fe4-2b3e06f88e2b';
    
    // Get location data
    $locationData = [
        'districts' => \App\Models\District::where('province_id', $provinceId)->orderBy('district')->get(),
        'sectors' => \App\Models\Sector::whereHas('district', function($q) use ($provinceId) {
            $q->where('province_id', $provinceId);
        })->orderBy('sector')->get(),
        'cells' => \App\Models\Cell::whereHas('sector.district', function($q) use ($provinceId) {
            $q->where('province_id', $provinceId);
        })->orderBy('cell')->get(),
        'villages' => \App\Models\Village::whereHas('cell.sector.district', function($q) use ($provinceId) {
            $q->where('province_id', $provinceId);
        })->orderBy('village')->get(),
    ];
    
    return view('web.leader-management.edit', compact('leader', 'locationData'));
});

// Test route with different template path
Route::get('/test-edit-different-path', function () {
    $leader = \App\Models\Leader::find('a36f8f9b-0df3-427d-a02b-0582a3bede39');
    $locationData = [
        'districts' => \App\Models\District::where('province_id', '47241b13-7662-4b76-9fe4-2b3e06f88e2b')->orderBy('district')->get(),
    ];
    
    // Try rendering with a different approach
    return response()->view('web.leader-management.edit', compact('leader', 'locationData'));
});


require __DIR__.'/auth.php';
