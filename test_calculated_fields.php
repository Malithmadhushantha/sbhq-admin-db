<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Test calculated fields
$officer = App\Models\Officer::first();

if ($officer) {
    echo "Officer: " . $officer->name_with_initials_sinhala . "\n";
    echo "Date of Birth: " . ($officer->date_of_birth ? $officer->date_of_birth->format('Y-m-d') : 'N/A') . "\n";
    echo "Service Joining Date: " . ($officer->service_joining_date ? $officer->service_joining_date->format('Y-m-d') : 'N/A') . "\n";
    echo "\nCalculated Fields:\n";
    echo "Age: " . ($officer->age ?? 'N/A') . "\n";
    echo "Retirement Date: " . ($officer->retirement_date ?? 'N/A') . "\n";
    echo "Service Period: " . ($officer->service_period ?? 'N/A') . "\n";
    echo "Special Bureau Service Period: " . ($officer->special_bureau_service_period ?? 'N/A') . "\n";
} else {
    echo "No officers found\n";
}
