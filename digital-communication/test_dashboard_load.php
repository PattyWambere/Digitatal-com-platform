<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\web\SuperAdminController;
use App\Models\Province;
use App\Models\Leader;

echo "=== Testing Super Admin Dashboard Load ===\n\n";

// Find a province and leader
$province = Province::first();
$leader = Leader::where('level', 'province')->first();

if (!$province || !$leader) {
    echo "❌ No province or province leader found\n";
    exit;
}

echo "Province: " . $province->province . "\n";
echo "Leader: " . $leader->full_name . "\n\n";

// Simulate session data
session(['leader_level_id' => $province->id]);

// Test the controller methods
$controller = new SuperAdminController();

try {
    echo "=== Testing getProvinceStats ===\n";
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('getProvinceStats');
    $method->setAccessible(true);
    $stats = $method->invoke($controller, $province->id);
    
    echo "✅ getProvinceStats successful\n";
    echo "Total Residents: " . $stats['total_residents'] . "\n";
    echo "Total Leaders: " . $stats['total_leaders'] . "\n";
    echo "Total Announcements: " . $stats['total_announcements'] . "\n";
    echo "Total Reports: " . $stats['total_reports'] . "\n";
    echo "Total Ideas: " . $stats['total_ideas'] . "\n";
    
    echo "\n=== Testing getRecentActivity ===\n";
    $method = $reflection->getMethod('getRecentActivity');
    $method->setAccessible(true);
    $activity = $method->invoke($controller, $province->id);
    
    echo "✅ getRecentActivity successful\n";
    echo "Activity items: " . count($activity) . "\n";
    
    echo "\n=== Testing getLeaderDistribution ===\n";
    $method = $reflection->getMethod('getLeaderDistribution');
    $method->setAccessible(true);
    $distribution = $method->invoke($controller, $province->id);
    
    echo "✅ getLeaderDistribution successful\n";
    foreach ($distribution as $level => $count) {
        echo ucfirst($level) . " Leaders: " . $count . "\n";
    }
    
    echo "\n=== Testing getTopPerformingDistricts ===\n";
    $method = $reflection->getMethod('getTopPerformingDistricts');
    $method->setAccessible(true);
    $districts = $method->invoke($controller, $province->id);
    
    echo "✅ getTopPerformingDistricts successful\n";
    echo "Top districts: " . count($districts) . "\n";
    
    echo "\n✅ All Super Admin Dashboard methods working correctly!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\n=== Super Admin Dashboard Load Test Complete ===\n"; 