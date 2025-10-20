<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Leader;

echo "Province Leaders:\n";
$leaders = Leader::where('level', 'province')->get(['id', 'full_name', 'phone']);

foreach ($leaders as $leader) {
    echo "- {$leader->full_name} ({$leader->phone})\n";
} 