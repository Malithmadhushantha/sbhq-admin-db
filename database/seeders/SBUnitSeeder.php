<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SBUnit;

class SBUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sbUnits = [
            [
                'province' => 'Western Province',
                'unit_code' => 'WP-U01',
                'unit_name_sinhala' => 'කොළඹ මධ්‍යම ඒකකය',
                'unit_name_english' => 'Colombo Central Unit',
                'unit_telephone' => '0112345678',
                'unit_email' => 'sb.colomboc@police.gov.lk',
                'officer_in_charge_rank_name' => 'පොලිස් පරීක්ෂක ආර්.පී.සමන්ත කුමාර',
                'officer_in_charge_telephone' => '0771234567',
                'under_provincial_oic' => 'ඔව්'
            ],
            [
                'province' => 'Western Province',
                'unit_code' => 'WP-U02',
                'unit_name_sinhala' => 'ගම්පහ ප්‍රාදේශීය ඒකකය',
                'unit_name_english' => 'Gampaha Regional Unit',
                'unit_telephone' => '0332234567',
                'unit_email' => 'sb.gampaha@police.gov.lk',
                'officer_in_charge_rank_name' => 'පොලිස් උප පරීක්ෂක එම්.ඒ.නිමල් ප්‍රියන්ත',
                'officer_in_charge_telephone' => '0772345678',
                'under_provincial_oic' => 'ඔව්'
            ],
            [
                'province' => 'Central Province',
                'unit_code' => 'CP-U01',
                'unit_name_sinhala' => 'මහනුවර ප්‍රධාන ඒකකය',
                'unit_name_english' => 'Kandy Main Unit',
                'unit_telephone' => '0812234567',
                'unit_email' => 'sb.kandy@police.gov.lk',
                'officer_in_charge_rank_name' => 'පොලිස් පරීක්ෂක ඩබ්ලිව්.පී.චන්ද්‍රසේන',
                'officer_in_charge_telephone' => '0773456789',
                'under_provincial_oic' => 'නැත'
            ],
            [
                'province' => 'Southern Province',
                'unit_code' => 'SP-U01',
                'unit_name_sinhala' => 'ගාල්ල දකුණු ඒකකය',
                'unit_name_english' => 'Galle Southern Unit',
                'unit_telephone' => '0912234567',
                'unit_email' => 'sb.galle@police.gov.lk',
                'officer_in_charge_rank_name' => 'පොලිස් උප පරීක්ෂක කේ.එල්.රත්නායක',
                'officer_in_charge_telephone' => '0774567890',
                'under_provincial_oic' => 'ඔව්'
            ],
            [
                'province' => 'Northern Province',
                'unit_code' => 'NP-U01',
                'unit_name_sinhala' => 'යාපනය උතුරු ඒකකය',
                'unit_name_english' => 'Jaffna Northern Unit',
                'unit_telephone' => '0212234567',
                'unit_email' => 'sb.jaffna@police.gov.lk',
                'officer_in_charge_rank_name' => 'පොලිස් පරීක්ෂක ටී.එන්.රාජකුමාර',
                'officer_in_charge_telephone' => '0775678901',
                'under_provincial_oic' => 'නැත'
            ]
        ];

        foreach ($sbUnits as $unit) {
            SBUnit::updateOrCreate(
                ['unit_code' => $unit['unit_code']],
                $unit
            );
        }
    }
}
