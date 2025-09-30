<?php

namespace Database\Seeders;

use App\Models\PoliceQuarters;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PoliceQuartersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PoliceQuarters::create([
            'quarters_name_sinhala' => 'නාරාහේන්පිට පොලිස් නිල නිවාසය',
            'location_sinhala' => 'නාරාහේන්පිට පොලිස් ස්ථානය',
            'quarters_name_english' => 'Narahenpita Police Quarters',
            'location_english' => 'Narahenpita Police Station'
        ]);
    }
}
