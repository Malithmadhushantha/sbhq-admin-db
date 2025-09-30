<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BranchList;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            [
                'branch_name_sinhala' => 'පාලන අංශය',
                'branch_name' => 'Admin Branch',
                'branch_location_sinhala' => 'කොළඹ',
                'branch_location_english' => 'Colombo',
                'branch_code' => 'SBAB/01',
                'branch_email' => 'admin@sbhq.police.gov.lk',
                'branch_telephone' => '0112691234'
            ],
            [
                'branch_name_sinhala' => 'ප්‍රවාහන අංශය',
                'branch_name' => 'Transport Branch',
                'branch_location_sinhala' => 'නාරාහේන්පිට',
                'branch_location_english' => 'Narahenpita',
                'branch_code' => 'SBTB/03',
                'branch_email' => 'transport@sbhq.police.gov.lk',
                'branch_telephone' => '0112695432'
            ],
            [
                'branch_name_sinhala' => 'ප්‍රවර්ථන අංශය',
                'branch_name' => 'Logistics Branch',
                'branch_location_sinhala' => 'වැල්ලවත්ත',
                'branch_location_english' => 'Wellawatte',
                'branch_code' => 'SBLB/04',
                'branch_email' => 'logistics@sbhq.police.gov.lk',
                'branch_telephone' => '0112698765'
            ],
            [
                'branch_name_sinhala' => 'මාධ්‍ය අංශය',
                'branch_name' => 'Media Branch',
                'branch_location_sinhala' => 'වැල්ලවත්ත',
                'branch_location_english' => 'Wellawatte',
                'branch_code' => 'SBMB/02',
                'branch_email' => 'media@sbhq.police.gov.lk',
                'branch_telephone' => '0112697890'
            ],
            [
                'branch_name_sinhala' => 'කාර්මික අංශය',
                'branch_name' => 'Personnel Branch',
                'branch_location_sinhala' => 'කොළඹ',
                'branch_location_english' => 'Colombo',
                'branch_code' => 'SBPB/05',
                'branch_email' => 'personnel@sbhq.police.gov.lk',
                'branch_telephone' => '0112693456'
            ]
        ];

        foreach ($branches as $branch) {
            BranchList::updateOrCreate(
                ['branch_code' => $branch['branch_code']],
                $branch
            );
        }
    }
}
