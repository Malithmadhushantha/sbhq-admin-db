<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Update officer with realistic dates
$officer = App\Models\Officer::first();

if ($officer) {
    $officer->update([
        'date_of_birth' => '1998-11-16',
        'service_joining_date' => '2018-08-26',
        'special_bureau_attachment_date' => '2020-01-15',
        'special_bureau_hq_attachment_date' => '2021-03-10',
        'branch_attachment_date' => '2022-06-20',
        'current_rank_date' => '2019-12-01',
        'service_confirmation_date' => '2020-08-26'
    ]);

    echo "Officer updated with realistic dates!\n";
    echo "Testing calculated fields:\n";
    echo "Age: " . $officer->fresh()->age . "\n";
    echo "Retirement Date: " . $officer->fresh()->retirement_date . "\n";
    echo "Service Period: " . $officer->fresh()->service_period . "\n";
    echo "Special Bureau Service Period: " . $officer->fresh()->special_bureau_service_period . "\n";
    echo "Branch Service Period: " . $officer->fresh()->branch_service_period . "\n";
    echo "Current Rank Service Period: " . $officer->fresh()->current_rank_service_period . "\n";
    echo "Service Confirmation Period: " . $officer->fresh()->service_confirmation_period . "\n";
} else {
    echo "No officers found\n";
}
